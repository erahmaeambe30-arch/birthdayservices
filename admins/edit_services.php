<?php
session_start();
include('../includes/db_connect.php'); // Ensure path is correct

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

// Get service ID
if (!isset($_GET['id'])) {
    header("Location: manage_services.php");
    exit();
}

$id = intval($_GET['id']);
$success = '';
$error = '';

// Fetch existing service
$service_result = mysqli_query($conn, "SELECT * FROM services WHERE id = $id");
if (!$service_result || mysqli_num_rows($service_result) === 0) {
    die("Service not found.");
}
$service = mysqli_fetch_assoc($service_result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);

    if (empty($name) || empty($price)) {
        $error = "Name and Price are required.";
    } else {
        $update_query = "UPDATE services SET name='$name', description='$description', price='$price' WHERE id=$id";
        if (mysqli_query($conn, $update_query)) {
            $success = "Service updated successfully.";
            header("Location: manage_services.php");
            exit();
        } else {
            $error = "Failed to update service: " . mysqli_error($conn);
        }
    }
}

// Include sidebar
include('admin_sidebar.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Service</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .dashboard-content {
            padding: 20px;
        }

        .form-container {
            max-width: 500px;
            margin: auto;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        button {
            margin-top: 15px;
            padding: 10px 20px;
            border: none;
            background: #3498db;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .error-msg {
            color: red;
        }

        .success-msg {
            color: green;
        }
    </style>
</head>

<body>

    <main class="dashboard-content">
        <h2>Edit Service</h2>
        <a href="manage_services.php" class="btn" style="background:#95a5a6; margin-bottom:15px;">Back to Services</a>

        <?php if ($success)
            echo "<p class='success-msg'>$success</p>"; ?>
        <?php if ($error)
            echo "<p class='error-msg'>$error</p>"; ?>

        <div class="form-container">
            <form method="POST">
                <label>Name *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($service['name']); ?>" required>

                <label>Description</label>
                <textarea name="description" rows="4"><?= htmlspecialchars($service['description']); ?></textarea>

                <label>Price *</label>
                <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($service['price']); ?>"
                    required>

                <button type="submit"><i class="fa fa-pen"></i> Update Service</button>
            </form>
        </div>
    </main>

</body>

</html>