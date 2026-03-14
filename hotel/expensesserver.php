<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: expenses.php");
    exit;
}

$action = $_POST['action'] ?? '';

/* ===== ADD EXPENSE ===== */
if ($action === 'add') {

    $title = trim($_POST['title']);
    $amount = (float)$_POST['amount'];
    $category = $_POST['description'];
    $date = $_POST['expense_date'];

    $stmt = $connection->prepare("
        INSERT INTO expenses (title, amount, description, expense_date)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("sdss", $title, $amount, $category, $date);
    $stmt->execute();

    header("Location: expenses.php");
    exit;
}

/* ===== DELETE EXPENSE ===== */
if ($action === 'delete') {

    $id = (int)$_POST['expense_id'];

    $stmt = $connection->prepare("DELETE FROM expenses WHERE expense_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: expenses.php");
    exit;
}

header("Location: expenses.php");
