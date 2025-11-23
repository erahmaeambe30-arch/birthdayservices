<?php
session_start();
include('../includes/db_connect.php'); // Adjust if needed

$error = '';

// Default admin (optional for testing)
$default_admin_email = "admin@gmail.com";
$default_admin_password = "1234";
$hashed_password = password_hash($default_admin_password, PASSWORD_DEFAULT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check admin
    $query = "SELECT * FROM admin WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_id'] = $admin['id'];

            header('Location: admin_dashboard.php');
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        // Allow default login (only for testing)
        if ($email === $default_admin_email && $password === $default_admin_password) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = "Default Admin";
            $_SESSION['admin_id'] = 1;

            header('Location: admin_dashboard.php');
            exit();
        }
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* Body */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #ffafbd, #ffc3a0);
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Login Box */
.login-box {
    width: 400px;
    background: #fff;
    padding: 40px 35px;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.2);
    animation: fadeIn 0.5s ease;
    text-align: center;
}

.login-box h2 {
    margin-bottom: 30px;
    color: #FF6F5E; /* changed */
    font-size: 28px;
    font-weight: bold;
}

/* Labels */
label {
    display: block;
    text-align: left;
    font-weight: 600;
    margin-bottom: 5px;
    color: #333;
}

/* Inputs */
input {
    width: 100%;
    padding: 14px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
    outline: none;
    font-size: 15px;
    transition: 0.3s;
}

input:focus {
    border-color: #FF6F5E; /* changed */
    box-shadow: 0 0 8px rgba(255, 111, 94, 0.5); /* changed */
}

/* Buttons */
.btn {
    width: 100%;
    padding: 14px;
    background: #FF6F5E; /* changed */
    border: none;
    border-radius: 10px;
    font-weight: bold;
    color: #fff;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: #E65A4B; /* darker hover */
    transform: scale(1.03);
}

/* Error */
.error {
    color: #E65A4B; /* changed */
    background: rgba(230, 90, 75, 0.1); /* changed */
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: bold;
}

/* Footer Links */
.links {
    margin-top: 20px;
}

.links a {
    display: inline-block;
    margin: 8px;
    padding: 8px 14px;
    background: #fff;
    border-radius: 8px;
    font-size: 14px;
    color: #333;
    text-decoration: none;
    border: 1px solid #ccc;
    transition: 0.3s;
}

.links a:hover {
    background: #ffe6ef;
    border-color: #FF6F5E; /* changed */
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px);}
    to { opacity: 1; transform: translateY(0);}
}

/* Responsive */
@media (max-width: 450px) {
    .login-box {
        width: 90%;
        padding: 25px;
    }
}


</style>
</head>

<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required placeholder="Enter your email">

        <label>Password</label>
        <input type="password" name="password" required placeholder="Enter your password">

        <button type="submit" class="btn">Login</button>
    </form>

    <div class="links">
        <a href="../index.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Back to Landing Page</a>
        <a href="../login.php" class="btn-user"><i class="fa-solid fa-user"></i> User Login</a>
    </div>

</div>

</body>
</html>
