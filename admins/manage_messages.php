<?php
session_start();

// --- 🔒 SESSION GUARD ---
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// --- ⚙️ CONFIGURATION ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'birthday_services';

// Connect to the database
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- 🗑️ DELETE MESSAGE ---
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage_messages.php");
    exit();
}

// --- 👁️ MARK READ/UNREAD ---
if (isset($_GET['toggle_read_id'])) {
    $toggle_id = intval($_GET['toggle_read_id']);

    $stmt = $conn->prepare("UPDATE contact_messages SET is_read = NOT is_read WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $toggle_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: manage_messages.php");
    exit();
}

// --- 🔍 GET ALL MESSAGES ---
$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Messages</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        /* Main content area */
        .main-content {
            margin-left: 250px;
            /* Sidebar width */
            padding: 30px 20px;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        header h1 {
            font-size: 26px;
            margin: 0;
            color: #FF6F5E;
            /* changed */
        }

        .btn-back {
            padding: 8px 15px;
            background-color: #FF6F5E;
            /* changed */
            color: #fff;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-back:hover {
            background-color: #E65C50;
            /* darker hover shade */
        }

        /* Table styling */
        .table-container {
            overflow-x: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            background-color: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #FF6F5E;
            /* changed */
            color: #fff;
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        tr:nth-child(even) {
            background-color: #ffe6e1;
            /* soft pink shade matching new theme */
        }

        tr.unread {
            background-color: #FFD8D0;
            /* lighter pink for unread */
            font-weight: 500;
        }

        td {
            word-wrap: break-word;
            max-width: 200px;
        }

        /* Action Buttons */
        .btn-action {
            padding: 5px 8px;
            margin-right: 3px;
            border-radius: 4px;
            font-size: 13px;
            color: #fff;
            text-decoration: none;
            display: inline-block;
            transition: 0.2s;
        }

        .btn-toggle {
            background-color: #3498db;
        }

        .btn-edit {
            background-color: #f39c12;
        }

        .btn-reply {
            background-color: #2ecc71;
        }

        .btn-delete {
            background-color: #e74c3c;
        }

        .btn-action:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px 10px;
            }

            table {
                font-size: 14px;
            }
        }
    </style>

</head>

<body>

    <?php include('admin_sidebar.php'); ?>

    <div class="main-content">
        <header>
            <h1>View Messages</h1>
            <a href="admin_dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </header>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sender Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Date Sent</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($messages && $messages->num_rows > 0): ?>
                        <?php while ($row = $messages->fetch_assoc()): ?>
                            <tr <?= (isset($row['is_read']) && $row['is_read'] == 0) ? 'class="unread"' : '' ?>>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= isset($row['phone']) && $row['phone'] !== '' ? htmlspecialchars($row['phone']) : "-" ?>
                                </td>
                                <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                                <td><?= htmlspecialchars($row['created_at']) ?></td>
                                <td>
                                    <a href="?toggle_read_id=<?= $row['id'] ?>" class="btn-action btn-toggle">
                                        <?= (isset($row['is_read']) && $row['is_read'] == 0) ? 'Mark Read' : 'Mark Unread' ?>
                                    </a>
                                    <a href="edit_message.php?id=<?= $row['id'] ?>" class="btn-action btn-edit">Edit</a>
                                    <a href="reply_message.php?id=<?= $row['id'] ?>" class="btn-action btn-reply">Reply</a>
                                    <a href="?delete_id=<?= $row['id'] ?>" class="btn-action btn-delete"
                                        onclick="return confirm('Are you sure?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center;">No messages found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>