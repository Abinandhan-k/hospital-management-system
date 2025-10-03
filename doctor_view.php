<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospitalmng"; // replace with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch all doctors and their appointments along with patient details
$sql = "SELECT a.doctor_name, a.appointment_date, a.appointment_time, a.booked_at,
               p.name AS patient_name, p.email, p.phone, p.address
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        ORDER BY a.doctor_name, a.appointment_date, a.appointment_time";

$result = $conn->query($sql);

// Group appointments by doctor
$appointments_by_doctor = [];
while ($row = $result->fetch_assoc()) {
    $appointments_by_doctor[$row['doctor_name']][] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointments</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 90%;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .doctor-table {
            margin-bottom: 40px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #344955;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }

        /* Back Button */
        .back-button {
            display: inline-block;
            margin: 20px 0;
            padding: 10px 20px;
            background-color: #f9aa33;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-button:hover {
            background-color: #344955;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Doctor Appointments</h1>

    <?php
    // Loop through each doctor and display their appointments in separate tables
    foreach ($appointments_by_doctor as $doctor_name => $appointments) {
        echo "<div class='doctor-table'>";
        echo "<h2>Appointments for " . htmlspecialchars($doctor_name) . "</h2>";

        // Check if there are any appointments for this doctor
        if (count($appointments) > 0) {
            echo "<table>
                    <thead>
                        <tr>
                            <th>Appointment Date</th>
                            <th>Appointment Time</th>
                            <th>Booked At</th>
                            <th>Patient Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>";

            // Output each appointment
            foreach ($appointments as $appointment) {
                echo "<tr>
                        <td>" . $appointment['appointment_date'] . "</td>
                        <td>" . $appointment['appointment_time'] . "</td>
                        <td>" . $appointment['booked_at'] . "</td>
                        <td>" . $appointment['patient_name'] . "</td>
                        <td>" . $appointment['email'] . "</td>
                        <td>" . $appointment['phone'] . "</td>
                        <td>" . $appointment['address'] . "</td>
                      </tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<p>No appointments scheduled for this doctor.</p>";
        }
        echo "</div>";
    }

    $conn->close();
    ?>

    <a href="homepg.php" class="back-button">Back to Main Page</a>
</div>

</body>
</html>
