<?php
session_start();
require_once('connection.php');

if (isset($_POST['adlog'])) {
    $id = trim($_POST['adid']);
    $pass = trim($_POST['adpass']);

    if (empty($id) || empty($pass)) {
        echo '<script>alert("Please fill in both fields")</script>';
    } else {
        $stmt = $con->prepare("SELECT ADMIN_PASSWORD FROM admin WHERE ADMIN_ID = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            if ($pass === $row['ADMIN_PASSWORD']) {
                $_SESSION['admin_id'] = $id;
                echo '<script>alert("Welcome ADMINISTRATOR!")</script>';
                echo '<script>window.location.href = "admindash.php";</script>';
                exit();
            } else {
                echo '<script>alert("Incorrect password")</script>';
            }
        } else {
            echo '<script>alert("Admin ID not found")</script>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            color: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background-color: #1e293b;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(56, 221, 248, 0.3);
            width: 360px;
            padding: 40px 30px;
            text-align: center;
            color: #cbd5e1;
        }

        .login-container h2 {
            margin-bottom: 25px;
            font-size: 28px;
            color: #38bdf8;
            font-weight: 600;
        }

        .input-field {
            width: 100%;
            padding: 14px;
            margin: 14px 0;
            border-radius: 8px;
            border: 1px solid #334155;
            background-color: #0f172a;
            color: #cbd5e1;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        .input-field::placeholder {
            color: #64748b;
        }

        .input-field:focus {
            outline: none;
            border-color: #38bdf8;
            background-color: #1e293b;
            color: #f1f5f9;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            margin-top: 25px;
            background-color: #38bdf8;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            color: #0f172a;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .login-btn:hover {
            background-color: #0ea5e9;
        }

        .gohome {
            margin-top: 30px;
            font-size: 14px;
            color: #94a3b8;
        }

        .gohome a {
            color: #94a3b8;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .gohome a:hover {
            color: #38bdf8;
        }

        /* Checkbox label styling */
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: -10px;
            margin-bottom: 10px;
            font-size: 14px;
            color: #cbd5e1;
        }

        .checkbox-label input[type="checkbox"] {
            accent-color: #38bdf8;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Admin Login</h2>
    <form method="POST">
        <input class="input-field" type="text" name="adid" placeholder="Admin User ID" required>

        <input id="password" class="input-field" type="password" name="adpass" placeholder="Password" required>

        <!-- Show Password Checkbox -->
        <label class="checkbox-label">
            <input type="checkbox" id="showPassword">
            Show Password
        </label>

        <input class="login-btn" type="submit" name="adlog" value="LOGIN">
    </form>
    <div class="gohome">
        <p><a href="index.php">← Return to Home</a></p>
    </div>
</div>

<script>
    const showPasswordCheckbox = document.getElementById('showPassword');
    const passwordInput = document.getElementById('password');

    showPasswordCheckbox.addEventListener('change', function () {
        passwordInput.type = this.checked ? 'text' : 'password';
    });
</script>

</body>
</html>
