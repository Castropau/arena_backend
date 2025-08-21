<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

// Create the connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the post_id from the request
$post_id = isset($_GET['post_id']) ? $_GET['post_id'] : null;

// Check if post_id is provided
if ($post_id) {
    // SQL query to count the number of comments for the given post_id
    $sql = "SELECT COUNT(*) AS comment_count FROM comment_list WHERE post_id = ?";

    // Prepare the statement
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $post_id);  // 'i' is for integer
        $stmt->execute();
        $stmt->bind_result($comment_count);
        $stmt->fetch();

        // Send the response as JSON
        echo json_encode([
            'status' => 'success',
            'comment_count' => $comment_count
        ]);

        // Close the statement
        $stmt->close();
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error preparing the SQL query'
        ]);
    }
} else {
    // Missing post_id parameter
    echo json_encode([
        'status' => 'error',
        'message' => 'post_id not provided'
    ]);
}

// Close the connection
$conn->close();
?>
