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
    $current_year = date('Y');

    // HTML email body with the provided design
    $mail->Body = "
    <html>
    <head>
        <style>
            body {
                font-family: 'Arial', sans-serif;
                line-height: 1.6;
                margin: 0;
                padding: 0;
                background-color: #1e1e1e; /* Dark background */
                color: #e0e0e0; /* Light grey text */
            }
            .email-wrapper {
                width: 100%;
                background-color: #1e1e1e; /* Dark background */
                padding: 30px;
                box-sizing: border-box;
            }
            .container {
                max-width: 600px;
                margin: 0 auto;
                background: #2a2a2a; /* Slightly lighter dark grey */
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
            }
            .header {
                background: linear-gradient(135deg, #00aaff, #005577); /* Blue gradient */
                color: #ffffff; /* White text */
                padding: 20px;
                text-align: center;
                font-size: 20px;
                font-weight: bold;
                text-transform: uppercase;
                border-bottom: 5px solid #003d4d; /* Darker blue accent */
            }
            .content {
                padding: 20px;
                background-color: #2a2a2a; /* Dark grey background */
            }
            .content p {
                margin: 10px 0;
                color: #e0e0e0; /* Light grey text */
            }
            .footer {
                background-color: #111111; /* Almost black */
                color: #888888; /* Medium grey text */
                padding: 15px;
                text-align: center;
                font-size: 14px;
                border-top: 1px solid #333333; /* Dark grey border */
            }
            a {
                color: #00aaff; /* Bright blue links */
                text-decoration: none;
            }
            a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class='email-wrapper'>
            <div class='container'>
                <div class='header'>
                    Account Verification Code
                </div>
                <div class='content'>
                    <p>Dear User,</p>
                    <p>Thank you for registering with Allies Arena! To complete your registration, please use the following verification code:</p>
                    <p style='font-size: 24px; font-weight: bold;'>$verification_code</p>
                    <p>This code will expire after a few minutes, so be sure to use it as soon as possible.</p>
                    <p>If you did not request this, please ignore this message.</p>
                    <p>Best regards,<br>The Allies Arena Team</p>
                </div>
                <div class='footer'>
                    <p>&copy; $current_year Allies Arena. All rights reserved.</p>
                </div>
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

    // Check if the email exists in the database and update the verification code
    $stmt_check = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        // Update the verification code in the database
        $stmt_update = $conn->prepare("UPDATE users SET acc_verify = ? WHERE email = ?");
        $stmt_update->bind_param("is", $verification_code, $email);

        if ($stmt_update->execute()) {
            $response['success'] = true;
            $response['message'] = 'Verification code resent successfully.';
        } else {
            $response['message'] = 'Error updating verification code.';
        }

        $stmt_update->close();
    } else {
        $response['message'] = 'Email not found in the database.';
    }

    $stmt_check->close();
    $conn->close();

} catch (Exception $e) {
    $response['message'] = 'Mailer Error: ' . $mail->ErrorInfo;
    echo json_encode($response);
    exit();
}

echo json_encode($response);
?>
