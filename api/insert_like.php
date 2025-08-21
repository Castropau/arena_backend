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
    // Get data from the POST request
    $post_id = $_POST['post_id'];
    $member_id = $_POST['member_id'];

    // Check if post_id and member_id are not empty
    if (empty($post_id) || empty($member_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input: post_id or member_id is missing']);
        exit;
    }

    // Check if the like already exists
    $check_query = "SELECT * FROM like_list WHERE post_id = '$post_id' AND member_id = '$member_id'";
    $check_result = $conn->query($check_query);

    if ($check_result->num_rows > 0) {
        // If the like exists, delete it (remove the like)
        $delete_query = "DELETE FROM like_list WHERE post_id = '$post_id' AND member_id = '$member_id'";
        if ($conn->query($delete_query) === TRUE) {
            echo json_encode(['status' => 'success', 'message' => 'Like removed']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to remove like']);
        }
    } else {
        // If the like doesn't exist, insert it (add the like)
        $insert_query = "INSERT INTO like_list (post_id, member_id) VALUES ('$post_id', '$member_id')";
        if ($conn->query($insert_query) === TRUE) {
            echo json_encode(['status' => 'success', 'message' => 'Like added']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to add like']);
        }
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

$conn->close();
?>
