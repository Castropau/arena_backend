<?php

// Include database connection
require_once '../database/connect.php';

// Check if the form data is set
if (isset($_POST['id'])) {
    $member_id = $_POST['id']; // Get the logged-in user ID from the form

    // Prepare the SQL query to delete the member from the team
    $query = "DELETE FROM team_members WHERE member_name = ?"; // We only filter by member_name

    // Initialize a prepared statement
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("i", $member_id); // Bind the parameter (member_id only)
        
        if ($stmt->execute()) {
            // If deletion is successful, return a success response
            $stmt->close();
            echo json_encode(["status" => "success", "message" => "Your application has been successfully canceled."]);
            exit;
        } else {
            // If there's an error during deletion, return an error response
            $stmt->close();
            echo json_encode(["status" => "error", "message" => "An error occurred while canceling your application."]);
            exit;
        }
    } else {
        // If there was an error preparing the statement
        echo json_encode(["status" => "error", "message" => "Unable to prepare the database query."]);
        exit;
    }
} else {
    // If required parameters are not set (member_id)
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
    exit;
}
?>
