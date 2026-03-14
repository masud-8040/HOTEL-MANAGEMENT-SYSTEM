<?php
session_start();

/* =======================
   AUTH CHECK
======================= */
require_once __DIR__ . '/includes/db.php';

/* =======================
   HANDLE ACTION
======================= */
$action = $_POST['action'] ?? '';
$log_id = (int)($_POST['log_id'] ?? 0);

if ($action === 'delete' && $log_id > 0) {
    $stmt = $connection->prepare(
        "DELETE FROM logins WHERE log_id = ?"
    );
    $stmt->bind_param("i", $log_id);
    $stmt->execute();
}

/* =======================
   REDIRECT BACK
======================= */
header("Location: loginsandauthchecks.php");
exit;
