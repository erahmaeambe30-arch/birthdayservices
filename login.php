<?php
session_start();

// Correct include path
include(__DIR__ . '/includes/db_connect.php');

$error = '';

if (!$conn) {
    die("Database connection failed.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    // Query user
    $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            // session
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_id'] = $user['id'];

            // Remember Email
            if ($remember) {
                setcookie('remember_email', $email, time() + (86400 * 30), "/");
            } else {
                setcookie('remember_email', "", time() - 3600, "/");
            }

            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login - Birthday Services</title>
    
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

/* Login Container */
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
    color: #FF6F5E;
    font-size: 30px;
    font-weight: 700;
}

/* Error Message */
.error-msg {
    background: rgba(255, 0, 64, 0.1);
    padding: 12px;
    color: #FF6F5E;
    border-left: 5px solid #FF6F5E;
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
    border-color: #FF6F5E;
    box-shadow: 0 0 8px rgba(255,77,166,0.5);
}

/* Form actions */
.form-actions {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.remember-me input {
    margin-right: 5px;
}

.forgot-pass {
    text-decoration: none;
    color: #FF6F5E;
    font-weight: 600;
}

.forgot-pass:hover {
    text-decoration: underline;
}

/* Login Button */
.btn-login {
    width: 100%;
    padding: 14px;
    background: #FF6F5E;
    border: none;
    font-size: 18px;
    color: #fff;
    border-radius: 10px;
    cursor: pointer;
    transition: .3s;
    font-weight: bold;
}

.btn-login:hover {
    background: #FF6F5E;
    transform: scale(1.03);
}

/* Register Link */
.register-link {
    margin-top: 15px;
    font-size: 14px;
}

.register-link a {
    color: #FF6F5E;
    font-weight: bold;
    text-decoration: none;
}

.register-link a:hover {
    text-decoration: underline;
}

.btn-user {
    position: fixed;
    top: 20px;
    right: 20px;

    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 10px 20px;
    background-color: #FF6F5E;
    color: #fff;

    font-size: 15px;
    font-weight: 600;
    text-decoration: none;

    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);

    transition: 0.3s ease;
    z-index: 999;
}

.btn-user i {
    font-size: 16px;
}

/* Hover effect */
.btn-user:hover {
    background-color: #FF6F5E;
    transform: translateY(-2px);
}


.btn-back-home {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    padding: 10px 18px;
    background: transparent;
    color: #FF6F5E;
    border: 2px solid #FF6F5E;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s ease;
}

.btn-back-home i {
    transition: transform 0.3s ease;
}

/* Hover effect: icon slides left */
.btn-back-home:hover i {
    transform: translateX(-4px);
}

.btn-back-home:hover {
    background: #FF6F5E;
    color: white;
    box-shadow: 0 4px 10px rgba(255, 115, 140, 0.3);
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
</head>
<body>

<section class="content">
    <div class="login-container">

        <h1>User Login</h1>

        <?php if ($error): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Email</label>
                <input 
                    type="email" 
                    name="email" 
                    required
                    placeholder="you@example.com"
                    value="<?php echo isset($_COOKIE['remember_email']) ? $_COOKIE['remember_email'] : ''; ?>"
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input 
                    type="password" 
                    name="password" 
                    required
                    placeholder="Enter your password"
                >
            </div>

            <div class="form-actions">
                <label class="remember-me">
                    <input type="checkbox" name="remember"
                        <?php echo isset($_COOKIE['remember_email']) ? 'checked' : ''; ?>>
                    Remember Me
                </label>

                <a href="forgot_password.php" class="forgot-pass">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <p class="register-link">
            Don’t have an account?  
            <a href="register.php">Register Here</a>
        </p>
        <a href="admins/admin_login.php" class="btn-user"><i class="fa-solid fa-user"></i> Go to Admin Login</a>

    </div>
</section>

</body>
</html>