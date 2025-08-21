<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require '../database/connect.php'; 

    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $dob = $_POST['dob'];
    $userId = $_POST['id'];

    $fullname = trim("$firstname $middlename $lastname");

    $success = true;

    // Handle original profile picture
    if (!empty($_POST['profile-picture-original'])) {
        $profilePictureOriginalPath = $_POST['profile-picture-original'];
        $profilePictureOriginalFile = file_get_contents($profilePictureOriginalPath);
        $profilePictureOriginalName = 'user/' . uniqid() . '.png';
        if (!file_put_contents('../uploads/' . $profilePictureOriginalName, $profilePictureOriginalFile)) {
            $success = false;
        }

        $query = "UPDATE users SET image=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $profilePictureOriginalName, $userId);
        if (!$stmt->execute()) {
            $success = false;
        }
        $stmt->close();
    }

    // Handle cropped profile picture
    if (!empty($_POST['profile-picture-data'])) {
        $profilePictureData = $_POST['profile-picture-data'];
        $profilePictureCroppedPath = $_POST['profile-picture-cropped'];
        $profilePictureData = str_replace('data:image/png;base64,', '', $profilePictureData);
        $profilePictureData = base64_decode($profilePictureData);
        if (!file_put_contents('../uploads/' . $profilePictureCroppedPath, $profilePictureData)) {
            $success = false;
        }

        $query = "UPDATE users SET image_cropped=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $profilePictureCroppedPath, $userId);
        if (!$stmt->execute()) {
            $success = false;
        }
        $stmt->close();
    }

    // Handle original cover photo
    if (!empty($_POST['cover-photo-original'])) {
        $coverPhotoOriginalPath = $_POST['cover-photo-original'];
        $coverPhotoOriginalFile = file_get_contents($coverPhotoOriginalPath);
        $coverPhotoOriginalName = 'cover/' . uniqid() . '.png';
        if (!file_put_contents('../uploads/' . $coverPhotoOriginalName, $coverPhotoOriginalFile)) {
            $success = false;
        }

        $query = "UPDATE users SET image_cover=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $coverPhotoOriginalName, $userId);
        if (!$stmt->execute()) {
            $success = false;
        }
        $stmt->close();
    }

    // Handle cropped cover photo
    if (!empty($_POST['cover-photo-data'])) {
        $coverPhotoData = $_POST['cover-photo-data'];
        $coverPhotoCroppedPath = $_POST['cover-photo-cropped'];
        $coverPhotoData = str_replace('data:image/png;base64,', '', $coverPhotoData);
        $coverPhotoData = base64_decode($coverPhotoData);
        if (!file_put_contents('../uploads/' . $coverPhotoCroppedPath, $coverPhotoData)) {
            $success = false;
        }

        $query = "UPDATE users SET cover_cropped=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('si', $coverPhotoCroppedPath, $userId);
        if (!$stmt->execute()) {
            $success = false;
        }
        $stmt->close();
    }

    // Update other user details
    $query = "UPDATE users SET firstname=?, middlename=?, lastname=?, gender=?, email=?, contact=?, dob=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssssssi', $firstname, $middlename, $lastname, $gender, $email, $contact, $dob, $userId);
    if (!$stmt->execute()) {
        $success = false;
    }
    $stmt->close();

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode(['success' => $success]);
}
?>
