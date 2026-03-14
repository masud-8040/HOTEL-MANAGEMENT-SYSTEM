<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* =========================
   FETCH BOOKINGS FOR PAYMENT
========================= */
$bookings = $connection->query("
    SELECT 
        b.checking_id,
        b.booking_date,
        g.first_name,
        g.last_name,
        r.room_number
    FROM bookings b
    JOIN guests g ON b.guests_id = g.guest_id
    JOIN rooms r ON b.room_id = r.room_id
    ORDER BY b.booking_date DESC
");

/* =========================
   FETCH PAYMENTS
========================= */
$payments = $connection->query("
    SELECT 
        p.payment_id,
        p.amount,
        p.payment_method,
        p.payment_date,
        g.first_name,
        g.last_name,
        r.room_number
    FROM payments p
    JOIN bookings b ON p.checking_id = b.checking_id
    JOIN guests g ON b.guests_id = g.guest_id
    JOIN rooms r ON b.room_id = r.room_id
    ORDER BY p.payment_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>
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
        <h2 class="mb-5">💰 Payments</h2>
</head>


<!-- ===== ADD PAYMENT ===== -->
<div class="card p-4 mb-4">
    <h5>Add Payment</h5>

    <form method="POST" action="paymentsserver.php" class="row g-3">
        <div class="col-md-4">
            <select name="checking_id" class="form-select" required>
                <option value="">Select Booking</option>
                <?php while($b = $bookings->fetch_assoc()): ?>
                    <option value="<?= $b['checking_id'] ?>">
                        <?= $b['first_name'] ?> <?= $b['last_name'] ?> — Room <?= $b['room_number'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="col-md-3">
            <input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount" required>
        </div>

        <div class="col-md-3">
            <select name="payment_method" class="form-select" required>
                <option value="">Method</option>
                <option value="Cash">Cash</option>
                <option value="Card">Card</option>
                <option value="Mobile Money">Mobile Money</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-success w-100" name="action" value="add">
                Pay
            </button>
        </div>
    </form>
</div>

<!-- ===== PAYMENT LIST ===== -->
<div class="card p-4">
    <h5>Payment History</h5>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Guest</th>
                <th>Room</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
        <?php $i=1; while($p = $payments->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $p['first_name'].' '.$p['last_name'] ?></td>
                <td><?= $p['room_number'] ?></td>
                <td>$<?= number_format($p['amount'],2) ?></td>
                <td><?= $p['payment_method'] ?></td>
                <td><?= $p['payment_date'] ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</main>
</body>
</html>
