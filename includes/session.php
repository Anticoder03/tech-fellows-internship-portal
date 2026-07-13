<?php
// includes/session.php
session_start();

// Function to check if a user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to get the current user's role
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

// Redirect unauthenticated users
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /internship-portal/views/auth/login.php");
        exit();
    }
}

// RBAC Functions
function requireRole($role) {
    requireLogin();
    if (getUserRole() !== $role) {
        // Redirect based on actual role
        redirectUserDashboard();
    }
}

function requireAdmin() {
    requireRole('admin');
}

function requireMentor() {
    requireRole('mentor');
}

function requireStudent() {
    requireRole('student');
}

function redirectUserDashboard() {
    $role = getUserRole();
    if ($role === 'admin') {
        header("Location: /internship-portal/views/admin/dashboard.php");
    } elseif ($role === 'mentor') {
        header("Location: /internship-portal/views/mentor/dashboard.php");
    } elseif ($role === 'student') {
        header("Location: /internship-portal/views/student/dashboard.php");
    } else {
        header("Location: /internship-portal/views/auth/login.php");
    }
    exit();
}
?>
