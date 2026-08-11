<?php
require_once("connection.php");
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_SESSION['email'];
    $message = mysqli_real_escape_string($con, $_POST['message']);

    if (empty($message)) {
        $error = "Please enter your feedback before submitting.";
    } else {
        $query = "INSERT INTO feedback (EMAIL, COMMENT) VALUES ('$email', '$message')";
        $result = mysqli_query($con, $query);

        if ($result) {
            $success = "Thank you for your feedback!";
        } else {
            $error = "Failed to submit feedback. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submit Feedback</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f4f6f8;
      color: #333;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .feedback-result {
      background: #fff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 400px;
    }

    .feedback-result h2 {
      color: #007bff;
      margin-bottom: 20px;
    }

    .feedback-result p {
      font-size: 16px;
      margin-bottom: 20px;
    }

    .success {
      color: #28a745;
    }

    .error {
      color: #dc3545;
    }

    .redirect-msg {
      font-size: 14px;
      color: #555;
    }
  </style>
</head>
<body>

<div class="feedback-result">
  <h2>Feedback Status</h2>

  <?php if (isset($success)): ?>
    <p class="success"><?= htmlspecialchars($success) ?></p>
    <p class="redirect-msg">Redirecting to your FeedBack...</p>
    <script>
      setTimeout(function() {
        window.location.href = "userfeedback.php";
      }, 2500);
    </script>
  <?php elseif (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <p><a href="userfeedback.php">Go back to feedback form</a></p>
  <?php endif; ?>
</div>

</body>
</html>
