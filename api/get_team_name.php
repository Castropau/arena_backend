<?php
// include your database connection file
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

// Get the POST data
$data = json_decode(file_get_contents("php://input"));
$user_id = $data->user_id;  // Get the user_id from the request

if (isset($user_id)) {
    // SQL query to get the team name based on user_id and the member count
    $sql = "SELECT t.full_name, t.id AS team_id, t.short_name, t.logo_cropped, t.cover_cropped, 
                   (SELECT COUNT(*) FROM team_members WHERE team_id = t.id) AS member_count
            FROM team_members tm 
            JOIN team t ON tm.team_id = t.id 
            WHERE tm.member_name = ?"; // Corrected column to user_id

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $user_id);  // Bind the user_id as integer
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Successfully found the user's team
            $row = $result->fetch_assoc();
            echo json_encode([
                "success" => true,
                "full_name" => $row['full_name'],
                "team_id" => $row['team_id'],
                "short_name" => $row['short_name'],
                "logo_cropped" => 'http://192.168.0.112/alliesarena/uploads/' . ($row['logo_cropped'] ?? 'aaimages/a1.jpg'),
                "cover_cropped" => 'http://192.168.0.112/alliesarena/uploads/' . ($row['cover_cropped'] ?? 'aaimages/a1.jpg'),
                "member_count" => $row['member_count'] // Include the member count in the response
            ]);
        } else {
            // No team found for the user
            echo json_encode(["success" => false, "message" => "User not found in any team"]);
        }

        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Failed to prepare the query."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "User ID not provided."]);
}

// Close the database connection
$conn->close();
?>
