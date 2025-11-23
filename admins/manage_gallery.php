<?php
session_start();
include('../includes/db_connect.php');

// Check login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Run query
$query = "SELECT * FROM gallery ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Debug query failure
if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}

include('admin_sidebar.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Gallery</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f8f9fb;
            font-family: Arial, sans-serif;
        }

        .dashboard-content {
            padding: 25px;
            margin-left: 260px;
        }

        .dashboard-header {
            display: flex;
            flex-direction: column;
            /* stack vertically */
            align-items: flex-start;
            /* align left */
            margin-bottom: 25px;
            gap: 10px;
            /* space between title and button */
        }

        .dashboard-header h2 {
            color: #FF6F5E;
            /* changed */
            font-weight: 700;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: #FF6F5E;
            /* changed */
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(255, 111, 94, 0.25);
            /* updated shadow */
            transition: 0.3s ease;
        }

        .btn-back:hover {
            background-color: #E65A4B;
            /* darker hover shade */
            transform: translateX(0);
            /* remove horizontal move since stacked */
        }

        /* Form Styling */
        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            max-width: 520px;
            border: 1px solid #ddd;
            margin-bottom: 25px;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
        }

        form label {
            font-weight: bold;
            color: #444;
        }

        form input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 14px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        form button {
            padding: 10px 18px;
            background: #FF6F5E;
            /* changed */
            font-size: 15px;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        form button:hover {
            background: #E65A4B;
            /* darker hover shade */
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
        }

        th {
            background: #FF6F5E;
            /* changed */
            color: white;
            padding: 12px;
            font-size: 15px;
            letter-spacing: .5px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            color: #333;
        }

        tr:hover {
            background: #ffe6e1;
            /* soft pink-orange for hover */
        }

        img {
            width: 140px;
            height: auto;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .btn-delete {
            background: #e74c3c;
            color: #fff;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-delete:hover {
            background: #c0392b;
        }
    </style>

</head>

<body>

    <main class="dashboard-content">

        <div class="dashboard-header">
            <h2>Manage Gallery</h2>
            <a href="admin_dashboard.php" class="btn-back"><i class="fa fa-arrow-left"></i> Back to dashboard</a>
        </div>

        <!-- Upload Form -->
        <form action="upload_gallery.php" method="POST" enctype="multipart/form-data">
            <label>Description</label>
            <input type="text" name="description" required>

            <label>Image</label>
            <input type="file" name="image" required>

            <button type="submit">Upload</button>
        </form>

        <hr>

        <!-- Gallery Table -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Description</th>
                    <th>Uploaded At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>

                            <td>
                                <img src="../uploads/<?= htmlspecialchars($row['image']); ?>" alt="Gallery Image">
                            </td>

                            <td><?= htmlspecialchars($row['description']); ?></td>

                            <td><?= $row['created_at']; ?></td>

                            <td>
                                <a href="delete_gallery.php?id=<?= $row['id']; ?>"
                                    onclick="return confirm('Delete this image?');" class="btn-delete">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center;">No images found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </main>

</body>

</html>