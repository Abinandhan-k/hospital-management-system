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

// Initialize error and success messages
$errorMessage = "";
$successMessage = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password before storing

    // Validate form data (ensure all fields are filled)
    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($username) || empty($password)) {
        $errorMessage = "All fields are required.";
    } else {
        // Check if the username or email already exists in the database
        $stmt = $conn->prepare("SELECT * FROM patients WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Username or email already exists
            $errorMessage = "Username or Email already exists. Please choose a different one.";
        } else {
            // Prepare SQL to insert data into the 'patients' table
            $stmt = $conn->prepare("INSERT INTO patients (name, email, phone, address, username, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $email, $phone, $address, $username, $password);

            // Execute the statement
            if ($stmt->execute()) {
                $successMessage = "Patient details inserted successfully!";
                header('Location:homepg.php');
                exit;
            } else {
                $errorMessage = "Error inserting patient details: " . $conn->error;
            }
        }

        $stmt->close();
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration</title>
    <style>
        /* General Body Styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            box-sizing: border-box;
        }

        /* Container Styling */
        .container {
            width: 100%;
            max-width: 500px;
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        /* Header Styling */
        h2 {
            color: #344955;
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 1.5rem;
            text-transform: uppercase; /* Makes header bold and standout */
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            font-weight: bold;
            color: #344955;
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: #f9aa33;
            outline: none;
        }

        button {
            width: 100%;
            padding: 0.8rem;
            background-color: #f9aa33;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #344955;
        }

        /* Error and Success Messages */
        .error {
            color: red;
            font-size: 1rem;
            font-weight: bold;
            margin-top: 1rem;
            text-align: center;
        }

        .success {
            color: green;
            font-size: 1rem;
            font-weight: bold;
            margin-top: 1rem;
            text-align: center;
        }

        .return-home {
            margin-top: 1.5rem;
            text-align: center;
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

        /* Responsive Styles */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            h2 {
                font-size: 1.6rem;
            }

            .form-group input, button {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 10px;
                max-width: 90%;
            }

            h2 {
                font-size: 1.4rem;
            }

            .form-group input, button {
                font-size: 0.9rem;
                padding: 0.6rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Patient Registration</h2>

    <!-- Display error message if there is one -->
    <?php if (!empty($errorMessage)) : ?>
        <div class="error"><?= htmlspecialchars($errorMessage) ?></div>
    <?php endif; ?>

    <!-- Display success message -->
    <?php if (!empty($successMessage)) : ?>
        <div class="success"><?= htmlspecialchars($successMessage) ?></div>
    <?php endif; ?>

    <!-- Registration Form -->
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone:</label>
            <input type="text" name="phone" id="phone" required>
        </div>
        <div class="form-group">
            <label for="address">Address:</label>
            <input type="text" name="address" id="address" required>
        </div>
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" name="submit"a href="homepg.php">Register as patient</button>
    </form>

    <!-- Return to Home Link -->
    
</div>

</body>
</html>
