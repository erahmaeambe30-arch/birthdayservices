<?php
session_start();
include('includes/db_connect.php');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $check_email = "SELECT * FROM users WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $check_email);

        if ($result && mysqli_num_rows($result) > 0) {
            $error = "Email is already registered.";
        } else {
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')";
            if (mysqli_query($conn, $insert)) {
                $success = "Account created successfully! You can now <a href='login.php'>login</a>.";
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Birthday Services</title>
   <style>
    /* Background */
body {
    margin: 0;
    padding: 0;
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: linear-gradient(135deg, #ffc3a0, #ffafbd);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.content {
    width: 100%;
    display: flex;
    justify-content: center;
}

/* Container */
.login-container {
    width: 400px;
    background: #fff;
    padding: 40px 35px;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    animation: fadeIn 0.5s ease;
    text-align: center;
}

.login-container h1 {
    margin-bottom: 25px;
    color: #FF6F5E; /* updated main color */
    font-size: 30px;
    font-weight: 700;
}

/* Success / Error Messages */
.success-msg {
    background: rgba(46, 204, 113, 0.1);
    padding: 12px;
    color: #2ecc71;
    border-left: 5px solid #2ecc71;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: bold;
}

.error-msg {
    background: rgba(230, 90, 75, 0.1); /* updated */
    padding: 12px;
    color: #E65A4B; /* updated */
    border-left: 5px solid #E65A4B; /* updated */
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Form */
.form-group {
    text-align: left;
    margin-bottom: 20px;
}

label {
    font-weight: 600;
    color: #333;
}

input {
    width: 100%;
    padding: 14px;
    margin-top: 5px;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
}

input:focus {
    border-color: #FF6F5E; /* updated */
    box-shadow: 0 0 8px rgba(255,111,94,0.5); /* updated */
}

/* Button */
.btn-login {
    width: 100%;
    padding: 14px;
    background: #FF6F5E; /* updated */
    border: none;
    font-size: 18px;
    color: #fff;
    border-radius: 10px;
    cursor: pointer;
    transition: .3s;
    font-weight: bold;
}

.btn-login:hover {
    background: #E65A4B; /* updated hover */
    transform: scale(1.03);
}

/* Register Link */
.register-link {
    margin-top: 15px;
    font-size: 14px;
}

.register-link a {
    color: #FF6F5E; /* updated */
    font-weight: bold;
    text-decoration: none;
}

.register-link a:hover {
    text-decoration: underline;
}

/* Back Home Button */
.btn-back-home {
    display: inline-block;
    margin-top: 15px;
    color: #555;
    font-weight: bold;
    text-decoration: none;
}

.btn-back-home:hover {
    color: #000;
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width: 450px) {
    .login-container {
        width: 90%;
        padding: 25px;
    }
}


   </style>
<body>
<section class="content">
    <div class="login-container">
        <h1>Create Account</h1>

        <?php if ($success): ?>
            <p class="success-msg"><?php echo $success; ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Your Name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="you@example.com" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm password" required>
            </div>

            <button type="submit" class="btn-login">Register</button>
        </form>

        <p class="register-link">
            Already have an account? <a href="login.php">Login Here</a>
        </p>

        <a href="index.php" class="btn-back-home">← Back to Home</a>
    </div>
</section>
</body>
</html>
