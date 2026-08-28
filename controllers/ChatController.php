<?php
// controllers/ChatController.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$action = isset($_GET['action']) ? $_GET['action'] : '';
$database = new Database();
$conn = $database->getConnection();
$user_id = $_SESSION['user_id'];

if ($action === 'get_users') {
    $role = $_SESSION['role'];
    $users = [];

    if ($role === 'student') {
        $stmt = $conn->prepare("
            SELECT u.id, u.first_name, u.last_name, u.role
            FROM students s
            INNER JOIN mentors m ON m.id = s.mentor_id
            INNER JOIN users u ON u.id = m.user_id
            WHERE s.user_id = ?
            UNION
            SELECT id, first_name, last_name, role FROM users WHERE role = 'admin' AND id != ?
        ");
        $stmt->execute([$user_id, $user_id]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else if ($role === 'mentor') {
        $stmt = $conn->prepare("
            SELECT u.id, u.first_name, u.last_name, u.role
            FROM users u
            INNER JOIN students s ON s.user_id = u.id
            INNER JOIN mentors m ON m.id = s.mentor_id
            WHERE m.user_id = ? AND u.id != ?
            UNION
            SELECT id, first_name, last_name, role FROM users WHERE role = 'admin'
        ");
        $stmt->execute([$user_id, $user_id]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $conn->prepare("SELECT id, first_name, last_name, role FROM users WHERE id != ?");
        $stmt->execute([$user_id]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Attach last message preview and unread count for each user
    $lastMsgStmt = $conn->prepare("
        SELECT content, sent_at, sender_id
        FROM messages
        WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
        ORDER BY sent_at DESC LIMIT 1
    ");
    $unreadStmt = $conn->prepare("
        SELECT COUNT(*) AS cnt FROM messages
        WHERE sender_id = ? AND receiver_id = ? AND is_read = 0
    ");

    foreach ($users as &$u) {
        $lastMsgStmt->execute([$user_id, $u['id'], $u['id'], $user_id]);
        $last = $lastMsgStmt->fetch(PDO::FETCH_ASSOC);
        $u['last_message'] = $last ? $last['content'] : null;
        $u['last_message_time'] = $last ? $last['sent_at'] : null;
        $u['last_message_from_me'] = $last ? ($last['sender_id'] == $user_id) : false;

        $unreadStmt->execute([$u['id'], $user_id]);
        $u['unread_count'] = (int) $unreadStmt->fetchColumn();
    }
    unset($u);

    refreshSessionActivity();
    echo json_encode($users);
    exit();
}

if ($action === 'fetch_messages') {
    $receiver_id = isset($_GET['receiver_id']) ? (int) $_GET['receiver_id'] : 0;

    if ($receiver_id <= 0) {
        echo json_encode([]);
        exit();
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->execute([$receiver_id]);
    if (!$stmt->fetch()) {
        echo json_encode([]);
        exit();
    }

    $query = "SELECT sender_id, receiver_id, content, sent_at, is_read
              FROM messages
              WHERE (sender_id = ? AND receiver_id = ?)
                 OR (sender_id = ? AND receiver_id = ?)
              ORDER BY sent_at ASC";
    $stmt = $conn->prepare($query);
    $stmt->execute([$user_id, $receiver_id, $receiver_id, $user_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mark messages from the other user as read
    $markRead = $conn->prepare("
        UPDATE messages SET is_read = 1
        WHERE sender_id = ? AND receiver_id = ? AND is_read = 0
    ");
    $markRead->execute([$receiver_id, $user_id]);

    refreshSessionActivity();
    echo json_encode($messages);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'send_message') {
    $receiver_id = isset($_POST['receiver_id']) ? (int) $_POST['receiver_id'] : 0;
    $content = trim($_POST['content'] ?? '');

    if ($receiver_id <= 0 || $content === '') {
        echo json_encode(['success' => false, 'message' => 'Invalid receiver or empty message.']);
        exit();
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->execute([$receiver_id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Receiver not found.']);
        exit();
    }

    $content = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');

    $query = "INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    if ($stmt->execute([$user_id, $receiver_id, $content])) {
        refreshSessionActivity();
        echo json_encode(['success' => true, 'message_id' => $conn->lastInsertId()]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send message.']);
    }
    exit();
}

if ($action === 'get_unread_count') {
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS cnt FROM messages
        WHERE receiver_id = ? AND is_read = 0
    ");
    $stmt->execute([$user_id]);
    $count = (int) $stmt->fetchColumn();

    refreshSessionActivity();
    echo json_encode(['unread_count' => $count]);
    exit();
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
exit();
