<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* =========================
   FETCH BOOKINGS NOT CHECKED IN
========================= */
$bookings = $connection->query("
    SELECT 
        b.booking_date,
        b.checkin_date,
        g.first_name,
        g.last_name,
        r.room_number
    FROM bookings b
    JOIN guests g ON b.guests_id = g.guest_id
    JOIN rooms r ON b.room_id = r.room_id
    LEFT JOIN checkins ci ON ci.booking_id = b.booking_date
    WHERE ci.booking_id IS NULL
");



/* =========================
   FETCH CHECK-INS
========================= */
$checkins = $connection->query("
    SELECT 
        ci.checking_id,
        ci.checkin_datetime,
        g.first_name,
        g.last_name,
        r.room_number
    FROM checkins ci
    JOIN bookings b ON ci.booking_id = b.booking_date
    JOIN guests g ON b.guests_id = g.guest_id
    JOIN rooms r ON b.room_id = r.room_id
    ORDER BY ci.checking_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Check-ins</title>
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
    <div class="container mt-5">
</body>
</head>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
</html>

<h2 class="mb-4">Check-ins</h2>

<!-- ===== ADD CHECK-IN ===== -->
<div class="card p-4 mb-4">
<h5>Add Check-in</h5>

<form method="POST" action="checkinsserver.php" class="row g-3">
    <div class="col-md-6">
        <select class="form-select" name="booking_id" required>
            <option value="">Select Booking</option>
            <?php while($b = $bookings->fetch_assoc()): ?>
                <option value="<?= $b['booking_id'] ?>">
                    <?= $b['first_name'].' '.$b['last_name'] ?> — Room <?= $b['room_number'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-6">
        <button class="btn btn-primary">Confirm Check-in</button>
    </div>
</form>
</div>

<!-- ===== CHECK-IN LIST ===== -->
<div class="card p-4">
<h5>Checked-in Guests</h5>

<table class="table table-bordered table-striped mt-3">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Guest</th>
    <th>Room</th>
    <th>Check-in Time</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($c = $checkins->fetch_assoc()): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= $c['first_name'].' '.$c['last_name'] ?></td>
    <td><?= $c['room_number'] ?></td>
    <td><?= $c['check_in_time'] ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</body>
</html>
