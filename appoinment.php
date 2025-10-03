<?php
// Database connection (adjust with your actual database details)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospitalmng"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission (Save appointment)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id']; // Use patient_id as per the schema
    $doctor_name = $_POST['doctor_name'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    // Check if the patient already has an appointment with the same doctor
    $check_sql = "SELECT * FROM appointments 
                  WHERE patient_id = '$patient_id' 
                  AND doctor_name = '$doctor_name'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        // Appointment already exists
        echo "<script>alert('Error: This patient already has an appointment with this doctor.');</script>";
    } else {
        // Insert the new appointment into the database
        $sql = "INSERT INTO appointments (patient_id, doctor_name, appointment_date, appointment_time)
                VALUES ('$patient_id', '$doctor_name', '$appointment_date', '$appointment_time')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('New appointment scheduled successfully.');</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}

// Get the current date and time
$current_datetime = date('Y-m-d H:i:s');

// Fetch existing appointments from the database
$sql = "SELECT a.doctor_name, a.appointment_date, a.appointment_time, a.booked_at, p.name AS patient_name
        FROM appointments a 
        LEFT JOIN patients p ON a.patient_id = p.id
        WHERE CONCAT(a.appointment_date, ' ', a.appointment_time) >= '$current_datetime'
        ORDER BY a.appointment_date ASC, a.appointment_time ASC";

$result = $conn->query($sql);

// Fetch patients for the dropdown
$patients_sql = "SELECT id, name FROM patients";
$patients_result = $conn->query($patients_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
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
            font-size: 2.5rem;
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

        /* Appointment Form */
        .appointment-form {
            margin-bottom: 2rem;
        }

        .appointment-form h2 {
            color: #344955;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-group button {
            padding: 0.7rem 1.5rem;
            background-color: #f9aa33;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s;
            cursor: pointer;
        }

        .form-group button:hover {
            background-color: #344955;
        }

        /* Appointment Table */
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
        <h1>Appointments</h1>
    </header>

    <!-- Main Container -->
    <div class="container">

        <!-- Appointment Form -->
        <div class="appointment-form">
            <h2>Schedule a New Appointment</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="patient-id">Patient</label>
                    <select id="patient-id" name="patient_id" required>
                        <option value="" disabled selected>Select a patient</option>
                        <?php
                        if ($patients_result->num_rows > 0) {
                            while ($patient = $patients_result->fetch_assoc()) {
                                echo "<option value='" . $patient['id'] . "'>" . $patient['name'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="doctor-name">Doctor</label>
                    <select id="doctor-name" name="doctor_name" required>
                        <option value="" disabled selected>Select a doctor</option>
                        <option value="Dr. John Doe">Dr. John Doe - Cardiologist</option>
                        <option value="Dr. Jane Smith">Dr. Jane Smith - Pediatrician</option>
                        <option value="Dr. Emily Johnson">Dr. Emily Johnson - Orthopedic Surgeon</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="appointment-date">Date</label>
                    <input type="date" id="appointment-date" name="appointment_date" required>
                </div>
                <div class="form-group">
                    <label for="appointment-time">Time</label>
                    <input type="time" id="appointment-time" name="appointment_time" required>
                </div>
                <div class="form-group">
                    <button type="submit">Schedule Appointment</button>
                </div>
            </form>
        </div>

        <!-- Existing Appointments Table -->
        <h2>Existing Appointments</h2>
        <table>
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Booked At</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . $row['patient_name'] . "</td>
                                <td>" . $row['doctor_name'] . "</td>
                                <td>" . $row['appointment_date'] . "</td>
                                <td>" . $row['appointment_time'] . "</td>
                                <td>" . $row['booked_at'] . "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No upcoming appointments.</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Back Button -->
        <a href="homepg.php" class="back-button">Back to Main Page</a>
    </div>

</body>
</html>

<?php
// Close the connection
$conn->close();
?>
