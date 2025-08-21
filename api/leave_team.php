<?php
// include your database connection file
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago"; // Replace with your actual database name

// Set the header to indicate JSON response
header('Content-Type: application/json');

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Get the POST data
$data = json_decode(file_get_contents("php://input"));

// Get the user ID from the request (This is assumed to be `member_name` in your table)
$user_id = $data->user_id;  // This is the key we are expecting from Flutter

// Check if the user_id is provided
if (isset($user_id)) {
    // SQL query to remove the member from the team based on user_id
    $sql = "DELETE FROM team_members WHERE member_name = ?";  // Assuming member_name corresponds to user_id

    // Prepare the statement
    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters to the SQL query
        $stmt->bind_param("i", $user_id);  // Assuming user_id is an integer
        
        // Execute the query
        if ($stmt->execute()) {
            // Check if the user was successfully removed
            if ($stmt->affected_rows > 0) {
                // Successfully removed user
                echo json_encode(["success" => true, "message" => "User removed from the team."]);
            } else {
                // If no rows were affected (user was not found in the team)
                echo json_encode(["success" => false, "message" => "User not found in the team."]);
            }
        } else {
            // Error executing the query
            echo json_encode(["success" => false, "message" => "Error removing the user."]);
        }

        // Close the statement
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Failed to prepare the query."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "User ID not provided."]);
}

// Close the database connection
$conn->close();
?>
