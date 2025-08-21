<?php

require '../database/connect.php';

session_start();  // Ensure session is started

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed.']));
}

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$id = $_SESSION['id'];

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Prepare image path
    $imagePath = 'http://192.168.0.112/alliesarena/uploads/' . ($user['image_cropped'] ?? 'aaimages/a1.jpg');

    // Check if dob exists in the user data
    $dob = $user['dob'] ?? 'N/A';  // Ensure dob is fetched properly

    echo json_encode([
        'success' => true,
        'message' => 'Profile fetched successfully',
        'firstname' => $user['firstname'] ?? 'N/A',
        'lastname' => $user['lastname'] ?? 'N/A',
        'middlename' => $user['middlename'] ?? 'N/A',
        'ign' => $user['ign'] ?? 'N/A',
        'email' => $user['email'] ?? 'N/A',  // Ensure email is not null
        'gender' => $user['gender'] ?? 'N/A',  // Ensure gender is not null
        'dob' => $dob,
        'image' => $imagePath,
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}

$stmt->close();
$conn->close();
?>
