<?php
session_start();

// Include the correct path to your DB connection
include('includes/db_connect.php'); // adjust the path if needed

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, phone, message) 
            VALUES ('$name', '$email', '$phone', '$message')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Message sent successfully!";
        header("Location: contact.php");
        exit();
    } else {
        $_SESSION['error'] = "Failed to send message: " . mysqli_error($conn);
        header("Location: contact.php");
        exit();
    }
}
?>
