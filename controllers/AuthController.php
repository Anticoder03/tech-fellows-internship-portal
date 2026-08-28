<?php
// controllers/AuthController.php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../models/User.php';

header('Content-Type: application/json; charset=utf-8');

$action = isset($_GET['action']) ? $_GET['action'] : '';

$user = new User();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'login') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($user->login($email, $password)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user->id;
            $_SESSION['role'] = $user->role;
            $_SESSION['first_name'] = $user->first_name;
            $_SESSION['last_name'] = $user->last_name;
            $_SESSION['email'] = $user->email;
            refreshSessionActivity();
            
            // Return JSON for AJAX
            echo json_encode(['success' => true, 'redirect' => '/internship-portal/views/' . $user->role . '/dashboard.php']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
        }
        exit();
    }
    
    if ($action === 'register') {
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'student';

        if ($first_name === '' || $last_name === '' || $email === '' || strlen($password) < 6) {
            echo json_encode(['success' => false, 'message' => 'Please complete all required fields and use a password with at least 6 characters.']);
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
            exit();
        }

        $user->first_name = $first_name;
        $user->last_name = $last_name;
        $user->email = $email;
        $user->password_hash = password_hash($password, PASSWORD_BCRYPT);
        $user->role = in_array($role, ['student', 'mentor'], true) ? $role : 'student';
        
        $extra_data = [];
        if ($user->role === 'student') {
            $extra_data['university'] = trim($_POST['university'] ?? '');
            $extra_data['start_date'] = $_POST['start_date'] ?? date('Y-m-d');
            $extra_data['end_date'] = $_POST['end_date'] ?? date('Y-m-d', strtotime('+3 months'));

            if ($extra_data['university'] === '') {
                echo json_encode(['success' => false, 'message' => 'University or college is required for student accounts.']);
                exit();
            }
        } else if ($user->role === 'mentor') {
            $extra_data['department'] = trim($_POST['department'] ?? '');

            if ($extra_data['department'] === '') {
                echo json_encode(['success' => false, 'message' => 'Department is required for mentor accounts.']);
                exit();
            }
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
    clearSessionData();
    header("Location: /internship-portal/views/auth/login.php");
    exit();
}
?>
