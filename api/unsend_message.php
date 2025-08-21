<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from the incoming JSON request body
$data = json_decode(file_get_contents('php://input'), true);

// Extract parameters from the received JSON
$message_id = $data['message_id'];
$user_id = $data['user_id'];
$other_user_id = $data['other_user_id'];

// Check if all required parameters are set
if (isset($message_id) && isset($user_id) && isset($other_user_id)) {
    // Your database query to mark the message as deleted (unsent)
    $query = "UPDATE messages SET delete_flag = 1 WHERE id = ? AND from_user = ? AND to_user = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iii", $message_id, $user_id, $other_user_id);

    if ($stmt->execute()) {
        // Success: Return a success message with additional data
        echo json_encode([
            "success" => true,
            "message" => "Message successfully unsent",  // Success message
            "message_id" => $message_id,               // ID of the message that was unsent
            "user_id" => $user_id                      // User ID of the sender
        ]);
    } else {
        // Failure: Return an error message with the MySQL error
        echo json_encode([
            "success" => false,
            "message" => "Failed to unsend message",    // Error message
            "error" => $stmt->error                    // Detailed error message from MySQL
        ]);
    }

    $stmt->close();
} else {
    // Missing parameters: Return an error response
    echo json_encode([
        "success" => false,
        "message" => "Missing parameters"           // Error message for missing params
    ]);
}

$conn->close();
?>
