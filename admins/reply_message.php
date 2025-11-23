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

// HANDLE REPLY
if (isset($_POST['send_reply'])) {
    $reply_subject = trim($_POST['subject'] ?? '');
    $reply_content = trim($_POST['reply'] ?? '');
    $recipient_email = $message['email'];

    // Send email
    $headers = "From: admin@yourdomain.com\r\n";
    $headers .= "Reply-To: admin@yourdomain.com\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $mail_sent = mail($recipient_email, $reply_subject, nl2br($reply_content), $headers);

    if ($mail_sent) {
        echo "<script>alert('Reply sent successfully!'); window.location='view_contact_messages.php';</script>";
        exit();
    } else {
        echo "<script>alert('Failed to send reply.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reply to Contact Message</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6f2;
            padding: 20px;
        }

        .container {
            max-width: 600px;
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

        /* Back Button */
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #FF6F5E;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .back-btn:hover {
            background: #e65a4c;
            transform: scale(1.02);
        }

        label {
            font-weight: bold;
        }

        input[type=text],
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }

        textarea {
            height: 150px;
            resize: vertical;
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
            margin-top: 10px;
        }

        button:hover {
            background: #e65a4c;
            transform: scale(1.02);
        }

        .message-info {
            background: #fff0f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .message-info p {
            margin: 5px 0;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Reply to Message</h2>

        <div class="message-info">
            <p><strong>From:</strong> <?php echo htmlspecialchars($message['name']); ?>
                (<?php echo htmlspecialchars($message['email']); ?>)</p>
            <p><strong>Subject:</strong> <?php echo htmlspecialchars($message['subject']); ?></p>
            <p><strong>Message:</strong> <?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="subject">Reply Subject:</label>
                <input type="text" id="subject" name="subject"
                    value="Re: <?php echo htmlspecialchars($message['subject']); ?>" required>
            </div>

            <div class="form-group">
                <label for="reply">Your Reply:</label>
                <textarea id="reply" name="reply" required>Hello <?php echo htmlspecialchars($message['name']); ?>,

Thank you for reaching out to us. 

[Your reply here]

Best regards,
[Your Name / Company]</textarea>
            </div>

            <button type="submit" name="send_reply">Send Reply</button>
             <a href="manage_messages.php" class="back-btn">&larr; Back</a>
        </form>
    </div>

</body>

</html>
