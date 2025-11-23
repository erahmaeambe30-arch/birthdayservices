<?php
session_start();
include('../includes/db_connect.php'); // Make sure this path is correct

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Initialize messages
$success = '';
$error = '';

// Delete user
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    $delete_query = "DELETE FROM users WHERE id = $user_id";
    if (mysqli_query($conn, $delete_query)) {
        $success = "User deleted successfully.";
    } else {
        $error = "Failed to delete user: " . mysqli_error($conn);
    }
}

// Fetch all users
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
if (!$users) {
    die("Query failed: " . mysqli_error($conn));
}

// Include sidebar
include('admin_sidebar.php');
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<main class="dashboard-content">
   <header class="dashboard-header">
    <h2 class="header-title">Manage Users</h2>
    <div class="header-buttons" style="margin-top: 10px;">
        <a href="admin_dashboard.php" class="btn btn-back">Back to Dashboard</a>
        <a href="add_user.php" class="btn btn-add"><i class="fa-solid fa-plus"></i> Add User</a>
    </div>
</header>


    <?php if (!empty($success))
        echo "<p class='success-msg'>$success</p>"; ?>
    <?php if (!empty($error))
        echo "<p class='error-msg'>$error</p>"; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($users && mysqli_num_rows($users) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td><?= !empty($row['phone']) ? htmlspecialchars($row['phone']) : '-'; ?></td>
                            <td>
                                <a href="edit_user.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                                <a href="manage_users.php?delete=<?= $row['id']; ?>" class="btn btn-delete"
                                    onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<style>
    /* Table Styling */
    .header-title {
        color: #FF6F5E;
        /* Changed header color */
        display: inline-block;
        margin-right: 20px;
    } 
    

    .table-container {
        margin-top: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    th {
        background: #FF6F5E;
        /* Changed from #ff4da6 */
        color: white;
    }

    /* Buttons */
    .btn-back {
        display: inline-flex;
        /* icon + text inline */
        align-items: center;
        /* vertically center icon and text */
        gap: 6px;
        /* space between icon and text */

        padding: 8px 18px;
        /* button padding */
        background-color: #FF6F5E;
        /* Changed from #FF738C */
        color: #fff;
        /* text color */
        text-decoration: none;
        /* remove underline */
        font-weight: 600;
        font-size: 14px;
        border-radius: 6px;
        /* rounded corners */
        box-shadow: 0 4px 8px rgba(255, 111, 94, 0.3);
        /* updated shadow to match color */
        transition: 0.3s ease;
        /* smooth hover */
    }

    .btn-back::before {
        content: "←";
        /* left arrow */
        font-size: 16px;
    }

    .btn-back:hover {
        background-color: #FF6F5E;
        /* Changed from #ff5775 */
        transform: translateX(-2px);
        /* slight left shift for effect */
    }

    .btn {
        padding: 5px 10px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
        display: inline-block;
        margin-right: 5px;
    }

    .btn-edit {
        background-color: #3498db;
        color: white;
    }

    .btn-delete {
        background-color: #e74c3c;
        color: white;
    }

    .btn-add {
        background-color: #2ecc71;
        color: white;
        margin-bottom: 10px;
    }

    .success-msg {
        color: green;
        margin: 10px 0;
    }

    .error-msg {
        color: red;
        margin: 10px 0;
    }
</style>