<?php
require_once('connection.php');

$email = $_GET['id'] ?? '';

if (!$email) {
    echo "No user ID provided.";
    exit;
}

// Fetch user details
$stmt = $con->prepare("SELECT * FROM users WHERE EMAIL = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}

// Update user on POST
if (isset($_POST['update_user'])) {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $lic = trim($_POST['lic']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $photo = $user['PHOTO'];

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['photo']['tmp_name'];
        $fileName = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed)) {
            $newName = md5(time() . $fileName) . '.' . $ext;
            $uploadDir = './uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $destPath = $uploadDir . $newName;
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $photo = $newName;
            }
        }
    }

    $stmt = $con->prepare("UPDATE users SET FNAME=?, LNAME=?, LIC_NUM=?, PHONE_NUMBER=?, GENDER=?, ADDRESS=?, PHOTO=? WHERE EMAIL=?");
    $stmt->bind_param("ssssssss", $fname, $lname, $lic, $phone, $gender, $address, $photo, $email);

    if ($stmt->execute()) {
        echo "<script>alert('User updated successfully'); window.location.href='adminusers.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating user');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <style>
    body {
      background-color: #0f172a;
      color: #f1f5f9;
      font-family: 'Inter', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-container {
      background-color: #1e293b;
      padding: 30px;
      border-radius: 12px;
      width: 400px;
      box-shadow: 0 0 15px rgba(56, 189, 248, 0.3);
    }
    h2 {
      color: #38bdf8;
      text-align: center;
      margin-bottom: 20px;
    }
    input, select {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 6px;
      border: none;
      background-color: #0f172a;
      color: #f1f5f9;
      border: 1px solid #334155;
    }
    input[type="submit"] {
      background-color: #38bdf8;
      color: #0f172a;
      font-weight: bold;
      cursor: pointer;
    }
    input[type="submit"]:hover {
      background-color: #0ea5e9;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Edit User</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="text" name="fname" placeholder="First Name" value="<?= htmlspecialchars($user['FNAME']) ?>" required>
      <input type="text" name="lname" placeholder="Last Name" value="<?= htmlspecialchars($user['LNAME']) ?>" required>
      <input type="text" name="lic" placeholder="License Number" value="<?= htmlspecialchars($user['LIC_NUM']) ?>" required>
      <input type="text" name="phone" placeholder="Phone Number" value="<?= htmlspecialchars($user['PHONE_NUMBER']) ?>" required>
      <select name="gender" required>
        <option value="Male" <?= $user['GENDER'] == 'Male' ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $user['GENDER'] == 'Female' ? 'selected' : '' ?>>Female</option>
      </select>
      <input type="text" name="address" placeholder="Address" value="<?= htmlspecialchars($user['ADDRESS']) ?>" required>
      <input type="file" name="photo" accept="image/*">
      <input type="submit" name="update_user" value="Update User">
    </form>
  </div>
</body>
</html>
