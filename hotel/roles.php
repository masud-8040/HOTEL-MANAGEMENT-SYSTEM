<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* EDIT MODE */
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit = null;

if ($edit_id > 0) {
    $stmt = $connection->prepare("SELECT * FROM roles WHERE role_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

/* FETCH ROLES */
$roles = $connection->query("SELECT * FROM roles ORDER BY role_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Roles</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#f4f6f9; font-family:'Segoe UI',sans-serif; }
</style>
</head>

<body>

<?php require 'sidebar.php'; ?>

<main class="content">
<div class="container mt-4">

<h2 class="mb-4">👥 Roles</h2>

<!-- FORM -->
<div class="card p-4 mb-4">
    <h5><?= $edit ? 'Edit Role' : 'Add Role' ?></h5>

    <form method="POST" action="rolesserver.php" class="row g-3">
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
        <input type="hidden" name="role_id" value="<?= $edit['role_id'] ?? '' ?>">

        <div class="col-md-6">
            <input class="form-control"
                   name="role_name"
                   placeholder="Role Name"
                   required
                   value="<?= htmlspecialchars($edit['role_name'] ?? '') ?>">
        </div>

        <div class="col-md-12">
            <button class="btn btn-primary">
                <?= $edit ? 'Save Changes' : 'Add Role' ?>
            </button>
            <?php if ($edit): ?>
                <a href="roles.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- TABLE -->
<div class="card p-4">
    <h5>All Roles</h5>

    <table class="table table-striped table-bordered mt-3 align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Role Name</th>
                <th width="160">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $i = 1; while ($r = $roles->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($r['role_name']) ?></td>
                <td>
                    <a href="roles.php?edit=<?= $r['role_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="rolesserver.php" style="display:inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="role_id" value="<?= $r['role_id'] ?>">
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this role?')">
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

</body>
</html>
