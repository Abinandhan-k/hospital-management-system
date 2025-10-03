<?php
// Start of the PHP file
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy - Hospital Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        }

        header h1 {
            font-size: 2rem;
            color: #f9aa33;
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 1rem;
        }

        /* Return to Home Button */
        .return-home {
            display: block;
            margin: 1rem 0;
            text-align: center;
        }

        .return-home button {
            padding: 0.5rem 1.5rem;
            background-color: #f9aa33;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }

        .return-home button:hover {
            background-color: #344955;
        }

        /* Search Bar */
        .search-bar {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .search-bar input {
            padding: 0.5rem;
            width: 70%;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-right: 0.5rem;
        }

        .search-bar button {
            padding: 0.5rem 1rem;
            background-color: #f9aa33;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .search-bar button:hover {
            background-color: #344955;
        }

        /* Medications List */
        .medication-list {
            background-color: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .medication-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #ccc;
        }

        .medication-item:last-child {
            border-bottom: none;
        }

        .medication-name {
            font-size: 1.2rem;
            color: #344955;
        }

        .medication-price {
            font-size: 1rem;
            color: #f9aa33;
        }

        .order-button {
            padding: 0.5rem 1rem;
            background-color: #f9aa33;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .order-button:hover {
            background-color: #344955;
        }

    </style>
</head>
<body>

    <!-- Header Section -->
    <header>
        <h1>Pharmacy</h1>
    </header>

    <!-- Main Container -->
    <div class="container">

        <!-- Return to Home Button -->
        <div class="return-home">
            <button onclick="window.location.href='homepg.php'">Return to Home</button>
        </div>

        <!-- Search Bar -->
        <div class="search-bar">
            <input type="text" placeholder="Search for medications..." id="searchInput">
            <button onclick="searchMedications()">Search</button>
        </div>

        <!-- Medications List -->
        <div class="medication-list" id="medicationsList">
            <?php
            // List of medications (could be dynamically populated from a database in a real application)
            $medications = [
                ["name" => "Paracetamol 500mg", "price" => 5.00],
                ["name" => "Amoxicillin 250mg", "price" => 10.00],
                ["name" => "Ibuprofen 400mg", "price" => 8.00],
                ["name" => "Cough Syrup", "price" => 12.00],
                ["name" => "Lisinopril 10mg", "price" => 15.00]
            ];

            // Generate the list of medications
            foreach ($medications as $medication) {
                echo '<div class="medication-item">';
                echo '<span class="medication-name">' . htmlspecialchars($medication["name"]) . '</span>';
                echo '<span class="medication-price">$' . number_format($medication["price"], 2) . '</span>';
                echo '<button class="order-button" onclick="redirectToPayment(\'' . addslashes($medication["name"]) . '\', ' . $medication["price"] . ')">Order</button>';
                echo '</div>';
            }
            ?>
        </div>

    </div>

    <script>
        function searchMedications() {
            const input = document.getElementById('searchInput').value.toLowerCase();
            const medicationItems = document.querySelectorAll('.medication-item');
            medicationItems.forEach(item => {
                const medicationName = item.querySelector('.medication-name').textContent.toLowerCase();
                if (medicationName.includes(input)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        function redirectToPayment(medicationName, price) {
            const quantity = prompt(`You are ordering: ${medicationName} at $${price}. How many would you like to order?`, "1");
            if (quantity !== null && quantity > 0) {
                // Calculate the total amount
                const totalAmount = price * quantity;

                // Construct the payment URL with parameters
                const paymentUrl = `paymenthsp.php?medication=${encodeURIComponent(medicationName)}&price=${price}&quantity=${quantity}&totalAmount=${totalAmount}`;

                // Redirect to the payment page
                window.location.href = paymentUrl;
            }
        }
    </script>

</body>
</html>
