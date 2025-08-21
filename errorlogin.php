<?php
session_start();

require 'database/connect.php';

header('Content-Type: application/json');

$response = ['status' => 'error'];

if (isset($_POST['login_quer'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Prepare statement to prevent SQL injection
        if ($stmt = $conn->prepare("SELECT id, firstname, password FROM users WHERE username = ?")) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($id, $firstname, $hashedPassword);
                $stmt->fetch();

                if (password_verify($password, $hashedPassword)) {
                    $_SESSION['id'] = $id;
                    $_SESSION['firstname'] = $firstname;
                    $user_id = $id;
                    $current_time = time();

                    // Update user status and last access time
                    if ($updateStmt = $conn->prepare("UPDATE users SET statuss = 'Online', last_access = ? WHERE id = ?")) {
                        $updateStmt->bind_param("ii", $current_time, $user_id);
                        $updateStmt->execute();
                        $updateStmt->close();
                    }

                    $response['status'] = 'success';
                } else {
                    $response['status'] = 'incorrect';
                }
            } else {
                $response['status'] = 'incorrect';
            }

            $stmt->close();
        }
    }
}

mysqli_close($conn);
echo json_encode($response);
?>
