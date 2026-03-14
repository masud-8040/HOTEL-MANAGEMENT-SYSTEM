<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* ======================
   EDIT MODE
====================== */
$edit_id = (int)($_GET['edit'] ?? 0);
$edit = null;

if ($edit_id > 0) {
    $stmt = $connection->prepare(
        "SELECT * FROM bookings WHERE checking_id = ?"
    );
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

/* ======================
   DATA FOR SELECTS
====================== */
$guests = $connection->query("SELECT guest_id, first_name, last_name FROM guests ORDER BY first_name");
$rooms  = $connection->query("SELECT room_id, room_number FROM rooms ORDER BY room_number");

/* ======================
   FETCH BOOKINGS
====================== */
$bookings = $connection->query("
    SELECT b.*, 
           g.first_name, g.last_name,
           r.room_number
    FROM bookings b
    JOIN guests g ON b.guests_id = g.guest_id
    JOIN rooms r  ON b.room_id  = r.room_id
    ORDER BY b.booking_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>

body {
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}
</style>
</head>

<?php require 'sidebar.php'; ?>

<main class="content">
<div class="container mt-4">
<h2 class="mb-4">📅 Bookings</h2>


<!-- FORM -->
<div class="card p-4 mb-4">
<h5><?= $edit ? 'Edit Booking' : 'Add Booking' ?></h5>

<form method="POST" action="bookingsserver.php" class="row g-3">
    <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
    <input type="hidden" name="checking_id" value="<?= $edit['checking_id'] ?? '' ?>">

    <div class="col-md-4">
        <label class="form-label">Guest</label>
        <select name="guests_id" class="form-select" required>
            <option value="">Select Guest</option>
            <?php while($g = $guests->fetch_assoc()): ?>
                <option value="<?= $g['guest_id'] ?>"
                    <?= isset($edit['guest_id']) && $edit['guest_id']==$g['guest_id']?'selected':'' ?>>
                    <?= $g['first_name'].' '.$g['last_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Room</label>
        <select name="room_id" class="form-select" required>
            <option value="">Select Room</option>
            <?php while($r = $rooms->fetch_assoc()): ?>
                <option value="<?= $r['room_id'] ?>"
                    <?= isset($edit['room_id']) && $edit['room_id']==$r['room_id']?'selected':'' ?>>
                    Room <?= $r['room_number'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label">Check-in</label>
        <input type="date" name="check_in" class="form-control"
               value="<?= $edit['check_in'] ?? '' ?>" required>
    </div>

    <div class="col-md-2">
        <label class="form-label">Check-out</label>
        <input type="date" name="check_out" class="form-control"
               value="<?= $edit['check_out'] ?? '' ?>" required>
    </div>

    <div class="col-md-12">
        <button class="btn btn-primary">
            <?= $edit ? 'Save Changes' : 'Add Booking' ?>
        </button>
        <?php if($edit): ?>
            <a href="bookings.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
    </div>
</form>
</div>

<!-- TABLE -->
<div class="card p-4">
<h5>All Bookings</h5>

<table class="table table-bordered table-striped align-middle mt-3">
<thead class="table-dark">
<tr>
    <th># </th>
    <th>Guest</th>
    <th>Room</th>
    <th>Check-in</th>
    <th>Check-out</th>
    <th width="160">Actions</th>
</tr>
</thead>
<tbody>
<?php $i=1; while($b = $bookings->fetch_assoc()): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= $b['first_name'].' '.$b['last_name'] ?></td>
    <td>Room <?= $b['room_number'] ?></td>
    <td><?= $b['checkins_date'] ?></td>
    <td><?= $b['checkouts_date'] ?></td>
    <td>
        <a href="bookings.php?edit=<?= $b['checking_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <form method="POST" action="bookingsserver.php" style="display:inline">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="checking_id" value="<?= $b['checking_id'] ?>">
            <button class="btn btn-danger btn-sm"
                    onclick="return confirm('Delete this booking?')">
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

<script>
window.onpopstate = () => window.location.href = 'index.php';
</script>
</body>
</html>
