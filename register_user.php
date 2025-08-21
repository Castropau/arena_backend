<?php
session_start(); // Start the session

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Initialize response array
$response = array('success' => false, 'message' => '');

if (isset($_POST["lastname"]) && isset($_POST["firstname"]) && isset($_POST["username"]) && isset($_POST["email"]) && isset($_POST["password"]) && isset($_POST["confirm_password"])) {
    $lastname = $_POST["lastname"];
    $firstname = $_POST["firstname"];
    $username = $_POST["username"];
    $email = $_POST["email"];
    $plaintextPassword = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    // Basic validation
    if ($plaintextPassword !== $confirmPassword) {
        $response['message'] = 'Passwords do not match!';
        echo json_encode($response);
        exit();
    }

    $password = password_hash($plaintextPassword, PASSWORD_BCRYPT);

    // Generate user ID
    $company_name = "ARENA";
    $company_code = date('Y');
    $company_name = strtoupper(substr($company_name, 0, 6));
    $company_code = strtoupper(substr($company_code, 0, 4));
    $random_letter_number = str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789');
    $random_letters = substr($random_letter_number, 0, 2);
    $random_numbers = substr($random_letter_number, 2, 4);
    $id = $company_name . '(' . $random_letters . $random_numbers . ')' . $company_code;

    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        // Setup SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'arenaallies@gmail.com';  // Consider using environment variables
        $mail->Password = 'udjlshhejrfbajzx';        // Consider using environment variables
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        // Set email details
        $mail->setFrom('arenaallies@gmail.com', 'Allies Arena');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = "Account Registration Successful";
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
                <h2>Welcome to Allies Arena!</h2>
            </div>
            <div class='content'>
                <p>Hi Mr/Mrs $firstname,</p>
                <p>Congratulations on successfully registering with Allies Arena!</p>
                <p>Now it’s time to assemble your ultimate team. Whether you want to find the best team or create one from scratch, the choice is yours!</p>
                <p>Gear up and get ready to dive into the action. Remember to keep your credentials safe and secure!</p>
            </div>
            <div class='footer'>
                <p>Best Regards,<br>Allies Arena Team</p>
                <p>This is an automated email. Please do not reply.</p>
            </div>
        </div>
    </div>
</body>
</html>
";



        // Establish database connection
        $mysqli = new mysqli('localhost', 'root', '', 'bago');

        if ($mysqli->connect_error) {
            $response['message'] = 'Connection failed: ' . $mysqli->connect_error;
        } else {
            // Use prepared statements to prevent SQL injection
            $insertQuery = $mysqli->prepare("INSERT INTO users (users_id, username, email, password, firstname, lastname, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $default_image = 'aaimages/aalogo.jpg'; // Default image path
            $insertQuery->bind_param("sssssss", $id, $username, $email, $password, $firstname, $lastname, $default_image);

            if ($insertQuery->execute()) {
                $mail->send();
                $response['success'] = true;
                $response['message'] = 'Registration successful';
            } else {
                $response['message'] = 'Database insert failed: ' . $insertQuery->error;
            }

            // Close the prepared statement and database connection
            $insertQuery->close();
            $mysqli->close();
        }
    } catch (Exception $e) {
        $response['message'] = 'Mailer Error: ' . $mail->ErrorInfo;
    }
} else {
    $response['message'] = 'Invalid form submission.';
}

// To destroy session after registration
session_unset(); // Unset all session variables
session_destroy(); // Destroy the session

echo json_encode($response);
?>
