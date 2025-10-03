<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Branches</title>
    <style>
        /* Basic Reset */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; color: #333; }
        /* Header */
        header { background-color: #344955; color: white; text-align: center; padding: 1.5rem 0; }
        header h1 { font-size: 2rem; color: #f9aa33; }
        /* Main Container */
        .container { max-width: 1000px; margin: 2rem auto; padding: 1rem; background-color: white; border-radius: 10px; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); }
        /* Hospital Section */
        .hospital-branch { margin-bottom: 2rem; padding: 1rem; border-bottom: 1px solid #ddd; }
        .hospital-branch h2 { color: #344955; font-size: 1.8rem; margin-bottom: 0.5rem; }
        .hospital-branch p { font-size: 1rem; color: #555; line-height: 1.5; }
        /* Contact Details */
        .contact-details { margin-top: 1rem; font-size: 0.9rem; color: #777; }
        .contact-details p { margin-bottom: 0.3rem; }
        /* Facilities */
        .facilities { margin-top: 1rem; font-size: 0.9rem; }
        .facilities h3 { color: #344955; font-size: 1.2rem; margin-top: 0.5rem; }
        .facilities ul { list-style: disc; margin: 0.5rem 0 0 1.5rem; color: #555; }
        /* Back Button */
        .back-button { display: inline-block; margin-top: 1.5rem; padding: 0.7rem 1.5rem; background-color: #f9aa33; color: white; border: none; border-radius: 5px; text-decoration: none; font-weight: bold; transition: background-color 0.3s; }
        .back-button:hover { background-color: #344955; }
    </style>
</head>
<body>

    <!-- Header Section -->
    <header>
        <h1>Our Hospital Branches</h1>
    </header>

    <!-- Main Container -->
    <div class="container">

        <?php
        // Array to store hospital branch data
        $branches = [
            [
                "name" => "Main City Hospital",
                "description" => "Located in the heart of the city, the Main City Hospital is equipped with state-of-the-art facilities and provides top-notch healthcare services to the community.",
                "address" => "123 Main Street, City Center",
                "phone" => "+1 (123) 456-7890",
                "email" => "maincity@hospital.com",
                "facilities" => [
                    "24/7 Emergency Care",
                    "Advanced Imaging Center",
                    "ICU and NICU Units",
                    "Pharmacy and Laboratory Services",
                    "Specialty Clinics"
                ]
            ],
            [
                "name" => "Suburban General Hospital",
                "description" => "This suburban hospital provides essential healthcare services to residents in the surrounding communities with a focus on family care and general wellness.",
                "address" => "456 Suburb Road, Suburb Town",
                "phone" => "+1 (123) 555-0198",
                "email" => "suburb@hospital.com",
                "facilities" => [
                    "Outpatient Services",
                    "Maternity Ward",
                    "Orthopedic Care",
                    "Rehabilitation Center",
                    "Laboratory and Imaging"
                ]
            ]
        ];

        // Loop through each branch and display the data
        foreach ($branches as $branch) {
            echo '<div class="hospital-branch">';
            echo '<h2>' . htmlspecialchars($branch["name"]) . '</h2>';
            echo '<p>' . htmlspecialchars($branch["description"]) . '</p>';
            echo '<div class="contact-details">';
            echo '<p><strong>Address:</strong> ' . htmlspecialchars($branch["address"]) . '</p>';
            echo '<p><strong>Phone:</strong> ' . htmlspecialchars($branch["phone"]) . '</p>';
            echo '<p><strong>Email:</strong> ' . htmlspecialchars($branch["email"]) . '</p>';
            echo '</div>';
            echo '<div class="facilities">';
            echo '<h3>Facilities</h3>';
            echo '<ul>';
            foreach ($branch["facilities"] as $facility) {
                echo '<li>' . htmlspecialchars($facility) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
            echo '</div>';
        }
        ?>

        <!-- Back Button -->
        <a href="homepg.php" class="back-button">Return to home</a>
    </div>

</body>
</html>
