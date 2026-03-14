<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* ======================
   FETCH ACTIVE CHECK-INS
====================== */
$checkins = $connection->query("
    SELECT 
        ci.checking_id,
        ci.checkin_datetime,
        r.room_number
    FROM checkins ci
    JOIN rooms r ON ci.booking_id = r.room_id
    WHERE r.status = 'occupied'
    ORDER BY ci.checking_id DESC
");

/* ======================
   FETCH CHECKOUT HISTORY
====================== */
$checkouts = $connection->query("
    SELECT 
        co.checkout_id,
        co.checkout_datetime,
        r.room_number
    FROM checkouts co
    JOIN checkins ci ON co.checkin_id = ci.checking_id
    JOIN rooms r ON ci.booking_id = r.room_id
    ORDER BY co.checkout_id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Check-outs</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <?php require 'sidebar.php'; ?>
    <main class="content">
        <div class="container mt-5">

<h2 class="mb-4">📤 Check-outs</h2>

<!-- ===== ADD CHECKOUT ===== -->
<div class="card p-4 mb-4">
    <h5>Check-out Guest</h5>

    <form method="POST" action="checkoutsserver.php" class="row g-3">
        <div class="col-md-6">
            <select name="checkin_id" class="form-select" required>
                <option value="">Select Room</option>
                <?php while($c = $checkins->fetch_assoc()): ?>
                    <option value="<?= $c['checkin_id'] ?>">
                        Room <?= $c['room_number'] ?> (<?= $c['checkin_date'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-4">
            <input type="date" name="checkout_date" class="form-control" required>
        </div>

        <div class="col-md-2">
            <button class="btn btn-danger w-100" name="action" value="add">
                Check-out
            </button>
        </div>
    </form>
</div>

<!-- ===== CHECKOUT HISTORY ===== -->
<div class="card p-4">
    <h5>Checkout History</h5>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Room</th>
                <th>Checkout Date</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while($r = $checkouts->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $r['room_number'] ?></td>
                <td><?= $r['checkout_date'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
