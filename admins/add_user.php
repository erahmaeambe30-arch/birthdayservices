<?php
session_start();
include('../includes/db_connect.php'); // Make sure the path is correct

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Initialize messages
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Simple validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = "Name, Email, and Password are required.";
    } else {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already exists.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $insert = "INSERT INTO users (name, email, phone, password, created_at) 
                       VALUES ('$name', '$email', '$phone', '$hashed_password', NOW())";
            if (mysqli_query($conn, $insert)) {
                $success = "User added successfully.";
                header("Location: manage_users.php"); // Redirect after success
                exit();
            } else {
                $error = "Failed to add user: " . mysqli_error($conn);
            }
        }
    }
}

// Include sidebar
include('admin_sidebar.php');
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<main class="dashboard-content">
    <header class="dashboard-header">
        <h2>Add New User</h2>
        <a href="manage_users.php" class="btn btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Users</a>
    </header>

    <?php if(!empty($success)) echo "<p class='success-msg'>$success</p>"; ?>
    <?php if(!empty($error)) echo "<p class='error-msg'>$error</p>"; ?>

    <div class="form-container">
        <form method="POST">
            <label for="name">Name *</label>
            <input type="text" name="name" id="name" required>

            <label for="email">Email *</label>
            <input type="email" name="email" id="email" required>

            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone">

            <label for="password">Password *</label>
            <input type="password" name="password" id="password" required>

            <button type="submit" class="btn btn-add">Add User</button>
        </form>
    </div>
</main>

<style>
/* Form Styling */
.form-container {
    margin-top: 20px;
    max-width: 500px;
}
form label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
}
form input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
.btn {
    margin-top: 20px;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}
.btn-add {
    background-color: #2ecc71;
    color: white;
}
.btn-back {
    background-color: #95a5a6;
    color: white;
    float: left;
    margin-bottom: 10px;
}

.btn-back {
    display: inline-flex;          /* Makes icon + text inline */
    align-items: center;           /* Vertically center icon and text */
    gap: 6px;                      /* Space between icon and text */
    
    padding: 8px 15px;             /* Button padding */
    background-color: #FF738C;     /* Button color */
    color: #fff;                   /* Text color */
    text-decoration: none;         /* Remove underline */
    font-weight: 600;
    font-size: 14px;
    border-radius: 5px;            /* Rounded corners */
    transition: 0.3s ease;         /* Smooth hover effect */
}

.btn-back::before {                  /* Left arrow */
    font-size: 16px;
}

.btn-back:hover {
    background-color: #ff5775;      /* Darker on hover */
    transform: translateX(-2px);    /* Slight shift for effect */
}

.success-msg { color: green; margin: 10px 0; }
.error-msg { color: red; margin: 10px 0; }
.dashboard-header::after {
    content: "";
    display: block;
    clear: both;
}
</style>
