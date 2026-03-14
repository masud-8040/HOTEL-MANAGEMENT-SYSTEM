<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* Fetch users with staff name and role name */
$users = $connection->query("
    SELECT u.user_id, u.staff_id, s.first_name, s.last_name, r.role_id, r.role_name, u.status, u.username
    FROM users u
    JOIN staff s ON u.staff_id = s.staff_id
    JOIN roles r ON u.role_id = r.role_id
    ORDER BY u.user_id DESC
");

/* Fetch all staff for assigning users */
$staffs = $connection->query("SELECT staff_id, first_name, last_name FROM staff ORDER BY first_name");

/* Fetch all roles */
$roles = $connection->query("SELECT role_id, role_name FROM roles ORDER BY role_name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background:#f4f6f9;
        font-family:'Segoe UI',sans-serif;
    }
</style>
<?php require 'sidebar.php'; ?>
<main class="content">
<div class="container mt-4">
<h3 class="mb-4">👤 Users Management</h3>
</head>


<!-- ADD USER -->
<form method="POST" action="usersserver.php" class="row g-3 mb-4">

    <div class="col-md-4">
        <select class="form-select" name="staff_id" required>
            <option value="">Select Staff</option>
            <?php while($s = $staffs->fetch_assoc()): ?>
                <option value="<?= $s['staff_id'] ?>"><?= htmlspecialchars($s['first_name'].' '.$s['last_name']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <input class="form-control" name="username" placeholder="Username" required>
    </div>

    <div class="col-md-2">
        <input class="form-control" type="password" name="password" placeholder="Password" required>
    </div>

    <div class="col-md-3">
        <select class="form-select" name="role_id" required>
            <option value="">Select Role</option>
            <?php while($r = $roles->fetch_assoc()): ?>
                <option value="<?= $r['role_id'] ?>"><?= htmlspecialchars($r['role_name']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100" name="action" value="add">Add User</button>
    </div>
</form>

<!-- USERS TABLE -->
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Staff Name</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($u = $users->fetch_assoc()): ?>
        <tr>
            <form method="POST" action="usersserver.php">
                <td><?= $u['user_id'] ?></td>

                <td>
                    <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                    <?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?>
                </td>

                <td>
                    <input class="form-control" name="username" value="<?= htmlspecialchars($u['username']) ?>">
                </td>

                <td>
                    <select name="role_id" class="form-select">
                        <?php
                        $roles = $connection->query("SELECT role_id, role_name FROM roles ORDER BY role_name");
                        while($r = $roles->fetch_assoc()):
                        ?>
                            <option value="<?= $r['role_id'] ?>" <?= $r['role_id']==$u['role_id']?'selected':'' ?>>
                                <?= htmlspecialchars($r['role_name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </td>

                <td><?= htmlspecialchars($u['status']) ?></td>

                <td>
                    <button class="btn btn-success btn-sm" name="action" value="update">Update</button>
                    <button class="btn btn-warning btn-sm" name="action" value="reset_password" onclick="return confirm('Reset password to 123456?')">Reset PW</button>
                    <button class="btn btn-danger btn-sm" name="action" value="delete" onclick="return confirm('Delete this user?')">Delete</button>
                </td>
            </form>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</body>
</html>
