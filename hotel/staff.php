<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
// Handle edit mode
$edit_id = (int)($_GET['edit'] ?? 0);
$staff_to_edit = null;
if ($edit_id) {
    $staff_to_edit = $connection->query("SELECT * FROM staff WHERE staff_id=$edit_id")->fetch_assoc();
}

// Fetch all staff
$staff = $connection->query("SELECT * FROM staff ORDER BY staff_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .content { margin: 20px auto; max-width: 1200px; }
        .invalid-field { border-color: red !important; }
        .error-msg { color: red; font-size: 0.9em; }
    </style>
</head>
<body>
    <?php require 'sidebar.php'; ?>
<div class="content">
    <h1 class="mb-4 text-center">Staff Management</h1>

    <!-- Add/Edit Staff Form -->
    <div class="card mb-4 p-3">
        <h4><?= $staff_to_edit ? 'Edit Staff: '.$staff_to_edit['first_name'].' '.$staff_to_edit['last_name'] : 'Add New Staff' ?></h4>
        <form method="POST" action="staffserver.php" class="row g-3">
            <input type="hidden" name="action" value="<?= $staff_to_edit ? 'update' : 'add' ?>">
            <input type="hidden" name="staff_id" value="<?= $staff_to_edit['staff_id'] ?? '' ?>">

            <div class="col-md-3">
                <input class="form-control" name="first_name" placeholder="First Name" value="<?= $staff_to_edit['first_name'] ?? '' ?>" required>
            </div>
            <div class="col-md-3">
                <input class="form-control" name="last_name" placeholder="Last Name" value="<?= $staff_to_edit['last_name'] ?? '' ?>" required>
            </div>
            <div class="col-md-2">
                <select class="form-select" name="position" required>
                    <option value="housekeeping" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='housekeeping'?'selected':'' ?>>Housekeeping</option>
                    <option value="Receptionist" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='Receptionist'?'selected':'' ?>>Receptionist</option>
                    <option value="Cleaner" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='Cleaner'?'selected':'' ?>>Cleaner</option>
                    <option value="laundarymaid" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='laundarymaid'?'selected':'' ?>>Laundry Maid</option>
                    <option value="Manager" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='Manager'?'selected':'' ?>>Manager</option>
                    <option value="Chef" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='Chef'?'selected':'' ?>>Chef</option>
                    <option value="Waiter" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='Waiter'?'selected':'' ?>>Waiter</option>
                    <option value="Security" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='Security'?'selected':'' ?>>Security</option>
                    <option value="waiterress" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='waiterress'?'selected':'' ?>>Waitress</option>
                    <option value="Bartender" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='Bartender'?'selected':'' ?>>Bartender</option>
                    <option value="restaurantmanager" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='restaurantmanager'?'selected':'' ?>>Restaurant Manager</option>
                    <option value="dishwasher" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='dishwasher'?'selected':'' ?>>Dishwasher</option>
                    <option value="financeofficer" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='financeofficer'?'selected':'' ?>>Finance Officer</option>
                    <option value="itmanager" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='itmanager'?'selected':'' ?>>IT Manager</option>
                    <option value="hrmanager" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='hrmanager'?'selected':'' ?>>HR Manager</option>
                    <option value="marketingofficer" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='marketingofficer'?'selected':'' ?>>Marketing Officer</option>
                    <option value="hrmmanager" <?= isset($staff_to_edit['position']) && $staff_to_edit['position']=='hrmmanager'?'selected':'' ?>>HRM Manager</option>
                    <
                </select>
            </div>
            <div class="col-md-2">
                <input class="form-control" name="phone" placeholder="Phone" value="<?= $staff_to_edit['phone'] ?? '' ?>" required>
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" class="form-control" name="salary" placeholder="Salary" value="<?= $staff_to_edit['salary'] ?? '' ?>" required>
            </div>
            <div class="col-md-12">
                <button class="btn btn-primary"><?= $staff_to_edit ? 'Save Changes' : 'Add Staff' ?></button>
                <?php if ($staff_to_edit): ?>
                    <a href="staff.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Staff Table -->
    <div class="card p-3">
        <h4>All Staff</h4>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Position</th>
                    <th>Phone</th>
                    <th>Salary</th>
                    <th>Hire Date</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($s = $staff->fetch_assoc()): ?>
                <tr>
                    <td><?= $s['staff_id'] ?></td>
                    <td><?= $s['first_name'].' '.$s['last_name'] ?></td>
                    <td><?= $s['position'] ?></td>
                    <td><?= $s['phone'] ?></td>
                    <td><?= number_format($s['salary'],2) ?></td>
                    <td><?= $s['hire_date'] ?></td>
                    <td>
                        <a href="staff.php?edit=<?= $s['staff_id'] ?>" class="btn btn-warning btn-sm mb-1">Edit</a>
                        <form method="POST" action="staffserver.php" style="display:inline;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="staff_id" value="<?= $s['staff_id'] ?>">
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this staff?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
