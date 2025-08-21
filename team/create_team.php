<?php
// create_team.php

// Database configuration
$host = 'localhost'; // Change if necessary
$db = 'bago'; // Your database name
$user = 'root'; // Your database username
$pass = ''; // Your database password

// Create a connection
$conn = new mysqli($host, $user, $pass, $db);

// Check the connection
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $shortName = isset($_POST['short']) ? $conn->real_escape_string($_POST['short']) : '';
    $fullName = isset($_POST['full']) ? $conn->real_escape_string($_POST['full']) : '';
    $created = isset($_POST['created']) ? $conn->real_escape_string($_POST['created']) : '';
    $memberName = isset($_POST['member_name']) ? $conn->real_escape_string($_POST['member_name']) : ''; // New member name
    
    // Ensure all required fields are provided
    if (empty($shortName) || empty($fullName) || empty($created) || empty($memberName)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }

    // Handle logo (original and cropped)
    $logoPath = '';
    $logoCroppedPath = '';
    if (!empty($_POST['profile-picture-original'])) {
        // Handle original logo
        $logoOriginal = $_POST['profile-picture-original'];
        $logoOriginalFile = file_get_contents($logoOriginal);
        $logoOriginalName = 'logo/' . uniqid() . '.png'; // Save original with a unique name
        if (!file_put_contents('../uploads/' . $logoOriginalName, $logoOriginalFile)) {
            echo json_encode(['success' => false, 'message' => 'Failed to upload original logo image.']);
            exit;
        }
        $logoPath = $logoOriginalName; // Path for logo (original)
    }

    if (!empty($_POST['profile-picture-cropped'])) {
        // Handle cropped logo
        $logoCropped = $_POST['profile-picture-cropped'];
        $logoCroppedData = $_POST['profile-picture-data']; // base64 image data for logo
        $logoCroppedData = str_replace('data:image/png;base64,', '', $logoCroppedData);
        $logoCroppedData = base64_decode($logoCroppedData);

        // Ensure directories exist for cropped logo
        $logoCroppedDir = '../uploads/logo_cropped/';
        if (!is_dir($logoCroppedDir)) {
            mkdir($logoCroppedDir, 0777, true);
        }

        // Save cropped logo image
        $logoCroppedPath = 'logo_cropped/' . uniqid() . '.png'; // Save cropped with a unique name
        if (!file_put_contents('../uploads/' . $logoCroppedPath, $logoCroppedData)) {
            echo json_encode(['success' => false, 'message' => 'Failed to upload cropped logo image.']);
            exit;
        }
    }

    // Handle cover photo (original and cropped)
    $coverPhotoPath = '';
    $coverPhotoCroppedPath = '';
    if (!empty($_POST['cover-photo-original'])) {
        // Handle original cover photo
        $coverPhotoOriginal = $_POST['cover-photo-original'];
        $coverPhotoOriginalFile = file_get_contents($coverPhotoOriginal);
        $coverPhotoOriginalName = 'logo_cover/' . uniqid() . '.png'; // Save original with a unique name
        if (!file_put_contents('../uploads/' . $coverPhotoOriginalName, $coverPhotoOriginalFile)) {
            echo json_encode(['success' => false, 'message' => 'Failed to upload original cover photo.']);
            exit;
        }
        $coverPhotoPath = $coverPhotoOriginalName; // Path for cover photo (original)
    }

    if (!empty($_POST['cover-photo-cropped'])) {
        // Handle cropped cover photo
        $coverPhotoCropped = $_POST['cover-photo-cropped'];
        $coverPhotoCroppedData = $_POST['cover-photo-data']; // base64 image data for cover photo
        $coverPhotoCroppedData = str_replace('data:image/png;base64,', '', $coverPhotoCroppedData);
        $coverPhotoCroppedData = base64_decode($coverPhotoCroppedData);

        // Ensure directories exist for cropped cover photo
        $coverPhotoCroppedDir = '../uploads/logo_cover_cropped/';
        if (!is_dir($coverPhotoCroppedDir)) {
            mkdir($coverPhotoCroppedDir, 0777, true);
        }

        // Save cropped cover photo image
        $coverPhotoCroppedPath = 'logo_cover_cropped/' . uniqid() . '.png'; // Save cropped with a unique name
        if (!file_put_contents('../uploads/' . $coverPhotoCroppedPath, $coverPhotoCroppedData)) {
            echo json_encode(['success' => false, 'message' => 'Failed to upload cropped cover photo.']);
            exit;
        }
    }

    // Insert team into the database using prepared statements
    $stmt = $conn->prepare("INSERT INTO team (short_name, full_name, created_by, logo, logo_cropped, cover, cover_cropped) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissss", $shortName, $fullName, $created, $logoPath, $logoCroppedPath, $coverPhotoPath, $coverPhotoCroppedPath);

    if ($stmt->execute()) {
        // Get the last inserted team ID
        $teamId = $stmt->insert_id;

        // Insert the team member
        $memberStmt = $conn->prepare("INSERT INTO team_members (member_name, team_id, role, status) VALUES (?, ?, ?, ?)");
        $role = 'Leader'; // Default role
        $status = 'Approved'; // Default role
        $memberStmt->bind_param("siss", $memberName, $teamId, $role, $status);

        if ($memberStmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Team created successfully with images!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add member: ' . $conn->error]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create team: ' . $conn->error]);
    }

    $stmt->close();
    $memberStmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

// Close the connection
$conn->close();
?>
