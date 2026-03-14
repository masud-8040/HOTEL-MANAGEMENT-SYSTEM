<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

/* =======================
   AUTHENTICATION
======================= */

// page logic continues...

/* =======================
   AUTH CHECK
======================= */

/* =======================
   DB CONNECTION
======================= */
require_once 'includes/db.php';

/* =======================
   SAFE HELPERS
======================= */
function tableExists($table) {
    global $connection;
    $res = $connection->query("SHOW TABLES LIKE '$table'");
    return $res && $res->num_rows > 0;
}

function countTable($table) {
    global $connection;
    if (!tableExists($table)) return 0;

    $res = $connection->query("SELECT COUNT(*) AS total FROM $table");
    return (int) $res->fetch_assoc()['total'];
}

function sumTable($table, $column) {
    global $connection;
    if (!tableExists($table)) return 0;

    $res = $connection->query("SELECT IFNULL(SUM($column),0) AS total FROM $table");
    return (float) $res->fetch_assoc()['total'];
}

/* =======================
   DASHBOARD DATA
======================= */
$data = [
    "Guests"        => ["guests", "guests.php", "bi-people", "primary"],
    "Rooms"         => ["rooms", "rooms.php", "bi-house", "success"],
    "Bookings"      => ["bookings", "bookings.php", "bi-calendar-check", "warning"],
    "Staff"         => ["staff", "staff.php", "bi-person-badge", "info"],
    "Services"      => ["services", "services.php", "bi-gear", "secondary"],
    "Maintenance"   => ["roommaintenance", "roommaintenance.php", "bi-tools", "dark"],
    "Check-ins"     => ["checkins", "checkins.php", "bi-box-arrow-in-right", "info"],
    "Check-outs"    => ["checkouts", "checkouts.php", "bi-box-arrow-left", "warning"],
    "Inventory"     => ["inventory", "inventory.php", "bi-boxes", "primary"],
    "Food Orders"   => ["foodorders", "foodorders.php", "bi-basket3", "success"],
    "Housekeeping"  => ["housekeeping", "housekeeping.php", "bi-broom", "secondary"],
    "Users"         => ["users", "users.php", "bi-shield-lock", "danger"],
    "Roles"         => ["roles", "roles.php", "bi-key", "info"],
    "Room Types"    => ["roomtypes", "roomtypes.php", "bi-tags", "success"],
    "Logins"        => ["logins", "logins.php", "bi-door-open", "secondary"],
];

/* =======================
   FINANCIALS
======================= */
$revenue  = sumTable("payments", "amount");
$expenses = sumTable("expenses", "amount");
$profit   = $revenue - $expenses;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Hotel Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="sidebar.css">

<style>
body {
    background:#f4f6f9; 
    font-family:'Segoe UI',sans-serif; 
    padding:40px; 
}
.card {
    border:none; 
    border-radius:16px; 
    transition:.3s; 
}
.card:hover {
    transform:translateY(-6px); 
    box-shadow:0 20px 40px rgba(0,0,0,.15); 
}
.finance {
    color:#fff; 
    padding:25px; 
    border-radius:20px; 
}
.bg-green {
    background:linear-gradient(to right,#34d399,#059669);
}
.bg-red {
    background:linear-gradient(to right,#f87171,#b91c1c);
}
.bg-blue {
    background:linear-gradient(to right,#60a5fa,#2563eb);
}
</style>
</head>
<body>

<?php require 'sidebar.php'; ?>

<main class="content">
<div class="container mt-4">
    <h2 class="mb-3">📊 Hotel Management Dashboard</h2>

    <!-- FINANCE -->
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="finance bg-green">
                Revenue<br>
                <h3>$<?= number_format($revenue,2) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="finance bg-red">
                Expenses<br>
                <h3>$<?= number_format($expenses,2) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="finance bg-blue">
                Profit<br>
                <h3>$<?= number_format($profit,2) ?></h3>
            </div>
        </div>
    </div>

    <!-- MODULES -->
    <div class="row g-4">
        <?php foreach ($data as $label => [$table,$url,$icon,$color]): ?>
            <div class="col-md-3">
                <a href="<?= $url ?>" class="text-decoration-none">
                    <div class="card text-center p-4">
                        <i class="bi <?= $icon ?> fs-1 text-<?= $color ?>"></i>
                        <h2><?= countTable($table) ?></h2>
                        <p><?= $label ?></p>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</main>

</body>
</html>

