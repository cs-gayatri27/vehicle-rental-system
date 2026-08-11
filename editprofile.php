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
    echo "User not found.";
    exit();
}

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize input
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $lic_num = trim($_POST['lic_num'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Basic validation
    if ($fname === '') {
        $errors[] = "First Name is required.";
    }
    if ($lname === '') {
        $errors[] = "Last Name is required.";
    }
    if ($gender !== 'male' && $gender !== 'female' && $gender !== 'other') {
        $errors[] = "Please select a valid gender.";
    }

    // If no errors, update DB
    if (empty($errors)) {
        $updateStmt = $conn->prepare("
            UPDATE users SET 
            FNAME = :fname,
            LNAME = :lname,
            LIC_NUM = :lic_num,
            PHONE_NUMBER = :phone_number,
            GENDER = :gender,
            ADDRESS = :address
            WHERE EMAIL = :email
        ");

        $updateStmt->bindParam(':fname', $fname);
        $updateStmt->bindParam(':lname', $lname);
        $updateStmt->bindParam(':lic_num', $lic_num);
        $updateStmt->bindParam(':phone_number', $phone_number);
        $updateStmt->bindParam(':gender', $gender);
        $updateStmt->bindParam(':address', $address);
        $updateStmt->bindParam(':email', $email);

        if ($updateStmt->execute()) {
            $success = "Profile updated successfully.";
            // Refresh user data
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $errors[] = "Failed to update profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit Profile | DriveAway Rentals</title>
<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #f8fafc;
        margin: 0; padding: 0;
        color: #1e293b;
    }
    .container {
        max-width: 600px;
        margin: 3rem auto;
        background: #fff;
        padding: 2rem;
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 900;
        margin-bottom: 1.5rem;
        font-size: 2.5rem;
        user-select: none;
    }
    form {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    label {
        font-weight: 600;
    }
    input[type="text"],
    input[type="email"],
    textarea,
    select {
        padding: 0.5rem;
        font-size: 1rem;
        border-radius: 0.5rem;
        border: 1px solid #cbd5e1;
        resize: vertical;
        width: 100%;
        box-sizing: border-box;
    }
    textarea {
        min-height: 80px;
    }
    button {
        background: #6366f1;
        color: white;
        padding: 0.75rem;
        font-weight: 700;
        font-size: 1rem;
        border: none;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    button:hover {
        background: #4f46e5;
    }
    .messages {
        margin-bottom: 1rem;
    }
    .error {
        color: #ef4444;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .success {
        color: #22c55e;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    input[readonly] {
        background-color: #e2e8f0;
        cursor: not-allowed;
    }
    .back-link {
        display: inline-block;
        margin-bottom: 1rem;
        color: var(--primary-color, #6366f1);
        text-decoration: none;
        font-weight: 600;
        font-size: 1rem;
    }
    .back-link:hover {
        text-decoration: underline;
        color: #4f46e5;
    }
</style>
</head>
<body>

<div class="container">
    <a href="profile.php" class="back-link">&larr; Back to Profile</a>
    <h1>Edit Profile</h1>

    <div class="messages">
        <?php foreach ($errors as $error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endforeach; ?>
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
    </div>

    <form method="post" action="">
        <label for="fname">First Name *</label>
        <input type="text" id="fname" name="fname" value="<?php echo htmlspecialchars($user['FNAME'] ?? ''); ?>" required />

        <label for="lname">Last Name *</label>
        <input type="text" id="lname" name="lname" value="<?php echo htmlspecialchars($user['LNAME'] ?? ''); ?>" required />

        <label for="email">Email (readonly)</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['EMAIL'] ?? ''); ?>" readonly />

        <label for="lic_num">License Number</label>
        <input type="text" id="lic_num" name="lic_num" value="<?php echo htmlspecialchars($user['LIC_NUM'] ?? ''); ?>" />

        <label for="phone_number">Phone Number</label>
        <input type="text" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($user['PHONE_NUMBER'] ?? ''); ?>" />

        <label for="gender">Gender *</label>
        <select id="gender" name="gender" required>
            <option value="">-- Select Gender --</option>
            <option value="male" <?php if (strtolower($user['GENDER'] ?? '') === 'male') echo 'selected'; ?>>Male</option>
            <option value="female" <?php if (strtolower($user['GENDER'] ?? '') === 'female') echo 'selected'; ?>>Female</option>
            <option value="other" <?php if (strtolower($user['GENDER'] ?? '') === 'other') echo 'selected'; ?>>Other</option>
        </select>

        <label for="address">Address</label>
        <textarea id="address" name="address"><?php echo htmlspecialchars($user['ADDRESS'] ?? ''); ?></textarea>

        <button type="submit">Update Profile</button>
    </form>
</div>

</body>
</html>
