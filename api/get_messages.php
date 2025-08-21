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

if (isset($data->user_id) && isset($data->other_user_id) && isset($data->timestamp)) {
    $user_id = $data->user_id;
    $other_user_id = $data->other_user_id;
    $timestamp = $data->timestamp;

    // Modify query to get messages along with sender and receiver profile images
    $stmt = $conn->prepare("SELECT m.*, 
                                   u1.image_cropped AS sender_profile_image, 
                                   u2.image_cropped AS receiver_profile_image
                            FROM messages m
                            LEFT JOIN users u1 ON u1.id = m.from_user
                            LEFT JOIN users u2 ON u2.id = m.to_user
                            WHERE (m.from_user = ? AND m.to_user = ?) 
                            OR (m.from_user = ? AND m.to_user = ?)
                            AND m.date_created > ?
                            ORDER BY m.date_created ASC");

    $stmt->bind_param("iiiss", $user_id, $other_user_id, $other_user_id, $user_id, $timestamp);
    $stmt->execute();
    $result = $stmt->get_result();

    $messages = [];
    while ($row = $result->fetch_assoc()) {
        // If delete_flag is 1, modify the message based on the sender or receiver
       // Modify the query to check if delete_flag is 1 and adjust message text
       if ($row['delete_flag'] == 1) {
        if ($row['from_user'] == $user_id) {
            $row['message'] = "Message unsent sender permanent";  // Update message for sender
        } elseif ($row['to_user'] == $user_id) {
            $row['message'] = "Message unsent receiver permanent";  // Update message for receiver
        }
    }


        // Correcting the receiver profile image logic
        $sender_image_url = 'http://192.168.0.112/alliesarena/uploads/' . ($row['sender_profile_image'] ?? 'aaimages/a1.jpg');

        // Here we need to check if the user is the sender or receiver, and assign the correct profile image
        if ($row['from_user'] == $user_id) {
            $receiver_image_url = 'http://192.168.0.112/alliesarena/uploads/' . ($row['receiver_profile_image'] ?? 'aaimages/a1.jpg');
        }
         else {
            $receiver_image_url = 'http://192.168.0.112/alliesarena/uploads/' . ($row['sender_profile_image'] ?? 'aaimages/a1.jpg');
        }

        $message = $row;
        $message['sender_profile_image'] = $sender_image_url;
        $message['receiver_profile_image'] = $receiver_image_url;

        $messages[] = $message;
    }

    echo json_encode($messages);
} else {
    echo json_encode(["error" => "User ID, Other User ID, and Timestamp are required"]);
}

$conn->close();

?>
