<?php
// Database configuration
$host = 'localhost'; // Your database host
$db = 'bago'; // Your database name
$user = 'root'; // Your database username
$pass = ''; // Your database password

// Create a connection to the database
$conn = new mysqli($host, $user, $pass, $db);

// Check for a connection error
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn->connect_error]));
}

// Retrieve POST data
$post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
$status = isset($_POST['status']) ? intval($_POST['status']) : 0;

// Check if the post_id and status are valid
if ($post_id <= 0 || ($status !== 0 && $status !== 1)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input data']);
    exit();
}

// Update or insert like status in the database
// Assume a table structure like `likes` with `post_id` and `status` columns, or similar

// Check if a like record exists for the given post_id
$query = $conn->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ?");
$query->bind_param('i', $post_id);
$query->execute();
$query->bind_result($count);
$query->fetch();
$query->close();

if ($count > 0) {
    // Update the existing like record
    $query = $conn->prepare("UPDATE like_list SET status = ? WHERE post_id = ?");
    $query->bind_param('ii', $status, $post_id);
} else {
    // Insert a new like record
    $query = $conn->prepare("INSERT INTO like_list (post_id, status) VALUES (?, ?)");
    $query->bind_param('ii', $post_id, $status);
}
$query->execute();
$query->close();

// Get the new like count
$query = $conn->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ? AND status = 1");
$query->bind_param('i', $post_id);
$query->execute();
$query->bind_result($like_count);
$query->fetch();
$query->close();

// Return the result as JSON
echo json_encode(['status' => 'success', 'likes' => $like_count]);

// Close the database connection
$conn->close();
?>
