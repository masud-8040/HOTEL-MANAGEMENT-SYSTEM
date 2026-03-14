<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

/* Rooms available for maintenance */
$rooms = $connection->query("
    SELECT room_id, room_number 
    FROM rooms 
    WHERE status != 'occupied'
");

/* Maintenance records */
$maintenances = $connection->query("
    SELECT 
        rm.maintenance_id,
        r.room_number,
        rm.issue_description AS issue,
        rm.maintenance_date AS start_date,
        rm.end_date,
        rm.status
    FROM roommaintenance rm
    JOIN rooms r ON rm.room_id = r.room_id
    ORDER BY rm.maintenance_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Room Maintenance</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}
</style>
</head>

<body>

<?php require 'sidebar.php'; ?>

<main class="content">
<div class="container mt-4">

<h3 class="mb-4">Room Maintenance</h3>

<!-- ADD MAINTENANCE -->
<form method="POST" action="roommaintenanceserver.php" class="row g-3 mb-4">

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

<div class="col-md-4">
<input class="form-control" name="issue" placeholder="Issue description" required>
</div>

<div class="col-md-2">
<input type="date" class="form-control" name="start_date" required>
</div>

<div class="col-md-3">
<button class="btn btn-warning w-100" name="action" value="add">
Start Maintenance
</button>
</div>

</form>


<!-- MAINTENANCE TABLE -->

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
<th>#</th>
<th>Room</th>
<th>Issue</th>
<th>Start</th>
<th>End</th>
<th>Status</th>
<th width="220">Actions</th>
</tr>
</thead>

<tbody>

<?php while($m = $maintenances->fetch_assoc()): ?>

<tr>

<form method="POST" action="roommaintenanceserver.php">

<td><?= $m['maintenance_id'] ?></td>

<td><?= $m['room_number'] ?></td>

<td><?= htmlspecialchars($m['issue']) ?></td>

<td><?= $m['start_date'] ?></td>

<td>
<input type="hidden" name="maintenance_id" value="<?= $m['maintenance_id'] ?>">

<input type="date"
class="form-control"
name="end_date"
value="<?= $m['end_date'] ?>">
</td>

<td>

<select name="status" class="form-select">

<option value="ongoing" <?= $m['status']=='ongoing'?'selected':'' ?>>
Ongoing
</option>

<option value="completed" <?= $m['status']=='completed'?'selected':'' ?>>
Completed
</option>

</select>

</td>

<td>

<button class="btn btn-success btn-sm" name="action" value="update">
Update
</button>

<button class="btn btn-danger btn-sm"
name="action"
value="delete"
onclick="return confirm('Delete maintenance record?')">

Delete

</button>

</td>

</form>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>
</main>

</body>
</html>