<?php
// index.php
require_once 'config.php';
$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare+ | Doctor Appointment Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #0f172a;
            line-height: 1.5;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* header */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 0;
            flex-wrap: wrap;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.8rem;
            font-weight: 700;
            color: #0f3d5e;
        }

        .logo i {
            color: #2a9d8f;
            font-size: 2.2rem;
        }

        .nav-links {
            display: flex;
            gap: 32px;
            font-weight: 500;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #1e293b;
            transition: color 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #2a9d8f;
        }

        .auth-buttons {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .user-welcome {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #2a9d8f;
            font-weight: 600;
        }

        .user-welcome i {
            font-size: 1.2rem;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #cbd5e1;
            padding: 10px 24px;
            border-radius: 40px;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .btn-primary {
            background: #2a9d8f;
            border: none;
            padding: 10px 28px;
            border-radius: 40px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: background 0.2s;
            box-shadow: 0 8px 16px -6px rgba(42, 157, 143, 0.25);
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            background: #21867a;
        }

        .btn-logout {
            background: transparent;
            border: 1px solid #dc2626;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: 600;
            color: #dc2626;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-logout:hover {
            background: #dc2626;
            color: white;
        }

        /* hero */
        .hero {
            display: flex;
            align-items: center;
            gap: 40px;
            padding: 40px 0 60px;
            flex-wrap: wrap;
        }

        .hero-content {
            flex: 1 1 400px;
        }

        .hero-content .badge {
            background: #e0f2f1;
            color: #1e7e6c;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }

        .hero-content h1 {
            font-size: 3.2rem;
            font-weight: 700;
            line-height: 1.2;
            color: #0f172a;
            margin-bottom: 24px;
        }

        .hero-content h1 span {
            color: #2a9d8f;
            border-bottom: 4px solid #cfece8;
        }

        .hero-content p {
            font-size: 1.2rem;
            color: #334155;
            max-width: 540px;
            margin-bottom: 32px;
        }

        .search-box {
            background: white;
            padding: 8px 8px 8px 24px;
            border-radius: 60px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            box-shadow: 0 20px 30px -10px rgba(0, 50, 50, 0.15);
            max-width: 700px;
        }

        .search-item {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1 1 160px;
        }

        .search-item i {
            color: #2a9d8f;
            font-size: 1.2rem;
            min-width: 20px;
        }

        .search-item select,
        .search-item input {
            border: none;
            background: transparent;
            font-size: 1rem;
            padding: 14px 0;
            outline: none;
            width: 100%;
            color: #1e293b;
            font-weight: 500;
        }

        .search-item input::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        .search-btn {
            background: #2a9d8f;
            border: none;
            color: white;
            padding: 14px 36px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.2s;
            white-space: nowrap;
        }

        .search-btn:hover {
            background: #21867a;
        }

        .hero-image {
            flex: 1 1 360px;
            background: linear-gradient(145deg, #d4f0ed, #b2e3dd);
            border-radius: 40% 60% 30% 70% / 50% 40% 60% 50%;
            padding: 20px;
            min-height: 340px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .hero-image i {
            font-size: 12rem;
            color: #1b6b5e;
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            background: white;
            padding: 32px 48px;
            border-radius: 36px;
            box-shadow: 0 20px 35px -8px rgba(0,0,0,0.05);
            margin: 40px 0 60px;
            gap: 24px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            background: #ebf9f7;
            border-radius: 50%;
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2a9d8f;
            font-size: 1.8rem;
        }

        .stat-number {
            font-weight: 700;
            font-size: 1.9rem;
            color: #0f172a;
            line-height: 1.2;
        }

        .stat-label {
            color: #475569;
        }

        .section-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0f172a;
        }

        .section-header p {
            color: #475569;
            font-size: 1.2rem;
            max-width: 680px;
            margin: 16px auto 0;
        }

        .specialties-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 30px;
            margin: 50px 0;
        }

        .specialty-card {
            background: white;
            border-radius: 30px;
            padding: 32px 16px;
            text-align: center;
            box-shadow: 0 10px 25px -8px rgba(0,0,0,0.04);
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #f0f4f9;
        }

        .specialty-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 30px 35px -12px rgba(42,157,143,0.15);
            border-color: #c0e6e0;
        }

        .specialty-icon {
            background: #ebf9f7;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.2rem;
            color: #2a9d8f;
        }

        .specialty-card h3 {
            font-size: 1.4rem;
            margin-bottom: 8px;
        }

        .specialty-card p {
            color: #64748b;
        }

        .steps {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
            margin: 60px 0 40px;
        }

        .step {
            flex: 1 1 220px;
            text-align: center;
            background: white;
            padding: 32px 20px;
            border-radius: 40px;
            box-shadow: 0 8px 18px -6px #e2e8f0;
        }

        .step-number {
            background: #2a9d8f;
            color: white;
            width: 56px;
            height: 56px;
            font-size: 1.8rem;
            font-weight: 700;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .step h3 {
            font-size: 1.5rem;
            margin-bottom: 12px;
        }

        .step p {
            color: #475569;
        }

        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin: 50px 0 30px;
        }

        .doctor-card {
            background: white;
            border-radius: 32px;
            padding: 28px 20px 24px;
            text-align: center;
            box-shadow: 0 12px 28px -10px rgba(0,80,70,0.08);
            transition: all 0.2s;
            border: 1px solid #ecfdfa;
        }

        .doctor-card:hover {
            box-shadow: 0 30px 40px -14px rgba(42,157,143,0.2);
            border-color: #c3eee7;
        }

        .doctor-img {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #d4f0ed, #b2e3dd);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: #1e6e5f;
        }

        .doctor-card h4 {
            font-size: 1.4rem;
            margin-bottom: 6px;
        }

        .doctor-spec {
            color: #2a9d8f;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .rating {
            color: #f4b740;
            font-size: 0.95rem;
            margin-bottom: 18px;
        }

        .rating span {
            color: #334155;
            margin-left: 6px;
            font-weight: 500;
        }

        .btn-small {
            background: white;
            border: 1.5px solid #cbd5e1;
            padding: 10px 22px;
            border-radius: 40px;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            transition: all 0.2s;
            width: fit-content;
            margin: 0 auto;
        }

        .btn-small:hover {
            background: #2a9d8f;
            border-color: #2a9d8f;
            color: white;
        }

        .cta-banner {
            background: linear-gradient(105deg, #0f3d5e 0%, #1b5e7a 100%);
            border-radius: 50px;
            padding: 56px 48px;
            margin: 80px 0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            color: white;
        }

        .cta-text h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .cta-text p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 500px;
        }

        .cta-btn {
            background: white;
            border: none;
            padding: 16px 42px;
            border-radius: 60px;
            font-size: 1.2rem;
            font-weight: 700;
            color: #0f3d5e;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 15px 25px -8px #082c3f;
        }

        .cta-btn:hover {
            background: #f0f9ff;
            transform: scale(1.02);
        }

        footer {
            background: white;
            padding: 48px 0 30px;
            border-radius: 50px 50px 0 0;
            margin-top: 60px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-col p {
            color: #334155;
            margin: 20px 0;
            max-width: 260px;
        }

        .social i {
            font-size: 1.5rem;
            margin-right: 20px;
            color: #64748b;
            transition: color 0.2s;
            cursor: pointer;
        }

        .social i:hover {
            color: #2a9d8f;
        }

        .footer-col h4 {
            font-size: 1.2rem;
            margin-bottom: 24px;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col li {
            margin-bottom: 14px;
        }

        .footer-col a {
            text-decoration: none;
            color: #475569;
        }

        .footer-col a:hover {
            color: #2a9d8f;
        }

        .copyright {
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 30px;
            color: #64748b;
        }

        .active {
            color: #2a9d8f !important;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- header with dynamic auth -->
    <header>
        <div class="navbar">
            <div class="logo">
                <i class="fas fa-stethoscope"></i>
                <span>MediCare+</span>
            </div>
            <div class="nav-links">
                <a href="index.php" class="active">Home</a>
                <a href="services.php">Services</a>
                <a href="timingslots.php">Time Slots</a>
                <a href="booking.php">Book Now</a>
                <a href="reviews.php">Reviews</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="auth-buttons">
                <?php if ($user): ?>
                    <span class="user-welcome">
                        <i class="fas fa-user-circle"></i> Hi, <?php echo htmlspecialchars($user['fullname']); ?>
                    </span>
                    <a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-outline"><i class="far fa-user"></i> Log in</a>
                    <a href="register.php" class="btn-primary">Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- hero section -->
    <section class="hero">
        <div class="hero-content">
            <span class="badge"><i class="fas fa-check-circle" style="margin-right: 6px;"></i>Trusted by 50k+ patients</span>
            <h1>Your health, <span>our priority</span><br>Book a doctor today</h1>
            <p>Find experienced doctors across all specialties, check real availability, and book instantly — without hassle.</p>
            
            <div class="search-box">
                <div class="search-item">
                    <i class="fas fa-map-pin"></i>
                    <input type="text" placeholder="City or zip code" value="New York">
                </div>
                <div class="search-item">
                    <i class="fas fa-user-md"></i>
                    <select>
                        <option>Any specialty</option>
                        <option>Cardiology</option>
                        <option>Dermatology</option>
                        <option>Pediatrics</option>
                        <option>Neurology</option>
                    </select>
                </div>
                <button class="search-btn" onclick="window.location.href='booking.php'"><i class="fas fa-magnifying-glass" style="margin-right: 8px;"></i>Search</button>
            </div>
        </div>
        <div class="hero-image">
            <i class="fas fa-user-doctor" style="font-size: 12rem; color: #1b6b5e;"></i>
        </div>
    </section>

    <!-- statistics -->
    <div class="stats">
        <div class="stat-item">
            <div class="stat-icon"><i class="fas fa-user-md"></i></div>
            <div><div class="stat-number">200+</div><div class="stat-label">Specialists</div></div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            <div><div class="stat-number">25k+</div><div class="stat-label">Monthly bookings</div></div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i class="fas fa-star"></i></div>
            <div><div class="stat-number">98%</div><div class="stat-label">Satisfied patients</div></div>
        </div>
        <div class="stat-item">
            <div class="stat-icon"><i class="fas fa-building"></i></div>
            <div><div class="stat-number">40+</div><div class="stat-label">Clinics</div></div>
        </div>
    </div>

    <!-- specialties -->
    <div class="section-header">
        <h2>Browse by specialty</h2>
        <p>Find the right specialist for your needs, from cardiology to dermatology and beyond.</p>
    </div>
    <div class="specialties-grid">
        <div class="specialty-card"><div class="specialty-icon"><i class="fas fa-heart-pulse"></i></div><h3>Cardiology</h3><p>Heart health</p></div>
        <div class="specialty-card"><div class="specialty-icon"><i class="fas fa-brain"></i></div><h3>Neurology</h3><p>Brain & nerves</p></div>
        <div class="specialty-card"><div class="specialty-icon"><i class="fas fa-child"></i></div><h3>Pediatrics</h3><p>Child care</p></div>
        <div class="specialty-card"><div class="specialty-icon"><i class="fas fa-bone"></i></div><h3>Orthopedics</h3><p>Bones & joints</p></div>
        <div class="specialty-card"><div class="specialty-icon"><i class="fas fa-lungs"></i></div><h3>Pulmonology</h3><p>Respiratory</p></div>
        <div class="specialty-card"><div class="specialty-icon"><i class="fas fa-eye"></i></div><h3>Ophthalmology</h3><p>Eye care</p></div>
    </div>

    <!-- how it works -->
    <div class="section-header" style="margin-top: 40px;">
        <h2>Book in three simple steps</h2>
        <p>Designed to save your time. No calls, no waiting.</p>
    </div>
    <div class="steps">
        <div class="step"><div class="step-number">1</div><h3>Search</h3><p>Find a doctor by specialty or condition.</p></div>
        <div class="step"><div class="step-number">2</div><h3>Compare</h3><p>Check profiles, ratings, and availability.</p></div>
        <div class="step"><div class="step-number">3</div><h3>Book</h3><p>Pick a time and confirm instantly.</p></div>
    </div>

    <!-- featured doctors -->
    <div class="section-header" style="margin-top: 40px;">
        <h2>Our featured specialists</h2>
        <p>Highly rated doctors, ready to see you.</p>
    </div>
    <div class="doctors-grid">
        <div class="doctor-card">
            <div class="doctor-img"><i class="fas fa-user-md"></i></div>
            <h4>Dr. Sarah Chen</h4>
            <div class="doctor-spec">Cardiologist</div>
            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span>4.9 (320 reviews)</span></div>
            <button class="btn-small" onclick="window.location.href='booking.php'">View profile</button>
        </div>
        <div class="doctor-card">
            <div class="doctor-img"><i class="fas fa-user-nurse"></i></div>
            <h4>Dr. Marcus Webb</h4>
            <div class="doctor-spec">Neurologist</div>
            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span>5.0 (148 reviews)</span></div>
            <button class="btn-small" onclick="window.location.href='booking.php'">View profile</button>
        </div>
        <div class="doctor-card">
            <div class="doctor-img"><i class="fas fa-user-doctor"></i></div>
            <h4>Dr. Aisha Kapoor</h4>
            <div class="doctor-spec">Dermatologist</div>
            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><span>5.0 (276 reviews)</span></div>
            <button class="btn-small" onclick="window.location.href='booking.php'">View profile</button>
        </div>
        <div class="doctor-card">
            <div class="doctor-img"><i class="fas fa-user-doctor"></i></div>
            <h4>Dr. James Miller</h4>
            <div class="doctor-spec">Orthopedist</div>
            <div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i><span>4.8 (194 reviews)</span></div>
            <button class="btn-small" onclick="window.location.href='booking.php'">View profile</button>
        </div>
    </div>

    <!-- call to action banner -->
    <div class="cta-banner">
        <div class="cta-text">
            <h2>Need a doctor now?</h2>
            <p>Same-day appointments available. Check real-time slots and book instantly.</p>
        </div>
        <button class="cta-btn" onclick="window.location.href='timingslots.php'">Find available doctors <i class="fas fa-arrow-right" style="margin-left: 10px;"></i></button>
    </div>

    <!-- footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <div class="logo" style="margin-bottom: 10px;"><i class="fas fa-stethoscope"></i><span>MediCare+</span></div>
                <p>Your trusted partner for seamless healthcare appointments.</p>
                <div class="social">
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-linkedin"></i>
                </div>
            </div>
            <div class="footer-col">
                <h4>Quick links</h4>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="timingslots.php">Time Slots</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>For patients</h4>
                <ul>
                    <li><a href="booking.php">Book Appointment</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Insurance</a></li>
                    <li><a href="#">Telehealth</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li><i class="fas fa-phone-alt" style="margin-right: 8px;"></i> (212) 456-7890</li>
                    <li><i class="fas fa-envelope"></i> care@medicareplus.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Health Ave, NY</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            &copy; 2025 MediCare+. All rights reserved. | <a href="#" style="color:#2a9d8f; text-decoration:none;">Privacy</a> | <a href="#" style="color:#2a9d8f; text-decoration:none;">Terms</a>
        </div>
    </footer>
</div>
</body>
</html>
