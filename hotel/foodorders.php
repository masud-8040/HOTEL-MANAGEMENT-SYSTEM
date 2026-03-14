<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* ROOMS FOR DROPDOWN */
$rooms = $connection->query("SELECT room_id, room_number FROM rooms");

/* FOOD ORDERS */
$orders = $connection->query("
    SELECT fo.*, r.room_number
    FROM foodorders fo
    JOIN rooms r ON fo.room_id = r.room_id
    ORDER BY fo.food_order_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Food Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="sidebar.css">
    <style>
        body {
            background:#f4f6f9;
            font-family:'Segoe UI',sans-serif;
        }
    </style>
    <?php require 'sidebar.php'; ?>
    <main class="content">
        <div class="container mt-4">
            <h3 class="mb-4">🍽️ Food Orders</h3>
</head>
<body>

<!-- ADD FOOD ORDER -->
<form method="POST" action="foodordersserver.php" class="row g-3 mb-4">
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
        <input class="form-control" name="item_name" placeholder="Food Item" required>
    </div>

    <div class="col-md-2">
        <input type="number" class="form-control" name="quantity" placeholder="Qty" required>
    </div>

    <div class="col-md-2">
        <input type="number" step="0.01" class="form-control" name="price" placeholder="Price" required>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100" name="action" value="add">
            Add Order
        </button>
    </div>
</form>

<!-- FOOD ORDERS TABLE -->
<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Room</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Total</th>
            <th>Status</th>
            <th>Time</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($o = $orders->fetch_assoc()): ?>
        <tr>
            <form method="POST" action="foodordersserver.php">
                <td><?= $o['food_order_id'] ?></td>

                <td>Room <?= $o['room_number'] ?></td>

                <td>
                    <input type="hidden" name="food_order_id" value="<?= $o['food_order_id'] ?>">
                    <input class="form-control" name="item_name"
                           value="<?= htmlspecialchars($o['item_name']) ?>">
                </td>

                <td>
                    <input type="number" class="form-control" name="quantity"
                           value="<?= $o['quantity'] ?>">
                </td>

                <td>
                    <input type="number" step="0.01" class="form-control" name="price"
                           value="<?= $o['total_price'] ?>">
                </td>

                <td>$<?= number_format($o['quantity'] * $o['total_price'], 2) ?></td>

                <td>
                    <select name="status" class="form-select">
                        <option value="pending"   <?= $o['status']=='pending'?'selected':'' ?>>Pending</option>
                        <option value="served"    <?= $o['status']=='served'?'selected':'' ?>>Served</option>
                        <option value="cancelled" <?= $o['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                    </select>
                </td>

                <td><?= $o['order_time'] ?></td>

                <td>
                    <button class="btn btn-success btn-sm" name="action" value="update">
                        Update
                    </button>
                    <button class="btn btn-danger btn-sm"
                            name="action" value="delete"
                            onclick="return confirm('Delete this order?')">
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
