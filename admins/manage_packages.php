<?php
session_start();
include('../includes/db_connect.php'); // Fixed path
include('admin_sidebar.php'); // Include the sidebar

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Initialize messages
$success = '';
$error = '';

// Delete service if requested
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $del_query = "DELETE FROM services WHERE id = $delete_id";
    if (mysqli_query($conn, $del_query)) {
        $success = "Service deleted successfully.";
    } else {
        $error = "Failed to delete service: " . mysqli_error($conn);
    }
}

// Fetch all services
$svc_result = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
if ($svc_result === false) {
    $error = "Query Failed: " . mysqli_error($conn);
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    .dashboard-header {
    margin-bottom: 20px;
}

.dashboard-header h2 {
    margin: 0 0 10px 0;
    font-size: 24px;
    font-weight: 700;
    color: #FF6F5E; /* Changed from #ff4da6 */
}

/* Container for buttons */
.header-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

/* General button style */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 18px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s ease;
    color: #fff;
}

/* Back button */
.btn-back {
    background-color: #FF6F5E; /* Changed from #FF738C */
}

.btn-back:hover {
    background-color: #FF6F5E; /* Changed from #ff5775 */
}

/* Add button */
.btn-add {
    background-color: #2ecc71;
}

.btn-add:hover {
    background-color: #27ae60;
}

.btn-edit {
    background-color: #3498db;
    color: #fff;
    padding: 5px 10px;
    border-radius: 4px;
}

.btn-edit:hover {
    background-color: #2980b9;
}

.btn-delete {
    background-color: #e74c3c;
    color: #fff;
    padding: 5px 10px;
    border-radius: 4px;
}

.btn-delete:hover {
    background-color: #c0392b;
}

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th,
td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
}

th {
    background-color: #FF6F5E; /* Changed from #ff4da6 */
    color: #fff;
}

.success-msg {
    color: green;
    margin-bottom: 10px;
}

.error-msg {
    color: red;
    margin-bottom: 10px;
}

</style>

<main class="dashboard-content">
    <header class="dashboard-header" style="display:flex; justify-content:space-between; align-items:center;">
        <h2><i class="fa-solid fa-bell-concierge"></i> Manage Packages</h2>
    </header>

    <?php if ($success)
        echo "<p style='color:green;'>$success</p>"; ?>
    <?php if ($error)
        echo "<p style='color:red;'>$error</p>"; ?>

    <a href="admin_dashboard.php" class="btn btn-back">←Back to Dashboard</a>
    </header>
    <a href="add_package.php" class="btn btn-add">Add New package</a>

    <table border="1" cellpadding="10" style="width:100%; border-collapse: collapse; margin-top: 10px;">
        <thead style="background:#ff4da6; color:white;">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($svc_result && mysqli_num_rows($svc_result) > 0): ?>
                <?php while ($svc = mysqli_fetch_assoc($svc_result)): ?>
                    <tr>
                        <td><?php echo $svc['id']; ?></td>
                        <td><?php echo htmlspecialchars($svc['name']); ?></td>
                        <td><?php echo htmlspecialchars($svc['description']); ?></td>
                        <td><?php echo htmlspecialchars($svc['price']); ?></td>
                        <td>
                            <a href="edit_service.php?id=<?php echo $svc['id']; ?>"
                                style="color:blue; text-decoration:none;">Edit</a> |
                            <a href="manage_package.php?delete_id=<?php echo $svc['id']; ?>"
                                style="color:red; text-decoration:none;"
                                onclick="return confirm('Are you sure you want to delete this service?')">Delete</a>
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
</main>