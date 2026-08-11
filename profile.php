<?php
require_once('connection.php');
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch user details
$stmt = $conn->prepare("SELECT * FROM users WHERE EMAIL = :email");
$stmt->bindParam(':email', $email);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>User Profile | DriveAway Rentals</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 1rem;
        }
        .profile-container {
            background: white;
            padding: 2rem 3rem;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 100%;
            overflow-x: auto;
        }
        h1 {
            margin-bottom: 1rem;
            font-weight: 800;
            font-size: 2rem;
            color: #4f46e5;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
            table-layout: fixed;
            word-wrap: break-word;
        }
        th, td {
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        th {
            background-color: #6366f1;
            color: white;
            font-weight: 600;
            width: 40%;
            white-space: nowrap;
        }
        td {
            color: #334155;
            word-break: break-word;
        }
        a.button {
            display: inline-block;
            padding: 0.6rem 1.5rem;
            background: #6366f1;
            color: white;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            margin: 0 0.5rem 0.5rem 0.5rem;
            transition: background 0.2s ease;
            text-align: center;
            user-select: none;
        }
        a.button:hover {
            background: #4f46e5;
        }
        .buttons {
            text-align: center;
        }
        @media (max-width: 600px) {
            .profile-container {
                padding: 1.5rem 1.5rem;
            }
            th, td {
                padding: 0.5rem 0.75rem;
            }
        }
    </style>
</head>
<body>

<div class="profile-container" role="main" aria-label="User profile information">
    <h1>User Profile</h1>
    <table>
        <tr><th>First Name</th><td><?php echo htmlspecialchars($user['FNAME'] ?? ''); ?></td></tr>
        <tr><th>Last Name</th><td><?php echo htmlspecialchars($user['LNAME'] ?? ''); ?></td></tr>
        <tr><th>Email</th><td><?php echo htmlspecialchars($user['EMAIL'] ?? ''); ?></td></tr>
        <tr><th>License Number</th><td><?php echo htmlspecialchars($user['LIC_NUM'] ?? ''); ?></td></tr>
        <tr><th>Phone Number</th><td><?php echo htmlspecialchars($user['PHONE_NUMBER'] ?? ''); ?></td></tr>
        <tr><th>Password Hash</th><td><?php echo htmlspecialchars($user['PASSWORD'] ?? ''); ?></td></tr>
        <tr><th>Gender</th><td><?php echo htmlspecialchars($user['GENDER'] ?? ''); ?></td></tr>
        <tr><th>Address</th><td><?php echo htmlspecialchars($user['ADDRESS'] ?? ''); ?></td></tr>
        <tr><th>Photo</th><td>
            <?php 
                if (!empty($user['PHOTO'])) {
                    echo htmlspecialchars($user['PHOTO']);
                } else {
                    echo 'No photo uploaded';
                }
            ?>
        </td></tr>
    </table>

    <div class="buttons">
        <a href="editprofile.php" class="button" aria-label="Edit Profile">Edit Profile</a>
        <a href="vehiclesdetails.php" class="button" aria-label="Back to Vehicles">Back to Vehicles</a>
        <a href="index.php" class="button" aria-label="Logout">Logout</a>
    </div>
</div>

</body>
</html>
