<?php
require_once __DIR__.'/includes/db.php';

$items = $connection->query("
    SELECT * FROM inventory ORDER BY inventory_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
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
<h2 class="mb-4">📦 Inventory</h2>
</head>
<body>
    
<!-- ADD ITEM -->
<form method="POST" action="inventoryserver.php" class="row g-3 mb-4">
    <div class="col-md-3">
        <input class="form-control" name="item_name" placeholder="Item Name" required>
    </div>

    <div class="col-md-2">
        <input class="form-control" name="category" placeholder="Category">
    </div>

    <div class="col-md-2">
        <input type="number" class="form-control" name="quantity" placeholder="Qty" required>
    </div>

    <div class="col-md-2">
        <input class="form-control" name="unit" placeholder="Unit (pcs, kg...)">
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100" name="action" value="add">
            Add Item
        </button>
    </div>
</form>

<!-- INVENTORY TABLE -->
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Item</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Unit</th>
            <th>Updated</th>
            <th width="220">Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($i = $items->fetch_assoc()): ?>
        <tr>
            <form method="POST" action="inventoryserver.php">
                <td><?= $i['inventory_id'] ?></td>

                <td>
                    <input type="hidden" name="inventory_id" value="<?= $i['inventory_id'] ?>">
                    <input class="form-control" name="item_name"
                           value="<?= htmlspecialchars($i['item_name']) ?>">
                </td>

                <td>
                    <input class="form-control" name="category"
                           value="<?= htmlspecialchars($i['category']) ?>">
                </td>

                <td>
                    <input type="number" class="form-control" name="quantity"
                           value="<?= $i['quantity'] ?>">
                </td>

                <td>
                    <input class="form-control" name="unit"
                           value="<?= htmlspecialchars($i['unit']) ?>">
                </td>

                <td><?= $i['last_updated'] ?></td>

                <td>
                    <button class="btn btn-success btn-sm" name="action" value="update">
                        Update
                    </button>
                    <button class="btn btn-danger btn-sm"
                            name="action" value="delete"
                            onclick="return confirm('Delete this item?')">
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
