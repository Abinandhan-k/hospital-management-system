<?php
// Start session to store user data after login
session_start();

// Database connection (replace with your actual database details)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospitalmng"; // Replace with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize an error message variable
$errorMessage = "";

// Check if the user is logged in (session variable 'username' must exist)
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    // If the user is not logged in, redirect them to the login page
    header("Location: login.php");
    exit;
}

// Retrieve the logged-in user's username
$patientUsername = $_SESSION['username'];

// Fetch patient details from the database based on the logged-in username
$stmt = $conn->prepare("SELECT * FROM patients WHERE username = ?");
$stmt->bind_param("s", $patientUsername);
$stmt->execute();
$result = $stmt->get_result();

// Check if patient details exist
if ($result->num_rows > 0) {
    // Fetch the details of the patient
    $patientData = $result->fetch_assoc();
} else {
    // If no patient is found
    $errorMessage = "Patient details not found.";
}

// Close the statement and the connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            max-width: 600px;
            width: 100%;
            padding: 2rem;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
        }

        h2 {
            color: #344955;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        .patient-details {
            font-size: 1.2rem;
            line-height: 1.8;
        }

        .patient-details b {
            color: #344955;
        }

        .error {
            color: red;
            font-size: 1rem;
            font-weight: bold;
        }

        .return-home {
            margin-top: 1.5rem;
        }

        .return-home a {
            text-decoration: none;
            color: #344955;
            font-weight: bold;
            transition: color 0.3s;
        }

        .return-home a:hover {
            color: #f9aa33;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Patient Details</h2>
    
    <!-- Display error message if there is one -->
    <?php if (!empty($errorMessage)) : ?>
        <div class="error"><?= htmlspecialchars($errorMessage) ?></div>
    <?php else : ?>
        <div class="patient-details">
            <p><b>Username:</b> <?= htmlspecialchars($patientData['username']) ?></p>
            <p><b>Name:</b> <?= htmlspecialchars($patientData['name']) ?></p>
            <p><b>Email:</b> <?= htmlspecialchars($patientData['email']) ?></p>
            <p><b>Phone:</b> <?= htmlspecialchars($patientData['phone']) ?></p>
            <p><b>Address:</b> <?= htmlspecialchars($patientData['address']) ?></p>
            <p><b>Password:</b> <i>For security reasons, we do not display passwords.</i></p>
        </div>
    <?php endif; ?>

    <!-- Return to Home Link -->
    <div class="return-home">
        <a href="homepg.php">Return to Home</a>
    </div>
</div>

</body>
</html>
