<?php
include 'db_connect.php';

$sender_name = htmlspecialchars(strip_tags($_POST['sender_name']));
$sender_email = htmlspecialchars(strip_tags($_POST['sender_email']));
$message = htmlspecialchars(strip_tags($_POST['message']));

$sql = "INSERT INTO messages (sender_name, sender_email, message) VALUES ('$sender_name', '$sender_email', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Thank you! Your message has been sent.'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>