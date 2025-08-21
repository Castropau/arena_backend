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

if (isset($data->user_id) && isset($data->team_id) && isset($data->member_name) && isset($data->role)) {
    $user_id = $data->user_id;
    $team_id = $data->team_id;
    $member_name = $data->member_name;
    $role = $data->role;

    // Insert the new team member into the team_members table
    $sql = "INSERT INTO team_members (member_name, team_id, role) 
            VALUES ('$member_name', '$team_id', '$role')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true, "message" => "Team member added successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error: " . $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Required fields are missing"]);
}

$conn->close();
?>
