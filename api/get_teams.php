<?php
header('Content-Type: application/json');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago"; // Replace with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));

if (isset($data->user_id)) {
    $user_id = $data->user_id;

    // Query to fetch all teams with their short_name, full_name, creator's first and last name
    $sql = "SELECT t.id, t.short_name, t.full_name, u.firstname, u.lastname, t.created_by, t.date_created, t.date_updated, t.logo_cropped
            FROM team t
            JOIN users u ON t.created_by = u.id"; // Assuming 'created_by' stores the user id of the creator
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $teams = [];

        while ($row = $result->fetch_assoc()) {
            // Create the team array with necessary details
            $teams[] = [
                'id' => $row['id'],
                'short_name' => $row['short_name'],
                'team_name' => $row['short_name'],
                'creator' => $row['firstname'] . ' ' . $row['lastname'], // Concatenate first and last name for creator
                'created_by' => $row['created_by'],
                'date_created' => $row['date_created'],
                'date_updated' => $row['date_updated'],
                // Add the profile image URL
                'profile_image' => 'http://192.168.0.112/alliesarena/uploads/' . ($row['logo_cropped'] ?? 'aaimages/a1.jpg')
            ];
        }

        echo json_encode($teams); // Return the team data in JSON format
    } else {
        echo json_encode(["error" => "No teams found"]);
    }
} else {
    echo json_encode(["error" => "User ID is required"]);
}

$conn->close();
?>
