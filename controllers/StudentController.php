<?php
// controllers/StudentController.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';
requireStudent();

$action = isset($_GET['action']) ? $_GET['action'] : '';
$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if ($action === 'submit_assignment') {
        $task_id = $_POST['task_id'] ?? null;
        $student_id = $_POST['student_id'] ?? null;
        $submission_link = $_POST['submission_link'] ?? null;
        
        if (!$task_id || !$student_id) {
            echo json_encode(['success' => false, 'message' => 'Missing data.']);
            exit();
        }

        $new_filename = null;
        $has_file = isset($_FILES['assignment_file']) && $_FILES['assignment_file']['error'] != UPLOAD_ERR_NO_FILE;

        if (!$has_file && empty(trim($submission_link))) {
            echo json_encode(['success' => false, 'message' => 'Please provide either a file or a link.']);
            exit();
        }

        if ($has_file) {
            $file = $_FILES['assignment_file'];
            $allowed_extensions = ['pdf', 'doc', 'docx', 'zip'];
            $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            if (!in_array($file_extension, $allowed_extensions)) {
                echo json_encode(['success' => false, 'message' => 'Invalid file type. Only PDF, DOC, DOCX, ZIP allowed.']);
                exit();
            }
            
            if ($file['size'] > 5242880) { // 5MB limit
                echo json_encode(['success' => false, 'message' => 'File size exceeds 5MB limit.']);
                exit();
            }

            $upload_dir = __DIR__ . '/../uploads/submissions/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $new_filename = 'task_' . $task_id . '_student_' . $student_id . '_' . time() . '.' . $file_extension;
            $target_file = $upload_dir . $new_filename;
            
            if (!move_uploaded_file($file['tmp_name'], $target_file)) {
                echo json_encode(['success' => false, 'message' => 'Error saving file to server.']);
                exit();
            }
        }

        // Clean link
        $submission_link = !empty($submission_link) ? htmlspecialchars(strip_tags($submission_link)) : null;

        // Check if already submitted
        $stmt = $conn->prepare("SELECT id FROM assignments WHERE task_id = ? AND student_id = ?");
        $stmt->execute([$task_id, $student_id]);
        
        if ($stmt->rowCount() > 0) {
            // Update
            $update = $conn->prepare("UPDATE assignments SET file_path = COALESCE(?, file_path), submission_link = COALESCE(?, submission_link), status = 'submitted', submitted_at = NOW() WHERE task_id = ? AND student_id = ?");
            $update->execute([$new_filename, $submission_link, $task_id, $student_id]);
        } else {
            // Insert
            $insert = $conn->prepare("INSERT INTO assignments (task_id, student_id, file_path, submission_link, status, submitted_at) VALUES (?, ?, ?, ?, 'submitted', NOW())");
            $insert->execute([$task_id, $student_id, $new_filename, $submission_link]);
        }
        
        echo json_encode(['success' => true, 'message' => 'Assignment submitted successfully.']);
        exit();
    }
    
    if ($action === 'mark_attendance') {
        $student_id = $_POST['student_id'] ?? null;
        $status = $_POST['status'] ?? 'present';
        $date = date('Y-m-d');
        
        if (!$student_id) {
            echo json_encode(['success' => false, 'message' => 'Missing student ID.']);
            exit();
        }
        
        try {
            $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
            $stmt->execute([$student_id, $date, $status]);
            echo json_encode(['success' => true, 'message' => 'Attendance marked for today.']);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Integrity constraint violation (duplicate date)
                echo json_encode(['success' => false, 'message' => 'Attendance already marked for today.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error marking attendance.']);
            }
        }
        exit();
    }
}
?>
