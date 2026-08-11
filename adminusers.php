<?php
require_once('connection.php');

try {
    $stmt = $conn->query("SELECT * FROM users ORDER BY EMAIL DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching users: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Users</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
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
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      height: 100vh;
      background-color: #1e293b;
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      z-index: 100;
    }

    .sidebar h2 {
      color: #38bdf8;
      margin-bottom: 40px;
      text-align: center;
      font-weight: 700;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      font-size: 24px;
      letter-spacing: 0.05em;
      user-select: none;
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
      letter-spacing: 0.02em;
    }

    .sidebar a i {
      margin-right: 12px;
      width: 18px;
      text-align: center;
      color: #94a3b8;
      transition: color 0.3s;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #334155;
      color: #38bdf8;
    }

    .sidebar a:hover i,
    .sidebar a.active i {
      color: #38bdf8;
    }

    .sidebar .footer {
      text-align: center;
      font-size: 14px;
      color: #94a3b8;
      user-select: none;
      letter-spacing: 0.05em;
    }

    .main-content {
      flex: 1;
      padding: 40px;
      overflow-x: auto;
      margin-left: 250px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    h1 {
      font-size: 28px;
      margin-bottom: 30px;
      color: #38bdf8;
      font-weight: 700;
      letter-spacing: 0.05em;
      user-select: none;
      text-transform: uppercase;
    }

    .add-user-btn {
      display: inline-block;
      background-color: #38bdf8;
      color: #0f172a;
      padding: 10px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 700;
      margin-bottom: 20px;
      transition: background-color 0.3s;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .add-user-btn:hover {
      background-color: #2ca8db;
    }

    .content-table {
      width: 100%;
      max-width: 900px;
      border-collapse: collapse;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
      background-color: #1e293b;
      color: #cbd5e1;
      font-size: 15px;
      letter-spacing: 0.02em;
    }

    .content-table thead {
      background-color: #334155;
    }

    .content-table th,
    .content-table td {
      padding: 14px 20px;
      text-align: left;
      border-bottom: 1px solid #334155;
      text-transform: uppercase;
      font-weight: 600;
    }

    .content-table tbody tr:nth-child(even) {
      background-color: #16233a;
    }

    .content-table tbody tr:hover {
      background-color: #2d3b50;
    }

    .btn-delete {
      background-color: #ef4444;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      color: white;
      cursor: pointer;
      font-weight: 700;
      transition: background-color 0.3s;
      text-decoration: none;
      display: inline-block;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .btn-delete:hover {
      background-color: #dc2626;
    }

    .btn-edit {
      background-color: #22c55e;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      color: white;
      cursor: pointer;
      font-weight: 700;
      transition: background-color 0.3s;
      text-decoration: none;
      display: inline-block;
      margin-right: 5px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .btn-edit:hover {
      background-color: #16a34a;
    }

    @media (max-width: 768px) {
      body {
        flex-direction: column;
      }

      .sidebar {
        position: static;
        width: 100%;
        height: auto;
        flex-direction: row;
        overflow-x: auto;
        padding: 10px;
      }

      .sidebar h2 {
        margin-bottom: 0;
        margin-right: 20px;
        display: none;
      }

      .sidebar a {
        margin: 0 10px;
        padding: 10px;
        font-size: 14px;
      }

      .main-content {
        margin-left: 0;
        padding: 40px 20px;
        display: flex;
        justify-content: center;
      }

      .main-content > * {
        width: 100%;
        max-width: 900px;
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
      <a href="adminusers.php" class="active"><i class="fas fa-users"></i> Users</a>
      <a href="adminfeedback.php"><i class="fas fa-comment-dots"></i> Feedback</a>
      <a href="index.php"><i class="fas fa-right-from-bracket"></i> Logout</a>
    </div>
    <div class="footer">Admin Panel</div>
  </div>

  <div class="main-content">
    <h1>Users</h1>

    <a href="adduser.php" class="add-user-btn">+ Add New User</a>

    <table class="content-table" cellspacing="0" cellpadding="0" role="grid" aria-label="User Data Table">
      <thead>
        <tr>
          <th scope="col">Name</th>
          <th scope="col">Email</th>
          <th scope="col">License Number</th>
          <th scope="col">Phone Number</th>
          <th scope="col">Gender</th>
          <th scope="col">Address</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $res): ?>
          <tr>
            <td><?php echo htmlspecialchars($res['FNAME'] . " " . $res['LNAME']); ?></td>
            <td><?php echo htmlspecialchars($res['EMAIL']); ?></td>
            <td><?php echo htmlspecialchars($res['LIC_NUM']); ?></td>
            <td><?php echo htmlspecialchars($res['PHONE_NUMBER']); ?></td>
            <td><?php echo htmlspecialchars($res['GENDER']); ?></td>
            <td><?php echo htmlspecialchars($res['ADDRESS']); ?></td>
            <td>
              <a class="btn-edit" href="edituser.php?id=<?php echo urlencode($res['EMAIL']); ?>">Edit</a>
              <a class="btn-delete" href="deleteuser.php?id=<?php echo urlencode($res['EMAIL']); ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
