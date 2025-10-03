<?php
// Start the session to store user info (optional)
session_start();

// Database connection settings
$host = 'localhost';
$dbname = 'hospitalmng';  // Replace with your actual database name
$username = 'root';  // Replace with your database username
$password = '';  // Replace with your database password

// Connect to MariaDB database
$conn = new mysqli($host, $username, $password, $dbname);

// Check for a connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve query parameters for order details (use PHP for initial values in case JavaScript is disabled)
$medication = isset($_GET['medication']) ? htmlspecialchars($_GET['medication']) : 'Unknown Medication';
$price = isset($_GET['price']) ? floatval($_GET['price']) : 0;
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;
$totalAmount = $price * $quantity;

// Payment form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get payment details from the form
    $cardHolderName = $_POST['cardHolderName'];
    $cardNumber = $_POST['cardNumber'];
    $expiryDate = $_POST['expiryDate'];
    $cvv = $_POST['cvv'];

    // Insert payment details into the paymenthistory table
    $stmt = $conn->prepare("INSERT INTO paymenthistory (medication, price, quantity, totalAmount) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdis", $medication, $price, $quantity, $totalAmount);
    
    // Execute the query
    if ($stmt->execute()) {
        $paymentSuccessful = true;
    } else {
        $paymentSuccessful = false;
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Hospital Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #344955;
        }
        .order-summary p {
            font-size: 1.2rem;
            color: #344955;
        }
        .payment-form input {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .payment-form button {
            width: 100%;
            padding: 10px;
            background-color: #f9aa33;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .payment-form button:hover {
            background-color: #344955;
        }
        .current-date {
            text-align: center;
            margin-bottom: 20px;
            font-size: 1rem;
            color: #344955;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Payment</h2>

        <!-- Display current date using PHP -->
        <div class="current-date">
            Current Date: <?= date("F j, Y"); ?>
        </div>

        <!-- PHP Order Summary -->
        <div class="order-summary">
            <p>You are paying for: <strong><?= $medication ?></strong></p>
            <p>Price per unit: $<?= number_format($price, 2) ?></p>
            <p>Quantity: <?= $quantity ?></p>
            <p>Total Amount: $<?= number_format($totalAmount, 2) ?></p>
        </div>

        <!-- Payment Form -->
        <form class="payment-form" method="POST" id="paymentForm">
            <h3>Enter Payment Details</h3>
            <input type="text" name="cardHolderName" placeholder="Card Holder Name" required>
            <input type="text" name="cardNumber" placeholder="Card Number" required>
            <input type="text" name="expiryDate" placeholder="Expiry Date (MM/YY)" required>
            <input type="text" name="cvv" placeholder="CVV" required>
            <button type="submit">Pay Now</button>
        </form>

        <?php if (isset($paymentSuccessful) && $paymentSuccessful): ?>
            <div style="text-align: center; color: green; margin-top: 20px;">
                <h4>Payment Successful!</h4>
                <p>Thank you for your order. The payment has been processed and stored in the system.</p>
                <a href="homepg.php">Return to Home</a>
            </div>
        <?php elseif (isset($paymentSuccessful) && !$paymentSuccessful): ?>
            <div style="text-align: center; color: red; margin-top: 20px;">
                <h4>Payment Failed!</h4>
                <p>There was an error processing your payment. Please try again.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
