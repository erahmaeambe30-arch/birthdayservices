<?php
session_start();
include('includes/db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
    $event_type = mysqli_real_escape_string($conn, $_POST['event_type']);
    $event_date = mysqli_real_escape_string($conn, $_POST['event_date']);
    $guests = mysqli_real_escape_string($conn, $_POST['guests']);
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO bookings (user_id, client_name, event_type, event_date, guests) 
            VALUES ('$user_id', '$client_name', '$event_type', '$event_date', '$guests')";

    if (mysqli_query($conn, $sql)) {
        $success = "Booking submitted successfully! Our team will contact you soon.";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Your Birthday Event</title>
    <style>
        /* Back to Home button styling */
/* --- General Body Styling --- */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
    color: #333;
    line-height: 1.6;
}

/* --- Container for the form --- */
.login-container {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
    border: 1px solid #e0e0e0;
}

/* --- Heading --- */
.login-container h1 {
    text-align: center;
    color: #FF6F5E; /* changed */
    margin-bottom: 15px;
    font-size: 28px;
    font-weight: 700;
}

/* --- Form Groups --- */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    font-size: 15px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    font-size: 15px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #FF6F5E; /* changed */
    box-shadow: 0 0 0 3px rgba(255, 111, 94, 0.2); /* changed */
}

/* --- Submit Button --- */
.btn-login {
    display: block;
    width: 100%;
    padding: 12px;
    background-color: #FF6F5E; /* changed */
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s, transform 0.1s;
}

.btn-login:hover {
    background-color: #E65A4B; /* darker hover */
}

.btn-login:active {
    transform: translateY(1px);
}

/* --- Success and Error Messages --- */
.success-msg,
.error-msg {
    padding: 15px;
    border-radius: 6px;
    font-weight: 600;
    margin-bottom: 20px;
    text-align: center;
}

.success-msg {
    background-color: #d4edda;
    color: #157347;
    border: 1px solid #c3e6cb;
}

.error-msg {
    background-color: #f8d7da;
    color: #bb2124;
    border: 1px solid #f5c6cb;
}

/* --- Back to Home Button --- */
.btn-back-home {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 20px;
    background-color: transparent;
    color: #FF6F5E; /* changed */
    border: 2px solid #FF6F5E; /* changed */
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    text-align: center;
    transition: background-color 0.2s, color 0.2s;
}

.btn-back-home:hover {
    background-color: #FF6F5E; /* changed */
    color: #fff;
}

/* --- Responsive --- */
@media (max-width: 540px) {
    .login-container {
        margin: 20px 10px;
        padding: 20px;
    }
}



    </style>
</head>
<body>
<section class="content">
    <div class="login-container">
        <h1>Book Your Birthday Event</h1>

        <?php if ($success): ?>
            <p class="success-msg"><?php echo $success; ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="client_name" placeholder="Your Name" required>
            </div>

            <div class="form-group">
                <label>Event Date</label>
                <input type="date" name="event_date" required>
            </div>
    
            <div class="form-group">
                <label>Event Time</label>
                <input type="time" name="event_time" required>
            </div>

            <div class="form-group">
                <label>Number of Guests</label>
                <input type="number" name="guests" placeholder="Number of Guests" required>
            </div>

            <button type="submit" class="btn-login">Submit Booking</button>
        </form>
        <a href="index.php" class="btn-back-home">Back to Home</a>
    </div>
</section>
</body>
</html>
