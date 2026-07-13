<?php
// controllers/ChatController.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$action = isset($_GET['action']) ? $_GET['action'] : '';
$database = new Database();
$conn = $database->getConnection();
$user_id = $_SESSION['user_id'];

if ($action === 'get_users') {
    // Get users to chat with (excluding self)
    // If student, list mentors and admins. If mentor, list students and admins.
    $role = $_SESSION['role'];
    $query = "";
    
    if ($role === 'student') {
        // Students can chat with their mentor or any admin
        $query = "SELECT u.id, u.first_name, u.last_name, u.role 
                  FROM users u 
                  LEFT JOIN students s ON s.mentor_id = (SELECT id FROM mentors WHERE user_id = u.id) 
                  WHERE (s.user_id = ? OR u.role = 'admin') AND u.id != ?";
    } else if ($role === 'mentor') {
        // Mentors can chat with their students or admins
        $query = "SELECT u.id, u.first_name, u.last_name, u.role 
                  FROM users u 
                  LEFT JOIN students s ON s.user_id = u.id 
                  WHERE (s.mentor_id = (SELECT id FROM mentors WHERE user_id = ?) OR u.role = 'admin') AND u.id != ?";
    } else {
        // Admins can chat with anyone
        $query = "SELECT id, first_name, last_name, role FROM users WHERE id != ?";
    }
    
    $stmt = $conn->prepare($query);
    if ($role === 'admin') {
        $stmt->execute([$user_id]);
    } else {
        $stmt->execute([$user_id, $user_id]);
    }
    
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit();
}

if ($action === 'fetch_messages') {
    $receiver_id = $_GET['receiver_id'] ?? null;
    if (!$receiver_id) exit();
    
    $query = "SELECT sender_id, receiver_id, content, sent_at 
              FROM messages 
              WHERE (sender_id = ? AND receiver_id = ?) 
                 OR (sender_id = ? AND receiver_id = ?) 
              ORDER BY sent_at ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute([$user_id, $receiver_id, $receiver_id, $user_id]);
    
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'send_message') {
    $receiver_id = $_POST['receiver_id'] ?? null;
    $content = $_POST['content'] ?? '';
    
    if (!$receiver_id || empty(trim($content))) {
        echo json_encode(['success' => false]);
        exit();
    }
    
    $content = htmlspecialchars(strip_tags($content));
    
    $query = "INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    if ($stmt->execute([$user_id, $receiver_id, $content])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit();
}
?>
