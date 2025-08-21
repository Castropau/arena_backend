<?php
require '../database/connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $middlename = $_POST['middlename'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];

    $query = "UPDATE users SET firstname = ?, lastname = ?, middlename = ?, gender = ?, dob = ? WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssss", $firstname, $lastname, $middlename, $gender, $dob, $email);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update profile.']);
    }
}
?>
