<?php
// Establish a database connection (modify these parameters according to your setup)
require 'database/connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'])) {
    $username = $_POST['username'];

    // Check if the username is more than 3 characters
    if (strlen($username) < 3) {
        echo 'short'; // Signal that the username is too short
    } else {
        // Check if the username already exists in the database
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo 'taken';
        } else {
            echo 'available';
        }

        $stmt->close();
    }
}

$conn->close();
?>
