<?php
require_once('connection.php'); // Make sure this sets up $conn as your PDO connection

if (isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $pass = $_POST['pass'] ?? '';

    if (empty($email) || empty($pass)) {
        $error_message = "Please fill in all fields.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE EMAIL = :email LIMIT 1");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $db_password = $row['PASSWORD'];
                if (md5($pass) === $db_password) {
                    session_start();
                    $_SESSION['email'] = $email;
                    header("Location: vehiclesdetails.php");
                    exit();
                } else {
                    $error_message = "Incorrect password";
                }
            } else {
                $error_message = "Email not found";
            }
        } catch (PDOException $e) {
            $error_message = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>DriveAway Rentals</title>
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
            line-height: 1.6;
            color: var(--text-dark);
            background: var(--secondary-color);
            min-height: 100vh;
            display: grid;
            grid-template-rows: auto 1fr auto;
        }

        /* Header Styles */
        header {
            background: white;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 2rem;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary-color);
            text-decoration: none;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: var(--text-light);
            font-weight: 500;
            transition: color 0.2s ease;
            position: relative;
        }

        nav a:hover {
            color: var(--primary-color);
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: width 0.2s ease;
        }

        nav a:hover::after {
            width: 100%;
        }

        .cta-btn {
            background: var(--primary-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .cta-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        /* Main Content Grid */
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 4rem;
            align-items: start;
        }

        .hero-section {
            display: grid;
            gap: 2rem;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1.1;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
        }

        .hero-content p {
            font-size: 1.25rem;
            color: var(--text-light);
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
            margin-bottom: 2rem;
        }

        .btn-secondary {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-1px);
        }

        /* Login Form Card */
        .login-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            position: sticky;
            top: 6rem;
            z-index: 10;
        }

        .login-card h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: border-color 0.2s ease;
            background: white;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .form-input::placeholder {
            color: var(--text-light);
        }

        .login-btn {
            width: 100%;
            background: var(--primary-color);
            color: white;
            padding: 0.875rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 1rem;
        }

        .login-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .form-footer {
            text-align: center;
            color: var(--text-light);
        }

        .form-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        /* FAQ Accordion */
        section.faq-section {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            max-width: 600px;
            margin-top: 0;
        }

        section.faq-section h2 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .faq-item {
            border-bottom: 1px solid var(--border-color);
        }

        .faq-question {
            cursor: pointer;
            padding: 1rem 0;
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-question:hover {
            color: var(--primary-color);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            color: var(--text-light);
            padding-left: 1rem;
        }

        .faq-item.active .faq-answer {
            max-height: 300px; /* enough height to show answer */
            padding-top: 0.5rem;
            padding-bottom: 1rem;
        }

        .faq-icon {
            font-weight: bold;
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }

        /* Footer */
        footer {
            background: var(--text-dark);
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-container {
                grid-template-columns: 1fr;
                gap: 1rem;
                text-align: center;
            }

            nav ul {
                justify-content: center;
                flex-wrap: wrap;
                gap: 1rem;
            }

            main {
                grid-template-columns: 1fr;
                gap: 2rem;
                padding: 2rem 1rem;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-actions {
                flex-direction: column;
                align-items: stretch;
                margin-bottom: 1.5rem;
            }

            .login-card {
                position: static;
            }

            section.faq-section {
                max-width: 100%;
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .header-container {
                padding: 1rem;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .login-card {
                padding: 1.5rem;
            }
        }
     </style>
</head>
<body>

<?php if (isset($error_message)): ?>
<script>alert('<?php echo htmlspecialchars($error_message, ENT_QUOTES); ?>');</script>
<?php endif; ?>

<header>
    <div class="header-container">
        <a href="#" class="logo">DriveAway</a>
        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="aboutus.html">About</a></li>
                <li><a href="service.php">Services</a></li>
                <li><a href="contactus.html">Contact</a></li>
            </ul>
        </nav>
        <a href="adminlogin.php" class="cta-btn">Admin Login</a>
    </div>
</header>

<main>
    <div class="hero-section">
        <div class="hero-content">
            <h1>Find Your Perfect Ride</h1>
            <p>Welcome to DriveAway Rentals — where luxury meets convenience. Choose from our premium fleet of vehicles and experience the road like never before.</p>
            <div class="hero-actions">
                <a href="register.php" class="cta-btn">Get Started</a>
                <a href="service.php" class="btn-secondary">View Fleet</a>
            </div>

            <section class="faq-section">
    <h2>Frequently Asked Questions</h2>

    <div class="faq-item">
        <div class="faq-question">
            How do I book a vehicle?
            <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
            You can browse our fleet and register for an account to start booking your preferred vehicle.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            What payment methods do you accept?
            <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
            We accept major credit/debit cards and online payment gateways for your convenience.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            Can I cancel or modify my booking?
            <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
            Yes, you can manage your bookings from your account dashboard subject to our cancellation policy.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            What should I do if I forget my password?
            <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
            Click the "Forgot your password?" link on the login form to reset your password via email.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            Are there any mileage limits on rentals?
            <span class="faq-icon">+</span>
        </div>
        <div class="faq-answer">
            Yes, each vehicle has specific mileage limits which are detailed during the booking process.
        </div>
    </div>
</section>

        </div>
    </div>

    <div class="login-card">
        <h2>Welcome Back</h2>
        <form method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="pass" class="form-input" placeholder="Enter your password" required>
            </div>

            <!-- Added show password checkbox without changing layout -->
            <div class="form-group" style="margin-top: -10px; margin-bottom: 15px;">
                <input type="checkbox" id="showPassword" style="vertical-align: middle;">
                <label for="showPassword" style="cursor: pointer;">Show Password</label>
            </div>

            <div style="text-align: right; margin-bottom: 1rem;">
                <a href="forgot_password.php" style="color: var(--primary-color); text-decoration: none; font-size: 0.9rem;">Forgot your password?</a>
            </div>
            <button type="submit" name="login" class="login-btn">Sign In</button>
        </form>
        <div class="form-footer">
            <p>Don't have an account? <a href="register.php">Create one here</a></p>
        </div>
    </div>
</main>

<footer>
    &copy; <?php echo date("Y"); ?> DriveAway Rentals. All rights reserved.
</footer>

<script>
    // FAQ accordion toggle
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const faqItem = question.parentElement;
            faqItem.classList.toggle('active');
        });
    });

    // Show Password toggle — minimal and only JS
    document.getElementById('showPassword').addEventListener('change', function() {
        const passInput = document.getElementById('password');
        passInput.type = this.checked ? 'text' : 'password';
    });
</script>

</body>
</html>