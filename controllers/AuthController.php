<?php
// controllers/AuthController.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../models/User.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

$user = new User();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'login') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($user->login($email, $password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['role'] = $user->role;
            $_SESSION['first_name'] = $user->first_name;
            $_SESSION['last_name'] = $user->last_name;
            $_SESSION['email'] = $user->email;
            
            // Return JSON for AJAX
            echo json_encode(['success' => true, 'redirect' => '/internship-portal/views/' . $user->role . '/dashboard.php']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
        }
        exit();
    }
    
    if ($action === 'register') {
        $user->first_name = $_POST['first_name'] ?? '';
        $user->last_name = $_POST['last_name'] ?? '';
        $user->email = $_POST['email'] ?? '';
        $user->password_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $user->role = $_POST['role'] ?? 'student'; // Default to student
        
        $extra_data = [];
        if ($user->role === 'student') {
            $extra_data['university'] = $_POST['university'] ?? '';
            $extra_data['start_date'] = $_POST['start_date'] ?? date('Y-m-d');
            $extra_data['end_date'] = $_POST['end_date'] ?? date('Y-m-d', strtotime('+3 months'));
        } else if ($user->role === 'mentor') {
            $extra_data['department'] = $_POST['department'] ?? '';
        }

        if ($user->register()) {
            $user->createRoleRecord($extra_data);
            echo json_encode(['success' => true, 'message' => 'Registration successful. Please login.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Registration failed. Email might already exist.']);
        }
        exit();
    }
}

if ($action === 'logout') {
    session_destroy();
    header("Location: /internship-portal/views/auth/login.php");
    exit();
}
?>
