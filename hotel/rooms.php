<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* =======================
   EDIT MODE
======================= */
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit = null;

if ($edit_id > 0) {
    $stmt = $connection->prepare(
        "SELECT * FROM rooms WHERE room_id = ?"
    );
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$rooms = $connection->query("
    SELECT r.room_id, r.room_number, rt.type_name
    FROM rooms r
    JOIN roomtypes rt ON r.room_type_id = rt.room_type_id
    ORDER BY r.room_id DESC
");


$types = $connection->query("SELECT * FROM roomtypes ORDER BY type_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Rooms</title>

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
    <container class="mt-4">
</head>
<body>
<!-- ===== FORM ===== -->
<div class="card p-4 mb-4">
    <h5 class="mb-3"><?= $edit ? 'Edit Room' : 'Add Room' ?></h5>

    <form method="POST" action="roomsserver.php" class="row g-3">
        <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
        <input type="hidden" name="room_id" value="<?= $edit['room_id'] ?? '' ?>">

        <div class="col-md-4">
            <input class="form-control" name="room_number" required
                   placeholder="Room Number"
                   value="<?= htmlspecialchars($edit['room_number'] ?? '') ?>">
        </div>

        <div class="col-md-4">
            <select class="form-select" name="room_type_id" required>
                <option value="">Select Room Type</option>
                <?php while($t = $types->fetch_assoc()): ?>
                    <option value="<?= $t['room_type_id'] ?>"
                        <?= ($edit && $edit['room_type_id']==$t['room_type_id'])?'selected':'' ?>>
                        <?= htmlspecialchars($t['type_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-4">
            <select class="form-select" name="status" required>         
                <option value="">Select Status</option>
                <?php foreach(['available','occupied','maintenance'] as $s): ?> 

                    <option value="<?= $s ?>"
                        <?= ($edit && $edit['status']==$s)?'selected':'' ?>>
                        <?= ucfirst($s) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-12">
            <button class="btn btn-primary">
                <?= $edit ? 'Save Changes' : 'Add Room' ?>
            </button>

            <?php if($edit): ?>
                <a href="rooms.php" class="btn btn-secondary">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- ===== TABLE ===== -->
<div class="card p-4">
    <h5>All Rooms</h5>

    <table class="table table-striped table-bordered mt-3 align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Room Number</th>
                <th>Type</th>
                <th width="160">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while($r = $rooms->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($r['room_number']) ?></td>
                <td><?= htmlspecialchars($r['type_name']) ?></td>

                <td>
                    <a href="rooms.php?edit=<?= $r['room_id'] ?>"
                       class="btn btn-warning btn-sm">Edit</a>

                    <form method="POST" action="roomsserver.php" style="display:inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="room_id" value="<?= $r['room_id'] ?>">
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this room?')">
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
window.onpopstate = function () {
    window.location.href = "index.php";
};
</script>

</body>
</html>
