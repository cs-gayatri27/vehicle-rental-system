<?php
session_start();
require_once('connection.php');

try {
    $stmt = $conn->query("SELECT * FROM feedback ORDER BY FED_ID DESC");
    $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching feedback: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Feedback</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <!-- FontAwesome Icons CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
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
    .sidebar a:hover, .sidebar a.active {
      background-color: #334155;
      color: #38bdf8;
    }
    .sidebar a:hover i, .sidebar a.active i {
      color: #38bdf8;
    }
    .sidebar div.bottom-text {
      text-align: center;
      font-size: 14px;
      color: #94a3b8;
      margin-top: auto;
      user-select: none;
    }
    .main-content {
      flex: 1;
      padding: 40px;
      margin-left: 250px;
      overflow-x: auto;
    }
    h1 {
      font-size: 28px;
      margin-bottom: 30px;
      color: #38bdf8;
      user-select: none;
    }
    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 8px;
      background-color: #1e293b;
      border-radius: 12px;
      overflow: hidden;
      font-size: 15px;
      font-weight: 500;
      color: #cbd5e1;
    }
    thead {
      background-color: #334155;
    }
    th, td {
      padding: 16px 24px;
      text-align: left;
      vertical-align: middle;
      word-wrap: break-word;
    }
    th {
      font-weight: 700;
      font-size: 16px;
      color: #38bdf8;
      letter-spacing: 0.05em;
    }
    tbody tr {
      background-color: #1e293b;
      box-shadow: 0 2px 5px rgba(0,0,0,0.3);
      border-radius: 12px;
    }
    tbody tr:hover {
      background-color: #2d3b50;
    }
    td:nth-child(1) {
      font-family: monospace;
      width: 80px;
    }
    td:nth-child(3) {
      max-width: 400px;
      white-space: normal;
      word-break: break-word;
    }
    td:nth-child(4) {
      width: 140px;
      font-style: italic;
      color: #94a3b8;
    }
    td:nth-child(5) {
      white-space: nowrap;
    }
    @media(max-width: 768px){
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
      .main-content {
        padding: 20px;
        margin-left: 0;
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
      <a href="adminvehicle.php"><i class="fas fa-car"></i> Vehicles</a>
      <a href="adminusers.php"><i class="fas fa-users"></i> Users</a>
      <a href="adminfeedback.php" class="active"><i class="fas fa-comment-dots"></i> Feedback</a>
      <a href="index.php"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </div>
    <div class="bottom-text">
      Admin Panel
    </div>
  </div>

  <div class="main-content">
    <h1>Customer Feedback</h1>

    <table>
      <thead>
        <tr>
          <th>Feedback ID</th>
          <th>Email</th>
          <th>Message</th>
          <th>Date</th>
          <th>Rating</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($feedbacks as $row): ?>
         <tr>
           <td><?php echo htmlspecialchars($row['FED_ID']); ?></td>
           <td><?php echo htmlspecialchars($row['EMAIL']); ?></td>
           <td><?php echo htmlspecialchars($row['COMMENT']); ?></td>
           <td><?php echo htmlspecialchars($row['feedback_date']); ?></td>
           <td>
             <?php
               $rating = isset($row['RATING']) ? (int)$row['RATING'] : 0;
               for ($i = 1; $i <= 5; $i++) {
                 if ($i <= $rating) {
                   echo '<i class="fas fa-star" style="color:#facc15; margin-right:2px;"></i>'; // filled star
                 } else {
                   echo '<i class="far fa-star" style="color:#6b7280; margin-right:2px;"></i>'; // empty star
                 }
               }
             ?>
           </td>
         </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</body>
</html>