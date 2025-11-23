<?php
session_start();
include('../includes/db_connect.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM bookings WHERE id = $id");
}

header("Location: manage_bookings.php");
exit();
?>
