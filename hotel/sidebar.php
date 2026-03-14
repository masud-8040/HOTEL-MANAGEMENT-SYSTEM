<?php 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if($_SESSION['role_id'] == 1): ?>

<li><a href="users.php">Users</a></li>
<li><a href="roles.php">Roles</a></li>
<?php endif; ?>


/* sidebar.php */
<!-- ===== SIDEBAR STYLES ===== -->
<style>
    /* ===== SIDEBAR ===== */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 260px;
        height: 100vh;
        background: linear-gradient(180deg, #111827, #1f2937);
        padding: 30px 20px;
        overflow-y: auto;
        box-shadow: 5px 0 20px rgba(0,0,0,0.2);
        z-index: 1000;
    }

    .sidebar .logo {
        color: #fff;
        font-size: 28px;
        font-weight: 900;
        margin-bottom: 40px;
        text-align: center;
        letter-spacing: 2px;
    }

    .sidebar .logo span {
        color: #38bdf8;
    }

    .sidebar .nav-link {
        display: block;
        color: #cbd5e1;
        font-weight: 500;
        margin-bottom: 10px;
        padding: 10px 15px;
        border-radius: 12px;
        transition: all .3s;
        text-decoration: none;
        font-size: 15px;
    }

    .sidebar .nav-link i {
        font-size: 18px;
        margin-right: 8px;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background: #2563eb;
        color: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    /* ===== PAGE CONTENT OFFSET ===== */
    .content {
        margin-left: 260px;
        padding: 40px;
    }
</style>

<!-- ===== SIDEBAR HTML ===== -->
<div class="sidebar">
    <div class="logo">FA<span>FO</span> HOTEL</div>

    <nav class="nav flex-column">
        <a href="index.php" class="nav-link"><i class="bi bi-speedometer2"></i>Dashboard</a>
        <a href="guests.php" class="nav-link"><i class="bi bi-people"></i>Guests</a>
        <a href="roomtypes.php" class="nav-link"><i class="bi bi-tags"></i>Room Types</a>
        <a href="rooms.php" class="nav-link"><i class="bi bi-house"></i>Rooms</a>
        <a href="bookings.php" class="nav-link"><i class="bi bi-calendar-check"></i>Bookings</a>
        <a href="staff.php" class="nav-link"><i class="bi bi-person-badge"></i>Staff</a>
        <a href="users.php" class="nav-link"><i class="bi bi-shield-lock"></i>Users</a>
        <a href="roles.php" class="nav-link"><i class="bi bi-key"></i>Roles</a>
        <a href="payments.php" class="nav-link"><i class="bi bi-currency-dollar"></i>Payments</a>
        <a href="expenses.php" class="nav-link"><i class="bi bi-receipt"></i>Expenses</a>
        <a href="services.php" class="nav-link"><i class="bi bi-gear"></i>Services</a>
        <a href="checkins.php" class="nav-link"><i class="bi bi-box-arrow-in-right"></i>Check-ins</a>
        <a href="checkouts.php" class="nav-link"><i class="bi bi-box-arrow-left"></i>Check-outs</a>
        <a href="inventory.php" class="nav-link"><i class="bi bi-boxes"></i>Inventory</a>
        <a href="foodorders.php" class="nav-link"><i class="bi bi-basket3"></i>Food Orders</a>
        <a href="housekeeping.php" class="nav-link"><i class="bi bi-broom"></i>Housekeeping</a>
        <a href="roommaintenance.php" class="nav-link"><i class="bi bi-tools"></i>Maintenance</a>
        <a href="logins.php" class="nav-link"><i class="bi bi-door-open"></i>Logins</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </nav>
</div>
<!-- ===== END OF SIDEBAR ===== -->