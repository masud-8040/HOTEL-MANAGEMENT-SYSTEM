<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* ======================
   EDIT MODE
====================== */
$edit_id = (int)($_GET['edit'] ?? 0);
$edit = null;

if ($edit_id) {
    $stmt = $connection->prepare(
        "SELECT * FROM services WHERE service_id=?"
    );
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

/* ======================
   FETCH SERVICES
====================== */
$services = $connection->query(
    "SELECT * FROM services ORDER BY service_id DESC"
);
?>
<?php require 'sidebar.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Services</title>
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
</head>
<body>
<h2 class="mb-4">🛎️ Services</h2>

<!-- ===== FORM ===== -->
<div class="card p-4 mb-4">
    <h5><?= $edit ? 'Edit Service' : 'Add Service' ?></h5>

    <form method="POST" action="servicesserver.php" class="row g-3">
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
        <input type="hidden" name="service_id" value="<?= $edit['service_id'] ?? '' ?>">

        <div class="col-md-4">
            <input class="form-control" name="service_name" required
                   placeholder="Service Name"
                   value="<?= htmlspecialchars($edit['service_name'] ?? '') ?>">
        </div>

        <div class="col-md-2">
            <input class="form-control" type="number" step="0.01"
                   name="price" required
                   placeholder="Price"
                   value="<?= htmlspecialchars($edit['service_fee'] ?? '') ?>">
        </div>

        <div class="col-md-4">
            <input class="form-control" name="description"
                   placeholder="Description"
                   value="<?= htmlspecialchars($edit['description'] ?? '') ?>">
        </div>

        <div class="col-md-2">
            <select class="form-select" name="status">
                <option value="active" <?= ($edit['status'] ?? '')=='active'?'selected':'' ?>>Active</option>
                <option value="inactive" <?= ($edit['status'] ?? '')=='inactive'?'selected':'' ?>>Inactive</option>
            </select>
        </div>

        <div class="col-md-12">
            <button class="btn btn-primary">
                <?= $edit ? 'Save Changes' : 'Add Service' ?>
            </button>

            <?php if($edit): ?>
                <a href="services.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- ===== TABLE ===== -->
<div class="card p-4">
    <h5>All Services</h5>

    <table class="table table-bordered table-striped mt-3 align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Service</th>
                <th>Price</th>
                <th>Status</th>
                <th>Description</th>
                <th width="160">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while($s = $services->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($s['service_name']) ?></td>
                <td>$<?= number_format($s['service_fee'],2) ?></td>
                <td>
                    <span class="badge bg-<?= $s['status']=='active'?'success':'secondary' ?>">
                        <?= ucfirst($s['status']) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($s['description']) ?></td>
                <td>
                    <a href="services.php?edit=<?= $s['service_id'] ?>"
                       class="btn btn-warning btn-sm">Edit</a>

                    <form method="POST" action="servicesserver.php" style="display:inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="service_id" value="<?= $s['service_id'] ?>">
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this service?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
 </main>
</body>
</html>
