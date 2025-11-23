<?php
session_start();
include('../includes/db_connect.php'); // Ensure path is correct

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Initialize messages
$success = '';
$error = '';

// Delete service
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $delete_query = "DELETE FROM services WHERE id = $id";
    if (mysqli_query($conn, $delete_query)) {
        $success = "Service deleted successfully.";
    } else {
        $error = "Failed to delete service: " . mysqli_error($conn);
    }
}

// Fetch all services
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
if (!$services) {
    die("Query failed: " . mysqli_error($conn));
}

// Include sidebar
include('admin_sidebar.php');
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<main class="dashboard-content">
    <header class="dashboard-header">
        <h2>Manage Services</h2>

        <div class="header-buttons">
            <a href="admin_dashboard.php" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>

            <a href="add_service.php" class="btn btn-add">
                <i class="fa-solid fa-plus"></i> Add Service
            </a>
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
                    <th>Description</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($services && mysqli_num_rows($services) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($services)): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['description']); ?></td>
                            <td><?= htmlspecialchars($row['price']); ?></td>
                            <td>
                                <a href="edit_service.php?id=<?= $row['id']; ?>" class="btn btn-edit"><i
                                        class="fa-solid fa-pen"></i> Edit</a>
                                <a href="manage_services.php?delete=<?= $row['id']; ?>" class="btn btn-delete"
                                    onclick="return confirm('Are you sure you want to delete this service?')"><i
                                        class="fa-solid fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">No services found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<style>
    /* Table and Button Styling */

.dashboard-header h2 {
    color: #FF6F5E; /* Changed from #ff4da6 */
    font-weight: 700;
}

.table-container {
    margin-top: 20px;
    overflow-x: auto;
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
    background: #FF6F5E; /* Changed from #ff4da6 */
    color: white;
}

.btn {
    padding: 5px 10px;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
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
    float: right;
}

.btn-back {
    background-color: #FF6F5E; /* Changed from #FF738C */
    color: white;
    float: left;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(255, 111, 94, 0.25); /* Updated shadow color */
    transition: 0.3s ease;
}

/* Hover effect */
.btn-back:hover {
    background-color: #FF6F5E; /* Changed from #ff5775 */
    transform: translateX(-3px);
}

/* FIX HEADER LAYOUT */
.dashboard-header {
    margin-bottom: 20px;
}

.dashboard-header h2 {
    margin: 0 0 10px 0;
    font-size: 24px;
    font-weight: 700;
}

/* Buttons container */
.header-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    /* responsive */
}

/* BUTTON STYLING */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s ease;
}

.btn-add:hover {
    background-color: #27ae60;
    transform: translateY(-2px);
}

.success-msg {
    color: green;
    margin: 10px 0;
}

.error-msg {
    color: red;
    margin: 10px 0;
}

.dashboard-header::after {
    content: "";
    display: block;
    clear: both;
}
</style>