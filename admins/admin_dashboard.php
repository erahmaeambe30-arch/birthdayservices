<?php
session_start();
include('../includes/db_connect.php');

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Birthday Services</title>

    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* Ensures layout loads correctly */
        body {
            display: flex;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
    </style>
</head>

<body>

<?php include('admin_sidebar.php'); ?>

<main class="dashboard-content">

    <header class="dashboard-header">
        <h2><i class="fa-solid fa-gauge"></i> Admin Dashboard</h2>
    </header>

    <div class="dashboard-grid">

        <div class="card">
            <i class="fa-solid fa-calendar-check"></i>
            <h3>Manage Bookings</h3>
            <p>View, edit, and delete bookings.</p>
            <a href="manage_bookings.php" class="card-btn">Open</a>
        </div>
        
        <div class="card">
            <i class="fa-solid fa-bell-concierge"></i>
            <h3>Manage Services</h3>
            <p>Manage the services you offer.</p>
            <a href="manage_services.php" class="card-btn">Open</a>
        </div>

        <div class="card">
            <i class="fa-solid fa-users"></i>
            <h3>Manage Users</h3>
            <p>Admin and customer account management.</p>
            <a href="manage_users.php" class="card-btn">Open</a>
        </div>

        <div class="card">
            <i class="fa-solid fa-envelope-open-text"></i>
            <h3>View Messages</h3>
            <p>Check messages sent from the website.</p>
            <a href="view_messages.php" class="card-btn">Open</a>
        </div>

        <div class="card">
            <i class="fa-solid fa-image"></i>
            <h3>Manage Gallery</h3>
            <p>Upload and organize event photos.</p>
            <a href="manage_gallery.php" class="card-btn">Open</a>
        </div>

    </div>

</main>
</body>
</html>
