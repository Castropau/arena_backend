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
$username = isset($data->username) ? $data->username : "";
$firstname = isset($data->firstname) ? $data->firstname : "";
$middlename = isset($data->middlename) ? $data->middlename : "";
$lastname = isset($data->lastname) ? $data->lastname : "";
$contact = isset($data->contact) ? $data->contact : "";
$gender = isset($data->gender) ? $data->gender : "";
$dob = isset($data->dob) ? $data->dob : "";
$email = isset($data->email) ? $data->email : "";
$ign = isset($data->ign) ? $data->ign : "";

if ($user_id) {
    // Prepare an SQL query to update the user details
    $stmt = $conn->prepare(
        "UPDATE users SET username = ?, firstname = ?, middlename = ?, lastname = ?, contact = ?, gender = ?, dob = ?, email = ?, ign = ? WHERE id = ?"
    );
    $stmt->bind_param(
        "sssssssssi", 
        $username, 
        $firstname, 
        $middlename, 
        $lastname, 
        $contact, 
        $gender, 
        $dob, 
        $email, 
        $ign, 
        $user_id
    );
    
    if ($stmt->execute()) {
        echo json_encode(["message" => "User details updated successfully"]);
    } else {
        echo json_encode(["error" => "Failed to update user details"]);
    }
} else {
    echo json_encode(["error" => "Invalid user ID"]);
}

$conn->close();
?>
