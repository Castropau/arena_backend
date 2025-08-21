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

    // Query to check if the user is a member of any team
    $sql = "SELECT * FROM team_members WHERE member_name = ?"; // Assuming 'member_name' stores user_id
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // The user is a member of a team
        echo json_encode(["is_member" => true]);
    } else {
        // The user is not a member of any team
        echo json_encode(["is_member" => false]);
    }
} else {
    echo json_encode(["error" => "User ID is required"]);
}

$conn->close();
?>
