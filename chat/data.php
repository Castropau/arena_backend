<?php
// session_start();
if(!isset($_SESSION['id'])){
    header("Location:./../index.php");
    exit;
}
require_once('./DBConnection.php');
require_once('../name.php');
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$users_id = $_GET['user'] ?? $ids;  // Using the null coalescing operator
$user_qry = $conn->query("SELECT *, CONCAT(firstname, ' ', middlename, ' ', lastname) AS fullname, statuss FROM users WHERE users_id = '{$users_id}'");

if ($user_qry->num_rows <= 0) {
    echo '<script>location.replace("404.html")</script>';
} else {
    $user_data = $user_qry->fetch_assoc();
    $status = $user_data['statuss'];
    $fullname = $user_data['fullname'];
    $verify = $user_data['verify'];
    $ign = $user_data['ign']; // New column: In-Game Name
    $profile_image_path = "../upload/" . $user_data['image'] . "/" . $user_data['id'] . ".jpg";
    $cover_image_path = "../uploads/" . $user_data['image'] . "/" . $user_data['id'] . "../logopic.jpg"; // New cover image path
    $has_profile_image = is_file($profile_image_path);
    $has_cover_image = is_file($cover_image_path);
}

?>