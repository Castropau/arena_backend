<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post_id = $_POST['post_id'];
    $member_id = $_POST['member_id'];

    if (empty($post_id) || empty($member_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input: post_id or member_id is missing']);
        exit;
    }

    // Check if the user has liked the post
    $check_query = "SELECT * FROM like_list WHERE post_id = '$post_id' AND member_id = '$member_id'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        // User has liked the post
        echo json_encode(['status' => 'success', 'liked' => '1']);
    } else {
        // User has not liked the post
        echo json_encode(['status' => 'success', 'liked' => '0']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

$conn->close();
?>
