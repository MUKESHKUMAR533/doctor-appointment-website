<?php
// services.php
require_once 'config.php';
$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | MediCare+</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Copy all styles from index.php */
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

        .active {
            color: #2a9d8f !important;
            font-weight: 600;
        }

        /* page header */
        .page-header {
            text-align: center;
            margin: 48px 0 32px;
        }

        .page-header h1 {
            font-size: 3.2rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 16px;
        }

        .page-header p {
            font-size: 1.3rem;
            color: #334155;
            max-width: 750px;
            margin: 0 auto;
        }

        /* filter / search bar for services */
        .service-filter {
            background: white;
            border-radius: 70px;
            padding: 8px 8px 8px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            max-width: 700px;
            margin: 40px auto 20px;
            box-shadow: 0 12px 28px -10px rgba(0,100,80,0.15);
            border: 1px solid #ecfdfa;
        }

        .filter-input {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 2 1 240px;
        }

        .filter-input i {
            color: #2a9d8f;
            font-size: 1.2rem;
        }

        .filter-input input {
            border: none;
            padding: 16px 0;
            font-size: 1rem;
            width: 100%;
            outline: none;
            background: transparent;
            color: #1e293b;
        }

        .filter-input input::placeholder {
            color: #94a3b8;
        }

        .filter-btn {
            background: #2a9d8f;
            border: none;
            color: white;
            padding: 14px 38px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.2s;
        }

        .filter-btn:hover {
            background: #21867a;
        }

        /* services grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 32px;
            margin: 50px 0 60px;
        }

        .service-card {
            background: white;
            border-radius: 40px;
            padding: 36px 28px 32px;
            transition: all 0.25s;
            border: 1px solid #f0f5fa;
            box-shadow: 0 12px 24px -12px rgba(0,70,60,0.05);
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-8px);
            border-color: #b3e6de;
            box-shadow: 0 32px 40px -16px rgba(42,157,143,0.25);
        }

        .service-icon {
            background: #e0f7f2;
            width: 80px;
            height: 80px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.6rem;
            color: #2a9d8f;
            margin-bottom: 24px;
        }

        .service-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #0f172a;
        }

        .service-desc {
            color: #475569;
            margin-bottom: 20px;
            line-height: 1.6;
            flex: 1;
        }

        .service-meta {
            display: flex;
            gap: 20px;
            margin: 16px 0 22px;
            color: #334155;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .service-meta i {
            color: #2a9d8f;
            margin-right: 6px;
        }

        .service-btn {
            background: transparent;
            border: 1.5px solid #cbd5e1;
            border-radius: 40px;
            padding: 14px 10px;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            margin-top: 10px;
        }

        .service-btn:hover {
            background: #2a9d8f;
            border-color: #2a9d8f;
            color: white;
        }

        /* category chips */
        .category-cloud {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 16px 24px;
            margin: 30px 0 50px;
        }

        .category-chip {
            background: #ecfdfa;
            color: #1e6e5f;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.2s;
            cursor: default;
            border: 1px solid transparent;
        }

        .category-chip i {
            margin-right: 8px;
            color: #2a9d8f;
        }

        .category-chip:hover {
            background: #d0f0ea;
            border-color: #b3e0d6;
            transform: translateY(-2px);
        }

        /* service advantages */
        .service-advantages {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin: 70px 0;
            justify-content: center;
        }

        .advantage-card {
            background: white;
            flex: 1 1 220px;
            border-radius: 40px;
            padding: 38px 24px;
            text-align: center;
            box-shadow: 0 12px 22px -8px #deedeb;
        }

        .advantage-card i {
            font-size: 2.8rem;
            background: #e0f7f2;
            color: #2a9d8f;
            padding: 20px;
            border-radius: 60px;
            margin-bottom: 24px;
        }

        .advantage-card h4 {
            font-size: 1.6rem;
            margin-bottom: 12px;
        }

        .advantage-card p {
            color: #475569;
        }

        /* banner */
        .specialty-banner {
            background: linear-gradient(115deg, #ebfaf7, #d1f0ea);
            border-radius: 60px;
            padding: 56px 48px;
            margin: 50px 0 70px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        .banner-text h2 {
            font-size: 2.4rem;
            color: #0f3d5e;
            margin-bottom: 12px;
        }

        .banner-text p {
            font-size: 1.2rem;
            color: #1e5f53;
            max-width: 500px;
        }

        .banner-btn {
            background: #0f3d5e;
            border: none;
            padding: 16px 44px;
            border-radius: 60px;
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
            box-shadow: 0 16px 20px -10px #0a334b;
            transition: 0.2s;
        }

        .banner-btn:hover {
            background: #1b5577;
            transform: scale(1.02);
        }

        /* footer */
        footer {
            background: white;
            padding: 48px 0 30px;
            border-radius: 60px 60px 0 0;
            margin-top: 70px;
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
                <a href="index.php">Home</a>
                <a href="services.php" class="active">Services</a>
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

    <!-- page title -->
    <div class="page-header">
        <h1>Medical services & specialties</h1>
        <p>Comprehensive care across all major branches of medicine. Find the right specialist for your needs.</p>
    </div>

    <!-- search/filter bar -->
    <div class="service-filter">
        <div class="filter-input">
            <i class="fas fa-magnifying-glass"></i>
            <input type="text" placeholder="Search services (e.g. cardiology, dermatology...)">
        </div>
        <button class="filter-btn">Browse</button>
    </div>

    <!-- popular categories chips -->
    <div class="category-cloud">
        <span class="category-chip"><i class="fas fa-heart-pulse"></i>Cardiology</span>
        <span class="category-chip"><i class="fas fa-brain"></i>Neurology</span>
        <span class="category-chip"><i class="fas fa-lungs"></i>Pulmonology</span>
        <span class="category-chip"><i class="fas fa-bone"></i>Orthopedics</span>
        <span class="category-chip"><i class="fas fa-child"></i>Pediatrics</span>
        <span class="category-chip"><i class="fas fa-eye"></i>Ophthalmology</span>
        <span class="category-chip"><i class="fas fa-tooth"></i>Dentistry</span>
        <span class="category-chip"><i class="fas fa-stethoscope"></i>General</span>
    </div>

    <!-- main services grid -->
    <div class="services-grid">
        <!-- cardiology -->
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-heart-pulse"></i></div>
            <h3>Cardiology</h3>
            <div class="service-desc">Expert care for heart conditions, hypertension, and vascular health. Stress tests, echocardiograms, and consultations.</div>
            <div class="service-meta"><span><i class="fas fa-user-md"></i> 18 specialists</span><span><i class="fas fa-clock"></i> next avail. today</span></div>
            <button class="service-btn" onclick="window.location.href='booking.php'">Find a cardiologist</button>
        </div>

        <!-- neurology -->
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-brain"></i></div>
            <h3>Neurology</h3>
            <div class="service-desc">Disorders of the brain, spine, and nerves. Migraine, epilepsy, stroke recovery, and neuromuscular care.</div>
            <div class="service-meta"><span><i class="fas fa-user-md"></i> 12 specialists</span><span><i class="fas fa-clock"></i> next avail. tomorrow</span></div>
            <button class="service-btn" onclick="window.location.href='booking.php'">Find a neurologist</button>
        </div>

        <!-- pediatrics -->
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-child"></i></div>
            <h3>Pediatrics</h3>
            <div class="service-desc">Complete health care for infants, children, and adolescents. Routine checkups, vaccinations, and development tracking.</div>
            <div class="service-meta"><span><i class="fas fa-user-md"></i> 22 specialists</span><span><i class="fas fa-clock"></i> next avail. today</span></div>
            <button class="service-btn" onclick="window.location.href='booking.php'">Find a pediatrician</button>
        </div>

        <!-- dermatology -->
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-hand"></i></div>
            <h3>Dermatology</h3>
            <div class="service-desc">Skin, hair, and nail conditions. Acne, eczema, skin cancer screenings, and cosmetic procedures.</div>
            <div class="service-meta"><span><i class="fas fa-user-md"></i> 15 specialists</span><span><i class="fas fa-clock"></i> next avail. today</span></div>
            <button class="service-btn" onclick="window.location.href='booking.php'">Find a dermatologist</button>
        </div>

        <!-- orthopedics -->
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-bone"></i></div>
            <h3>Orthopedics</h3>
            <div class="service-desc">Bone, joint, and muscle care. Sports injuries, arthritis, joint replacement, and fracture management.</div>
            <div class="service-meta"><span><i class="fas fa-user-md"></i> 14 specialists</span><span><i class="fas fa-clock"></i> next avail. today</span></div>
            <button class="service-btn" onclick="window.location.href='booking.php'">Find an orthopedist</button>
        </div>

        <!-- ophthalmology -->
        <div class="service-card">
            <div class="service-icon"><i class="fas fa-eye"></i></div>
            <h3>Ophthalmology</h3>
            <div class="service-desc">Eye exams, cataract surgery, glaucoma treatment, and retinal disorders. Laser vision correction available.</div>
            <div class="service-meta"><span><i class="fas fa-user-md"></i> 9 specialists</span><span><i class="fas fa-clock"></i> next avail. tomorrow</span></div>
            <button class="service-btn" onclick="window.location.href='booking.php'">Find an eye doctor</button>
        </div>
    </div>

    <!-- banner -->
    <div class="specialty-banner">
        <div class="banner-text">
            <h2>Need a different specialty?</h2>
            <p>We cover 40+ areas — from endocrinology to rheumatology. Just search or ask us.</p>
        </div>
        <button class="banner-btn" onclick="window.location.href='contact.php'">Contact us <i class="fas fa-arrow-right" style="margin-left: 8px;"></i></button>
    </div>

    <!-- advantages -->
    <div style="text-align: center; margin: 40px 0 20px;">
        <h2 style="font-size: 2.4rem;">Why book through MediCare+</h2>
        <p style="color: #475569; font-size: 1.2rem;">Designed to make your healthcare journey smooth</p>
    </div>
    <div class="service-advantages">
        <div class="advantage-card"><i class="fas fa-calendar-check"></i><h4>Instant booking</h4><p>Real-time slots, no phone tag.</p></div>
        <div class="advantage-card"><i class="fas fa-notes-medical"></i><h4>Detailed profiles</h4><p>Read reviews, check experience.</p></div>
        <div class="advantage-card"><i class="fas fa-shield"></i><h4>Verified doctors</h4><p>All credentials are checked.</p></div>
        <div class="advantage-card"><i class="fas fa-headset"></i><h4>24/7 support</h4><p>We're here to help anytime.</p></div>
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
