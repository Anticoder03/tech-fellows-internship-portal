<?php
// index.php
require_once __DIR__ . '/includes/session.php';

if (isLoggedIn()) {
    redirectUserDashboard();
} else {
    header("Location: /internship-portal/views/auth/login.php");
    exit();
}
?>
