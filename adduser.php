<?php
require_once('connection.php');

if (isset($_POST['add_user'])) {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $lic = trim($_POST['lic']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);

    // Handle photo upload
    $photo_name = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['photo']['tmp_name'];
        $fileName = $_FILES['photo']['name'];
        $fileSize = $_FILES['photo']['size'];
        $fileType = $_FILES['photo']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileExtension, $allowedfileExtensions)) {
            $uploadFileDir = './uploads/';
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;

            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                $photo_name = $newFileName;
            } else {
                echo "<script>alert('Error moving the uploaded file.');</script>";
            }
        } else {
            echo "<script>alert('Invalid file type. Allowed: jpg, jpeg, png, gif');</script>";
        }
    } else {
        echo "<script>alert('Please upload a photo.');</script>";
    }

    // Insert into DB with photo and address
    $query = "INSERT INTO users (FNAME, LNAME, EMAIL, LIC_NUM, PHONE_NUMBER, GENDER, ADDRESS, PHOTO) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $con->prepare($query);
    $stmt->bind_param("ssssssss", $fname, $lname, $email, $lic, $phone, $gender, $address, $photo_name);

    if ($stmt->execute()) {
        echo "<script>alert('User added successfully'); window.location.href='adminusers.php';</script>";
    } else {
        echo "<script>alert('Error adding user');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add User</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
    .form-container h2 {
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
      transition: background-color 0.3s;
    }
    input[type="submit"]:hover {
      background-color: #0ea5e9;
    }
    a {
      color: #94a3b8;
      display: block;
      text-align: center;
      margin-top: 10px;
      text-decoration: none;
    }
    a:hover {
      color: #38bdf8;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Add New User</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="text" name="fname" placeholder="First Name" required>
      <input type="text" name="lname" placeholder="Last Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="lic" placeholder="License Number" required>
      <input type="text" name="phone" placeholder="Phone Number" required>
      <select name="gender" required>
        <option value="" disabled selected>Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>
      <input type="text" name="address" placeholder="Address" required>
      <input type="file" name="photo" accept="image/*" required>
      <input type="submit" name="add_user" value="Add User">
    </form>
    <a href="adminusers.php">← Back to Users</a>
  </div>
</body>
</html>
