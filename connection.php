<!-- <?php 
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Connect to MySQL on port 3306
    $con = mysqli_connect('localhost', 'root', 'root', 'carproject', 3306);

    if (!$con) {
        echo 'Please check your Database connection';
    }
?> -->


<?php
$servername = "localhost";
$username = "root";
$password = "root";
$port = "3306";

try {
  $conn = new PDO("mysql:host=$servername;port=$port;dbname=carproject", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//   echo "Connected successfully";
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>
