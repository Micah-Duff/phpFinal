<?php
// Function to check cookie to see if user is logged in as an admin
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

// Function to make any desired page require an admin login
function require_admin() {
    if (!is_admin_logged_in()) {
        header('Location: ' . BASE_URL .  '/login.php');
        exit;
    }
}

function set_flash($message) {
    $_SESSION['flash'] = $message;
}

function get_flash() {
    $message = $_SESSION['flash'] ?? 'No new messages.';
    unset($_SESSION['flash']);
    return $message;
}