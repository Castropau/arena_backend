<?php 
// $user_id = isset($_GET['user']) ? $_GET['user'] : md5($_SESSION['id']);
require_once '../name.php';
// $user_id = isset($_GET['user']) ? $_GET['user'] : $ids;
$user_id = $_GET['user'] ?? $ids;  // Using the null coalescing operator


$user_qry = $conn->query("SELECT *, CONCAT(firstname, ' ', middlename, ' ', lastname) AS fullname, statuss FROM users WHERE users_id = '{$user_id}'");

if ($user_qry->num_rows <= 0) {
    echo '<script>location.replace("404.html")</script>';
} else {
    $user_data = $user_qry->fetch_assoc();
    $status = $user_data['statuss'];
    $fullname = $user_data['fullname'];
    $verify = $user_data['verify'];
    $ign = $user_data['ign']; // New column: In-Game Name
    $profile_image_path = "../uploads/" . $user_data['image_cropped'] . "/" . $user_data['id'] . ".png";
    $cover_image_path = "../uploads/" . $user_data['cover_cropped'] . "/" . $user_data['id'] . "../logopic.jpg"; // New cover image path
    $has_profile_image = is_file($profile_image_path);
    $has_cover_image = is_file($cover_image_path);




    $current_user_id = $user_data['id']; // User ID to check membership
    $team_check_query = "SELECT t.*, u.firstname, u.lastname
                         FROM team t
                         JOIN users u ON t.created_by = u.id
                         JOIN team_members tm ON t.id = tm.team_id
                         WHERE tm.member_name = '$current_user_id'";

    $team_result = $conn->query($team_check_query);

    if ($team_result->num_rows > 0) {
        $team_data = $team_result->fetch_assoc();
        $team_name = $team_data['full_name']; // Team name from the full_name column
        $team_logo = $team_data['logo_cropped']; // Team logo name (from full_name column)
        $team_cover = $team_data['cover']; // Team cover
        $short_name = $team_data['short_name']; // Team cover
        $team_creator = $team_data['firstname'] . ' ' . $team_data['lastname']; // Team creator (leader)
        
        // Correct paths for the team logo and cover image using full_name
        $team_logo_path = "../uploads/" . $team_logo . "/" . $team_data['id'] . ".png"; // Team logo path
        $team_cover_path = "../uploads/logo_cover/" . $team_cover . "/" . $team_data['id'] . "/logopic.jpg"; // Team cover image path
        
        $has_team_logo = is_file($team_logo_path);
        $has_team_cover = is_file($team_cover_path);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php $fullname; ?>'s Profile</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.2/iconify-icon.min.js"></script>
    
    <style>
        body {
            background-color: #f0f2f5;
            color: #333;
        }
        .cover-photo {
            position: relative;
            height: 200px;
            background-color: #1e1e2d;
            color: #fff;
            overflow: hidden;
            border-radius: 10px 10px 0 0;
        }
        .cover-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            border-bottom: 5px solid #444;
        }
        .profile-header {
            position: relative;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-header img {
            border-radius: 50%;
            border: 5px solid #444;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            margin-top: -75px;
            z-index: 1;
        }
        .profile-header h2 {
            margin-top: 10px;
            color: #fff;
        }
        .profile-header p {
            color: #fff;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: #1e1e2d;
            color: #fff;
            border-bottom: none;
            font-size: 1.25rem;
            font-weight: bold;
        }
        .card-body dl {
            margin: 0;
        }
        .card-body dt {
            font-weight: bold;
            color: #555;
        }
        .card-body dd {
            margin-bottom: 1rem;
        }
        .verified-icon {
            color: #33ccff;
            margin-left: 5px;
        }
        .profile-image-container {
    position: relative;
    display: inline-block;
}

.profile-image-container .img-fluid {
    border-radius: 50%;
}

.online-dot {
    position: absolute;
    bottom: 5px; /* Adjust based on image size and desired position */
    right: 5; /* Adjust based on image size and desired position */
    width: 15px; /* Size of the dot */
    height: 15px; /* Size of the dot */
    background-color: green;
    border-radius: 50%;
    border: 2px solid white; /* Optional: border around the dot */
    box-shadow: 0 0 2px rgba(0, 0, 0, 0.5); /* Optional: adds a shadow for better visibility */
}
.bg-red{
    background: #080707;
}
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Cover Photo -->
        <div class="cover-photo">
            <img src="<?php echo $has_cover_image ? $cover_image_path . '?v=' . (strtotime(!is_null($user_data['cover_cropped']) ? $user_data['cover_cropped'] : $user_data['date_created'])) : '../uploads/' . $user_data['cover_cropped']; ?>" alt="Cover Photo">
        </div>
        
        <!-- Profile Header -->
        <div class="profile-header">

        <div class="profile-image-container">
        <img src="<?php echo $has_profile_image ? $profile_image_path . '?v=' . (strtotime(!is_null($user_data['date_updated']) ? $user_data['date_updated'] : $user_data['date_created'])) : '../uploads/' . $user_data['image_cropped']; ?>" class="img-fluid" alt="Avatar" width="150">
        <?php if ($status === "Online"): ?>
            <span class="online-dot"></span>
        <?php endif; ?>
    </div>
    
           <h2 style="display: inline; white-space: nowrap;">
        <?php echo htmlspecialchars($fullname); ?>
        <?php if ($verify === "Verified"): ?>
            <iconify-icon style="color: #33ccff; margin-left: 5px;" icon="heroicons-solid:badge-check"></iconify-icon>
        <?php endif; ?>
    </h2>
        </div>
        
        <!-- Profile Details -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header text-center bg-red">Team</div>
                    <div class="card-body text-center">
    <?php if (isset($team_name)): ?>
        <img src="<?php echo $has_team_logo ? $has_team_logo . '?v=' . (strtotime(!is_null($team_data['date_updated']) ? $team_data['date_updated'] : $team_data['date_created'])) : (isset($team_data['logo_cropped']) ? '../uploads/' . $team_data['logo_cropped'] : '../uploads/default_logo.png'); ?>" 
             class="img-fluid rounded-circle" alt="Team Logo" width="200">

        <!-- Displaying both team name and short name -->
        <h4><?php echo htmlspecialchars($team_name); ?> (<?php echo htmlspecialchars($short_name); ?>)</h4>
        <p>Team Leader: <?php echo htmlspecialchars($team_creator); ?></p>
    <?php else: ?>
        <p>No team associated.</p>
    <?php endif; ?>
</div>


                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">About</div>
                    <div class="card-body">
                        <dl>
                            <dt class="text-muted">Fullname:</dt>
                            <dd><?php echo htmlspecialchars($fullname); ?>
                                <?php if ($verify === "verified"): ?>
                                    <iconify-icon style="color: #33ccff;" icon="heroicons-solid:badge-check"></iconify-icon>
                                <?php endif; ?>
                            </dd>
                            <dt class="text-muted">Email:</dt>
                            <dd><?php echo htmlspecialchars($user_data['email']); ?></dd>
                            <dt class="text-muted">Gender:</dt>
                            <dd><?php echo htmlspecialchars($user_data['gender']); ?></dd>
                            <dt class="text-muted">Date of Birth:</dt>
                            <dd><?php echo date("F d, Y", strtotime($user_data['dob'])); ?></dd>
                            <dt class="text-muted">Date Started:</dt>
                            <dd><?php echo date("F d, Y", strtotime($user_data['date_created'])); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
