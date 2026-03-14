<?php
require_once __DIR__ . '/includes/db.php';

$action = $_POST['action'] ?? null;

$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$position   = trim($_POST['position'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$salary     = (float)($_POST['salary'] ?? 0);
$staff_id   = (int)($_POST['staff_id'] ?? 0);

if ($action === 'add') {
    $stmt = $connection->prepare("
        INSERT INTO staff (first_name,last_name,position,phone,salary,hire_date)
        VALUES (?,?,?,?,?,NOW())
    ");
    // 5 placeholders: first_name, last_name, position, phone, salary
    $stmt->bind_param("ssssd", $first_name, $last_name, $position, $phone, $salary);
    $stmt->execute();
}

if ($action === 'update') {
    $stmt = $connection->prepare("
        UPDATE staff SET first_name=?, last_name=?, position=?, phone=?, salary=?
        WHERE staff_id=?
    ");
    // 6 placeholders: first_name, last_name, position, phone, salary, staff_id
    $stmt->bind_param("ssssdi", $first_name, $last_name, $position, $phone, $salary, $staff_id);
    $stmt->execute();
}

if ($action === 'delete') {
    $stmt = $connection->prepare("DELETE FROM staff WHERE staff_id=?");
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
}

header("Location: staff.php");
exit;
?>
