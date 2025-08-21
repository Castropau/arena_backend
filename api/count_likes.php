<?php
header('Content-Type: application/json');

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Connection failed: ' . $conn->connect_error]);
    exit; // Stop further execution
}

// Get post_id from request
$post_id = isset($_POST['post_id']) ? $_POST['post_id'] : null;

if ($post_id === null) {
    echo json_encode(['status' => 'error', 'message' => 'Post ID is required']);
    exit;
}

// SQL query to count likes for the given post_id
$sql = "SELECT COUNT(*) AS like_count FROM like_list WHERE post_id = ?";

// Prepare and bind
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $post_id); // 'i' stands for integer
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Check if like count is fetched
if ($row) {
    echo json_encode(['status' => 'success', 'like_count' => $row['like_count']]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to fetch like count']);
}

// Close the database connection
$stmt->close();
$conn->close();
?>
