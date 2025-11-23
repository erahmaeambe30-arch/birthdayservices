<?php
session_start();
include('../includes/db_connect.php'); // Include DB connection
include('admin_sidebar.php'); // Include sidebar

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);

    if (!empty($name) && !empty($price)) {
        $query = "INSERT INTO packages (name, description, price, duration) 
                  VALUES ('$name', '$description', '$price', '$duration')";
        if (mysqli_query($conn, $query)) {
            $success = "Package added successfully.";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    } else {
        $error = "Please fill in the required fields (Name and Price).";
    }
}
?>

<main class="dashboard-content">
    <header class="dashboard-header" style="display:flex; justify-content:space-between; align-items:center;">
        <h2><i class="fa-solid fa-box-open"></i> Add New Package</h2>
        <a href="manage_packages.php" class="btn btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Manage Packages</a>
    </header>

    <?php if($success) echo "<p class='success-msg'>$success</p>"; ?>
    <?php if($error) echo "<p class='error-msg'>$error</p>"; ?>

    <form method="POST" style="max-width:600px; margin-top:20px;">
        <label>Package Name <span style="color:red;">*</span></label>
        <input type="text" name="name" required>

        <label>Description</label>
        <textarea name="description" rows="4"></textarea>

        <label>Price <span style="color:red;">*</span></label>
        <input type="number" name="price" step="0.01" required>

        <label>Duration</label>
        <input type="text" name="duration" placeholder="e.g., 3 hours">

        <button type="submit" class="btn">Add Package</button>
    </form>
</main>

<style>
.dashboard-content {
    padding: 20px;
    font-family: Arial, sans-serif;
}

.dashboard-header h2 {
    font-size: 24px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #FF4DA6;
}

/* Back button */
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background-color: #FF738C;
    color: #fff;
    padding: 8px 15px;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s ease;
}

.btn-back:hover {
    background-color: #ff5775;
    transform: translateY(-2px);
}

/* Success/Error messages */
.success-msg {
    color: green;
    font-weight: 600;
    margin-bottom: 10px;
}

.error-msg {
    color: red;
    font-weight: 600;
    margin-bottom: 10px;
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

form input, form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
}

form input:focus, form textarea:focus {
    border-color: #FF4DA6;
    outline: none;
    box-shadow: 0 0 5px rgba(255,77,166,0.4);
}

/* Submit button */
.btn {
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

.btn:hover {
    background-color: #ff5775;
    transform: translateY(-2px);
}
</style>
