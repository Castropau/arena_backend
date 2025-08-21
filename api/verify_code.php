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
$email = $data->email;
$entered_code = $data->code;

// Check if the entered code matches the saved code in the users table
$stmt = $conn->prepare("SELECT acc_verify FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $saved_code = $row['acc_verify'];

    // Debugging output: log the entered code and saved code
    error_log("Entered code: " . $entered_code);
    error_log("Saved code: " . $saved_code);

    // Ensure both the entered code and saved code are compared as strings
    if (strval($entered_code) === strval($saved_code)) {
        // Return a success message without updating acc_verify
        echo json_encode(["message" => "Verification is correct."]);
    } else {
        echo json_encode(["error" => "Invalid verification code"]);
    }
} else {
    echo json_encode(["error" => "No verification request found for this email"]);
}

$stmt->close();
$conn->close();
?>
