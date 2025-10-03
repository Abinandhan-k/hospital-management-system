<?php
// Database connection (update with your database credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hospitalmng";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch doctor data from the database
$sql = "SELECT name, specialty, experience FROM doctors";
$result = $conn->query($sql);

// Fetch distinct specialties for the filter
$specialtyQuery = "SELECT DISTINCT specialty FROM doctors";
$specialtyResult = $conn->query($specialtyQuery);

// Fetch distinct experience levels for the filter
$experienceQuery = "SELECT DISTINCT experience FROM doctors ORDER BY experience ASC";
$experienceResult = $conn->query($experienceQuery);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Doctors - Hospital Management System</title>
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

        /* Filter Section */
        .filter-section {
            background-color: #e8f0f2;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: center;
        }

        .filter-section select {
            padding: 0.5rem;
            margin-right: 1rem;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        /* Doctors Grid */
        .doctors-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .doctor-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            padding: 1rem;
            text-align: center;
            flex: 1 1 calc(33.333% - 1rem);
            transition: transform 0.3s;
        }

        .doctor-card:hover {
            transform: scale(1.05);
        }

        .doctor-card h3 {
            font-size: 1.4rem;
            color: #344955;
        }

        .doctor-card p {
            font-size: 1rem;
            color: #777;
        }

        .doctor-card .experience {
            font-weight: bold;
            color: #f9aa33;
            margin-top: 0.5rem;
        }

        /* No Doctors Available */
        .no-doctors {
            text-align: center;
            color: #f9aa33;
            font-size: 1.5rem;
            font-weight: bold;
            margin-top: 2rem;
        }

        /* Back Button */
        .back-button {
            display: inline-block;
            margin: 1rem 0;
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
        <h1>Our Doctors</h1>
    </header>

    <!-- Main Container -->
    <div class="container">

        <!-- Back Button -->
        <a href="homepg.php" class="back-button">Back to Home</a>

        <!-- Filter Section -->
        <div class="filter-section">
            <select id="specialtyFilter">
                <option value="all">All Specialties</option>
                <?php if ($specialtyResult->num_rows > 0): ?>
                    <?php while ($row = $specialtyResult->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['specialty']) ?>"><?= htmlspecialchars(ucfirst($row['specialty'])) ?></option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>
            <select id="experienceFilter">
                <option value="all">All Experience Levels</option>
                <?php if ($experienceResult->num_rows > 0): ?>
                    <?php while ($row = $experienceResult->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['experience']) ?>"><?= htmlspecialchars($row['experience']) ?>+ Years</option>
                    <?php endwhile; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Doctors Grid -->
        <div class="doctors-grid" id="doctorsGrid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($doctor = $result->fetch_assoc()): ?>
                    <div class="doctor-card" data-specialty="<?= htmlspecialchars($doctor['specialty']) ?>" data-experience="<?= htmlspecialchars($doctor['experience']) ?>">
                        <h3><?= htmlspecialchars($doctor['name']) ?></h3>
                        <p><?= ucfirst(htmlspecialchars($doctor['specialty'])) ?></p>
                        <span class="experience"><?= htmlspecialchars($doctor['experience']) ?>+ Years Experience</span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-doctors">No doctors available at this time.</p>
            <?php endif; ?>
        </div>

        <!-- No Doctors Found -->
        <p id="noDoctorsMessage" class="no-doctors" style="display:none;">No doctors available based on the selected filters.</p>

    </div>

    <script>
        // Filter functionality
        document.getElementById('specialtyFilter').addEventListener('change', filterDoctors);
        document.getElementById('experienceFilter').addEventListener('change', filterDoctors);

        function filterDoctors() {
            const specialtyFilter = document.getElementById('specialtyFilter').value; // Get selected specialty
            const experienceFilter = document.getElementById('experienceFilter').value; // Get selected experience level

            let doctorFound = false;

            document.querySelectorAll('.doctor-card').forEach(card => {
                const specialty = card.getAttribute('data-specialty'); // Get specialty from doctor card
                const experience = parseInt(card.getAttribute('data-experience')); // Get experience from doctor card

                // Match specialty if "All" is selected or the specialty matches
                const specialtyMatch = (specialtyFilter === 'all' || specialty === specialtyFilter);

                // Match experience if "All" is selected or experience >= filter value
                const experienceMatch = (experienceFilter === 'all' || experience >= parseInt(experienceFilter));

                // Show the doctor card if both conditions match; otherwise, hide it
                if (specialtyMatch && experienceMatch) {
                    card.style.display = 'block';
                    doctorFound = true;
                } else {
                    card.style.display = 'none';
                }
            });

            // If no doctors match the filter criteria, show a message
            const noDoctorsMessage = document.getElementById('noDoctorsMessage');
            if (!doctorFound) {
                noDoctorsMessage.style.display = 'block';
            } else {
                noDoctorsMessage.style.display = 'none';
            }
        }
    </script>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
