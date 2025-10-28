<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'Database.php';

function is_authenticated(): bool {
    return isset($_SESSION['user_id']);
}

function redirect_to(string $page) {
    header("Location: /auth_login/{$page}");
    exit();
}

function redirect_if_authenticated() {
    if (is_authenticated()) {
        redirect_to('home.php');
    }
}

function redirect_if_not_authenticated() {
    if (!is_authenticated()) {
        redirect_to('login.php');
    }
}
?>
