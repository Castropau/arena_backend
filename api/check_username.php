<?php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$data = json_decode(file_get_contents("php://input"));

$username = $data->username;

// Check if the username already exists
$stmt = $conn->prepare("SELECT users_id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Username already exists
    echo json_encode(["error" => "Username is already taken"]);
} else {
    // Username is available
    echo json_encode(["message" => "Username is available"]);
}

$stmt->close();
$conn->close();
?>
