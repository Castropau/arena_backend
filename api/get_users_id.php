<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$data = json_decode(file_get_contents("php://input"));
$user_id = isset($data->user_id) ? $data->user_id : 0;

if ($user_id) {
    // Select all required fields from the users table, including image URLs
    $stmt = $conn->prepare("SELECT users_id, username, firstname, middlename, lastname, contact, gender, dob, email, ign, image_cropped, image, image_cover, cover_cropped FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        // Construct image URLs
        $image_url = 'http://192.168.0.112/alliesarena/uploads/' . ($row['image_cropped'] ?? 'aaimages/a1.jpg');
        $cover_url = 'http://192.168.0.112/alliesarena/uploads/' . ($row['cover_cropped'] ?? 'aaimages/a1.jpg');
        $image_cover = 'http://192.168.0.112/alliesarena/uploads/' . ($row['image_cover'] ?? 'aaimages/a1.jpg'); // Image Cover URL
        $image = 'http://192.168.0.112/alliesarena/uploads/' . ($row['image'] ?? 'aaimages/a1.jpg');
        $imageUrl = 'http://192.168.0.112/alliesarena/uploads/' . ($row['image_cropped'] ? $row['image_cropped'] : 'default.jpg');

        
        // Send the data back as a JSON response including image URLs
        echo json_encode([
            "username" => $row["username"],
            "firstname" => $row["firstname"],
            "middlename" => $row["middlename"],
            "lastname" => $row["lastname"],
            "contact" => $row["contact"],
            "gender" => $row["gender"],
            "users_id" => $row["users_id"],
            "dob" => $row["dob"],
            "email" => $row["email"],
            "ign" => $row["ign"],
            "image_cropped" => $image_url,  // Profile image URL
            "cover_cropped" => $cover_url,  // Cover image URL (cropped)
            "image" => $image,  // Profile image URL
            "image_cover" => $image_cover,  // Full-size cover image URL
        ]);
    } else {
        echo json_encode(["error" => "User not found"]);
    }
} else {
    echo json_encode(["error" => "Invalid user ID"]);
}

$conn->close();
?>
