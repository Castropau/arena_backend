<?php
// Database connection
$servername = "localhost";
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "bago"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the POST data
$post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
$member_id = isset($_POST['member_id']) ? intval($_POST['member_id']) : 0;
$message = isset($_POST['comment']) ? $_POST['comment'] : '';

// Validate input
if ($post_id <= 0 || $member_id <= 0 || empty($message)) {
    echo json_encode(["status" => "error", "message" => "Invalid input"]);
    exit();
}

// Insert the new comment into the database
$stmt = $conn->prepare("INSERT INTO comment_list (post_id, member_id, message) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $post_id, $member_id, $message);

if ($stmt->execute()) {
    // Get the last inserted ID and other details
    $comment_id = $stmt->insert_id;
    $stmt->close();

    // Fetch the newly inserted comment data
    $result = $conn->query("SELECT c.id, c.post_id, c.member_id, c.message, c.date_created, u.firstname, u.lastname, u.image_cropped, u.users_id
                            FROM comment_list c
                            JOIN users u ON c.member_id = u.id
                            WHERE c.id = $comment_id");

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image_cropped = $row['image_cropped'] ? $row['image_cropped'] : 'aaimages/a1.jpg'; // Fallback image if no custom image
        echo json_encode([
            "status" => "success",
            "comment" => [
                "id" => $row['id'],
                "post_id" => $row['post_id'],
                "users_id" => $row['users_id'],
                "member_id" => $row['member_id'],
                "message" => $row['message'],
                "date_created" => $row['date_created'],
                "firstname" => $row['firstname'],
                "lastname" => $row['lastname'],
                "image_cropped" => "http://192.168.0.112/alliesarena/uploads/$image_cropped"
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to retrieve the comment"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Failed to insert comment"]);
}

$conn->close();
?>
