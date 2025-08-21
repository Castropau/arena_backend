<?php
header('Content-Type: application/json');

// Database connection
require '../database/connect.php';

$data = json_decode(file_get_contents("php://input"));

$email = $data->email;
$username = $data->username;
$password = password_hash($data->password, PASSWORD_BCRYPT);
$first_name = $data->first_name;
$last_name = $data->last_name;
$dob = $data->dob;
$gender = $data->gender;
$contact = $data->contact;  // New contact field

// New fields for image and cover
$image = '../aaimages/a1.jpg';
$image_cropped = '../aaimages/a1.jpg';
$cover = '../aaimages/46.jpg';
$cover_cropped = '../aaimages/46.jpg';

// Check if the username already exists
$stmt = $conn->prepare("SELECT users_id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$username_result = $stmt->get_result();

// If the username is already taken, return an error
if ($username_result->num_rows > 0) {
    echo json_encode(["error" => "Username is already taken"]);
    $stmt->close();
    $conn->close();
    exit(); // Exit the script if the username is taken
}

// Proceed to check if the user exists by email
$stmt = $conn->prepare("SELECT users_id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // User exists, proceed with update
    $user_data = $result->fetch_assoc();
    
    // Generate a new user_id (custom format) even for an existing user
    $company_name = "ARENA";
    $company_code = date('Y');
    $company_name = strtoupper(substr($company_name, 0, 6)); // first 6 chars of company name
    $company_code = strtoupper(substr($company_code, 0, 4)); // year part
    $random_letter_number = str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789');
    $random_letters = substr($random_letter_number, 0, 2);  // Random letters
    $random_numbers = substr($random_letter_number, 2, 4);  // Random numbers
    $user_id = $company_name . '(' . $random_letters . $random_numbers . ')' . $company_code;

    // Prepare the update statement to update user details, acc_verify to 'verified', and user_id
    $stmt_update = $conn->prepare("UPDATE users SET username = ?, password = ?, firstname = ?, lastname = ?, dob = ?, gender = ?, users_id = ?, contact = ?, acc_verify = ?, image = ?, image_cropped = ?, image_cover = ?, cover_cropped = ? WHERE email = ?");
    $verified_status = 'verified';  // Set acc_verify to 'verified'
    $stmt_update->bind_param("ssssssssssssss", $username, $password, $first_name, $last_name, $dob, $gender, $user_id, $contact, $verified_status, $image, $image_cropped, $cover, $cover_cropped, $email);

    if ($stmt_update->execute()) {
        // Return the updated user_id along with a success message
        echo json_encode(["message" => "User details updated successfully", "user_id" => $user_id]);
    } else {
        echo json_encode(["error" => "Error during updating user details"]);
    }
    $stmt_update->close();
} else {
    // If user does not exist, return an error message
    echo json_encode(["error" => "User not found"]);
}

$stmt->close();
$conn->close();
?>
