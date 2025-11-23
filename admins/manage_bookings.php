<?php
session_start();
include('../includes/db_connect.php');
include('admin_sidebar.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all bookings
$result = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
?>

<main class="dashboard-content">
    <header class="dashboard-header">
        <h2><i class="fa-solid fa-calendar"></i> Manage Bookings</h2>
    </header>

    <table class="booking-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Client Name</th>
                <th>Event Type</th>
                <th>Event Date</th>
                <th>Event Time</th>
                <th>Guests</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['client_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['event_type']); ?></td>
                    <td><?php echo $row['event_date']; ?></td>
                    <td><?php echo $row['event_time']; ?></td>
                    <td><?php echo $row['guests']; ?></td>

                    <td class="actions-col">
                        <a href="edit_booking.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                        <a href="delete_booking.php?id=<?php echo $row['id']; ?>" class="delete-btn"
                            onclick="return confirm('Are you sure you want to delete this booking?');">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>

<style>
    /* Page Header */
    .dashboard-header h2 {
        color: #FF6F5E;
        font-weight: 700;
        font-size: 26px;
        margin-bottom: 20px;
    }

    /* Table Styles */
    .booking-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        margin-top: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-radius: 10px;
        overflow: hidden;
    }

    .booking-table th {
        background: #FF6F5E;
        color: #fff;
        padding: 14px;
        text-align: left;
        font-size: 15px;
    }

    .booking-table td {
        padding: 14px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #333;
    }

    .booking-table tr:hover {
        background: #fff5f4;
    }

    /* Action Buttons */
    .actions-col {
        display: flex;
        gap: 8px;
    }

    .edit-btn,
    .delete-btn {
        padding: 6px 12px;
        font-size: 14px;
        border-radius: 6px;
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s ease;
    }

    /* Edit */
    .edit-btn {
        background: #4CAF50;
    }

    .edit-btn:hover {
        background: #43a047;
    }

    /* Delete */
    .delete-btn {
        background: #E53935;
    }

    .delete-btn:hover {
        background: #c62828;
    }
</style>