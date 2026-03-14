<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

/* =======================
   AUTH CHECK
======================= */
/* =======================
   FETCH LOGIN HISTORY
======================= */
$records = $connection->query("
    SELECT 
        la.log_id,
        u.username,
        la.login_time,
        la.logout_time
    FROM logins la
    LEFT JOIN users u ON la.user_id = u.user_id
    ORDER BY la.log_id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Logins & Authentication</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="sidebar.css">

<style>
body {
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}
</style>
</head>

<body>

<?php require 'sidebar.php'; ?>

<main class="content">
<div class="container mt-4">
<h2 class="mb-4">🔐 Login & Authentication Logs</h2>

<div class="card shadow-sm p-4">
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Username</th>
            <th>Login Time</th>
            <th>Logout Time</th>
            <th width="120">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php $i = 1; while($r = $records->fetch_assoc()): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($r['username'] ?? 'Unknown') ?></td>
            <td><?= $r['login_time'] ? date('Y-m-d H:i', strtotime($r['login_time'])) : '-' ?></td>
            <td><?= $r['logout_time'] ? date('Y-m-d H:i', strtotime($r['logout_time'])) : 'Active' ?></td>
            <td>
                <form method="POST" action="loginsandauthchecksserver.php"
                      onsubmit="return confirm('Delete this log?')">
                    <input type="hidden" name="log_id" value="<?= $r['log_id'] ?>">
                    <button class="btn btn-danger btn-sm" name="action" value="delete">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</div>
</div>
</main>

<script>
if (window.history.replaceState) {
    window.history.replaceState(null, null, location.href);
}
</script>

</body>
</html>
