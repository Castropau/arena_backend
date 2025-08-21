<?php
header('Content-Type: application/json');

// Get the user ID from the query string
$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Validate the user ID
if ($userId <= 0) {
    echo json_encode(['error' => 'Invalid user ID']);
    exit;
}

// Database connection (replace with your actual connection details)
require '../database/connect.php';

// Query to get the cover image URL
$sql = "SELECT image_cover FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($coverCropped);
$stmt->fetch();

// Close the connection
$stmt->close();
$conn->close();

// Base URL for image directory
$baseImageUrl = '../uploads/';

$imageCoverUrl = $baseImageUrl . $coverCropped;

// Return the image cover URL as JSON
if ($coverCropped) {
    echo json_encode(['image_cover_url' => $imageCoverUrl]);
} else {
    echo json_encode(['error' => 'Cover image not found']);
}
?>
