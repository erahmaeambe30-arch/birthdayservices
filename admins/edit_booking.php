<?php
session_start();
include('../includes/db_connect.php');
include('admin_sidebar.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$error = '';
$success = '';
$id = intval($_GET['id'] ?? 0);

// Fetch booking
$booking_result = mysqli_query($conn, "SELECT * FROM bookings WHERE id = $id LIMIT 1");
if (!$booking_result || mysqli_num_rows($booking_result) == 0) {
    die("Booking not found.");
}
$booking = mysqli_fetch_assoc($booking_result);

// Update booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $event_date = mysqli_real_escape_string($conn, $_POST['event_date']);
    $event_time = mysqli_real_escape_string($conn, $_POST['event_time']);
    $package = mysqli_real_escape_string($conn, $_POST['package']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $update_query = "UPDATE bookings 
                     SET client_name='$client_name', event_date='$event_date', event_time='$event_time', package='$package', phone='$phone' 
                     WHERE id=$id";

    if (mysqli_query($conn, $update_query)) {
        $success = "Booking updated successfully.";
        // Refresh booking data
        $booking_result = mysqli_query($conn, "SELECT * FROM bookings WHERE id = $id LIMIT 1");
        $booking = mysqli_fetch_assoc($booking_result);
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<main class="dashboard-content">
    <header class="dashboard-header">
        <h2><i class="fa-solid fa-calendar-edit"></i> Edit Booking</h2>
    </header>

    <!-- Back Button -->
    <a href="manage_bookings.php" style="
            display:inline-block;
            padding:10px 18px;
            background:#FF6F5E;
            color:#fff;
            text-decoration:none;
            border-radius:8px;
            margin-bottom:20px;
            font-weight:600;
        ">
        ← Back to manage Bookings
    </a>

    <?php if ($success)
        echo "<p style='color:green;'>$success</p>"; ?>
    <?php if ($error)
        echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" style="max-width:600px; margin-top:20px;">
        <label>Client Name</label>
        <input type="text" name="client_name" required value="<?php echo htmlspecialchars($booking['client_name']); ?>">

        <label>Event Date</label>
        <input type="date" name="event_date" required value="<?php echo $booking['event_date']; ?>">

        <label>Event Time</label>
        <input type="time" name="event_time" required value="<?php echo $booking['event_time']; ?>">

        <label>Package</label>
        <input type="text" name="package" required value="<?php echo htmlspecialchars($booking['package']); ?>">

        <button type="submit" class="btn" style="margin-top:15px;">Update Booking</button>
    </form>
</main>

<style>
    /* Page Header */
    .dashboard-header h2 {
        color: #FF6F5E;
        font-weight: 700;
        font-size: 26px;
        margin-bottom: 20px;
    }

    /* Form Container */
    form {
        background: #ffffff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border: 1px solid #eee;
    }

    /* Labels */
    form label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        color: #333;
    }

    /* Inputs */
    form input,
    form select,
    form textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 18px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        background: #fafafa;
        transition: 0.3s ease;
    }

    /* Input focus */
    form input:focus {
        border-color: #FF6F5E;
        background: #fff;
        outline: none;
    }

    /* Update Button */
    form .btn {
        background-color: #FF6F5E;
        color: #fff;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: 0.3s ease;
        width: 100%;
        text-align: center;
    }

    form .btn:hover {
        background-color: #ff523e;
        transform: translateY(-2px);
    }

    .success-msg {
        color: green;
    }

    .error-msg {
        color: red;
    }
</style>