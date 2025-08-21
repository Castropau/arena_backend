<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Get the JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Check if the required fields are provided
if (isset($data['user_id']) && isset($data['old_password']) && isset($data['new_password'])) {
    $user_id = $data['user_id'];
    $old_password = $data['old_password'];
    $new_password = $data['new_password'];

    // Validate new password length
    if (strlen($new_password) < 8) {
        echo json_encode(['message' => 'New password must be at least 8 characters']);
        exit();
    }

    // Get the stored password for the user
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($stored_password);
    
    if ($stmt->num_rows > 0) {
        $stmt->fetch();
        
        // Verify the old password
        if (password_verify($old_password, $stored_password)) {
            // Hash the new password
            $new_password_hashed = password_hash($new_password, PASSWORD_BCRYPT);

            // Prepare and execute the update query
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $new_password_hashed, $user_id);

            if ($update_stmt->execute()) {
                // Success
                echo json_encode(['message' => 'Success']);
            } else {
                // Error executing query
                echo json_encode(['message' => 'Failed to update password']);
            }

            $update_stmt->close();
        } else {
            // Old password does not match
            echo json_encode(['message' => 'Incorrect old password']);
        }
    } else {
        // User not found
        echo json_encode(['message' => 'User not found']);
    }

    $stmt->close();
} else {
    // Missing parameters
    echo json_encode(['message' => 'Invalid input']);
}

// Close the database connection
$conn->close();
?>
