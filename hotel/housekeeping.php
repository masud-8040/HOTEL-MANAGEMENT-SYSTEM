<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* ROOMS */
$rooms = $connection->query("SELECT room_id, room_number FROM rooms");

/* HOUSEKEEPING TASKS */
$tasks = $connection->query("
    SELECT h.*, r.room_number
    FROM housekeeping h
    JOIN rooms r ON h.room_id = r.room_id
    ORDER BY h.log_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Housekeeping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="sidebar.css">
</head>
<style>
    body {
        background:#f4f6f9;
        font-family:'Segoe UI',sans-serif;
    }
</style>
<?php require 'sidebar.php'; ?>
<main class="content">
    <div class="container mt-4">
        <h3 class="mb-4">🧹 Housekeeping</h3>

<!-- ADD TASK -->
<form method="POST" action="housekeepingserver.php" class="row g-3 mb-4">

    <div class="col-md-3">
        <select name="room_id" class="form-select" required>
            <option value="">Select Room</option>
            <?php while($r = $rooms->fetch_assoc()): ?>
                <option value="<?= $r['room_id'] ?>">
                    Room <?= $r['room_number'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <input class="form-control" name="staff_name"
               placeholder="Staff Name" required>
    </div>

    <div class="col-md-2">
        <select name="task" class="form-select" required>
            <option value="">Task</option>
            <option value="cleaning">Cleaning</option>
            <option value="laundry">Laundry</option>
            <option value="inspection">Inspection</option>
        </select>
    </div>

    <div class="col-md-2">
        <input class="form-control" name="notes" placeholder="Notes">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100" name="action" value="add">
            Add Task
        </button>
    </div>

</form>

<!-- TASKS TABLE -->
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Room</th>
            <th>Staff</th>
            <th>Task</th>
            <th>Status</th>
            <th>Notes</th>
            <th>Created</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>

    <?php while($t = $tasks->fetch_assoc()): ?>
        <tr>
            <form method="POST" action="housekeepingserver.php">
                <td><?= $t['housekeeping_id'] ?></td>

                <td>Room <?= $t['room_number'] ?></td>

                <td>
                    <input type="hidden" name="housekeeping_id"
                           value="<?= $t['housekeeping_id'] ?>">
                    <input class="form-control" name="staff_name"
                           value="<?= htmlspecialchars($t['staff_name']) ?>">
                </td>

                <td>
                    <select name="task" class="form-select">
                        <option value="cleaning"   <?= $t['task']=='cleaning'?'selected':'' ?>>Cleaning</option>
                        <option value="laundry"    <?= $t['task']=='laundry'?'selected':'' ?>>Laundry</option>
                        <option value="inspection" <?= $t['task']=='inspection'?'selected':'' ?>>Inspection</option>
                    </select>
                </td>

                <td>
                    <select name="status" class="form-select">
                        <option value="pending"     <?= $t['status']=='pending'?'selected':'' ?>>Pending</option>
                        <option value="in_progress" <?= $t['status']=='in_progress'?'selected':'' ?>>In Progress</option>
                        <option value="completed"   <?= $t['status']=='completed'?'selected':'' ?>>Completed</option>
                    </select>
                </td>

                <td>
                    <input class="form-control" name="notes"
                           value="<?= htmlspecialchars($t['notes']) ?>">
                </td>

                <td><?= $t['created_at'] ?></td>

                <td>
                    <button class="btn btn-success btn-sm" name="action" value="update">
                        Update
                    </button>
                    <button class="btn btn-danger btn-sm"
                            name="action" value="delete"
                            onclick="return confirm('Delete this task?')">
                        Delete
                    </button>
                </td>
            </form>
        </tr>
    <?php endwhile; ?>

    </tbody>
</table>

</body>
</html>
