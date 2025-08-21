<?php

// Configuration
require '../database/connect.php';

session_start();  // Ensure session is started

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed.']));
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepare and bind
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Log the attempt
    error_log("Attempting to log in with email: $email");

    // Check if user exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $hashedPassword = $user['password'];

        // Log the hashed password for debugging
        error_log("Stored Hash: " . $hashedPassword);

        // Verify password using bcrypt
        if (password_verify($password, $hashedPassword)) {
            // Prepare image path
            $imagePath = 'http://192.168.0.112/alliesarena/uploads/' . ($user['image_cropped'] ?? 'default_image.png');
            $dob = $user['dob'] ?? 'N/A';
            if ($dob != 'N/A') {
                try {
                    $dobDate = new DateTime($dob); // Create a DateTime object from the stored dob
                    $dob = $dobDate->format('F j, Y'); // Format as 'Month day, year' (e.g., January 1, 2024)
                } catch (Exception $e) {
                    error_log("Invalid date format for dob: $dob");
                    $dob = 'N/A'; // Default to 'N/A' if the date is invalid
                }
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Logged in successfully',
                'firstname' => $user['firstname'] ?? 'N/A',
                'lastname' => $user['lastname'] ?? 'N/A',
                'middlename' => $user['middlename'] ?? 'N/A',
                'ign' => $user['ign'] ?? 'N/A',
                'email' => $user['email'] ?? 'N/A',  // Ensure email is not null
                'gender' => $user['gender'] ?? 'N/A',  // Ensure gender is not null
                'dob' => $dob,
                'image' => $imagePath,
            ]);
            
        } else {
            error_log("Invalid password for user: $email");
            echo json_encode(['success' => false, 'message' => 'Invalid password']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>
