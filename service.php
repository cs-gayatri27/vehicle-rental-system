<?php
// service.php - complete, self-contained file
// Make sure connection.php creates a PDO $conn
include 'connection.php';

try {
    // Fetch services
    $stmt = $conn->prepare("SELECT name, description, icon FROM services");
    $stmt->execute();
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$services) {
        $services = [
            ["name" => "Car Rentals", "description" => "Choose from a variety of cars for your business trips, vacations, or city rides at affordable rates.", "icon" => "fa-car"],
            ["name" => "Scooter Rentals", "description" => "Perfect for quick city commutes and short trips with fuel efficiency and convenience.", "icon" => "fa-motorcycle"],
            ["name" => "Bike Rentals", "description" => "Enjoy adventurous rides and eco-friendly travel with our well-maintained bicycles.", "icon" => "fa-bicycle"],
        ];
    }
} catch (PDOException $e) {
    // Fallback default services on error
    $services = [
        ["name" => "Car Rentals", "description" => "Choose from a variety of cars for your business trips, vacations, or city rides at affordable rates.", "icon" => "fa-car"],
        ["name" => "Scooter Rentals", "description" => "Perfect for quick city commutes and short trips with fuel efficiency and convenience.", "icon" => "fa-motorcycle"],
        ["name" => "Bike Rentals", "description" => "Enjoy adventurous rides and eco-friendly travel with our well-maintained bicycles.", "icon" => "fa-bicycle"],
    ];
    // error_log($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Services | DriveAway Rentals</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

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
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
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
            user-select: none;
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

        /* Hero Section */
        .hero-section {
            background: var(--gradient);
            padding: 4rem 2rem;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .hero-content h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 900;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-content p {
            font-size: clamp(1rem, 3vw, 1.25rem);
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        /* Services Section */
        .services-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 2rem;
        }

        .services-title {
            text-align: center;
            font-size: clamp(1.75rem, 4vw, 2.25rem);
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 3rem;
            position: relative;
        }

        .services-title::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 50%;
            transform: translateX(-50%);
            width: 4rem;
            height: 3px;
            background: var(--gradient);
            border-radius: 2px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .service-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            position: relative;
        }

        .service-card:hover {
            transform: translateY(-0.5rem);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .service-icon {
            position: relative;
            overflow: hidden;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--secondary-color);
        }

        .service-icon i {
            font-size: 4rem;
            color: var(--primary-color);
            transition: transform 0.3s ease;
        }

        .service-card:hover .service-icon i {
            transform: scale(1.1);
        }

        .service-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(99, 102, 241, 0.9), rgba(79, 70, 229, 0.9));
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.125rem;
        }

        .service-card:hover .service-overlay {
            opacity: 1;
        }

        .service-info {
            padding: 1.5rem;
            text-align: center;
        }

        .service-info h3 {
            color: var(--primary-color);
            font-size: 1.375rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .service-info p {
            color: var(--text-light);
            font-size: 0.875rem;
            line-height: 1.6;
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
        @media (max-width: 1024px) {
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

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }

            .services-section {
                margin: 3rem auto;
                padding: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .header-container {
                padding: 1rem;
            }

            .hero-section {
                padding: 3rem 1rem;
            }

            .hero-content h1 {
                font-size: clamp(2rem, 4vw, 3rem);
            }

            .hero-content p {
                font-size: 1rem;
            }

            .services-section {
                margin: 2rem auto;
                padding: 1rem;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .services-title {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 480px) {
            .header-container {
                padding: 0.75rem;
            }

            .hero-section {
                padding: 2rem 1rem;
            }

            .hero-content h1 {
                font-size: clamp(1.75rem, 3vw, 2.5rem);
            }

            .hero-content p {
                font-size: 0.9rem;
            }

            .services-section {
                padding: 1rem;
            }

            .service-card {
                padding: 1rem;
                min-height: 180px;
            }

            .service-icon {
                height: 150px;
            }

            .service-icon i {
                font-size: 3rem;
            }

            .service-info h3 {
                font-size: 1.25rem;
            }

            .service-info p {
                font-size: 0.85rem;
            }

            .services-title {
                font-size: 1.5rem;
            }
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                color: black;
            }

            header, footer {
                background: white !important;
                color: black !important;
                -webkit-print-color-adjust: exact;
            }

            .cta-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">DriveAway</a>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="aboutus.html">About</a></li>
                    <li><a href="service.php">Services</a></li>
                    <li><a href="contactus.html">Contact</a></li>
                </ul>
            </nav>
            <div>
                <a href="adminlogin.php" class="cta-btn" >Admin Login</a>
            </div>
        </div>
    </header>

    <main>
        <div class="hero-section">
            <div class="hero-content">
                <h1>Our Services</h1>
                <p>We provide top-quality vehicle rental services to make your journey comfortable, safe, and convenient.</p>
            </div>
        </div>
        <section class="services-section">
            <h2 class="services-title">Explore Our Offerings</h2>
            <div class="services-grid" role="list">
                <?php foreach ($services as $service): ?>
                    <article class="service-card" role="listitem" aria-labelledby="svc-<?php echo htmlspecialchars(str_replace(' ', '-', strtolower($service['name']))); ?>">
                        <div class="service-icon">
                            <i class="fa-solid <?php echo htmlspecialchars($service['icon']); ?>" aria-hidden="true"></i>
                            <div class="service-overlay">
                                <?php echo htmlspecialchars($service['name']); ?>
                            </div>
                        </div>
                        <div class="service-info">
                            <h3 id="svc-<?php echo htmlspecialchars(str_replace(' ', '-', strtolower($service['name']))); ?>"><?php echo htmlspecialchars($service['name']); ?></h3>
                            <p><?php echo htmlspecialchars($service['description']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer>
        &copy; <?php echo date("Y"); ?> DriveAway Rentals. All rights reserved.
    </footer>
</body>
</html>