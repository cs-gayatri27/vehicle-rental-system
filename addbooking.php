<?php
session_start();
require_once('connection.php');

$error = '';
$vehicle_name = ''; // Variable to hold vehicle name

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_booking'])) {
  $vehicle_id = $_POST['vehicle_id'];
  $email = $_POST['email'];
  $book_place = $_POST['book_place'];
  $book_date = $_POST['book_date'];
  $duration = $_POST['duration'];
  $phone = $_POST['phone'];
  $destination = $_POST['destination'];
  $return_date = $_POST['return_date'];
  $book_status = $_POST['book_status'];

  // Check if VEHICLE_ID exists in cars table
  $check = mysqli_query($con, "SELECT VEHICLE_ID FROM cars WHERE VEHICLE_ID = '$vehicle_id'");
  if(mysqli_num_rows($check) == 0) {
      $error = "Error: The Vehicle ID '$vehicle_id' does not exist in the cars database.";
  } else {
      // Fetch the vehicle name
      $vehicle_name_result = mysqli_query($con, "SELECT VEHICLE_NAME FROM vehicle WHERE VEHICLE_ID = '$vehicle_id'");
      if ($vehicle_name_result && mysqli_num_rows($vehicle_name_result) > 0) {
          $vehicle_name = mysqli_fetch_assoc($vehicle_name_result)['CAR_NAME'];
      }

      $insert = "INSERT INTO booking (VEHICLE_ID, EMAIL, BOOK_PLACE, BOOK_DATE, DURATION, PHONE_NUMBER, DESTINATION, RETURN_DATE, BOOK_STATUS)
                 VALUES ('$vehicle_id', '$email', '$book_place', '$book_date', '$duration', '$phone', '$destination', '$return_date', '$book_status')";
      if (mysqli_query($con, $insert)) {
          header("Location: adminbook.php"); // redirect back after successful insert
          exit();
      } else {
          $error = "Error: Could not insert booking. Please try again.";
      }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Add Booking</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #0f172a;
      color: #f1f5f9;
      font-family: 'Inter', sans-serif;
      padding: 40px;
    }
    form {
      max-width: 500px;
      margin: auto;
      background-color: #1e293b;
      padding: 30px;
      border-radius: 12px;
    }
    input, select, button {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: none;
      border-radius: 6px;
      background-color: #334155;
      color: #f1f5f9;
    }
    button {
      background-color: #38bdf8;
      font-weight: 600;
    }
    button:hover {
      background-color: #0ea5e9;
    }
    .back-link {
      text-align: center;
      margin-top: 20px;
    }
    .back-link a {
      color: #38bdf8;
      text-decoration: none;
      font-weight: 600;
    }
    .back-link a:hover {
      text-decoration: underline;
    }
    .error-message {
      max-width: 500px;
      margin: 15px auto;
      padding: 15px;
      background-color: #dc2626;
      color: white;
      border-radius: 8px;
      font-weight: 600;
      text-align: center;
    }
    .vehicle-name {
      text-align: center;
      font-weight: 600;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <h2 style="text-align: center; margin-bottom: 30px;">Add New Booking</h2>

  <?php if ($error): ?>
    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <?php if (!empty($vehicle_name)): ?>
    <div class="vehicle-name">Vehicle Name: <?php echo htmlspecialchars($vehicle_name); ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="hidden" name="add_booking" value="1">
    <input type="text" name="vehicle_id" placeholder="Vehicle ID" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="book_place" placeholder="Booking Place" required>
    <input type="date" name="book_date" required>
    <input type="number" name="duration" placeholder="Duration (in days)" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="text" name="destination" placeholder="Destination" required>
    <input type="date" name="return_date" required>
    <select name="book_status" required>
      <option value="">Select Status</option>
      <option value="Pending">Pending</option>
      <option value="Approved">Approved</option>
      <option value="Returned">Returned</option>
    </select>
    <button type="submit">Add Booking</button>
  </form>

  <div class="back-link">
    <a href="adminbook.php">&larr; Back to Bookings</a>
  </div>
</body>
</html>
