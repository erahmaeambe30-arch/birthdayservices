<?php
session_start();
include('includes/db_connect.php'); // adjust path

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $message = mysqli_real_escape_string($conn, $_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all fields.";
    } else {
        $sql = "INSERT INTO contact_messages (name, email, message, received_at) VALUES ('$name', '$email', '$message', NOW())";
        if (mysqli_query($conn, $sql)) {
            $success = "Message sent successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Birthday Services</title>

    <style>
        body {
            font-family: Poppins, Arial, sans-serif;
            background: #FFEFF3;
            margin: 0;
            padding: 0;
        }

        .content {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .login-container {
            background: #fff;
            padding: 30px;
            width: 100%;
            max-width: 480px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.12);
        }

        h2 {
            text-align: center;
            color: #FF6F5E;
            /* changed */
            margin-bottom: 25px;
        }

        .success-msg {
            background: #d4edda;
            padding: 12px;
            color: #155724;
            border-left: 4px solid #28a745;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .error-msg {
            background: #f8d7da;
            padding: 12px;
            color: #721c24;
            border-left: 4px solid #dc3545;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
            color: #444;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            resize: none;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background: #FF6F5E;
            /* changed */
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
        }

        .login-btn:hover {
            background: #E65A4B;
            /* changed hover */
        }

        .btn-back {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #FF6F5E;
            /* changed */
            font-weight: 600;
            text-decoration: none;
        }

        .btn-back:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <section class="content">
        <div class="login-container">
            <h2>Contact Us</h2>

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
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="phone" name="phone" placeholder="Phone Number" required>
                </div>

                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" placeholder="Write your message here..." rows="4" required></textarea>
                </div>

                <button type="submit" class="login-btn">Send Message</button>

                <a href="index.php" class="btn-back">← Back to Home</a>
            </form>
        </div>
    </section>
</body>

</html>