<?php
session_start();
include('../includes/db_connect.php');

// CHECK LOGIN
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// CHECK IF MESSAGE ID EXISTS
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("No message ID provided.");
}

$message_id = intval($_GET['id']);

// FETCH MESSAGE DATA
$stmt = $conn->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->bind_param("i", $message_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Message not found.");
}

$message = $result->fetch_assoc();

// UPDATE MESSAGE
if (isset($_POST['update'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $content = trim($_POST['message'] ?? '');

    $update = $conn->prepare("UPDATE contact_messages SET name=?, email=?, subject=?, message=? WHERE id=?");
    $update->bind_param("ssssi", $name, $email, $subject, $content, $message_id);

    if ($update->execute()) {
        echo "<script>alert('Contact message updated successfully!'); window.location='view_contact_messages.php';</script>";
        exit();
    } else {
        echo "<script>alert('Failed to update message!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Contact Message</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #ffe6f2;
        }

        .container {
            width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #FF6F5E;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
        }

        input[type=text],
        input[type=email],
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        .form-group {
            margin-bottom: 20px;
        }

        button {
            background: #FF6F5E;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
            margin-right: 10px;
        }

        button:hover {
            background: #e65a4c;
            transform: scale(1.02);
        }

        /* Back button */
        .back-btn {
            display: inline-block;
            background: #FF6F5E;
            color: #fff;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .back-btn:hover {
            background: #e65a4c;
            transform: scale(1.02);
        }

        .button-group {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Edit Contact Message</h2>

        <form method="POST">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($message['name']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($message['email']); ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject"
                    value="<?php echo htmlspecialchars($message['subject']); ?>" required>
            </div>

            <div class="form-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message"
                    required><?php echo htmlspecialchars($message['message']); ?></textarea>
            </div>

            <div class="button-group">
                <button type="submit" name="update">Update Message</button>
                <a href="manage_messages.php" class="back-btn">&larr; Back </a>
            </div>
        </form>
    </div>

</body>

</html>