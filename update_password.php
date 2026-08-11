<?php
session_start();
require_once('connection.php');

$success = false;
$message = '';

// Redirect if user didn't come from forgot_password.php
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($password) || empty($confirm_password)) {
        $message = "Please fill both password fields.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $updated = $stmt->execute([$hashed_password, $_SESSION['reset_email']]);

        if ($updated) {
            unset($_SESSION['reset_email']);
            $success = true;
        } else {
            $message = "Failed to update password. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .update-container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 360px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 12px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1em;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 1em;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
        }
        .message {
            color: red;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .success {
            color: green;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .checkbox-container {
            text-align: left;
            margin-bottom: 20px;
        }
        .checkbox-container input {
            margin-right: 5px;
        }
        .home-link {
            margin-top: 20px;
            display: inline-block;
            text-decoration: none;
            background-color: #4f46e5;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
        }
        .home-link:hover {
            background-color: #4f46e5;
        }
    </style>
</head>
<body>
    <div class="update-container">
        <?php if ($success): ?>
            <div class="success">Your Password has been changed.</div>
            <a class="home-link" href="index.php">Go to Home</a>
        <?php else: ?>
            <h2>Set New Password</h2>
            <?php if ($message): ?>
                <div class="message"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="post" action="">
                <input type="password" name="password" id="password" placeholder="New Password" required />
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required />

                <div class="checkbox-container">
                    <label><input type="checkbox" id="showPassword" onclick="togglePassword()"> Show Password</label>
                </div>

                <button type="submit">Update Password</button>
            </form>
        <?php endif; ?>
    </div>

    <script>
        function togglePassword() {
            const pass = document.getElementById('password');
            const confirmPass = document.getElementById('confirm_password');
            const isVisible = pass.type === 'text';
            pass.type = confirmPass.type = isVisible ? 'password' : 'text';
        }
    </script>
</body>
</html>
