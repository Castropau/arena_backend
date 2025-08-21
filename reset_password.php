<?php
require_once 'forgot_account.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if (isset($_POST["forgot_password"])) {
    $email = $_POST["email"];
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $username = $_POST["username"];
    $randomString = rand(100000, 999999);

    // Hash the random password
    $password = password_hash($randomString, PASSWORD_BCRYPT);

    $mail = new PHPMailer(true);

    // Set up SMTP configuration
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'arenaallies@gmail.com';
    $mail->Password = 'udjlshhejrfbajzx';
    $mail->SMTPSecure = 'ssl';  
    $mail->Port = 465;
    $mail->setFrom('arenaallies@gmail.com', 'Allies Arena');

    // Set recipient email address
    $mail->addAddress($email);
    $mail->isHTML(true);

    // Set email subject
    $mail->Subject = "Password Reset";

    // Build the email body with the additional fields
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
        <link rel='shortcut icon' href='aaimages/a1.png' type='image/svg+xml'>
        <body>
            <div class='email-wrapper'>
                <div class='container'>
                    <div class='header'>
                        <h2>Password Reset</h2>
                    </div>
                    <div class='content'>
                        <p>Hello, $firstname $lastname</p>
                        <p>You have requested to reset your password.</p>
                        <p>Your username is: <strong>$username</strong></p>
                        <p>Your new password is: <strong>$randomString</strong></p>
                        <p>Please use this new password to log in. You can change your password after logging in.</p>
                        <p>Thank you,</p>
                        <p><strong>Allies Arena Team</strong></p>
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


    // Try to send the email
    try {
        $mail->send();

        // If the email is sent successfully, update data in the database
        $mysqli = new mysqli('localhost', 'root', '', 'bago');

        // Check connection
        if ($mysqli->connect_error) {
            die('Connection failed: ' . $mysqli->connect_error);
        }
        $updateQuery = $mysqli->prepare("UPDATE users SET password = ? WHERE email = ?");
        $updateQuery->bind_param("ss", $password, $email);
        $updateQuery->execute();

        // Close the prepared statement and database connection
        $updateQuery->close();
        $mysqli->close();

       echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Mail sent successfully. Check your email for the new password.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#4281f5', // Esports-themed blue
                background: '#1c1c1c', // Dark background
                color: '#ffffff', // White text
                iconColor: '#2c487a', // Match icon color with button
                customClass: {
                    title: 'swal-title',
                    text: 'swal-text',
                    confirmButton: 'swal-confirm-button'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Optionally clear session storage or cookies here if needed
                    // Redirect to index.php after clicking OK
                    window.location.href = 'index.php';
                }
            });
        </script>
    ";
    } catch (Exception $e) {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Failed!',
                text: 'Mailer Error: {$mail->ErrorInfo}',
                confirmButtonText: 'OK',
                confirmButtonColor: '#dc3545', // Esports-themed red for errors
                background: '#1c1c1c', // Dark background
                color: '#ffffff', // White text
                iconColor: '#dc3545', // Match icon color with button
                customClass: {
                    title: 'swal-title',
                    text: 'swal-text',
                    confirmButton: 'swal-confirm-button'
                }
            });
        </script>
        ";
    }
}
?>
