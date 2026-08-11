<?php
if (isset($_POST['regs'])) {
  // Connect to your database
  require_once('connection.php');

  $fullname = $_POST['fullname'];
  $email = $_POST['email'];
  $license = $_POST['lic'];
  $phone = $_POST['ph'];
  $address = $_POST['address']; // Added address variable
  $pass = $_POST['pass'];
  $cpass = $_POST['cpass'];
  $gender = $_POST['gender'];

  // Split full name into first and last name
  $name_parts = explode(' ', trim($fullname), 2);
  $fname = $name_parts[0];
  $lname = isset($name_parts[1]) ? $name_parts[1] : '';

  // Basic server-side checks (you can expand this!)
  if ($pass !== $cpass) {
    echo "<script>alert('Passwords do not match');</script>";
  } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $pass)) {
    echo "<script>alert('Password does not meet requirements');</script>";
  } else {
    // Hash password for security
    $hashed = md5($pass);

    // Insert into database using correct column names, added ADDRESS column
    $query = "INSERT INTO users (FNAME, LNAME, EMAIL, LIC_NUM, PHONE_NUMBER, ADDRESS, PASSWORD, GENDER)
              VALUES ('$fname','$lname','$email','$license','$phone','$address','$hashed','$gender')";
    $result = mysqli_query($con, $query);

    if ($result) {
      echo "<script>
              alert('Registration successful! Redirecting to login page...');
              window.location.href = 'index.php'; // or 'login.php' if separate login page
            </script>";
    } else {
      echo "<script>alert('Registration failed. Please try again.');</script>";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>DriveAway Rentals | Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    /* Modern CSS Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary-color: #6366f1;
      --primary-dark: #4f46e5;
      --secondary-color: #f8fafc;
      --text-dark: #1e293b;
      --text-light: #64748b;
      --border-color: #e2e8f0;
      --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
      --gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: var(--secondary-color);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }

    .container {
      background: white;
      padding: 3rem;
      border-radius: 1rem;
      box-shadow: var(--shadow-lg);
      max-width: 500px;
      width: 100%;
      border: 1px solid var(--border-color);
    }

    .container h2 {
      text-align: center;
      margin-bottom: 2rem;
      font-size: 1.875rem;
      font-weight: 700;
      color: var(--primary-color);
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: var(--text-dark);
    }

    .form-input {
      width: 100%;
      padding: 0.875rem 1rem;
      border: 2px solid var(--border-color);
      border-radius: 0.5rem;
      font-size: 1rem;
      transition: border-color 0.2s ease;
      background: white;
      font-family: inherit;
    }

    .form-input:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .form-input::placeholder {
      color: var(--text-light);
    }

    .gender-options {
      display: flex;
      gap: 1.5rem;
      margin-top: 0.5rem;
    }

    .gender-options label {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 500;
      cursor: pointer;
    }

    .gender-options input[type="radio"] {
      width: auto;
      margin: 0;
    }

    .btn {
      width: 100%;
      padding: 0.875rem;
      background: var(--primary-color);
      color: white;
      border: none;
      border-radius: 0.5rem;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      margin-top: 1rem;
    }

    .btn:hover {
      background: var(--primary-dark);
      transform: translateY(-1px);
      box-shadow: var(--shadow);
    }

    .login-link {
      text-align: center;
      margin-top: 1.5rem;
      color: var(--text-light);
    }

    .login-link a {
      color: var(--primary-color);
      text-decoration: none;
      font-weight: 500;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    .home-link {
      text-align: center;
      margin-top: 1rem;
    }

    .home-link a {
      color: var(--primary-color);
      text-decoration: none;
      font-weight: 500;
      font-size: 0.875rem;
    }

    .home-link a:hover {
      text-decoration: underline;
    }

    footer {
      text-align: center;
      margin-top: 2rem;
      font-size: 0.875rem;
      color: var(--text-light);
    }

    @media(max-width: 600px) {
      .container {
        padding: 2rem;
        margin: 1rem;
      }

      .gender-options {
        flex-direction: column;
        gap: 0.75rem;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Create Your DriveAway Account</h2>
  <form action="register.php" method="POST">

    <div class="form-group">
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" name="fullname" class="form-input" placeholder="Enter your full name" required />
    </div>

    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email address" required />
    </div>

    <div class="form-group">
      <label for="lic">License Number</label>
      <input type="text" id="lic" name="lic" class="form-input" placeholder="Enter your license number" required />
    </div>

    <div class="form-group">
      <label for="ph">Phone Number</label>
      <input type="tel" id="ph" name="ph" class="form-input" placeholder="Enter your phone number" maxlength="10" onkeypress="return onlyNumberKey(event)" required />
    </div>

    <!-- Added Address field -->
    <div class="form-group">
      <label for="address">Address</label>
      <input type="text" id="address" name="address" class="form-input" placeholder="Enter your address" required />
    </div>

    <div class="form-group">
      <label for="pass">Password</label>
      <input type="password" id="pass" name="pass" class="form-input" placeholder="Create a strong password" required />
    </div>

    <div class="form-group">
      <label for="cpass">Confirm Password</label>
      <input type="password" id="cpass" name="cpass" class="form-input" placeholder="Confirm your password" required />
    </div>

    <!-- Show Password checkbox -->
    <div class="form-group">
      <label><input type="checkbox" id="showPassword" /> Show Password</label>
    </div>

    <div class="form-group">
      <label>Gender</label>
      <div class="gender-options">
        <label><input type="radio" name="gender" value="male" required /> Male</label>
        <label><input type="radio" name="gender" value="female" required /> Female</label>
      </div>
    </div>

    <button type="submit" class="btn" name="regs">Create Account</button>
  </form>
  
  <div class="login-link">
    <p>Already have an account? <a href="index.php">Sign in here</a></p>
  </div>
  
  <div class="home-link">
    <a href="index.php">← Back to Home</a>
  </div>
  
  <footer>&copy; <?php echo date("Y"); ?> DriveAway Rentals</footer>
</div>

<script>
  function onlyNumberKey(evt) {
    const code = evt.which || evt.keyCode;
    return !(code < 48 || code > 57);
  }

  // Show Password toggle
  document.getElementById('showPassword').addEventListener('change', function() {
    const passInput = document.getElementById('pass');
    const cpassInput = document.getElementById('cpass');
    if (this.checked) {
      passInput.type = 'text';
      cpassInput.type = 'text';
    } else {
      passInput.type = 'password';
      cpassInput.type = 'password';
    }
  });

  document.querySelector("form").addEventListener("submit", function (e) {
    const pass = document.getElementById("pass").value;
    const confirmPass = document.getElementById("cpass").value;

    const validLength = pass.length >= 8;
    const hasUpper = /[A-Z]/.test(pass);
    const hasLower = /[a-z]/.test(pass);
    const hasDigit = /\d/.test(pass);
    const matches = pass === confirmPass;

    if (!validLength || !hasUpper || !hasLower || !hasDigit || !matches) {
      e.preventDefault();
      let message = "Password must meet the following rules:\n";
      if (!validLength) message += "- At least 8 characters\n";
      if (!hasUpper) message += "- At least one uppercase letter\n";
      if (!hasLower) message += "- At least one lowercase letter\n";
      if (!hasDigit) message += "- At least one number\n";
      if (!matches) message += "- Passwords do not match";
      alert(message);
    }
  });
</script>
</body>
</html>
