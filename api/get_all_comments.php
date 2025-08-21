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

// Get the post_id from the request
$post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;

// Check if post_id is valid
if ($post_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid post ID"]);
    exit();
}

// Fetch all comments along with user details (first name, last name, and image_cropped)
$sql = "
    SELECT c.id, c.post_id, c.member_id, c.message, c.date_created, c.date_updated,
           u.firstname, u.lastname, u.image_cropped, u.users_id
    FROM comment_list c
    JOIN users u ON c.member_id = u.id
    WHERE c.post_id = ? 
    ORDER BY COALESCE(c.date_updated, c.date_created) DESC
";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    echo json_encode(["status" => "error", "message" => "SQL statement preparation failed"]);
    exit();
}

$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if comments exist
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
            "users_id" => $row['users_id'],
            "date_created" => $row['date_created'],
            "date_updated" => $row['date_updated'],
            "firstname" => $row['firstname'],
            "lastname" => $row['lastname'],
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
