<?php
require_once("connection.php");
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];
mysqli_query($con, "DELETE FROM notifications WHERE user_email='$email'");

header("Location: notification.php");
exit();
?>
