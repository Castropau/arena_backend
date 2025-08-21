<?php
// Assuming you are using MySQL database
header('Content-Type: application/json');

// Database connection parameters
$host = "localhost";
$dbname = "bago";
$username = "root";
$password = "";

// Create a connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the 'user_id' is provided
if (isset($_GET['user_id'])) {
    $userId = $_GET['user_id'];

    // Query to fetch user details and image_cropped from the database
    $query = "SELECT firstname, lastname, image_cropped FROM users WHERE id = ?";
    
    // Prepare and execute the query
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("i", $userId); // 'i' means integer
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($firstname, $lastname, $image_cropped);

        // Check if the user was found
        if ($stmt->num_rows > 0) {
            $stmt->fetch();

            // Set default image if no cropped image exists
            $imagePath = 'http://192.168.0.112/alliesarena/uploads/' . ($image_cropped ?? 'aaimages/a1.jpg');

            // Prepare the response
            $response = array(
                "status" => "success",
                "user" => array(
                    "firstname" => $firstname,
                    "lastname" => $lastname,
                    "profile_image" => $imagePath  // Adding profile image path to the response
                )
            );
        } else {
            // User not found
            $response = array(
                "status" => "error",
                "message" => "User not found"
            );
        }

        // Close the statement
        $stmt->close();
    } else {
        // SQL query preparation failed
        $response = array(
            "status" => "error",
            "message" => "Error preparing the query"
        );
    }

    // Close the database connection
    $conn->close();
} else {
    // 'user_id' parameter not provided
    $response = array(
        "status" => "error",
        "message" => "User ID not provided"
    );
}

// Set the content type to JSON and output the response
header('Content-Type: application/json');
echo json_encode($response);
?>
