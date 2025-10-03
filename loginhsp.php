<?php
// Start a session to store user data upon login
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

// Ensure 'userRole' is set before using it
$userRole = isset($_POST['userRole']) ? $_POST['userRole'] : 'patient'; // Default to 'patient'

// Login logic (for all roles)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $user = $conn->real_escape_string($_POST['username']); // Sanitize input
    $pass = $_POST['password'];
    
    // Determine the target table based on the selected role
    $table = "";
    if ($userRole === "doctor") {
        $table = "doctors";
    } elseif ($userRole === "patient") {
        $table = "patients";
    } elseif ($userRole === "admin") {
        $table = "admins";
    }

    // Proceed only if the table is valid
    if (!empty($table)) {
        // Prepare the SQL query
        $stmt = $conn->prepare("SELECT * FROM $table WHERE username = ?");
        if ($stmt === false) {
            $errorMessage = "Database error: " . $conn->error;
            die($errorMessage);
        }

        $stmt->bind_param("s", $user); // Bind the parameter securely
        $stmt->execute();
        $result = $stmt->get_result();
        print_r($result);
        // Check if the user exists in the table
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // print_r($row);

            if ($row['password'] == $pass) {
                $_SESSION['username'] = $user;
                $_SESSION['role'] = $userRole; // Store selected user role

                // Redirect based on the user's role
                if ($userRole === 'admin') {
                    header("Location: adminhsp.php"); // Admin's page
                } elseif ($userRole === 'doctor') {
                    header("Location: doctor_view.php"); // Doctor's page
                } else {
                    header("Location: homepg.php"); // Default home page for patients
                }
                exit;
            } else {
                $errorMessage = "Invalid username or password.";
            }
        } else {
            $errorMessage = "Invalid username or password.";
        }
        $stmt->close();
    } else {
        $errorMessage = "Invalid user role selected.";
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
    <title>Login - Hospital Management System</title>
    <style>
        /* General Body Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            background-image: url('path_to_your_image.jpg'); /* Add your image here */
            background-size: cover;
            background-position: center center;
            background-attachment: fixed;
            color: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        /* Container Styling */
        .container {
            max-width: 400px;
            width: 100%;
            padding: 2rem;
            background-color: rgba(255, 255, 255, 0.9); /* Semi-transparent background */
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        h2 {
            color: #344955;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }

        .role-selection {
            margin-bottom: 1.5rem;
        }

        .role-selection label {
            margin: 0 10px;
            color: #344955;
            font-weight: bold;
            cursor: pointer;
        }

        .role-selection input {
            margin-right: 5px;
        }

        .login-form input[type="text"],
        .login-form input[type="password"] {
            width: 100%;
            padding: 0.8rem;
            margin-top: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .login-form input[type="text"]:focus,
        .login-form input[type="password"]:focus {
            border-color: #344955;
            outline: none;
        }

        .login-form button {
            width: 100%;
            padding: 0.8rem;
            background-color: #f9aa33;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-bottom: 10px;
        }

        .login-form button:hover {
            background-color: #344955;
        }

        .register-button {
            width: 100%;
            padding: 0.8rem;
            background-color: #344955;
            color: #ffffff;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .register-button:hover {
            background-color: #f9aa33;
        }

        .error {
            color: red;
            margin-top: 1rem;
            font-size: 0.9rem;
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
    <h2>Login</h2>
    
    <!-- User Role Selection -->
    <form class="login-form" id="loginForm" method="POST" action="">
        <div class="role-selection">
            <label><input type="radio" name="userRole" value="patient" <?php echo ($userRole == "patient") ? 'checked' : ''; ?>> Patient</label>
            <label><input type="radio" name="userRole" value="doctor" <?php echo ($userRole == "doctor") ? 'checked' : ''; ?>> Doctor</label>
            <label><input type="radio" name="userRole" value="admin" <?php echo ($userRole == "admin") ? 'checked' : ''; ?>> Admin</label>
        </div>

        <!-- Username and Password Fields -->
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <!-- Login Button -->
        <button type="submit" name="login" id="loginButton">Login</button>

        <!-- Register as Patient Button (only if role is 'patient') -->
        <?php if ($userRole == "patient") : ?>
            <button type="button" class="register-button" onclick="window.location.href='patient_register.php';">Register as Patient</button>
        <?php endif; ?>

        <!-- Error Message Display -->
        <?php if (!empty($errorMessage)) : ?>
            <div class="error"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>
    </form>

    <!-- Return to Home Link -->
    <div class="return-home">
        <a href="homepg.php">Return to Home</a>
    </div>
</div>

</body>
</html>
