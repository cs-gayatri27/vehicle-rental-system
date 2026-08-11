<?php
require_once('connection.php');

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid vehicle ID.");
}

$carid = (int)$_GET['id'];

$sql = "DELETE FROM vehicle WHERE VEHICLE_ID = $carid";

if (mysqli_query($con, $sql)) {
    echo '<script>alert("Vehicle deleted successfully.");</script>';
    echo '<script>window.location.href = "adminvehicle.php";</script>';
} else {
    echo "Error deleting vehicle: " . mysqli_error($con);
}
?>
