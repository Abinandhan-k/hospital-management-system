<?php
// Start of the PHP file
session_start();

// Check if the user is logged in and is an admin
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] == 'admin'; // Assuming role is stored in session
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        /* Header */
        header {
            background-color: #344955;
            color: white;
            text-align: center;
            padding: 1.5rem 0;
            position: relative;
            overflow: hidden;
        }

        header h1 {
            font-size: 2rem;
            color: #f9aa33;
            margin-bottom: 0.5rem;
        }

        .header-animation {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: url('floating-elements.png'); /* Replace with actual image URL */
            animation: moveUp 10s linear infinite;
            opacity: 0.1;
        }

        @keyframes moveUp {
            from { transform: translateY(100%); }
            to { transform: translateY(-100%); }
        }

        /* Login Button */
        .login-button {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #f9aa33;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 0.5rem 1rem;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .login-button:hover {
            background-color: #344955;
        }

        /* Admin Button (Visible only for admins) */
        .admin-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: #f9aa33;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 0.5rem 1rem;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .admin-button:hover {
            background-color: #344955;
        }

        /* Welcome Banner */
        .welcome-banner {
            background-color: #e8f0f2;
            text-align: center;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 10px;
            animation: fadeIn 2s ease-in-out;
        }

        .welcome-banner h2 {
            font-size: 1.8rem;
            color: #344955;
        }

        .welcome-banner p {
            font-size: 1rem;
            color: #555;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 1rem;
        }

        /* Section Styles */
        .section {
            background-color: white;
            margin-bottom: 2rem;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .section.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .section h2 {
            color: #344955;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            transition: color 0.2s;
        }

        .section h2:hover {
            color: #f9aa33;
        }

        .section p {
            font-size: 1rem;
            color: #555;
        }

        /* Button Styling */
        .button {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.7rem 1.5rem;
            background-color: #f9aa33;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #344955;
        }

        /* Key Features with Icons */
        .features {
            display: flex;
            justify-content: space-around;
            margin-top: 2rem;
        }

        .feature {
            text-align: center;
            max-width: 150px;
            transition: transform 0.3s ease;
        }

        .feature:hover {
            transform: scale(1.1);
        }

        .feature img {
            max-width: 50px;
            margin-bottom: 0.5rem;
        }

        .feature h3 {
            font-size: 1.2rem;
            color: #344955;
        }

        .feature p {
            font-size: 0.9rem;
            color: #777;
        }

        /* Testimonials Styling */
        .testimonials {
            background-color: #e8f0f2;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 10px;
            text-align: center;
        }

        .testimonial p {
            font-size: 1rem;
            font-style: italic;
            color: #344955;
        }

        .testimonial span {
            display: block;
            margin-top: 0.5rem;
            font-weight: bold;
            color: #f9aa33;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <header>
        <div class="header-animation"></div>
        <h1>Hospital Management System</h1>
        <a href="loginhsp.php" class="login-button">Login</a> <!-- Added Login Button -->
        
        <!-- Admin Button -->
        <?php if ($is_admin): ?>
            <a href="adminhsp.php" class="admin-button">Admin Dashboard</a>
        <?php endif; ?>
    </header>

    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>Welcome to Our Hospital Management System</h2>
        <p>Your health, our priority. Access the best care with ease.</p>
    </div>

    <!-- Main Container -->
    <div class="container">

        <!-- Key Features Section -->
        <div class="features">
            <div class="feature">
                <img src="doctor-icon.png" alt="Doctors">
                <h3>Our Doctors</h3>
                <p>Meet our experienced specialists.</p>
                <a href="ourdoctors.php" class="button">View Doctors</a>
            </div>
            <div class="feature">
                <img src="pharmacy-icon.png" alt="Pharmacy">
                <h3>Pharmacy</h3>
                <p>Manage medications with ease.</p>
                <a href="pharmahsp.php" class="button">Visit Pharmacy</a>
            </div>
            <div class="feature">
                <img src="appointment-icon.png" alt="Appointments">
                <h3>Appointments</h3>
                <p>Book and manage your visits.</p>
                <a href="appoinment.php" class="button">Schedule Appointment</a>
            </div>
        </div>

        <!-- Our Doctors Section -->
        <div class="section" id="doctors">
            <h2>Our Doctors</h2>
            <p>Meet our team of experienced doctors across various specialties who are dedicated to providing the best healthcare.</p>
            <a href="ourdoctors.php" class="button">View Our Doctors</a>
        </div>

        <!-- Testimonials Section -->
        <div class="testimonials">
            <h2>What Our Patients Say</h2>
            <div class="testimonial">
                <p>"The doctors are caring and attentive. I felt valued every step of the way."</p>
                <span>- John Doe</span>
            </div>
        </div>

        <!-- Hospitals Section -->
        <div class="section" id="hospitals">
            <h2>Hospitals</h2>
            <p>View and manage details about our hospital branches, including addresses, contact information, and services offered.</p>
            <a href="aboutushsp.php" class="button">Explore Hospitals</a>
        </div>

        <!-- Room Management Section -->
        <div class="section" id="room-management">
            <h2>Room Management</h2>
            <p>Manage room availability and patient room assignments. Keep track of room occupancy and ensure smooth hospital operations.</p>
            <a href="roommanagement.php" class="button">Manage Rooms</a>
        </div>

        <!-- Pharmacy Section -->
        <div class="section" id="pharmacy">
            <h2>Pharmacy</h2>
            <p>View and manage available medications in our pharmacy. Ensure timely availability of necessary medicines for patients.</p>
            <a href="pharmahsp.php" class="button">Visit Pharmacy</a>
        </div>

        <!-- Appointments Section -->
        <div class="section" id="appointments">
            <h2>Appointments</h2>
            <p>Book and manage appointments with our doctors. Choose from available time slots and ensure timely consultations.</p>
            <a href="appoinment.php" class="button">Schedule an Appointment</a>
        </div>

    </div>

    <script>
        // Scroll Reveal Animation Script
        document.addEventListener("scroll", function () {
            document.querySelectorAll('.section').forEach((section) => {
                if (section.getBoundingClientRect().top < window.innerHeight - 50) {
                    section.classList.add('revealed');
                }
            });
        });
    </script>

</body>
</html>

<?php
// End of the PHP file
?>
