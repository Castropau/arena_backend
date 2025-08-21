<?php
header('Content-Type: application/json');

// Include PHPMailer dependencies
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Initialize response array
$response = array('success' => false, 'message' => '');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

// Get data from the client (JSON format)
$data = json_decode(file_get_contents("php://input"));
$email = $data->email;

// Generate a random 6-digit verification code
$verification_code = rand(100000, 999999);

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

try {
    // Setup PHPMailer SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'arenaallies@gmail.com';  // Use environment variables for security
    $mail->Password = 'udjlshhejrfbajzx';        // Use environment variables for security
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    // Set email details
    $mail->setFrom('arenaallies@gmail.com', 'Allies Arena');
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = "Account Verification Code";
    $mail->Body = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
            .container { background-color: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
            .header { font-size: 20px; color: #333; }
            .message { font-size: 16px; color: #555; margin-top: 10px; }
            .footer { font-size: 12px; color: #888; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Account Verification</h2>
            </div>
            <div class='message'>
                <p>Dear User,</p>
                <p>Thank you for registering with Allies Arena. Please use the following code to verify your email address:</p>
                <h3 style='font-size: 24px; color: #333;'>$verification_code</h3>
                <p>This code is valid for 10 minutes. Please enter it in the app to complete your registration.</p>
            </div>
            <div class='footer'>
                <p>Best regards,</p>
                <p>The Allies Arena Team</p>
            </div>
        </div>
    </body>
    </html>
    ";

    // Send the email
    if (!$mail->send()) {
        $response['message'] = 'Failed to send verification email.';
        echo json_encode($response);
        exit();
    }

    // Check if the email already exists in the database
    $stmt_check = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        // If email exists, update the acc_verify field with the new verification code
        $stmt_update = $conn->prepare("UPDATE users SET acc_verify = ? WHERE email = ?");
        $stmt_update->bind_param("is", $verification_code, $email);

        if ($stmt_update->execute()) {
            $response['success'] = true;
            $response['message'] = 'Verification code updated check your email.';
        } else {
            $response['message'] = 'Failed to update verification code for the existing email.';
        }

        $stmt_update->close();
    } else {
        // If email does not exist, insert the email and verification code into the users table
        $stmt_insert = $conn->prepare("INSERT INTO users (email, acc_verify) VALUES (?, ?)");
        $stmt_insert->bind_param("si", $email, $verification_code);

        if ($stmt_insert->execute()) {
            $response['success'] = true;
            $response['message'] = 'Verification code sent to your email.';
        } else {
            $response['message'] = 'Failed to insert verification code into the database.';
        }

        $stmt_insert->close();
    }

    // Close statements and connection
    $stmt_check->close();
    $conn->close();

} catch (Exception $e) {
    $response['message'] = 'Mailer Error: ' . $mail->ErrorInfo;
    echo json_encode($response);
    exit();
}

echo json_encode($response);
?>
