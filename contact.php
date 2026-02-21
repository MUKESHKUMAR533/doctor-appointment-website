<?php
// contact.php
require_once 'config.php';
$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | MediCare+</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Copy navbar styles from index.php */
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
            max-width: 600px;
            margin: 0 auto;
        }

        /* contact grid */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin: 50px 0 60px;
        }

        .contact-info {
            background: white;
            border-radius: 40px;
            padding: 40px;
            box-shadow: 0 20px 35px -10px rgba(42,157,143,0.1);
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-icon {
            width: 60px;
            height: 60px;
            background: #e0f7f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #2a9d8f;
        }

        .info-text h3 {
            font-size: 1.3rem;
            margin-bottom: 8px;
            color: #0f3d5e;
        }

        .info-text p {
            color: #475569;
            line-height: 1.6;
        }

        .social-links {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .social-links a {
            width: 50px;
            height: 50px;
            background: #ecfdfa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2a9d8f;
            font-size: 1.5rem;
            transition: 0.2s;
        }

        .social-links a:hover {
            background: #2a9d8f;
            color: white;
        }

        .contact-form {
            background: white;
            border-radius: 40px;
            padding: 40px;
            box-shadow: 0 20px 35px -10px rgba(42,157,143,0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #334155;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 30px;
            font-size: 1rem;
            transition: 0.2s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2a9d8f;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .submit-btn {
            background: #2a9d8f;
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            width: 100%;
        }

        .submit-btn:hover {
            background: #21867a;
        }

        .map-container {
            background: #e0f7f2;
            border-radius: 40px;
            padding: 40px;
            text-align: center;
            margin: 40px 0;
        }

        .map-placeholder {
            background: white;
            border-radius: 30px;
            padding: 60px;
            color: #64748b;
        }

        .map-placeholder i {
            font-size: 4rem;
            color: #2a9d8f;
            margin-bottom: 20px;
        }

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

        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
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
                <a href="services.php">Services</a>
                <a href="timingslots.php">Time Slots</a>
                <a href="booking.php">Book Now</a>
                <a href="reviews.php">Reviews</a>
                <a href="contact.php" class="active">Contact</a>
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

    <!-- page header -->
    <div class="page-header">
        <h1>Get in touch</h1>
        <p>We're here to help. Reach out with any questions or concerns.</p>
    </div>

    <!-- contact grid -->
    <div class="contact-grid">
        <!-- contact info -->
        <div class="contact-info">
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="info-text">
                    <h3>Visit us</h3>
                    <p>123 Health Avenue<br>Medical District<br>New York, NY 10001</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                <div class="info-text">
                    <h3>Call us</h3>
                    <p>Main: (212) 456-7890<br>Appointments: (212) 456-7891<br>24/7 Support: (212) 456-7899</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <div class="info-text">
                    <h3>Email us</h3>
                    <p>General: info@medicareplus.com<br>Support: support@medicareplus.com<br>Careers: careers@medicareplus.com</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fas fa-clock"></i></div>
                <div class="info-text">
                    <h3>Office hours</h3>
                    <p>Monday - Friday: 8:00 AM - 8:00 PM<br>Saturday: 9:00 AM - 5:00 PM<br>Sunday: Closed</p>
                </div>
            </div>

            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <!-- contact form -->
        <div class="contact-form">
            <h2 style="font-size: 2rem; margin-bottom: 30px; color: #0f3d5e;">Send a message</h2>
            
            <form onsubmit="event.preventDefault(); alert('Message sent! We\'ll respond within 24 hours.');">
                <div class="form-group">
                    <label>Your name</label>
                    <input type="text" placeholder="Enter your full name" value="<?php echo $user ? htmlspecialchars($user['fullname']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>Email address</label>
                    <input type="email" placeholder="Enter your email" value="<?php echo $user ? htmlspecialchars($user['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>Phone number</label>
                    <input type="tel" placeholder="Enter your phone number" value="<?php echo $user ? htmlspecialchars($user['phone']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" placeholder="What is this about?">
                </div>

                <div class="form-group">
                    <label>Message</label>
                    <textarea placeholder="Type your message here..."></textarea>
                </div>

                <button type="submit" class="submit-btn">Send message <i class="fas fa-paper-plane" style="margin-left: 8px;"></i></button>
            </form>
        </div>
    </div>

    <!-- map -->
    <div class="map-container">
        <div class="map-placeholder">
            <i class="fas fa-map"></i>
            <h3>Interactive map</h3>
            <p>123 Health Avenue, New York, NY 10001</p>
            <p style="margin-top: 20px; color: #2a9d8f;"><i class="fas fa-subway"></i> 2 blocks from Central Station</p>
        </div>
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
                    <li><i class="fas fa-phone-alt"></i> (212) 456-7890</li>
                    <li><i class="fas fa-envelope"></i> care@medicareplus.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Health Ave, NY</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            &copy; 2025 MediCare+. All rights reserved.
        </div>
    </footer>
</div>
</body>
</html>
