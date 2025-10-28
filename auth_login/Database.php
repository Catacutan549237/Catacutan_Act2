<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function init_db() {
    if (!isset($_SESSION['users'])) {
        $_SESSION['users'] = [];
    }
}
init_db();

function find_user_by_email(string $email): ?array {
    return $_SESSION['users'][$email] ?? null;
}

function create_user(string $email, string $password_hash, string $username): bool {
    if (find_user_by_email($email)) {
        return false;
    }
    $_SESSION['users'][$email] = [
        'email' => $email,
        'password' => $password_hash,
        'username' => $username,
        'id' => uniqid()
    ];
    return true;
}

function get_user_count(): int {
    return count($_SESSION['users']);
}
?>


