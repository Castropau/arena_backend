<?php
// leave_team.php

// Include database connection
require_once '../database/connect.php';

// Check if the necessary POST data exists
if (isset($_POST['id'])) {
    
    $user_id = $_POST['id'];

    // Prepare query to delete the user from the team
    $query = "DELETE FROM team_members WHERE member_name = ?";

    // Initialize the prepared statement
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("i", $user_id);  // Bind the parameters

        if ($stmt->execute()) {
            // Successfully removed the user from the team
            echo json_encode(["status" => "success", "message" => "You have left the team."]);
           
        } else {
            echo json_encode(["status" => "error", "message" => "Error leaving the team."]);
        }

        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to prepare query."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}
?>
