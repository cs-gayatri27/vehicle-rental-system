<?php
require_once("connection.php");
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];
$update = "UPDATE notifications SET status='read' WHERE user_email='$email'";
mysqli_query($con, $update);

header("Location: notification.php");
exit();
?>
