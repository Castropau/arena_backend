<?php
// recent_conversations.php

// recent_conversations.php

header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the user_id from the request
$data = json_decode(file_get_contents("php://input"));
$user_id = $data->user_id;

if (!$user_id) {
    echo json_encode(['error' => 'User ID is required']);
    exit;
}

// Query the messages table to get recent conversations for the user, including sender and receiver
$query = "
    SELECT DISTINCT 
        CASE
            WHEN m.from_user = ? THEN m.to_user
            ELSE m.from_user
        END AS other_user_id, 
        u.username, u.firstname, u.lastname, u.users_id, u.id, u.image_cropped AS user_image, 
        MAX(m.date_created) AS last_message_timestamp, m.id AS message_id
    FROM messages m
    JOIN users u ON u.id = CASE
                              WHEN m.from_user = ? THEN m.to_user
                              ELSE m.from_user
                            END
    WHERE m.from_user = ? OR m.to_user = ?
    GROUP BY other_user_id, u.username, u.id, u.image
    ORDER BY last_message_timestamp DESC
    LIMIT 10
";

// Prepare and execute the query
$stmt = $conn->prepare($query);
$stmt->bind_param("iiii", $user_id, $user_id, $user_id, $user_id);
$stmt->execute();

// Get the result
$result = $stmt->get_result();
$conversations = [];

// Loop through the results and build the response
while ($row = $result->fetch_assoc()) {
    // Construct the image URL based on the user's profile image
    $imageUrl = 'http://192.168.0.106/alliesarena/uploads/' . ($row['user_image'] ?? 'aaimages/a1.jpg');
    
    // Add the image URL to the conversation
    $row['image'] = $imageUrl;
    
    // Add message ID for pop count updates
    $conversations[] = $row;
}

// Close the statement and connection
$stmt->close();
$conn->close();

// Return the result as a JSON response
echo json_encode(['conversations' => $conversations]);
?>
