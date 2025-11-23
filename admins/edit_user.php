<?php
session_start();
include('../includes/db_connect.php'); // Ensure path is correct

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Get user ID
if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$user_id = intval($_GET['id']);
$success = '';
$error = '';

// Fetch user data
$user_result = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id LIMIT 1");
if (!$user_result || mysqli_num_rows($user_result) === 0) {
    die("User not found.");
}
$user = mysqli_fetch_assoc($user_result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $password = mysqli_real_escape_string($conn, $_POST['password'] ?? '');

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required.";
    } else {
        // Check for duplicate email
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND id != $user_id");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already exists for another user.";
        } else {
            // Update password only if filled
            $password_sql = '';
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $password_sql = ", password='$hashed_password'";
            }

            // Update user
            $update_query = "UPDATE users SET 
                             name='$name',
                             email='$email',
                             phone='$phone'
                             $password_sql
                             WHERE id=$user_id";

            if (mysqli_query($conn, $update_query)) {
                $success = "User updated successfully.";
                header("Location: manage_users.php"); // Redirect after success
                exit();
            } else {
                $error = "Failed to update user: " . mysqli_error($conn);
            }
        }
    }
}

// Include sidebar
include('admin_sidebar.php');
?>

<main class="dashboard-content">
    <header class="dashboard-header">
        <h2>Edit User</h2>
        <a href="manage_users.php" class="btn btn-back">← Back to Users</a>
    </header>

    <?php if(!empty($success)) echo "<p class='success-msg'>$success</p>"; ?>
    <?php if(!empty($error)) echo "<p class='error-msg'>$error</p>"; ?>

    <div class="form-container">
        <form method="POST">
            <label for="name">Name *</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($user['name'] ?? ''); ?>" required>

            <label for="email">Email *</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email'] ?? ''); ?>" required>

            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($user['phone'] ?? ''); ?>">

            <label for="password">Password (leave blank to keep current)</label>
            <input type="password" name="password" id="password" placeholder="Enter new password if changing">

            <button type="submit" class="btn btn-edit">Update User</button>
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
.btn-edit {
    background-color: #FF6F5E;
    color: white;
}
.btn-back {
    background-color: #FF6F5E;
    color: white;
    float: left;
    margin-bottom: 10px;
    text-decoration: none;
    padding: 8px 15px;
}
.btn-back:hover, .btn-edit:hover {
    background-color: #e65a4c;
}
.success-msg { color: green; margin: 10px 0; }
.error-msg { color: red; margin: 10px 0; }
.dashboard-header::after {
    content: "";
    display: block;
    clear: both;
}
</style>
