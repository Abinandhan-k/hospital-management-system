<?php
// Database connection settings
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

// Query to retrieve room data
$sql = "SELECT room_number, room_type, status, COALESCE(patient, '-') AS patient FROM rooms";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Management</title>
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
            max-width: 1000px;
            margin: 2rem auto;
            padding: 1rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Room Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 0.8rem;
            text-align: center;
        }

        th {
            background-color: #344955;
            color: white;
        }

        td {
            background-color: #f9f9f9;
        }

        /* Availability Status */
        .available {
            color: green;
            font-weight: bold;
        }

        .occupied {
            color: red;
            font-weight: bold;
        }

        /* Back Button */
        .back-button {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.7rem 1.5rem;
            background-color: #f9aa33;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #344955;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <header>
        <h1>Room Management</h1>
    </header>

    <!-- Main Container -->
    <div class="container">
        
        <h2>Room Availability and Details</h2>
        <p>Manage room assignments, availability, and occupancy status below.</p>

        <!-- Room Table -->
        <table>
            <thead>
                <tr>
                    <th>Room Number</th>
                    <th>Room Type</th>
                    <th>Occupancy Status</th>
                    <th>Patient Assigned</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($room = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($room['room_number']) ?></td>
                            <td><?= htmlspecialchars($room['room_type']) ?></td>
                            <td class="<?= htmlspecialchars($room['status']) ?>"><?= ucfirst(htmlspecialchars($room['status'])) ?></td>
                            <td><?= htmlspecialchars($room['patient']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No rooms available</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Back Button -->
        <a href="homepg.php" class="back-button">Back to Main Page</a>
    </div>

    <?php $conn->close(); ?>

</body>
</html>
