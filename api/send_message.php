<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$data = json_decode(file_get_contents("php://input"));

if (isset($data->sender_id) && isset($data->receiver_id) && isset($data->message)) {
    $sender_id = $data->sender_id;
    $receiver_id = $data->receiver_id;
    $message = $data->message;

    $stmt = $conn->prepare("INSERT INTO messages (from_user, to_user, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $sender_id, $receiver_id, $message);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Message sent successfully!"]);
    } else {
        echo json_encode(["error" => "Error sending message"]);
    }
    $stmt->close();
} else {
    echo json_encode(["error" => "Invalid input"]);
}

$conn->close();
?>
