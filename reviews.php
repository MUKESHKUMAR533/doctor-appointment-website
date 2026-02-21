<?php
// reviews.php
require_once 'config.php';
$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Reviews | MediCare+</title>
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
            background-color: #f5fbf9;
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
            margin: 48px 0 30px;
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
            max-width: 700px;
            margin: 0 auto;
        }

        /* rating overview */
        .rating-overview {
            background: white;
            border-radius: 50px;
            padding: 40px 48px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 50px;
            margin: 40px 0 50px;
            box-shadow: 0 20px 35px -10px rgba(42,157,143,0.1);
            border: 1px solid #ecfdfa;
        }

        .overall-score {
            text-align: center;
            min-width: 200px;
        }

        .big-score {
            font-size: 4.5rem;
            font-weight: 800;
            color: #0f3d5e;
            line-height: 1;
        }

        .stars-large {
            color: #f4b740;
            font-size: 1.8rem;
            margin: 12px 0 8px;
        }

        .total-reviews {
            color: #475569;
            font-weight: 500;
        }

        .rating-bars {
            flex: 1;
            min-width: 260px;
        }

        .bar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 16px 0;
        }

        .bar-label {
            width: 60px;
            font-weight: 600;
            color: #1e293b;
        }

        .bar-bg {
            flex: 1;
            height: 10px;
            background: #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background: #2a9d8f;
            border-radius: 20px;
        }

        .bar-percent {
            min-width: 45px;
            text-align: right;
            font-weight: 600;
            color: #0f3d5e;
        }

        .rating-actions {
            display: flex;
            gap: 20px;
            margin-left: auto;
        }

        .btn-rating {
            background: #ecfdfa;
            border: 1px solid #b3e6de;
            padding: 16px 32px;
            border-radius: 60px;
            font-weight: 700;
            color: #1e6e5f;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-rating:hover {
            background: #d0f0ea;
        }

        /* filter bar */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            margin: 40px 0 30px;
            gap: 20px;
        }

        .filter-tabs {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-tab {
            background: white;
            border: 1px solid #cbd5e1;
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-tab.active,
        .filter-tab:hover {
            background: #2a9d8f;
            border-color: #2a9d8f;
            color: white;
        }

        .sort-select {
            padding: 12px 32px 12px 24px;
            border-radius: 40px;
            border: 1px solid #cbd5e1;
            background: white;
            font-weight: 500;
            color: #1e293b;
            cursor: pointer;
        }

        /* reviews grid */
        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 30px;
            margin: 30px 0 50px;
        }

        .review-card {
            background: white;
            border-radius: 40px;
            padding: 32px 28px;
            box-shadow: 0 12px 28px -8px rgba(0,70,60,0.05);
            transition: transform 0.2s;
            border: 1px solid #ecfdfa;
        }

        .review-card:hover {
            transform: translateY(-5px);
            border-color: #b3e6de;
            box-shadow: 0 25px 35px -12px rgba(42,157,143,0.15);
        }

        .review-header {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 20px;
        }

        .reviewer-avatar {
            width: 65px;
            height: 65px;
            background: #e0f7f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #1d6e60;
        }

        .reviewer-info h4 {
            font-size: 1.3rem;
            margin-bottom: 4px;
        }

        .reviewer-info .verified {
            color: #2a9d8f;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .reviewer-info .verified i {
            font-size: 0.8rem;
            margin-right: 4px;
        }

        .review-stars {
            color: #f4b740;
            font-size: 1.1rem;
            margin: 10px 0 8px;
            letter-spacing: 2px;
        }

        .review-date {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 16px;
        }

        .review-text {
            color: #334155;
            line-height: 1.7;
            margin-bottom: 20px;
            font-size: 1.05rem;
        }

        .review-doctor {
            background: #f0faf8;
            padding: 12px 18px;
            border-radius: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
        }

        .review-doctor i {
            color: #2a9d8f;
        }

        .review-doctor span {
            font-weight: 600;
            color: #0f3d5e;
        }

        .review-doctor .specialty {
            color: #475569;
            font-weight: 400;
            margin-left: 6px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: 50px 0 40px;
        }

        .page-item {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: white;
            border: 1px solid #cbd5e1;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: 0.2s;
        }

        .page-item.active,
        .page-item:hover {
            background: #2a9d8f;
            border-color: #2a9d8f;
            color: white;
        }

        .write-review-cta {
            background: linear-gradient(135deg, #0f3d5e, #1b6077);
            border-radius: 60px;
            padding: 56px 48px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            margin: 60px 0 30px;
            color: white;
        }

        .cta-text h2 {
            font-size: 2.4rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .cta-text p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .cta-btn {
            background: white;
            border: none;
            padding: 16px 44px;
            border-radius: 60px;
            font-size: 1.2rem;
            font-weight: 700;
            color: #0f3d5e;
            cursor: pointer;
            transition: 0.2s;
        }

        .cta-btn:hover {
            background: #f0f9ff;
            transform: scale(1.02);
        }

        footer {
            background: white;
            padding: 48px 0 30px;
            border-radius: 60px 60px 0 0;
            margin-top: 50px;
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
                <a href="services.php">Services</a>
                <a href="timingslots.php">Time Slots</a>
                <a href="booking.php">Book Now</a>
                <a href="reviews.php" class="active">Reviews</a>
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

    <!-- page header -->
    <div class="page-header">
        <h1>Patient reviews & testimonials</h1>
        <p>Real stories from real patients. See why thousands trust us for their healthcare.</p>
    </div>

    <!-- rating overview section -->
    <div class="rating-overview">
        <div class="overall-score">
            <div class="big-score">4.92</div>
            <div class="stars-large">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <div class="total-reviews">Based on 2,480+ reviews</div>
        </div>

        <div class="rating-bars">
            <div class="bar-item">
                <span class="bar-label">5 stars</span>
                <div class="bar-bg"><div class="bar-fill" style="width: 88%"></div></div>
                <span class="bar-percent">88%</span>
            </div>
            <div class="bar-item">
                <span class="bar-label">4 stars</span>
                <div class="bar-bg"><div class="bar-fill" style="width: 9%"></div></div>
                <span class="bar-percent">9%</span>
            </div>
            <div class="bar-item">
                <span class="bar-label">3 stars</span>
                <div class="bar-bg"><div class="bar-fill" style="width: 2%"></div></div>
                <span class="bar-percent">2%</span>
            </div>
            <div class="bar-item">
                <span class="bar-label">2 stars</span>
                <div class="bar-bg"><div class="bar-fill" style="width: 0.5%"></div></div>
                <span class="bar-percent">0.5%</span>
            </div>
            <div class="bar-item">
                <span class="bar-label">1 star</span>
                <div class="bar-bg"><div class="bar-fill" style="width: 0.5%"></div></div>
                <span class="bar-percent">0.5%</span>
            </div>
        </div>

        <div class="rating-actions">
            <?php if ($user): ?>
                <button class="btn-rating" onclick="alert('Write a review feature coming soon!')"><i class="fas fa-pen"></i> Write a review</button>
            <?php else: ?>
                <button class="btn-rating" onclick="alert('Please log in to write a review')"><i class="fas fa-pen"></i> Write a review</button>
            <?php endif; ?>
        </div>
    </div>

    <!-- filter bar -->
    <div class="filter-bar">
        <div class="filter-tabs">
            <span class="filter-tab active">All reviews</span>
            <span class="filter-tab">Most recent</span>
            <span class="filter-tab">Highest rated</span>
            <span class="filter-tab">With photos</span>
        </div>
        <select class="sort-select">
            <option>Sort by: Most recent</option>
            <option>Sort by: Highest rating</option>
            <option>Sort by: Lowest rating</option>
            <option>Sort by: Most helpful</option>
        </select>
    </div>

    <!-- reviews grid -->
    <div class="reviews-grid">
        <!-- review 1 -->
        <div class="review-card">
            <div class="review-header">
                <div class="reviewer-avatar"><i class="fas fa-user-circle"></i></div>
                <div class="reviewer-info">
                    <h4>Margaret Chen</h4>
                    <div class="verified"><i class="fas fa-check-circle"></i> Verified patient</div>
                </div>
            </div>
            <div class="review-stars">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <div class="review-date">March 3, 2025</div>
            <div class="review-text">"Dr. Sarah Chen was so thorough and kind. She listened to all my concerns and explained everything in a way I could understand."</div>
            <div class="review-doctor">
                <i class="fas fa-user-md"></i>
                <span>Dr. Sarah Chen <span class="specialty">(Dermatology)</span></span>
            </div>
        </div>

        <!-- review 2 -->
        <div class="review-card">
            <div class="review-header">
                <div class="reviewer-avatar"><i class="fas fa-user-circle"></i></div>
                <div class="reviewer-info">
                    <h4>James Rodriguez</h4>
                    <div class="verified"><i class="fas fa-check-circle"></i> Verified patient</div>
                </div>
            </div>
            <div class="review-stars">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <div class="review-date">February 28, 2025</div>
            <div class="review-text">"I was able to book a cardiology appointment in under 2 minutes. Dr. Webb was professional and made me feel at ease."</div>
            <div class="review-doctor">
                <i class="fas fa-user-md"></i>
                <span>Dr. Marcus Webb <span class="specialty">(Cardiology)</span></span>
            </div>
        </div>

        <!-- review 3 -->
        <div class="review-card">
            <div class="review-header">
                <div class="reviewer-avatar"><i class="fas fa-user-circle"></i></div>
                <div class="reviewer-info">
                    <h4>Linda Kwon</h4>
                    <div class="verified"><i class="fas fa-check-circle"></i> Verified patient</div>
                </div>
            </div>
            <div class="review-stars">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <div class="review-date">February 22, 2025</div>
            <div class="review-text">"Dr. Kapoor was amazing with my son - very patient and gentle. We've found our new pediatrician!"</div>
            <div class="review-doctor">
                <i class="fas fa-user-md"></i>
                <span>Dr. Aisha Kapoor <span class="specialty">(Pediatrics)</span></span>
            </div>
        </div>

        <!-- review 4 -->
        <div class="review-card">
            <div class="review-header">
                <div class="reviewer-avatar"><i class="fas fa-user-circle"></i></div>
                <div class="reviewer-info">
                    <h4>Robert Hayes</h4>
                    <div class="verified"><i class="fas fa-check-circle"></i> Verified patient</div>
                </div>
            </div>
            <div class="review-stars">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
            </div>
            <div class="review-date">February 18, 2025</div>
            <div class="review-text">"Very good experience overall. Dr. Miller explained my knee issue clearly and set up a treatment plan."</div>
            <div class="review-doctor">
                <i class="fas fa-user-md"></i>
                <span>Dr. James Miller <span class="specialty">(Orthopedics)</span></span>
            </div>
        </div>
    </div>

    <!-- pagination -->
    <div class="pagination">
        <span class="page-item active">1</span>
        <span class="page-item">2</span>
        <span class="page-item">3</span>
        <span class="page-item">4</span>
        <span class="page-item">5</span>
        <span class="page-item">...</span>
        <span class="page-item">12</span>
    </div>

    <!-- write a review CTA -->
    <div class="write-review-cta">
        <div class="cta-text">
            <h2>Had an experience with us?</h2>
            <p>Share your story and help others find the right doctor.</p>
        </div>
        <?php if ($user): ?>
            <button class="cta-btn" onclick="alert('Thank you for sharing your experience!')">Write your review <i class="fas fa-arrow-right"></i></button>
        <?php else: ?>
            <button class="cta-btn" onclick="alert('Please log in to write a review')">Write your review <i class="fas fa-arrow-right"></i></button>
        <?php endif; ?>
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
            &copy; 2025 MediCare+. All rights reserved.
        </div>
    </footer>
</div>
</body>
</html>
