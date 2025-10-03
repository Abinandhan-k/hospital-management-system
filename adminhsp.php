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

// Add new doctor
if (isset($_POST['add_doctor'])) {
    $doctor_name = $_POST['doctor_name'];
    $specialty = $_POST['specialty'];
    $experience = $_POST['experience'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO doctors (name, specialty, experience, username, password)
            VALUES ('$doctor_name', '$specialty', '$experience', '$username', '$hashed_password')";
    
    if ($conn->query($sql) === TRUE) {
        echo "New doctor added successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Add new patient
if (isset($_POST['add_patient'])) {
    $patient_name = $_POST['patient_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hash the password before storing it
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO patients (name, email, phone, address, username, password)
            VALUES ('$patient_name', '$email', '$phone', '$address', '$username', '$hashed_password')";
    
    if ($conn->query($sql) === TRUE) {
        echo "New patient added successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Update doctor
if (isset($_POST['update_doctor'])) {
    $doctor_id = $_POST['doctor_id'];
    $doctor_name = $_POST['doctor_name'];
    $specialty = $_POST['specialty'];
    $experience = $_POST['experience'];
    $username = $_POST['username'];
    $password = $_POST['password']; // The password input can be optional

    // If password is provided, hash it before updating
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE doctors SET name='$doctor_name', specialty='$specialty', experience='$experience', username='$username', password='$hashed_password' WHERE id='$doctor_id'";
    } else {
        $sql = "UPDATE doctors SET name='$doctor_name', specialty='$specialty', experience='$experience', username='$username' WHERE id='$doctor_id'";
    }
    
    if ($conn->query($sql) === TRUE) {
        echo "Doctor updated successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Update patient
if (isset($_POST['update_patient'])) {
    $patient_id = $_POST['patient_id'];
    $patient_name = $_POST['patient_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password']; // The password input can be optional

    // If password is provided, hash it before updating
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE patients SET name='$patient_name', email='$email', phone='$phone', address='$address', username='$username', password='$hashed_password' WHERE id='$patient_id'";
    } else {
        $sql = "UPDATE patients SET name='$patient_name', email='$email', phone='$phone', address='$address', username='$username' WHERE id='$patient_id'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Patient updated successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch patients and doctors
$patients_result = $conn->query("SELECT * FROM patients");
$doctors_result = $conn->query("SELECT * FROM doctors");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <style>
        /* Basic styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 1rem;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #344955;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
        }

        .form-group input, .form-group select, .form-group textarea {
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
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

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0, 0, 0);
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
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

    <div class="container">
        <h1>Hospital Management System</h1>

        <!-- Add Doctor Button -->
        <button onclick="openModal('addDoctorModal')">Add Doctor</button>
        <!-- Add Patient Button -->
        <button onclick="openModal('addPatientModal')">Add Patient</button>

        <!-- Doctors Table -->
        <h2>Doctors</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Specialty</th>
                    <th>Experience</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($doctors_result->num_rows > 0) {
                    while ($row = $doctors_result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . $row['name'] . "</td>
                                <td>" . $row['specialty'] . "</td>
                                <td>" . $row['experience'] . "</td>
                                <td>" . $row['username'] . "</td>
                                <td>" . $row['password'] . "</td>
                                <td>" . $row['created_at'] . "</td>
                                  
                                <td>
                                    <button onclick=\"openModal('updateDoctorModal', " . $row['id'] . ")\">Edit</button>
                                    <button onclick=\"openModal('deleteDoctorModal', " . $row['id'] . ")\">Delete</button>
                                </td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No doctors found</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Patients Table -->
        <h2>Patients</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($patients_result->num_rows > 0) {
                    while ($row = $patients_result->fetch_assoc()) {
                        echo "<tr>
                                <td>" . $row['name'] . "</td>
                                <td>" . $row['email'] . "</td>
                                <td>" . $row['phone'] . "</td>
                                <td>" . $row['address'] . "</td>
                                <td>" . $row['username'] . "</td>
                                <td>" . $row['password'] . "</td>
                                <td>" . $row['created_at'] . "</td>
                                  
                                <td>
                                    <button onclick=\"openModal('updatePatientModal', " . $row['id'] . ")\">Edit</button>
                                    <button onclick=\"openModal('deletePatientModal', " . $row['id'] . ")\">Delete</button>
                                </td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No patients found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Update Doctor Modal -->
    <div id="updateDoctorModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('updateDoctorModal')">&times;</span>
            <h2>Update Doctor</h2>
            <form action="" method="POST">
                <input type="hidden" name="doctor_id" id="doctor_id">
                <div class="form-group">
                    <label for="doctor_name">Doctor Name</label>
                    <input type="text" name="doctor_name" id="doctor_name" required>
                </div>
                <div class="form-group">
                    <label for="specialty">Specialty</label>
                    <input type="text" name="specialty" id="specialty" required>
                </div>
                <div class="form-group">
                    <label for="experience">Experience</label>
                    <input type="text" name="experience" id="experience" required>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password">
                </div>
                <div class="form-group">
                    <button type="submit" name="update_doctor">Update Doctor</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Update Patient Modal -->
    <div id="updatePatientModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('updatePatientModal')">&times;</span>
            <h2>Update Patient</h2>
            <form action="" method="POST">
                <input type="hidden" name="patient_id" id="patient_id">
                <div class="form-group">
                    <label for="patient_name">Patient Name</label>
                    <input type="text" name="patient_name" id="patient_name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" required>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea name="address" id="address" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password">
                </div>
                <div class="form-group">
                    <button type="submit" name="update_patient">Update Patient</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(modalId, id = null) {
            const modal = document.getElementById(modalId);
            modal.style.display = "block";

            if (id) {
                fetch(`getData.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if(modalId === 'updateDoctorModal') {
                        document.getElementById('doctor_id').value = data.id;
                        document.getElementById('doctor_name').value = data.name;
                        document.getElementById('specialty').value = data.specialty;
                        document.getElementById('experience').value = data.experience;
                        document.getElementById('username').value = data.username;
                    } else if(modalId === 'updatePatientModal') {
                        document.getElementById('patient_id').value = data.id;
                        document.getElementById('patient_name').value = data.name;
                        document.getElementById('email').value = data.email;
                        document.getElementById('phone').value = data.phone;
                        document.getElementById('address').value = data.address;
                        document.getElementById('username').value = data.username;
                    }
                });
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.style.display = "none";
        }
    </script>
     <a href="homepg.php" class="back-button">Back to Main Page</a>
</body>
</html>
