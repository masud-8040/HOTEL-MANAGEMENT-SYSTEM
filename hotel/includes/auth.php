<?php
/* Secure authentication guard for all protected pages */

/* Start session safely */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Prevent browser caching of protected pages */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

/* If user not logged in, redirect to login */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

/* Session timeout (1 second) */
$timeout = 1800;

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)) {

    /* Destroy expired session */
    $_SESSION = [];
    session_destroy();

    header("Location: login.php?timeout=1");
    exit;
}

/* Update last activity time */
$_SESSION['LAST_ACTIVITY'] = time();