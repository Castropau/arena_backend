<?php
// get_team_members.php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the team_id from the POST data
$data = json_decode(file_get_contents("php://input"));
$team_id = $data->team_id;

// SQL query to fetch all members based on team_id
$query = "SELECT u.firstname, u.lastname, tm.role, u.id, u.image_cropped, u.cover_cropped, u.users_id, u.ign
          FROM team_members tm
          JOIN users u ON tm.member_name = u.id
          WHERE tm.team_id = ?"; // Added image_cropped and cover_cropped fields

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $team_id);  // Bind the team_id parameter
$stmt->execute();
$result = $stmt->get_result();

// Check if any members exist
$members = [];
while ($row = $result->fetch_assoc()) {
    // Construct the image URLs with fallback to default images if not available
    $imageUrl = 'http://192.168.0.112/alliesarena/uploads/' . ($row['image_cropped'] ?: 'aaimages/a1.jpg');
    $coverUrl = 'http://192.168.0.112/alliesarena/uploads/' . ($row['cover_cropped'] ?: 'aaimages/a1.jpg');
    
    // Add member data along with image URLs to the members array
    $members[] = [
        'firstname' => $row['firstname'],
        'lastname' => $row['lastname'],
        'role' => $row['role'],
        'id' => $row['id'],
        'image_url' => $imageUrl,   // Include the profile image URL
        'cover_url' => $coverUrl,   // Include the cover image URL
        'users_id' => $row['users_id'], // Add company name (users_id)
        'ign' => $row['ign'],
    ];
}

// Check if any members were found and return the appropriate response
if (count($members) > 0) {
    echo json_encode(['success' => true, 'members' => $members]);
} else {
    echo json_encode(['success' => false, 'message' => 'No members found']);
}

$stmt->close();
$conn->close();
?>
