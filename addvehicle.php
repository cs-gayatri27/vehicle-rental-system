<?php
require_once('connection.php');  // $pdo available here
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add New Vehicle - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <!-- FontAwesome Icons -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      display: flex;
      background-color: #0f172a;
      color: #f1f5f9;
      min-height: 100vh;
    }

    .sidebar {
      width: 250px;
      background-color: #1e293b;
      height: 100vh;
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: fixed;
      left: 0;
      top: 0;
    }

    .sidebar h2 {
      color: #38bdf8;
      margin-bottom: 40px;
      text-align: center;
      user-select: none;
      font-weight: 600;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      font-size: 24px;
    }

    .sidebar a {
      text-decoration: none;
      color: #cbd5e1;
      padding: 12px;
      margin: 8px 0;
      display: flex;
      align-items: center;
      border-radius: 8px;
      transition: background-color 0.3s, color 0.3s;
      font-weight: 600;
      font-size: 16px;
    }
    .sidebar a i {
      margin-right: 12px;
      width: 18px;
      text-align: center;
      color: #94a3b8;
      transition: color 0.3s;
    }
    .sidebar a:hover,
    .sidebar a.active,
    .sidebar a.vehicle-link {
      background-color: #334155;
      color: #38bdf8;
    }
    .sidebar a:hover i,
    .sidebar a.active i,
    .sidebar a.vehicle-link i {
      color: #38bdf8;
    }

    .sidebar div.footer-text {
      text-align: center;
      font-size: 14px;
      color: #94a3b8;
      user-select: none;
      margin-top: auto;
    }

    .main-content {
      margin-left: 250px; /* sidebar width */
      flex: 1;
      padding: 40px;
      overflow-x: auto;
    }

    h1 {
      font-size: 28px;
      margin-bottom: 30px;
      color: #38bdf8;
      user-select: none;
    }

    .form-container {
      background-color: #1e293b;
      border-radius: 12px;
      padding: 20px 20px;
      max-width: 500px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
      margin: auto;
      color: #cbd5e1;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-size: 16px;
      font-style: italic;
      color: #94a3b8;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"] {
      width: 100%;
      padding: 10px 12px;
      border-radius: 6px;
      border: 1px solid #334155;
      background-color: #0f172a;
      color: #f1f5f9;
      box-shadow: inset 1px 1px 5px rgba(0, 0, 0, 0.5);
      margin-bottom: 20px;
      font-size: 15px;
      outline: none;
      transition: border-color 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="file"]:focus {
      border-color: #38bdf8;
    }

    .btn-submit {
      width: 100%;
      padding: 12px 0;
      background-color: #38bdf8;
      border: none;
      border-radius: 10px;
      font-size: 18px;
      color: #0f172a;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn-submit:hover {
      background-color: #0ea5e9;
      color: white;
    }

    .btn-back {
      display: inline-block;
      margin-bottom: 30px;
      padding: 10px 20px;
      background-color: #334155;
      color: #cbd5e1;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 500;
      transition: background-color 0.3s ease;
    }

    .btn-back:hover {
      background-color: #38bdf8;
      color: #0f172a;
    }

    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
        flex-direction: row;
        overflow-x: auto;
        height: auto;
        position: relative;
      }
      .sidebar h2 {
        flex: 1 0 auto;
        margin-bottom: 0;
        font-size: 20px;
      }
      .sidebar a {
        flex: 1 0 auto;
        margin: 0 8px;
        padding: 10px 12px;
        font-size: 14px;
      }
      .sidebar div.footer-text {
        display: none;
      }
      .main-content {
        margin-left: 0;
        padding: 20px;
      }
      .form-container {
        max-width: 100%;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <div>
      <h2><i class="fas fa-car-side"></i> DriveAway Rentals</h2>
      <a href="admindash.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="adminbook.php"><i class="fas fa-book"></i> Bookings</a>
      <a href="adminvehicle.php" class="active vehicle-link"><i class="fas fa-car"></i> Vehicles</a>
      <a href="adminusers.php"><i class="fas fa-users"></i> Users</a>
      <a href="adminfeedback.php"><i class="fas fa-comment-dots"></i> Feedback</a>
      <a href="index.php"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </div>
    <div class="footer-text">Admin Panel</div>
  </div>

  <div class="main-content">
    <h1>Add New Vehicle</h1>

    <a href="adminvehicle.php" class="btn-back">&larr; Back to Vehicle</a>

    <div class="form-container">
      <form action="upload.php" method="POST" enctype="multipart/form-data">
        <label for="vehiclename">Vehicle Name :</label>
        <input type="text" id="vehiclename" name="vehiclename" placeholder="Enter Vehicle Name" required />

        <label for="ftype">Fuel Type :</label>
        <input type="text" id="ftype" name="ftype" placeholder="Enter Fuel Type" required />

        <label for="capacity">Capacity :</label>
        <input type="number" id="capacity" name="capacity" min="1" placeholder="Enter Capacity Of Vehicle" required />

        <label for="price">Price :</label>
        <input type="number" id="price" name="price" min="1" placeholder="Enter Price Of Vehicle for One Day(in rupees)" required />

        <label for="image">Vehicle Image :</label>
        <input type="file" id="image" name="image" required />

        <input type="submit" class="btn-submit" name="addcar" value="ADD VEHICLE" />
      </form>
    </div>
  </div>

</body>
</html>
