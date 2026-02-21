<?php
// booking.php
require_once 'config.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    $_SESSION['redirect_url'] = 'booking.php';
    redirect('login.php');
}

$user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment | MediCare+</title>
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
            background-color: #f0f7f5;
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
            font-size: 3rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 16px;
        }

        .page-header p {
            font-size: 1.2rem;
            color: #334155;
        }

        /* progress steps */
        .progress-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 700px;
            margin: 40px auto 50px;
            position: relative;
        }

        .progress-container::before {
            content: '';
            position: absolute;
            top: 24px;
            left: 0;
            width: 100%;
            height: 4px;
            background: #d9e9e6;
            z-index: 1;
        }

        .progress-step {
            position: relative;
            z-index: 2;
            background: #f0f7f5;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.3rem;
            color: #1e293b;
            border: 3px solid #cbd5e1;
            background: white;
        }

        .progress-step.active {
            border-color: #2a9d8f;
            background: #2a9d8f;
            color: white;
        }

        .progress-step.completed {
            border-color: #2a9d8f;
            background: #2a9d8f;
            color: white;
        }

        .step-label {
            position: absolute;
            top: 60px;
            left: 50%;
            transform: translateX(-50%);
            font-weight: 500;
            font-size: 0.9rem;
            color: #475569;
            white-space: nowrap;
        }

        /* booking card */
        .booking-card {
            background: white;
            border-radius: 50px;
            padding: 48px;
            max-width: 1000px;
            margin: 0 auto 60px;
            box-shadow: 0 30px 50px -20px rgba(0,80,70,0.2);
            border: 1px solid #e0f2ef;
        }

        .form-step {
            display: block;
        }

        .form-step.hidden {
            display: none;
        }

        .step-title {
            font-size: 1.9rem;
            font-weight: 700;
            color: #0f3d5e;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .step-title i {
            color: #2a9d8f;
            font-size: 2rem;
        }

        .form-row {
            margin-bottom: 28px;
        }

        .form-label {
            font-weight: 600;
            display: block;
            margin-bottom: 10px;
            font-size: 1.1rem;
            color: #1e293b;
        }

        .form-select, .form-input {
            width: 100%;
            padding: 16px 22px;
            border: 2px solid #e2e8f0;
            border-radius: 40px;
            font-size: 1rem;
            background: white;
            transition: border 0.2s;
            outline: none;
        }

        .form-select:focus, .form-input:focus {
            border-color: #2a9d8f;
        }

        .doctor-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin: 30px 0 10px;
        }

        .doctor-radio {
            display: none;
        }

        .doctor-radio:checked + .doctor-card {
            border: 3px solid #2a9d8f;
            background: #f3fbf9;
            transform: scale(1.02);
        }

        .doctor-card {
            border: 2px solid #ecfdfa;
            border-radius: 30px;
            padding: 22px 18px;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 8px 12px -8px rgba(0,0,0,0.05);
        }

        .doctor-card:hover {
            border-color: #b3e6de;
            background: #f9fffe;
        }

        .doc-avatar {
            width: 70px;
            height: 70px;
            background: #e0f7f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #1d6e60;
        }

        .doc-info h4 {
            font-size: 1.3rem;
            margin-bottom: 4px;
        }

        .doc-specialty {
            color: #2a9d8f;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .doc-rating i {
            color: #f4b740;
            font-size: 0.9rem;
        }

        .date-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 14px;
            margin: 20px 0 30px;
        }

        .date-radio {
            display: none;
        }

        .date-card {
            border: 2px solid #ecfdfa;
            border-radius: 30px;
            padding: 18px 8px;
            text-align: center;
            cursor: pointer;
            background: white;
            transition: 0.2s;
        }

        .date-radio:checked + .date-card {
            border-color: #2a9d8f;
            background: #f3fbf9;
            font-weight: 600;
        }

        .date-day {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f3d5e;
        }

        .date-weekday {
            color: #475569;
            margin: 6px 0;
        }

        .date-month {
            font-size: 0.9rem;
            color: #2a9d8f;
        }

        .time-options {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin: 20px 0 30px;
        }

        .time-radio {
            display: none;
        }

        .time-slot {
            border: 2px solid #e2e8f0;
            border-radius: 40px;
            padding: 14px 28px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            background: white;
        }

        .time-radio:checked + .time-slot {
            background: #2a9d8f;
            border-color: #2a9d8f;
            color: white;
        }

        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .summary-box {
            background: #f0faf8;
            border-radius: 40px;
            padding: 28px 32px;
            margin: 30px 0 28px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid #c9e9e2;
            font-size: 1.1rem;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-weight: 500;
            color: #1e5f53;
        }

        .summary-value {
            font-weight: 700;
            color: #0f3d5e;
        }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 25px 0;
        }

        .checkbox-row input {
            width: 22px;
            height: 22px;
            accent-color: #2a9d8f;
        }

        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .btn-secondary {
            background: white;
            border: 2px solid #cbd5e1;
            padding: 16px 40px;
            border-radius: 60px;
            font-weight: 700;
            color: #1e293b;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 1rem;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .btn-next {
            background: #2a9d8f;
            border: none;
            padding: 16px 50px;
            border-radius: 60px;
            font-weight: 700;
            color: white;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 1rem;
            box-shadow: 0 12px 22px -10px #1b6b5e;
        }

        .btn-next:hover {
            background: #21867a;
        }

        .btn-confirm {
            background: #2a9d8f;
            border: none;
            padding: 16px 50px;
            border-radius: 60px;
            font-weight: 700;
            color: white;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 1.1rem;
        }

        footer {
            background: white;
            padding: 48px 0 30px;
            border-radius: 60px 60px 0 0;
            margin-top: 40px;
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
                <a href="booking.php" class="active">Book Now</a>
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
        <h1>Book your appointment</h1>
        <p>Choose a specialist, pick a time, and confirm — it's that easy.</p>
    </div>

    <!-- progress steps -->
    <div class="progress-container">
        <div class="progress-step active" id="step1-indicator">1<span class="step-label">Specialist</span></div>
        <div class="progress-step" id="step2-indicator">2<span class="step-label">Date & time</span></div>
        <div class="progress-step" id="step3-indicator">3<span class="step-label">Confirm</span></div>
    </div>

    <!-- booking card -->
    <div class="booking-card">
        <!-- STEP 1 -->
        <div id="step1" class="form-step">
            <div class="step-title"><i class="fas fa-user-md"></i> 1. Choose a specialist</div>
            <div class="form-row">
                <label class="form-label">Select specialty</label>
                <select class="form-select" id="specialty-select">
                    <option value="cardiology">Cardiology</option>
                    <option value="neurology">Neurology</option>
                    <option value="dermatology" selected>Dermatology</option>
                    <option value="pediatrics">Pediatrics</option>
                    <option value="orthopedics">Orthopedics</option>
                </select>
            </div>

            <div class="form-row">
                <label class="form-label">Choose a doctor</label>
                <div class="doctor-options">
                    <input type="radio" name="doctor" id="doc1" value="Dr. Sarah Chen" class="doctor-radio" checked>
                    <label for="doc1" class="doctor-card">
                        <div class="doc-avatar"><i class="fas fa-user-md"></i></div>
                        <div class="doc-info">
                            <h4>Dr. Sarah Chen</h4>
                            <div class="doc-specialty">Dermatologist</div>
                            <div class="doc-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i> 4.9</div>
                        </div>
                    </label>

                    <input type="radio" name="doctor" id="doc2" value="Dr. Aisha Kapoor" class="doctor-radio">
                    <label for="doc2" class="doctor-card">
                        <div class="doc-avatar"><i class="fas fa-user-md"></i></div>
                        <div class="doc-info">
                            <h4>Dr. Aisha Kapoor</h4>
                            <div class="doc-specialty">Dermatologist</div>
                            <div class="doc-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i> 5.0</div>
                        </div>
                    </label>

                    <input type="radio" name="doctor" id="doc3" value="Dr. James Miller" class="doctor-radio">
                    <label for="doc3" class="doctor-card">
                        <div class="doc-avatar"><i class="fas fa-user-md"></i></div>
                        <div class="doc-info">
                            <h4>Dr. James Miller</h4>
                            <div class="doc-specialty">Dermatologist</div>
                            <div class="doc-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i> 4.8</div>
                        </div>
                    </label>
                </div>
            </div>
            <div class="form-actions">
                <div></div>
                <button class="btn-next" onclick="nextStep(1)">Continue →</button>
            </div>
        </div>

        <!-- STEP 2 -->
        <div id="step2" class="form-step hidden">
            <div class="step-title"><i class="fas fa-calendar-check"></i> 2. Select date & time</div>
            <div class="form-row">
                <label class="form-label">Available dates in March</label>
                <div class="date-grid">
                    <input type="radio" name="date" id="date1" value="Mar 10, 2025" class="date-radio" checked>
                    <label for="date1" class="date-card">
                        <div class="date-day">10</div>
                        <div class="date-weekday">Monday</div>
                        <div class="date-month">Mar 2025</div>
                    </label>
                    <input type="radio" name="date" id="date2" value="Mar 11, 2025" class="date-radio">
                    <label for="date2" class="date-card">
                        <div class="date-day">11</div>
                        <div class="date-weekday">Tuesday</div>
                        <div class="date-month">Mar 2025</div>
                    </label>
                    <input type="radio" name="date" id="date3" value="Mar 12, 2025" class="date-radio">
                    <label for="date3" class="date-card">
                        <div class="date-day">12</div>
                        <div class="date-weekday">Wednesday</div>
                        <div class="date-month">Mar 2025</div>
                    </label>
                    <input type="radio" name="date" id="date4" value="Mar 13, 2025" class="date-radio">
                    <label for="date4" class="date-card">
                        <div class="date-day">13</div>
                        <div class="date-weekday">Thursday</div>
                        <div class="date-month">Mar 2025</div>
                    </label>
                </div>
            </div>

            <div class="form-row">
                <label class="form-label">Available time slots</label>
                <div class="time-options">
                    <input type="radio" name="time" id="time1" value="9:00 AM" class="time-radio" checked>
                    <label for="time1" class="time-slot">9:00 AM</label>
                    <input type="radio" name="time" id="time2" value="10:30 AM" class="time-radio">
                    <label for="time2" class="time-slot">10:30 AM</label>
                    <input type="radio" name="time" id="time3" value="2:00 PM" class="time-radio">
                    <label for="time3" class="time-slot">2:00 PM</label>
                    <input type="radio" name="time" id="time4" value="4:15 PM" class="time-radio">
                    <label for="time4" class="time-slot">4:15 PM</label>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn-secondary" onclick="prevStep(2)">← Back</button>
                <button class="btn-next" onclick="nextStep(2)">Continue →</button>
            </div>
        </div>

        <!-- STEP 3 -->
        <div id="step3" class="form-step hidden">
            <div class="step-title"><i class="fas fa-pen"></i> 3. Your details & confirm</div>
            
            <div class="two-col">
                <div class="form-row">
                    <label class="form-label">Full name</label>
                    <input type="text" class="form-input" value="<?php echo htmlspecialchars($user['fullname']); ?>">
                </div>
                <div class="form-row">
                    <label class="form-label">Phone number</label>
                    <input type="tel" class="form-input" value="<?php echo htmlspecialchars($user['phone'] ?? '+1 (212) 555-7890'); ?>">
                </div>
            </div>
            <div class="form-row">
                <label class="form-label">Email address</label>
                <input type="email" class="form-input" value="<?php echo htmlspecialchars($user['email']); ?>">
            </div>

            <div class="summary-box">
                <div class="summary-item"><span class="summary-label">Doctor:</span><span class="summary-value" id="summary-doctor">Dr. Sarah Chen (Dermatology)</span></div>
                <div class="summary-item"><span class="summary-label">Date:</span><span class="summary-value" id="summary-date">Monday, Mar 10, 2025</span></div>
                <div class="summary-item"><span class="summary-label">Time:</span><span class="summary-value" id="summary-time">9:00 AM</span></div>
            </div>

            <div class="checkbox-row">
                <input type="checkbox" id="terms" checked>
                <label for="terms">I agree to the <a href="#" style="color:#2a9d8f;">terms and privacy policy</a>.</label>
            </div>

            <div class="form-actions">
                <button class="btn-secondary" onclick="prevStep(3)">← Back</button>
                <button class="btn-confirm" onclick="alert('Appointment booked! Confirmation sent to your email.')">Confirm booking</button>
            </div>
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

<script>
    let currentStep = 1;

    function showStep(step) {
        document.getElementById('step1').classList.add('hidden');
        document.getElementById('step2').classList.add('hidden');
        document.getElementById('step3').classList.add('hidden');
        document.getElementById(`step${step}`).classList.remove('hidden');

        for (let i = 1; i <= 3; i++) {
            const ind = document.getElementById(`step${i}-indicator`);
            if (i < step) {
                ind.classList.add('completed');
                ind.classList.remove('active');
            } else if (i === step) {
                ind.classList.add('active');
                ind.classList.remove('completed');
            } else {
                ind.classList.remove('active', 'completed');
            }
        }

        if (step === 3) {
            const selectedDoctor = document.querySelector('input[name="doctor"]:checked');
            const selectedDate = document.querySelector('input[name="date"]:checked');
            const selectedTime = document.querySelector('input[name="time"]:checked');

            let doctorName = selectedDoctor ? selectedDoctor.value : 'Dr. Sarah Chen';
            let specialtyText = 'Dermatology'; 
            if (selectedDoctor) {
                const docId = selectedDoctor.id;
                const label = document.querySelector(`label[for="${docId}"] .doc-specialty`);
                if (label) specialtyText = label.innerText;
            }
            document.getElementById('summary-doctor').innerText = `${doctorName} (${specialtyText})`;

            let dateVal = selectedDate ? selectedDate.value : 'Mar 10, 2025';
            document.getElementById('summary-date').innerText = dateVal;

            let timeVal = selectedTime ? selectedTime.value : '9:00 AM';
            document.getElementById('summary-time').innerText = timeVal;
        }

        currentStep = step;
    }

    function nextStep(current) {
        if (current === 1) showStep(2);
        else if (current === 2) showStep(3);
    }

    function prevStep(current) {
        if (current === 2) showStep(1);
        else if (current === 3) showStep(2);
    }

    showStep(1);
</script>
</body>
</html>
