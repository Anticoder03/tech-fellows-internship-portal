<?php
// controllers/AdminController.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';
requireAdmin();

$action = isset($_GET['action']) ? $_GET['action'] : '';
$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if ($action === 'complete_student') {
        $user_id = $_POST['user_id'] ?? null;
        
        if (!$user_id) {
            echo json_encode(['success' => false, 'message' => 'Missing user ID.']);
            exit();
        }
        
        $query = "UPDATE students SET status = 'completed' WHERE user_id = ?";
        $stmt = $conn->prepare($query);
        
        if ($stmt->execute([$user_id])) {
            echo json_encode(['success' => true, 'message' => 'Student internship marked as completed. Certificate is now available.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update student status.']);
        }
        exit();
    }
    
    if ($action === 'assign_mentor') {
        $student_id = $_POST['student_id'] ?? null;
        $mentor_id = $_POST['mentor_id'] ?? null;
        
        if (!$student_id || !$mentor_id) {
            echo json_encode(['success' => false, 'message' => 'Missing student or mentor selection.']);
            exit();
        }
        
        $query = "UPDATE students SET mentor_id = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        
        if ($stmt->execute([$mentor_id, $student_id])) {
            echo json_encode(['success' => true, 'message' => 'Mentor successfully assigned to student.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to assign mentor.']);
        }
        exit();
    }
}
?>
