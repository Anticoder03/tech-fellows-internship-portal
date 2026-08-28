<?php
// includes/session.php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!defined('APP_SESSION_TIMEOUT')) {
    define('APP_SESSION_TIMEOUT', 1800);
}

function isAjaxRequest() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function clearSessionData() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function isSessionTimedOut() {
    return isset($_SESSION['last_activity']) && (time() - (int) $_SESSION['last_activity']) > APP_SESSION_TIMEOUT;
}

function refreshSessionActivity() {
    $_SESSION['last_activity'] = time();
}

function sendSessionExpiredResponse() {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    echo json_encode([
        'success' => false,
        'session_expired' => true,
        'message' => 'Your session has expired. Please sign in again.',
        'redirect' => '/internship-portal/views/auth/login.php?session_expired=1'
    ]);
    exit();
}

function handleExpiredSession() {
    clearSessionData();

    if (isAjaxRequest()) {
        sendSessionExpiredResponse();
    }

    header('Location: /internship-portal/views/auth/login.php?session_expired=1');
    exit();
}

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
    if (!isLoggedIn() || isSessionTimedOut()) {
        handleExpiredSession();
    }

    refreshSessionActivity();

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
