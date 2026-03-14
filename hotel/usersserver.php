<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? '';

/* ========== ADD USER ========== */
if ($action === 'add') {

    if (empty($_POST['staff_id']) || empty($_POST['username']) || empty($_POST['password']) || empty($_POST['role_id'])) {
        die("Missing required fields");
    }

    $staff_id = (int)$_POST['staff_id'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_id  = (int)$_POST['role_id'];

    $stmt = $connection->prepare("
        INSERT INTO users (staff_id, username, password_hash, role_id, status)
        VALUES (?, ?, ?, ?, 'active')
    ");
    $stmt->bind_param("issi", $staff_id, $username, $password, $role_id);
    $stmt->execute();
}

/* ========== UPDATE USER ========== */
elseif ($action === 'update') {

    if (empty($_POST['user_id']) || empty($_POST['username']) || empty($_POST['role_id'])) {
        die("Missing required fields");
    }

    $user_id  = (int)$_POST['user_id'];
    $username = $_POST['username'];
    $role_id  = (int)$_POST['role_id'];

    $stmt = $connection->prepare("
        UPDATE users SET
            username = ?,
            role_id = ?
        WHERE user_id = ?
    ");
    $stmt->bind_param("sii", $username, $role_id, $user_id);
    $stmt->execute();
}

/* ========== RESET PASSWORD ========== */
elseif ($action === 'reset_password') {

    if (empty($_POST['user_id'])) die("Missing user ID");

    $user_id = (int)$_POST['user_id'];
    $newPassword = password_hash('123456', PASSWORD_DEFAULT);

    $stmt = $connection->prepare("
        UPDATE users SET password_hash = ? WHERE user_id = ?
    ");
    $stmt->bind_param("si", $newPassword, $user_id);
    $stmt->execute();
}

/* ========== DELETE USER ========== */
elseif ($action === 'delete') {

    if (empty($_POST['user_id'])) die("Missing user ID");

    $user_id = (int)$_POST['user_id'];

    $stmt = $connection->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
}

/* Redirect back to users page */
header("Location: users.php");
exit;
