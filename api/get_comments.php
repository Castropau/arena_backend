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

// Get the post_id and last_timestamp from the request
$post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
$last_timestamp = isset($_POST['last_timestamp']) ? $_POST['last_timestamp'] : '';

// Check if post_id and last_timestamp are valid
if ($post_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid post ID"]);
    exit();
}

// Fetch comments that were posted after the last_timestamp
$sql = "
    SELECT c.id, c.post_id, c.member_id, c.message, c.date_created, c.date_updated,
           u.firstname, u.lastname, u.image_cropped, u.users_id, u.id AS ids
    FROM comment_list c
    JOIN users u ON c.member_id = u.id
    WHERE c.post_id = ? AND c.date_created > ?
    ORDER BY c.date_created DESC
";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    echo json_encode(["status" => "error", "message" => "SQL statement preparation failed"]);
    exit();
}

$stmt->bind_param("is", $post_id, $last_timestamp);
$stmt->execute();
$result = $stmt->get_result();

// Check if new comments exist
if ($result->num_rows > 0) {
    $comments = [];
    while ($row = $result->fetch_assoc()) {
        // Set image path (fallback to default if image_cropped is NULL or empty)
        $image_cropped = $row['image_cropped'];
        $imagePath = 'http://192.168.0.112/alliesarena/uploads/' . ($image_cropped ? $image_cropped : 'aaimages/a1.jpg');
        
        $comments[] = [
            "id" => $row['id'],
            "post_id" => $row['post_id'],
            "member_id" => $row['member_id'],
            "message" => $row['message'],
            "date_created" => $row['date_created'],
            "date_updated" => $row['date_updated'],
            "firstname" => $row['firstname'],
            "users_id" => $row['users_id'],
            "lastname" => $row['lastname'],
            "ids" => $row['ids'],
            "image_cropped" => $imagePath, // Provide the full image path
        ];
    }
    echo json_encode(["status" => "success", "comments" => $comments]);
} else {
    echo json_encode(["status" => "success", "comments" => []]);
}

// Close the database connection
$stmt->close();
$conn->close();
?>
