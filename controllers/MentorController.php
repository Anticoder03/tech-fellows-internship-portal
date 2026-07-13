<?php
// controllers/MentorController.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';
requireMentor();

$action = isset($_GET['action']) ? $_GET['action'] : '';
$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if ($action === 'create_task') {
        $mentor_id = $_POST['mentor_id'] ?? null;
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $due_date = $_POST['due_date'] ?? '';
        
        if (!$mentor_id || !$title || !$due_date) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
            exit();
        }
        
        $title = htmlspecialchars(strip_tags($title));
        $description = htmlspecialchars(strip_tags($description));
        
        $query = "INSERT INTO tasks (mentor_id, title, description, due_date) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        
        if ($stmt->execute([$mentor_id, $title, $description, $due_date])) {
            echo json_encode(['success' => true, 'message' => 'Task created successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create task.']);
        }
        exit();
    }
    
    if ($action === 'grade_assignment') {
        $assignment_id = $_POST['assignment_id'] ?? null;
        $grade = $_POST['grade'] ?? '';
        $feedback = $_POST['feedback'] ?? '';
        
        if (!$assignment_id || !$grade) {
            echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
            exit();
        }
        
        $feedback = htmlspecialchars(strip_tags($feedback));
        
        $query = "UPDATE assignments SET grade = ?, feedback = ?, status = 'graded' WHERE id = ?";
        $stmt = $conn->prepare($query);
        
        if ($stmt->execute([$grade, $feedback, $assignment_id])) {
            echo json_encode(['success' => true, 'message' => 'Assignment graded successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to grade assignment.']);
        }
        exit();
    }
}
?>
