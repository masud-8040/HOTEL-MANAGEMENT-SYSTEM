<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? '';
$role_id = (int)($_POST['role_id'] ?? 0);
$role_name = trim($_POST['role_name'] ?? '');

if($action === 'add' && $role_name){
    $stmt = $connection->prepare("INSERT INTO roles(role_name) VALUES(?)");
    $stmt->bind_param("s", $role_name);
    $stmt->execute();
    header("Location: roles.php");
    exit;
}

if($action === 'update' && $role_id && $role_name){
    $stmt = $connection->prepare("UPDATE roles SET role_name=? WHERE role_id=?");
    $stmt->bind_param("si", $role_name, $role_id);
    $stmt->execute();
    header("Location: roles.php");
    exit;
}

if($action === 'delete' && $role_id){
    $stmt = $connection->prepare("DELETE FROM roles WHERE role_id=?");
    $stmt->bind_param("i", $role_id);
    $stmt->execute();
    header("Location: roles.php");
    exit;
}
?>
header("Location: roles.php");
exit;   
