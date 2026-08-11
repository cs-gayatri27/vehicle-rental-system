<?php
session_start();
require_once('connection.php');  // Your DB connection file

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_SESSION['email'];
    $feedback_date = $_POST['feedback_date'] ?? '';
    $message = trim($_POST['message'] ?? '');
    $rating = intval($_POST['rating'] ?? 0);

    // Validate inputs
    if (empty($feedback_date) || empty($message) || $rating < 1 || $rating > 5) {
        $errorMessage = "Please fill all fields correctly.";
    } else {
        $stmt = $con->prepare("INSERT INTO feedback (EMAIL, feedback_date, COMMENT, RATING) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            $errorMessage = "Database error: " . $con->error;
        } else {
            $stmt->bind_param("sssi", $email, $feedback_date, $message, $rating);
            if ($stmt->execute()) {
                $successMessage = "Thank you for your feedback!";
                $_POST = []; // Clear POST data after successful submission
            } else {
                $errorMessage = "Error saving feedback: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Feedback</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f6f8;
      color: #333;
    }
    .container {
      max-width: 600px;
      margin: 60px auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.08);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #007bff;
    }
    label {
      font-weight: 600;
      margin-bottom: 8px;
      display: block;
    }
    input[type="text"],
    textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      background-color: #f9f9f9;
    }
    textarea {
      resize: none;
    }
    .rating-stars {
      display: flex;
      gap: 8px;
      margin-bottom: 20px;
      cursor: pointer;
    }
    .star {
      font-size: 28px;
      color: #ccc;
      transition: color 0.3s;
    }
    .star.selected,
    .star:hover,
    .star:hover ~ .star {
      color: #f39c12;
    }
    .btn {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-bottom: 10px;
    }
    .submit-btn {
      background-color: #007bff;
      color: #fff;
    }
    .submit-btn:hover {
      background-color: #0056b3;
    }
    .back-btn {
      background-color: #007bff;
      color: white;
    }
    .back-btn:hover {
      background-color: #5a6268;
    }
    .message {
      text-align: center;
      margin-bottom: 20px;
      font-weight: 600;
    }
    .error {
      color: #d9534f;
    }
    .success {
      color: #28a745;
    }
    @media (max-width: 600px) {
      .container {
        margin: 20px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>We Value Your Feedback</h2>

    <?php if ($errorMessage): ?>
      <p class="message error"><?= htmlspecialchars($errorMessage) ?></p>
    <?php elseif ($successMessage): ?>
      <p class="message success"><?= htmlspecialchars($successMessage) ?></p>
    <?php endif; ?>

    <form action="" method="POST">
      <label for="feedback_date">Date</label>
      <input
        type="text"
        id="feedback_date"
        name="feedback_date"
        readonly
        value="<?= htmlspecialchars($_POST['feedback_date'] ?? (new DateTime())->format('Y-m-d')) ?>"
      />

      <label for="message">Your Feedback</label>
      <textarea
        id="message"
        name="message"
        rows="5"
        placeholder="Write your feedback here..."
        required
      ><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>

      <label>Your Rating</label>
      <div class="rating-stars" id="ratingStars">
        <?php
          $selectedRating = intval($_POST['rating'] ?? 0);
          for ($i = 1; $i <= 5; $i++) {
              $class = ($i <= $selectedRating) ? 'star selected' : 'star';
              echo "<span class=\"$class\" data-value=\"$i\">&#9733;</span>";
          }
        ?>
      </div>
      <input
        type="hidden"
        name="rating"
        id="ratingInput"
        required
        value="<?= htmlspecialchars($_POST['rating'] ?? '') ?>"
      />

      <button type="submit" class="btn submit-btn">Submit Feedback</button>
    </form>

    <form action="vehiclesdetails.php" method="get">
      <button type="submit" class="btn back-btn">← Back to Vehicles </button>
    </form>
  </div>

  <script>
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('ratingInput');

    stars.forEach(star => {
      star.addEventListener('click', () => {
        const ratingValue = star.getAttribute('data-value');
        ratingInput.value = ratingValue;

        stars.forEach(s => s.classList.remove('selected'));
        for (let i = 0; i < ratingValue; i++) {
          stars[i].classList.add('selected');
        }
      });
    });
  </script>

</body>
</html>
