<?php
// Set the content type to JSON
// Set the content type to JSON
header('Content-Type: application/json');

// Include database connection (adjust the details accordingly)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the userId from the GET request (you should sanitize the input to avoid SQL injection)
$userId = isset($_GET['userId']) ? $_GET['userId'] : '';

// Check if userId is provided
if (empty($userId)) {
    echo json_encode(array("error" => "User ID is required"));
    exit();
}

// SQL query to fetch the user details based on userId
$sql = "SELECT firstname, lastname, image_cropped, bio, email, cover_cropped, id, users_id FROM users WHERE id = ?";

// Prepare and execute the query
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $userId);  // 'i' is the type for integer userId
    $stmt->execute();
    $stmt->bind_result($firstName, $lastName, $imageCropped, $bio, $email, $cover_cropped, $id, $users_id);
    
    // Check if any result is found
    if ($stmt->fetch()) {
        // Construct the image URLs
        $imageUrl = 'http://192.168.0.112/alliesarena/uploads/' . ($imageCropped ?? 'aaimages/a1.jpg');
        $coverUrl = 'http://192.168.0.112/alliesarena/uploads/' . ($cover_cropped ?? 'aaimages/a1.jpg');
        
        // Return user details and image URL as JSON
        echo json_encode(array(
            "firstname" => $firstName,
            "lastname" => $lastName,
            "image_url" => $imageUrl,
            "bio" => $bio,
            "email" => $email,
            "cover_cropped" => $coverUrl,
            "id" => $id,
            "users_id" => $users_id,
        ));
    } else {
        // If no user is found
        echo json_encode(array("error" => "User not found"));
    }
    
    // Close the statement
    $stmt->close();
} else {
    // If the SQL statement couldn't be prepared
    echo json_encode(array("error" => "Failed to execute query"));
}

// Close the database connection
$conn->close();
?>
