<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* =======================
   EDIT MODE
======================= */
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit = null;

if ($edit_id > 0) {
    $stmt = $connection->prepare("SELECT * FROM roomtypes WHERE room_type_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

/* =======================
   FETCH ALL ROOM TYPES
======================= */
$roomTypes = $connection->query("SELECT * FROM roomtypes ORDER BY room_type_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Room Types</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}
</style>

<?php require 'sidebar.php'; ?>
<main class="content"> 

</head>

<body>

<!-- ===== FORM ===== -->
<div class="card p-4 mb-4">
    <h5 class="mb-3"><?= $edit ? 'Edit Room Type' : 'Add Room Type' ?></h5>

    <form method="POST" action="roomtypesserver.php" class="row g-3">
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
        <input type="hidden" name="room_type_id" value="<?= $edit['room_type_id'] ?? '' ?>">

        <div class="col-md-4">
            <input class="form-control" name="type_name" required
                   placeholder="Room Type Name"
                   value="<?= htmlspecialchars($edit['type_name'] ?? '') ?>">
        </div>

        <div class="col-md-4">
            <input class="form-control" type="number" step="0.1" name="price_per_night" required
                   placeholder="Price Per Night"
                   value="<?= htmlspecialchars($edit['price_per_night'],2, '') ?>">
        </div>

        <div class="col-md-4">
            <input class="form-control" name="description"
                   placeholder="Description"
                   value="<?= htmlspecialchars($edit['description'] ?? '') ?>">
        </div>

        <div class="col-md-12">
            <button class="btn btn-primary">
                <?= $edit ? 'Save Changes' : 'Add Room Type' ?>
            </button>

            <?php if($edit): ?>
                <a href="roomtypes.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- ===== TABLE ===== -->
<div class="card p-4">
    <h5>All Room Types</h5>

    <table class="table table-striped table-bordered mt-3 align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Type Name</th>
                <th>Price / Night</th>
                <th>Description</th>
                <th width="160">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while($r = $roomTypes->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($r['type_name']) ?></td>
                <td>$<?= number_format($r['price_per_night'],2) ?></td>
                <td><?= htmlspecialchars($r['description']) ?></td>
                <td>
                    <a href="roomtypes.php?edit=<?= $r['room_type_id'] ?>"
                       class="btn btn-warning btn-sm">Edit</a>

                    <form method="POST" action="roomtypesserver.php" style="display:inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="room_type_id" value="<?= $r['room_type_id'] ?>">
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this room type?')">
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

<!-- ===== BACK BUTTON CONTROL ===== -->
<script>
if (window.history.replaceState) {
    window.history.replaceState(null, null, location.href);
}
window.onpopstate = function () {
    window.location.href = "index.php";
};
</script>

</body>
</html>
