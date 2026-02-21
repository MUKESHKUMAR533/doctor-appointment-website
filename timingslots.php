<?php
// timingslots.php
require_once 'config.php';
$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Time Slots | MediCare+</title>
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
            font-size: 3rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 16px;
        }

        .page-header p {
            font-size: 1.2rem;
            color: #334155;
            max-width: 700px;
            margin: 0 auto;
        }

        /* calendar view */
        .calendar-container {
            background: white;
            border-radius: 50px;
            padding: 40px;
            margin: 40px 0;
            box-shadow: 0 20px 35px -10px rgba(42,157,143,0.1);
        }

        .month-selector {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .month-selector h2 {
            font-size: 1.8rem;
            color: #0f3d5e;
        }

        .month-nav {
            display: flex;
            gap: 15px;
        }

        .month-nav button {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: white;
            cursor: pointer;
            transition: 0.2s;
        }

        .month-nav button:hover {
            background: #2a9d8f;
            color: white;
            border-color: #2a9d8f;
        }

        .weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: 600;
            color: #475569;
            margin-bottom: 15px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            border-radius: 15px;
            cursor: pointer;
            transition: 0.2s;
            border: 2px solid transparent;
        }

        .calendar-day:hover {
            border-color: #2a9d8f;
            background: #f0fdfa;
        }

        .calendar-day.selected {
            background: #2a9d8f;
            color: white;
        }

        .calendar-day .day-number {
            font-size: 1.3rem;
            font-weight: 600;
        }

        .calendar-day .slots-count {
            font-size: 0.8rem;
            color: #64748b;
        }

        .calendar-day.selected .slots-count {
            color: white;
            opacity: 0.9;
        }

        /* time slots */
        .slots-section {
            margin-top: 40px;
        }

        .slots-section h3 {
            font-size: 1.5rem;
            color: #0f3d5e;
            margin-bottom: 20px;
        }

        .doctor-slots {
            background: #f8fafc;
            border-radius: 30px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .doctor-info {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .doctor-avatar {
            width: 60px;
            height: 60px;
            background: #e0f7f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #1d6e60;
        }

        .doctor-details h4 {
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .doctor-details p {
            color: #2a9d8f;
            font-weight: 500;
        }

        .time-slots {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .time-slot {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 40px;
            padding: 12px 24px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .time-slot:hover {
            border-color: #2a9d8f;
            background: #f0fdfa;
        }

        .time-slot.selected {
            background: #2a9d8f;
            border-color: #2a9d8f;
            color: white;
        }

        .book-btn {
            background: #2a9d8f;
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            margin: 30px 0 20px;
            transition: 0.2s;
        }

        .book-btn:hover {
            background: #21867a;
            transform: scale(1.02);
        }

        .book-btn:disabled {
            background: #cbd5e1;
            cursor: not-allowed;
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
                <a href="timingslots.php" class="active">Time Slots</a>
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

    <!-- page header -->
    <div class="page-header">
        <h1>Available Appointment Slots</h1>
        <p>Select a date and time that works for you. Real-time availability updated daily.</p>
    </div>

    <!-- calendar view -->
    <div class="calendar-container">
        <div class="month-selector">
            <h2>March 2025</h2>
            <div class="month-nav">
                <button><i class="fas fa-chevron-left"></i></button>
                <button><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>

        <div class="weekdays">
            <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
        </div>

        <div class="calendar-grid">
            <!-- Previous month days -->
            <div class="calendar-day" style="opacity: 0.5"><span class="day-number">25</span></div>
            <div class="calendar-day" style="opacity: 0.5"><span class="day-number">26</span></div>
            <div class="calendar-day" style="opacity: 0.5"><span class="day-number">27</span></div>
            <div class="calendar-day" style="opacity: 0.5"><span class="day-number">28</span></div>
            
            <!-- Current month days -->
            <div class="calendar-day"><span class="day-number">1</span><span class="slots-count">6 slots</span></div>
            <div class="calendar-day"><span class="day-number">2</span><span class="slots-count">8 slots</span></div>
            <div class="calendar-day"><span class="day-number">3</span><span class="slots-count">4 slots</span></div>
            <div class="calendar-day"><span class="day-number">4</span><span class="slots-count">7 slots</span></div>
            <div class="calendar-day"><span class="day-number">5</span><span class="slots-count">5 slots</span></div>
            <div class="calendar-day"><span class="day-number">6</span><span class="slots-count">9 slots</span></div>
            <div class="calendar-day"><span class="day-number">7</span><span class="slots-count">3 slots</span></div>
            <div class="calendar-day"><span class="day-number">8</span><span class="slots-count">6 slots</span></div>
            <div class="calendar-day"><span class="day-number">9</span><span class="slots-count">7 slots</span></div>
            <div class="calendar-day"><span class="day-number">10</span><span class="slots-count">8 slots</span></div>
            <div class="calendar-day selected"><span class="day-number">11</span><span class="slots-count">5 slots</span></div>
            <div class="calendar-day"><span class="day-number">12</span><span class="slots-count">4 slots</span></div>
            <div class="calendar-day"><span class="day-number">13</span><span class="slots-count">6 slots</span></div>
            <div class="calendar-day"><span class="day-number">14</span><span class="slots-count">7 slots</span></div>
            <div class="calendar-day"><span class="day-number">15</span><span class="slots-count">8 slots</span></div>
            <div class="calendar-day"><span class="day-number">16</span><span class="slots-count">5 slots</span></div>
            <div class="calendar-day"><span class="day-number">17</span><span class="slots-count">6 slots</span></div>
            <div class="calendar-day"><span class="day-number">18</span><span class="slots-count">7 slots</span></div>
            <div class="calendar-day"><span class="day-number">19</span><span class="slots-count">8 slots</span></div>
            <div class="calendar-day"><span class="day-number">20</span><span class="slots-count">9 slots</span></div>
            <div class="calendar-day"><span class="day-number">21</span><span class="slots-count">4 slots</span></div>
            <div class="calendar-day"><span class="day-number">22</span><span class="slots-count">6 slots</span></div>
            <div class="calendar-day"><span class="day-number">23</span><span class="slots-count">5 slots</span></div>
            <div class="calendar-day"><span class="day-number">24</span><span class="slots-count">7 slots</span></div>
            <div class="calendar-day"><span class="day-number">25</span><span class="slots-count">8 slots</span></div>
            <div class="calendar-day"><span class="day-number">26</span><span class="slots-count">6 slots</span></div>
            <div class="calendar-day"><span class="day-number">27</span><span class="slots-count">5 slots</span></div>
            <div class="calendar-day"><span class="day-number">28</span><span class="slots-count">7 slots</span></div>
            <div class="calendar-day"><span class="day-number">29</span><span class="slots-count">8 slots</span></div>
            <div class="calendar-day"><span class="day-number">30</span><span class="slots-count">6 slots</span></div>
            <div class="calendar-day"><span class="day-number">31</span><span class="slots-count">4 slots</span></div>
            
            <!-- Next month days -->
            <div class="calendar-day" style="opacity: 0.5"><span class="day-number">1</span></div>
            <div class="calendar-day" style="opacity: 0.5"><span class="day-number">2</span></div>
            <div class="calendar-day" style="opacity: 0.5"><span class="day-number">3</span></div>
        </div>

        <!-- time slots section -->
        <div class="slots-section">
            <h3>Available slots for Tuesday, March 11, 2025</h3>
            
            <div class="doctor-slots">
                <div class="doctor-info">
                    <div class="doctor-avatar"><i class="fas fa-user-md"></i></div>
                    <div class="doctor-details">
                        <h4>Dr. Sarah Chen</h4>
                        <p>Cardiologist</p>
                    </div>
                </div>
                <div class="time-slots">
                    <span class="time-slot">9:00 AM</span>
                    <span class="time-slot">10:30 AM</span>
                    <span class="time-slot">2:00 PM</span>
                    <span class="time-slot">3:30 PM</span>
                </div>
            </div>

            <div class="doctor-slots">
                <div class="doctor-info">
                    <div class="doctor-avatar"><i class="fas fa-user-md"></i></div>
                    <div class="doctor-details">
                        <h4>Dr. Marcus Webb</h4>
                        <p>Neurologist</p>
                    </div>
                </div>
                <div class="time-slots">
                    <span class="time-slot">9:30 AM</span>
                    <span class="time-slot">11:00 AM</span>
                    <span class="time-slot">2:30 PM</span>
                    <span class="time-slot">4:00 PM</span>
                </div>
            </div>

            <div class="doctor-slots">
                <div class="doctor-info">
                    <div class="doctor-avatar"><i class="fas fa-user-md"></i></div>
                    <div class="doctor-details">
                        <h4>Dr. Aisha Kapoor</h4>
                        <p>Dermatologist</p>
                    </div>
                </div>
                <div class="time-slots">
                    <span class="time-slot">8:30 AM</span>
                    <span class="time-slot">10:00 AM</span>
                    <span class="time-slot">1:00 PM</span>
                    <span class="time-slot">3:00 PM</span>
                </div>
            </div>

            <?php if ($user): ?>
                <button class="book-btn" onclick="window.location.href='booking.php'">Proceed to Book Appointment</button>
            <?php else: ?>
                <button class="book-btn" onclick="alert('Please log in to book an appointment')">Log in to Book</button>
            <?php endif; ?>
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

<script>
    // Simple JavaScript for time slot selection
    document.querySelectorAll('.time-slot').forEach(slot => {
        slot.addEventListener('click', function() {
            document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
            this.classList.add('selected');
        });
    });

    document.querySelectorAll('.calendar-day').forEach(day => {
        day.addEventListener('click', function() {
            document.querySelectorAll('.calendar-day').forEach(d => d.classList.remove('selected'));
            this.classList.add('selected');
        });
    });
</script>
</body>
</html>
