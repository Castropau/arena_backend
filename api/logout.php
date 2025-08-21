<?php
session_start();
require '../database/connect.php';

// Assuming the user ID is stored in the session
if (isset($_SESSION['id'])) {
    $userId = $_SESSION['id'];

    // Update the user's status to 'Offline'
    $stmt = $conn->prepare("UPDATE users SET statuss = 'Offline' WHERE id = ?"); // Use id instead of email
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare statement: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("i", $userId); // Assuming id is an integer
    
    if ($stmt->execute()) {
        // Clear session data
        session_unset();
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Logged out successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update user status or user not found.']);
    }

    $stmt->close();
} else {
    error_log("Session variables: " . print_r($_SESSION, true)); // Log session for debugging
    echo json_encode(['success' => false, 'message' => 'No user is currently logged in.']);
}
$conn->close();
?>
