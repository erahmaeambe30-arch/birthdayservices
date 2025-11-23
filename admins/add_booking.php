<?php
session_start();
include('../includes/db_connect.php');
include('admin_sidebar.php');

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $event_date = mysqli_real_escape_string($conn, $_POST['event_date']);
    $event_time = mysqli_real_escape_string($conn, $_POST['event_time']);
    $package = mysqli_real_escape_string($conn, $_POST['package']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $query = "INSERT INTO bookings (client_name, event_date, event_time, package, phone) 
              VALUES ('$client_name', '$event_date', '$event_time', '$package', '$phone')";

    if (mysqli_query($conn, $query)) {
        $success = "Booking added successfully.";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<main class="dashboard-content">
    <header class="dashboard-header">
        <h2><i class="fa-solid fa-calendar-plus"></i> Add Booking</h2>
        <a href="manage_bookings.php" class="btn btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Manage booking</a>
    </header>

    <?php if($success) echo "<p style='color:green;'>$success</p>"; ?>
    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" style="max-width:600px; margin-top:20px;">
        <label>Client Name</label>
        <input type="text" name="client_name" required>

        <label>Event Date</label>
        <input type="date" name="event_date" required>

        <label>Event Time</label>
        <input type="time" name="event_time" required>

        <label>Package</label>
        <input type="text" name="package" required>

        <label>Phone</label>
        <input type="text" name="phone">

        <button type="submit" class="btn" style="margin-top:15px;">Add Booking</button>
    </form>
</main>

<style>
    /* Main dashboard content */
.dashboard-content {
    padding: 20px;
    font-family: Arial, sans-serif;
}

/* Header */
.dashboard-header {
    margin-bottom: 20px;
}

.dashboard-header h2 {
    font-size: 24px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #FF4DA6; /* Header icon/text color */
}

/* Success and error messages */
p {
    margin: 10px 0;
    font-weight: 600;
}

p.success {
    color: green;
}

p.error {
    color: red;
}

/* Form styling */
form {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

form label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
}

form input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

form input:focus {
    border-color: #FF4DA6;
    outline: none;
    box-shadow: 0 0 5px rgba(255,77,166,0.4);
}

/* Submit button */
form .btn {
    background-color: #FF4DA6;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

form .btn:hover {
    background-color: #ff5775;
    transform: translateY(-2px);
}
 .btn-back {
    display: inline-flex;           /* Icon + text inline */
    align-items: center;
    gap: 6px;                       /* space between icon and text */
    margin-bottom: 15px;            /* spacing from form */
    padding: 8px 18px;              /* button padding */
    background-color: #FF738C;      /* button color */
    color: #fff;                     /* text color */
    text-decoration: none;           /* remove underline */
    font-weight: 600;
    font-size: 14px;
    border-radius: 6px;              /* rounded corners */
    box-shadow: 0 4px 8px rgba(255,115,140,0.3); /* subtle shadow */
    transition: 0.3s ease;
}

.btn-back::before {
    content: "←";                     /* left arrow */
    font-size: 16px;
}

.btn-back:hover {
    background-color: #ff5775;
    transform: translateX(-2px);
}

</style>
