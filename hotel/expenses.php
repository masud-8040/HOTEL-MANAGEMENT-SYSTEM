<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
/* =========================
   FETCH EXPENSES
========================= */
$expenses = $connection->query("
    SELECT * FROM expenses
    ORDER BY expense_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expenses</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


    <!-- Sidebar CSS -->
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

</head>

    <h2 class="mb-4">🧾 Expenses</h2>

    <!-- ADD EXPENSE -->
    <div class="card p-4 mb-4">
        <h5>Add Expense</h5>

        <form method="POST" action="expensesserver.php" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="title" class="form-control" placeholder="Expense Title" required>
            </div>

            <div class="col-md-2">
                <input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount" required>
            </div>

            <div class="col-md-3">
                <select name="description" class="form-select" required>
                    <option value="">Category</option>
                    <option>Utilities</option>
                    <option>Maintenance</option>
                    <option>Salaries</option>
                    <option>Supplies</option>
                    <option>Food</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="col-md-2">
                <input type="date" name="expense_date" class="form-control"
                       value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="col-md-2">
                <button class="btn btn-danger w-100" name="action" value="add">
                    Add
                </button>
            </div>
        </form>
    </div>

    <!-- EXPENSE LIST -->
    <div class="card p-4">
        <h5>Expense History</h5>

        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Date</th>
                <th width="120">Action</th>
            </tr>
            </thead>
            <tbody>
            <?php $i=1; while($e = $expenses->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($e['title']) ?></td>
                    <td><?= htmlspecialchars($e['description'] ?? "") ?></td>
                    <td>$<?= number_format($e['amount'],2) ?></td>
                    <td><?= $e['expense_date'] ?></td>
                    <td>
                        <form method="POST" action="expensesserver.php">
                            <input type="hidden" name="expense_id" value="<?= $e['expense_id'] ?>">
                            <button class="btn btn-sm btn-danger"
                                    name="action" value="delete"
                                    onclick="return confirm('Delete this expense?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</main>

</body>
</html>
