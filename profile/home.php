<?php 
$user_id = isset($_GET['user']) ? $_GET['user'] : md5($_SESSION['id']);
$user_qry = $conn->query("SELECT *, CONCAT(firstname, ' ', middlename, ' ', lastname) AS fullname, statuss FROM users WHERE md5(id) = '{$user_id}'");

if ($user_qry->num_rows <= 0) {
    echo '<script>location.replace("404.html")</script>';
} else {
    $user_data = $user_qry->fetch_assoc();
    $status = $user_data['statuss'];
    $gender = $user_data['gender'];
    $dob = $user_data['dob'];
    
    // Convert the DOB to YYYY-MM-DD format for HTML input
    if ($dob) {
        $date = new DateTime($dob);
        $formatted_dob = $date->format('Y-m-d'); // Convert to YYYY-MM-DD format
    } else {
        $formatted_dob = ''; // Handle cases where DOB is not set
    }
    $email = $user_data['email'];
    $contact = $user_data['contact'];
    $fullname = $user_data['fullname'];
    $firstname = $user_data['firstname'];
    $lastname = $user_data['lastname'];
    $middlename = $user_data['middlename'];
    $verify = $user_data['verify'];
    $ign = $user_data['ign']; // New column: In-Game Name
    $profile_image_path = "../uploads/" . $user_data['image'] . "/" . $user_data['id'] . ".png";
    $cover_image_path = "../uploads/cover/" . $user_data['image_cover'] . "/" . $user_data['id'] . "../logopic.jpg"; // New cover image path
    $has_profile_image = is_file($profile_image_path);
    $has_cover_image = is_file($cover_image_path);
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
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- Include Bootstrap JavaScript and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.min.js"></script>
    
    <!-- Cropper.js CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet">

<!-- Cropper.js JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
<!-- Croppie CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.css">

<!-- Croppie JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/croppie/2.6.5/croppie.min.js"></script>
    
    
    <style>
        body {
    background-color: #121212; 
    color: #e0e0e0; 
}

.cover-photo {
    position: relative;
    height: 390px;
    background-color: #0a0a0a; 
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
    border-bottom: 5px solid #333; 
}

.profile-header {
    position: relative;
    padding: 20px;
    text-align: center;
    margin-bottom: 20px;
}

.profile-header img {
    border-radius: 50%;
    border: 5px solid #333;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.7); 
    margin-top: -75px;
    z-index: 1;
}

.profile-header h2 {
    margin-top: 10px;
    color: #00bfff; 
}

.profile-header p {
    color: #e0e0e0; 
}

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
}

.card-header {
    background: #1e1e2d; 
    color: #00bfff; 
    border-bottom: none;
    font-size: 1.25rem;
    font-weight: bold;
}

.card-body dl {
    margin: 0;
}

.card-body dt {
    font-weight: bold;
    color: #aaa; 
}

.card-body dd {
    margin-bottom: 1rem;
    color: #e0e0e0; 
}

.verified-icon {
    color: #00bfff; 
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
    bottom: 5px; 
    right: 5px; 
    width: 15px; 
    height: 15px; /* Size of the dot */
    background-color: #00ff00; /* Neon green for online status */
    border-radius: 50%;
    border: 2px solid #121212; /* Dark border for contrast */
    box-shadow: 0 0 2px rgba(0, 0, 0, 0.5); /* Optional: adds a shadow for better visibility */
}

.bg-red {
    background-color: #17181a;
}
.avatar-img{
      height: 3em;
      width: 3em !important;
      object-fit: cover;
      object-position: center;
    }
    .carousel-inner img {
            object-fit: cover;
            height: 100%;
        }

       

        .seemore {
            color: #00bfff;
            cursor: pointer;
        }
        
        .bg-dark-custom {
            background-color: #1b1b1b !important;
        }
        .bg-darks{
            background-color: #17181a;
        }
        .bg-darkt{
            background-color: #1d2026;
        }
        .square-image {
    width: 200px; /* Set the desired width */
    height: 200px; /* Set the same height to make it square */
    object-fit: cover; /* Ensures the image covers the square area */
    border-radius: 0; /* Remove the rounded corners */
}
.square-image:hover {
    filter: brightness(0.7); /* Darkens the image by reducing brightness */
    cursor: pointer;
}
.profile-picture-container {
            position: relative;
            width: 150px;
            margin: 0 auto;
            text-align: center;
        }

        .profile-picture {
            width: 100%;
            height: auto;
            border-radius: 50%;
            border: 3px solid #333;
        }

        .profile-picture-container label {
            position: absolute;
            bottom: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.5);
            color: #fff;
            border: 1px solid #333;
            padding: 5px;
            border-radius: 50%;
            cursor: pointer;
        }

        .profile-picture-container input[type="file"] {
            display: none;
        }
        .cover-photo-upload-label input[type="file"] {
            display: none;
        }

        .modal-content {
            background-color: #1b1b1b;
            color: #e0e0e0;
        }

        .modal-header {
            border-bottom: none;
        }

        .modal-footer {
            border-top: none;
        }

        .form-control {
            background-color: #333;
            color: #e0e0e0;
            border: 1px solid #444;
        }

        .form-control:focus {
            border-color: #00bfff;
            box-shadow: none;
        }

        .btn-primary {
            background-color: #00bfff;
            border-color: #00bfff;
        }

        .btn-secondary {
            background-color: #555;
            border-color: #555;
        }

        .cover-photo-container {
    position: relative;
    width: 100%;
    height: 200px; /* Adjust height as needed */
    margin-bottom: 100px; /* Space for profile picture */
    overflow: hidden; /* Ensure that no overflow is visible */
}

.cover-photos {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block; /* Ensures that the image behaves as a block element */
    position: relative; /* Keep it relative to allow absolute positioning of profile picture */
}
.cover-photos:hover{
    filter: brightness(0.7); /* Darkens the image by reducing brightness */
    cursor: pointer;
}

.profile-picture-container {
    position: absolute;
    top: 150px; /* Adjust based on your design needs */
    left: 50%; /* Center horizontally */
    transform: translateX(-50%); /* Center horizontally */
    z-index: 1; /* Ensures profile picture is above the cover photo */


    /* position: absolute;
    top: 70px; 
    left: 20px; 
    z-index: 1;  */
}

.profile-pictures {
    width: 150px; /* Set a fixed width for the image */
    height: 150px; /* Set a fixed height for the image to make it a circle */
    border-radius: 50%; /* This makes the image circular */
    object-fit: cover; /* Ensure the image covers the container without distortion */
    border: 3px solid #fff; /* Optional: border around the image */
    background-color: #f0f0f0; /* Optional: background color */
    cursor: pointer;
}
.profile-pictures:hover {
    filter: brightness(0.7); /* Darkens the image by reducing brightness */
    cursor: pointer;
}

.cover-photo-upload-label,
.profile-picture-upload-label {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0, 0, 0, 0.5);
    color: white;
    padding: 5px;
    border-radius: 3px;
    cursor: pointer;
    z-index: 2; /* Ensures the label is above the image */
}

.cover-photo-upload-label input[type="file"],
.profile-picture-upload-label input[type="file"] {
    display: none; /* Hides the actual file input */
}
.form-control {
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .form-control:focus {
            background-color: #1d2026 !important;
            color: #ffffff; /* White text color for contrast */
            outline: none; /* Remove default outline */
            border-color: #007bff; /* Optional: Change border color on focus */
        }
        #cropper-modal, #croppers-modals {
    display: none; /* Hidden by default */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7); /* Darker semi-transparent background */
    justify-content: center;
    align-items: center;
    z-index: 9999; /* Make sure it's above other content */
}

#cropper-container {
    background: #1d2026; /* White background for the container */
    padding: 20px;
    border-radius: 5px;
    position: relative;
    max-width: 80vw; /* Adjusted size for the modal */
    max-height: 80vh; /* Adjusted size for the modal */
    overflow: hidden; /* Hide overflow to prevent scrollbar */
}

#croppie-container {
    width: 100%;
    height: 100%;
}

.cropper-buttons {
    margin-top: 10px;
    display: flex;
    justify-content: space-between;
}

.cropper-buttons button {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    background-color: #003366; /* Dark blue background */
    color: #ffffff; /* White text */
    cursor: pointer;
}

.cropper-buttons button.cancel {
    background-color: #004080; /* Slightly lighter dark blue for cancel button */
}

.cropper-buttons button:hover {
    opacity: 0.8;
}

.cropper-buttons button.cancel:hover {
    background-color: #003366; /* Dark blue for cancel button on hover */
}
.carousel-item img {
            cursor: pointer;
        }

        .fullscreen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            object-fit: contain;
            z-index: 1050;
            background: rgba(0,0,0,0.8);
            display: none;
        }

        .fullscreen.show {
            display: block;
        }

/* Modal Styles */
.modals, .modalsx {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1050; 
    /* z-index: 1; */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.8); /* Black w/ opacity */
    
}

.modal-contents, .modal-contentsx {
    max-width: 90vw; /* Maximum width relative to viewport width */
    max-height: 90vh; /* Maximum height relative to viewport height */
    margin: auto; /* Center image horizontally within modal */
    display: block; /* Ensure image is displayed */
    object-fit: contain; /* Maintain aspect ratio while fitting the container */
    margin-top: 30px;
    /* margin-top: 110px; */
   
    
}

.close, .closex {
    position: absolute;
    /* top: 100px; */
    top: 15px;
    right: 35px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
}

.close:hover,
.close:focus,
.closex:hover,
.closex:focus {
    color: #bbb;
    text-decoration: none;
    cursor: pointer;
}
.hover-text {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(0, 0, 0, 0.7);
            color: #fff;
            padding: 10px;
            border-radius: 5px;
            opacity: 0;
            transition: opacity 0.3s ease;
            font-size: 16px;
            cursor: pointer;
        }

        .cover-photo:hover .hover-text {
            opacity: 1;
        }
        /* Ensure you adjust these values to fit your design needs */
        /* Modal Container */
.esports-modal-content {
    background-color: #1e1e1e; /* Dark background */
    color: #fff; /* White text */
    border-radius: 10px;
    overflow: hidden; /* Ensure no overflow outside the modal content */
}

.esports-modal-header {
    border-bottom: 1px solid #333;
    background: #0f4c75; /* Dark blue background for header */
    color: #fff; /* White text */
}

.esports-modal-header .modal-title {
    font-size: 1.5rem;
}

.btn-close {
    filter: invert(1); /* White color for close button */
}

/* Cover Photo and Profile Picture Container */
.cover-profile-containers {
    position: relative;
    width: 100%;
    height: 300px; /* Adjust the height as needed */
    margin-bottom: 1rem; /* Space below the cover photo */
}

.cover-photosa {
    width: 100%;
    height: 100%; /* Ensure cover photo takes full height of container */
    overflow: hidden;
}

.cover-imgg {
    width: 100%;
    height: auto;
}

.profile-picturee {
    position: absolute;
    bottom: -60px; /* Position below the cover photo */
    left: 50%;
    transform: translateX(-50%);
    width: 120px; /* Adjust the width as needed */
    height: 120px; /* Adjust the height as needed */
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #fff; /* Optional: add a border around the profile picture */
}

.profile-imges {
    width: 100%;
    height: auto;
}

.team-name {
    position: absolute;
    bottom: -90px; /* Adjust this value to position the team name below the profile picture */
    left: 50%;
    transform: translateX(-50%);
    color: #fff; /* White text color for team name */
    text-align: center; /* Center the text */
}

.team-name h4 {
    margin: 0; /* Remove default margin */
}

/* Modal Body */
.modal-body {
    padding: 1rem; /* Padding inside the modal body */
}

.team-info, .about-team, .team-players {
    margin-top: 100px; /* Space to account for the profile picture */
}

.team-info h6, .about-team h6, .team-players h6 {
    font-weight: bold;
    color: #0f4c75; /* Blue text for headings */
}
.about-team p {
    color: #fff; /* White text color for paragraph */
    overflow-wrap: break-word; /* Ensure long words break and wrap to next line */
    word-break: break-word; /* Break words if necessary to prevent overflow */
    line-height: 1.5; /* Improve readability by increasing line height */
    max-height: 6rem; /* Limit height to ensure it doesn't grow too large */
    overflow: hidden; /* Hide overflow text if it exceeds the max-height */
    text-overflow: ellipsis; /* Optional: add ellipsis (...) for truncated text */
}

.team-info p, .about-team p, .team-players ul li {
    color: #fff; /* White text for content */
}

.team-players ul {
    list-style: none;
    padding: 0;
}

.team-players ul li {
    margin-bottom: 5px;
}

/* Modal Footer */
.esports-modal-footer {
    border-top: 1px solid #333;
    background: #0f4c75; /* Dark blue background for footer */
}

.esports-modal-footer .btn-primary {
    background-color: #1e1e1e; /* Dark background for button */
    border: 1px solid #0f4c75; /* Blue border for button */
    color: #fff; /* White text for button */
}

.esports-modal-footer .btn-primary:hover {
    background-color: #0f4c75; /* Blue background on hover */
    border-color: #0f4c75; /* Blue border on hover */
}


    


    </style>
</head>
<body>
<div id="large-image-modal" class="modals">
    <span class="close" onclick="closeLargeModal()">&times;</span>
    <img class="modal-contents" id="large-image">
    <div id="caption"></div>
</div>
<div id="large-image-modals" class="modals">
    <span class="close" onclick="closeLargeModals()">&times;</span>
    <img class="modal-contents" id="large-images">
    <div id="caption"></div>
</div>
<div id="large-image-modalsx" class="modalsx">
    <span class="closex" onclick="closeLargeModalsx()">&times;</span>
    <img class="modal-contentsx" id="large-imagesx">
    <div id="caption"></div>
</div>

    <div class="container mt-4">
        <div class="cover-photo">
            <img src="<?php echo $has_profile_image ? $profile_image_path . '?v=' . (strtotime(!is_null($user_data['date_updated']) ? $user_data['date_updated'] : $user_data['date_created'])) : '../uploads/' . $user_data['cover_cropped']; ?>" id="cover-photos" class="cover-photos" alt="Cover Photo" onclick="openLargeModal()">
            <div class="hover-text" onclick="openLargeModal()">View</div>
        </div>
<div class="profile-header">
    <div class="profile-image-container">
        <img src="<?php echo $has_profile_image ? $profile_image_path . '?v=' . (strtotime(!is_null($user_data['date_updated']) ? $user_data['date_updated'] : $user_data['date_created'])) : '../uploads/' . $user_data['image_cropped']; ?>"  class="profile-pictures" alt="Avatar" width="150"  onclick="openLargeModals()">
        <div class="hover-overlay"></div>
        <?php if ($status === "Online"): ?>
            <span class="online-dot"></span>
        <?php endif; ?>
    </div>
    <h2 style="display: inline; white-space: nowrap;">
        <?php echo htmlspecialchars($fullname); ?>
        <?php if ($verify === "Verified"): ?>
            <iconify-icon class="verified-icon" icon="heroicons-solid:badge-check"></iconify-icon>
        <?php endif; ?>
    </h2>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
  <i class="fas fa-edit"></i> Edit
</button>

</div>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit your info</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form id="user-form" enctype="multipart/form-data" action="update_user.php" method="post">
            <div class="profile-picture-container">
        <img src="<?php echo $has_profile_image ? $profile_image_path . '?v=' . (strtotime(!is_null($user_data['date_updated']) ? $user_data['date_updated'] : $user_data['date_created'])) : '../uploads/' . $user_data['image_cropped']; ?>" id="preview-image" class="profile-pictures" alt="Profile Picture">
        <label for="profile-picture">
            <i class="fas fa-camera"></i>
            <input type="file" name="profile-picture" id="profile-picture" onchange="openCropper(event, 'profile')" accept=".jpg, .jpeg, .png" style="display: none;">
        </label>
        <input type="hidden" name="profile-picture-data" id="profile-picture-data">
        <input type="hidden" name="profile-picture-original" id="profile-picture-original">
        <input type="hidden" name="profile-picture-cropped" id="profile-picture-cropped">
    </div>
    <div class="cover-photo-container">
        <img src="<?php echo $has_cover_image ? $cover_image_path . '?v=' . (strtotime(!is_null($user_data['date_updated']) ? $user_data['date_updated'] : $user_data['date_created'])) : '../uploads/' . $user_data['cover_cropped']; ?>" id="cover-photo" class="cover-photos" alt="Cover Photo">
        <label for="cover-photo-upload" class="cover-photo-upload-label">
            <i class="fas fa-camera"></i>
            <input type="file" name="cover-photo-upload" id="cover-photo-upload" onchange="openCropper(event, 'cover')" accept=".jpg, .jpeg, .png">
        </label>
        <input type="hidden" name="cover-photo-data" id="cover-photo-data">
        <input type="hidden" name="cover-photo-original" id="cover-photo-original">
        <input type="hidden" name="cover-photo-cropped" id="cover-photo-cropped">
        <input type="hidden" class="form-control" name="id" id="id" value="<?php echo htmlspecialchars($id); ?>">
    </div>
    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="firstname" class="form-label">First Name:</label>
                            <input type="text" class="form-control" id="firstname" name="firstname" value="<?php echo htmlspecialchars($firstname); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="middlename" class="form-label">Middle Name:</label>
                            <input type="text" class="form-control" id="middlename" name="middlename" value="<?php echo htmlspecialchars($middlename); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="lastname" class="form-label">Last Name:</label>
                            <input type="text" class="form-control" id="lastname" name="lastname" value="<?php echo htmlspecialchars($lastname); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender:</label>
                            <select class="form-control" id="gender" name="gender" required>
                                <option value="Male" <?php echo ($user_data["gender"] == "Male") ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($user_data["gender"] == "Female") ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="contact" class="form-label">Contact:</label>
                            <input type="text" class="form-control" id="contact" name="contact" value="<?php echo htmlspecialchars($contact); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="dob" class="form-label">Date of Birth:</label>
                            <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($formatted_dob); ?>">
                        </div>
                    </div>
                        <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
                </form>
            </div>
           
        </div>
    </div>
</div>



<!-- info team -->
<div class="modal fade" id="staticBackdrop" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content esports-modal-content">
            <div class="modal-header esports-modal-header">
                <h5 class="modal-title" id="infoModalLabel">Team Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body esports-modal-body">
                <!-- Cover Photo with Profile Picture Overlay -->
                <div class="cover-profile-containers">
                    <!-- Cover Photo -->
                    <div class="cover-photosa">
                        <img src="<?php echo $has_profile_image ? $profile_image_path . '?v=' . (strtotime(!is_null($user_data['date_updated']) ? $user_data['date_updated'] : $user_data['date_created'])) : '../uploads/' . $user_data['cover_cropped']; ?>" class="cover-imgg" alt="Cover Photo">
                    </div>

                    <!-- Profile Picture -->
                    <div class="profile-picturee">
                        <img src="<?php echo $has_profile_image ? $profile_image_path . '?v=' . (strtotime(!is_null($user_data['date_updated']) ? $user_data['date_updated'] : $user_data['date_created'])) : '../uploads/' . $user_data['image_cropped']; ?>" class="profile-imges" alt="Profile Picture">
                    </div>
                    <div class="team-name">
                        <h4><?php echo htmlspecialchars($firstname); ?></h4>
                    </div>
                </div>

                <!-- Team Manager -->
                <div class="team-info mb-3">
                    <h6>Team Manager:</h6>
                    <p><?php echo htmlspecialchars($firstname); ?></p>
                </div>

                <!-- Team Leader -->
                <div class="team-info mb-3">
                    <h6>Team Leader:</h6>
                    <p><?php echo htmlspecialchars($firstname); ?></p>
                </div>

                <!-- About Team -->
                <div class="about-team mb-4">
                    <h6>About the Team:</h6>
                    <p><?php echo htmlspecialchars($firstname); ?></p>
                </div>

                <!-- List of Main Players -->
                <div class="team-players">
                    <h6>Main Players:</h6>
                    <ul>
                        <li>asd</li>
                        <li>asd</li>
                        <li>asd</li>
                        <li>asd</li>
                        <li>asd</li>
                    </ul>
                </div>
                <!-- <div class="team-players">
                    <h6>Main Players:</h6>
                    <ul>
                        <?php foreach ($firstname as $firstname): ?>
                            <li><?php echo htmlspecialchars($firstname); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div> -->
            </div>
            <div class="modal-footer esports-modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



<!-- Cropper Modal -->
<div id="cropper-modal" style="display:none;">
    <div id="cropper-container">
        <div id="croppie-container"></div>
        <div class="cropper-buttons">
            <button onclick="cropImage()">Crop</button>
            <button onclick="closeCropper()">Cancel</button>
        </div>
    </div>
</div>
<!-- view image -->
<img id="fullscreenImage" class="fullscreen" src="" alt="Fullscreen Image">


 
        <!-- Profile Details -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card position-relative">
                    <div class="card-header text-center bg-red">Team
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop" style="margin-left: 10px;">
                    <i class="fas fa-info-circle"></i>
                    </button></div>
                    <div class="card-body text-center bg-dark">
                    <img src="<?php echo $has_profile_image ? $profile_image_path . '?v=' . (strtotime(!is_null($user_data['date_updated']) ? $user_data['date_updated'] : $user_data['date_created'])) : '../uploads/' . $user_data['image']; ?>" class="img-fluid square-image" alt="Profile Picture" onclick="openLargeModalsx()">

                    </div>
                </div>
                <br>
                <div class="card">
                    <div class="card-header text-center bg-red">About me</div>
                    <div class="card-body bg-darkt">
                        <dl>
                            <dt class="text-muted">Gender:</dt>
                            <dd><?php echo htmlspecialchars($user_data['gender']); ?></dd>
                            <dt class="text-muted">Date of Birth:</dt>
                            <dd><?php echo date("F d, Y", strtotime($user_data['dob'])); ?></dd>
                            <dt class="text-muted">Created:</dt>
                            <dd><?php echo date("F d, Y", strtotime($user_data['date_created'])); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-md-8 dark">
            <?php 

require '../classes/SystemSettings.php';
$userId = $_SESSION['id'];
 $qry = $conn->query("SELECT p.*, concat(u.firstname, ' ', coalesce(concat(u.middlename,' '),''),u.lastname) as `name`, u.image, 
 COALESCE((SELECT count(member_id) FROM `like_list` where post_id = p.id),0) as `likes`, 
 COALESCE((SELECT count(member_id) FROM `comment_list` where post_id = p.id),0) as `comments` 
 FROM
  post_list p 
 inner join
  `users` u 
 on
  p.member_id = u.id
  where
  date(p.date_created) = curdate() and p.member_id = $userId
 order by
  unix_timestamp(p.date_updated) desc");
 while($row = $qry->fetch_assoc()):
        $qry_like = $conn->query("SELECT post_id FROM `like_list` where post_id = '{$row['id']}' and member_id = '{$_settings->userdata('id')}'")->num_rows > 0;
        
?>
<div class="card rounded-0 shadow">
  <div class="card-body bg-darks">
    <div class="container-fluid">
      <div class="d-flex w-100 align-items-center">
        <div class="col-auto">
        <img style="margin-right: 15px;" src="<?= '../uploads/' . $row['image'] ?>" alt="" class="avatar-img img-thumbnail rounded-circle p-0">

        </div>
        <div class="col-auto flex-shrink-1 flex-grow-1">
          <div style="line-height:1em">
          <div class="font-weight-bolder text-white"><?= $row['name'] ?>
          <?php if ($verify === "Verified"): ?>
            <iconify-icon class="verified-icon" icon="heroicons-solid:badge-check"></iconify-icon>
        <?php endif; ?></div>
          <div class="text-meted text-white"><small>Posted <i class="far fa-calendar"></i> <?=  date("M d, Y h:i A", strtotime($row['date_created'])) ?></small></div>
          </div>
        </div>
      </div>
      <!-- <hr> -->
      <br>
      <div>
        <div class="truncate-5 truncated-text text-white"><?= str_replace(["\n\r","\n","\r"], "<br />", $row['caption'])  ?></div>
        <a href="javascript:void(0)" class="seemore d-none">Read More</a>
        <a href="javascript:void(0)" class="seeless d-none">Show Less</a>
      </div>
      
            <br>
            <div class="container-fluid" style="height: 30em !important">
              <?php 
              if(isset($row['upload_path']) && is_dir(base_app.$row['upload_path'])):
              $files = array();
              $fopen = scandir(base_app.$row['upload_path']);
              if(count($fopen) > 2):
              ?>
              <?php 
                foreach($fopen as $fname){
                if(in_array($fname,array('.','..')))
                  continue;
                $files[]= validate_image($row['upload_path'].$fname);
                }
              ?>
              <div id="post<?= $row['id'] ?>"  class="carousel slide h-100" data-interval="false">
              <ol class="carousel-indicators">
                  <?php foreach($files as $k => $img): ?>
                    <li data-bs-target="#post<?= $row['id'] ?>" data-bs-slide-to="<?= $k ?>" class=" <?php echo $k == 0? 'active': '' ?>"></li>
                  <?php endforeach; ?>
              </ol>
                <div class="carousel-inner h-100">
                  <?php foreach($files as $k => $img): ?>
                  <div class="carousel-item  h-100 <?php echo $k == 0? 'active': '' ?>">
                    <img class="d-block w-100  h-100" style="object-fit:scale-down" src="<?php echo $img ?>" alt="">
                  </div>
                  <?php endforeach; ?>
                </div>
                <?php if(count($files) >1): ?>
                <a class="carousel-control-prev" href="#post<?= $row['id'] ?>" role="button" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </a>
                <a class="carousel-control-next" href="#post<?= $row['id'] ?>" role="button" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </a>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        



                            <br>
                            <div class="d-flex justify-content-between align-items-center text-white">
                                <?php if(isset($qry_like) && $qry_like): ?>
                                    <a href="javascript:void(0)" data-like='true' class="text-reset text-decoration-none like_post" data-id="<?= $row['id'] ?>"><i class="fa fa-heart text-danger"></i></a>
                                <?php else: ?>
                                    <a href="javascript:void(0)" data-like='false' class="text-reset text-decoration-none like_post" data-id="<?= $row['id'] ?>"><i class="far fa-heart"></i></a>
                                <?php endif; ?>
                                <span class="like-count font-style-italic"><?= format_num($row['likes']) ?></span>
                                <a href="javascript:void(0)" class="text-reset text-decoration-none post_comments" data-id="<?= $row['id'] ?>"><i class="far fa-comment"></i></a>
                                <span class="comment-count font-style-italic"><?= format_num($row['comments']) ?></span>
                                <a href="javascript:void(0)" class="text-reset text-decoration-none post_comments" data-id="<?= $row['id'] ?>"><i class="fas fa-share"></i></a>
                            </div>
                            <br>
                            <div class="d-flex align-items-center w-100">
                                <div class="col-auto flex-shrink-1 flex-grow-1">
                                    <textarea rows="2" class="form-control form-control-sm comment-field bg-dark-custom text-white" data-id='<?= $row['id'] ?>' placeholder="Write your comment here"></textarea>
                                </div>
                                <div class="col-auto">
                                    <a href="javascript:void(0)" class="text-reset text-decoration-none submit-comment"><i class="fa fa-paper-plane"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <script>
  $(function(){
    $('.delete-comment').click(function(){
			_conf('Are you sure to delete this comment?', 'delete_comment', [$(this).attr('data-id')])
		})
		$('.truncate-5').each(function(){
			var _this = $(this)
			var oh = _this[0].offsetHeight
			var sh = _this[0].scrollHeight
			if(oh < sh){
				_this.siblings('.seemore').removeClass('d-none')
			}
		})
		$('.seemore').click(function(){
			$(this).addClass('d-none')
			$(this).siblings('.seeless').removeClass('d-none')
			$(this).siblings('.truncated-text').removeClass('truncate-5')
		})
		$('.seeless').click(function(){
			$(this).addClass('d-none')
			$(this).siblings('.seemore').removeClass('d-none')
			$(this).siblings('.truncated-text').addClass('truncate-5')
		})
		$('.carousel').each(function(){
			var _this = $(this)
			if(_this.find('.carousel-item:nth-child(1)').hasClass('active')){
				_this.find('.carousel-control-prev').addClass('d-none')
			}else{
				_this.find('.carousel-control-prev').removeClass('d-none')
			}
			if(_this.find('.carousel-item:nth-last-child(1)').hasClass('active')){
				_this.find('.carousel-control-next').addClass('d-none')
			}else{
				_this.find('.carousel-control-next').removeClass('d-none')
			}
		})
		$('.carousel').on('slid.bs.carousel', function () {
			var _this = $(this)
			if(_this.find('.carousel-item:nth-child(1)').hasClass('active')){
				_this.find('.carousel-control-prev').addClass('d-none')
			}else{
				_this.find('.carousel-control-prev').removeClass('d-none')
			}
			if(_this.find('.carousel-item:nth-last-child(1)').hasClass('active')){
				_this.find('.carousel-control-next').addClass('d-none')
			}else{
				_this.find('.carousel-control-next').removeClass('d-none')
			}
			if(_this.find('.carousel-item').length > 2 && !_this.find('.carousel-item:nth-child(1)').hasClass('active') &&  !_this.find('.carousel-item:nth-last-child(1)').hasClass('active')){
				_this.find('.carousel-control-prev').removeClass('d-none')
				_this.find('.carousel-control-next').removeClass('d-none')
			}
		})
		$('.like_post').click(function(){
			var _this = $(this)
			var is_like = ($(this).attr('data-like') == 'true' ? true : false);
			if(!is_like){
				_this.find('i').removeClass('far').addClass('fa text-danger')
				_this.attr('data-like',true)
				var status = 1
			}else{
				_this.find('i').removeClass('fa text-danger').addClass('far')
				_this.attr('data-like',false)
				var status = 0

			}
			update_like(_this.attr('data-id'),status)
		})
		$('.submit-comment').click(function(){
			var post_id = $(this).closest('.d-flex').find('.comment-field').attr('data-id')
			post_comment(post_id)
		})
		$('textarea.comment-field').keypress(function(e){
			if(e.which == 13 && e.shiftKey==false){
				e.preventDefault()
				var post_id = $(this).attr('data-id')
				post_comment(post_id)
			}
		})
  })
  function update_like(post_id, status){
		$.ajax({
			url:"classes/Master.php?f=update_like",
			method:'POST',
			data:{post_id : post_id, status:status},
			dataType:'json',
			error:err=>{
				console.log(err)
				alert_toast("Post Like has failed", 'error')
			},
			success:function(resp){
				if(!resp.status == 'success'){
					alert_toast("Post Like has failed", 'error')
				}else{
					$(".like_post[data-id='"+post_id+"']").siblings('.like-count').text(parseFloat(resp.likes).toLocaleString('en-US'))
				}
			}
		})
	}
	function post_comment(post_id){
		var comment = $('textarea.comment-field[data-id="'+post_id+'"]').val()
		start_loader()
		$.ajax({
			url:_base_url_+"classes/Master.php?f=save_comment",
			method:'POST',
			data:{post_id : post_id, comment:comment},
			dataType:'json',
			error:err=>{
				console.log(err)
				alert_toast("Saving Comment Failed", 'error')
				end_loader()
			},
			success:function(resp){
				if(!resp.status == 'success'){
					alert_toast("Saving Comment Failed", 'error')
				}else{
					$(".post_comments[data-id='"+post_id+"']").siblings('.comment-count').text(parseFloat(resp.comments).toLocaleString('en-US'))
					$('textarea.comment-field[data-id="'+post_id+'"]').val('')
					location.reload()
				}
				end_loader()
			}
		})
	}
  function delete_post($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_post",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.replace("./?page=posts");
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
	function delete_comment($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_comment",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload()
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
</script>
<script>
let croppie;
const cropperModal = document.getElementById('cropper-modal');
const previewImage = document.getElementById('preview-image');
const coverPhoto = document.getElementById('cover-photo');
let currentCropType = '';
let currentFileInput = null; // Track the current file input
let originalImagePath = '';

function openCropper(event, type) {
    const file = event.target.files[0];
    if (file) {
        if (currentFileInput && file.name === currentFileInput.files[0]?.name && file.size === currentFileInput.files[0]?.size) {
            cropperModal.style.display = 'flex';
            return;
        }

        currentFileInput = event.target;

        const reader = new FileReader();
        reader.onload = function() {
            closeCropper();

            const croppieContainer = document.getElementById('croppie-container');
            croppie = new Croppie(croppieContainer, {
                url: reader.result,
                viewport: { 
                    width: type === 'profile' ? 300 : 600, 
                    height: type === 'profile' ? 300 : 200, 
                    type: type === 'profile' ? 'circle' : 'square' 
                },
                boundary: { 
                    width: type === 'profile' ? 400 : 800, 
                    height: type === 'profile' ? 400 : 400 
                },
                enableExif: true
            });
            cropperModal.style.display = 'flex';
            currentCropType = type;
            originalImagePath = reader.result; // Save original image path
        };
        reader.readAsDataURL(file);
    }
}

function cropImage() {
    if (!croppie) {
        console.error("Croppie instance is not initialized.");
        return;
    }

    croppie.result({
        type: 'base64',
        size: { 
            width: currentCropType === 'profile' ? 300 : 600, 
            height: currentCropType === 'profile' ? 300 : 200 
        },
        format: 'png'
    }).then(function(croppedImage) {
        if (currentCropType === 'profile') {
            previewImage.src = croppedImage; // Set cropped image for profile
            document.getElementById('profile-picture-data').value = croppedImage;
            document.getElementById('profile-picture-original').value = originalImagePath;
            document.getElementById('profile-picture-cropped').value = 'user_cropped/' + new Date().getTime() + '.png';
        } else if (currentCropType === 'cover') {
            coverPhoto.src = croppedImage; // Set cropped image for cover
            document.getElementById('cover-photo-data').value = croppedImage;
            document.getElementById('cover-photo-original').value = originalImagePath;
            document.getElementById('cover-photo-cropped').value = 'cover_cropped/' + new Date().getTime() + '.png';
        }
        closeCropper(); 
    }).catch(function(error) {
        console.error("Error cropping image:", error);
    });
}

function closeCropper() {
    cropperModal.style.display = 'none';
    if (croppie) {
        croppie.destroy();
        croppie = null; 
    }
    if (currentFileInput) {
        currentFileInput.value = '';
    }
    currentFileInput = null;
}


</script>
<script>
        function openLargeModalsx() {
    const modal = document.getElementById('large-image-modalsx');
    const largeImage = document.getElementById('large-imagesx');
    
    // Assuming you have a way to get the user ID (you might need to pass it dynamically)
    const userId = <?php echo $user_data['id']; ?>;
    
    // Fetch the cover image URL from the server
    fetch(`get-logo-image.php?id=${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.image_cover_url) {
                largeImage.src = data.image_cover_url;
                modal.style.display = 'block';
            } else {
                console.error('Image cover URL not found.');
            }
        })
        .catch(error => {
            console.error('Error fetching cover image:', error);
        });
}

function closeLargeModalsx() {
    const modal = document.getElementById('large-image-modalsx');
    modal.style.display = 'none';
}


</script>
<script>
        function openLargeModals() {
    const modal = document.getElementById('large-image-modals');
    const largeImage = document.getElementById('large-images');
    
    // Assuming you have a way to get the user ID (you might need to pass it dynamically)
    const userId = <?php echo $user_data['id']; ?>;
    
    // Fetch the cover image URL from the server
    fetch(`get-profile-image.php?id=${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.image_cover_url) {
                largeImage.src = data.image_cover_url;
                modal.style.display = 'block';
            } else {
                console.error('Image cover URL not found.');
            }
        })
        .catch(error => {
            console.error('Error fetching cover image:', error);
        });
}

function closeLargeModals() {
    const modal = document.getElementById('large-image-modals');
    modal.style.display = 'none';
}


</script>
    <script>
        function openLargeModal() {
    const modal = document.getElementById('large-image-modal');
    const largeImage = document.getElementById('large-image');
    
    // Assuming you have a way to get the user ID (you might need to pass it dynamically)
    const userId = <?php echo $user_data['id']; ?>;
    
    // Fetch the cover image URL from the server
    fetch(`get-cover-image.php?id=${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.image_cover_url) {
                largeImage.src = data.image_cover_url;
                modal.style.display = 'block';
            } else {
                console.error('Image cover URL not found.');
            }
        })
        .catch(error => {
            console.error('Error fetching cover image:', error);
        });
}

function closeLargeModal() {
    const modal = document.getElementById('large-image-modal');
    modal.style.display = 'none';
}

    </script>
<script>
    document.querySelectorAll('.carousel-item img').forEach(img => {
        img.addEventListener('click', function() {
            const fullscreenImage = document.getElementById('fullscreenImage');
            fullscreenImage.src = this.src;
            fullscreenImage.classList.add('show');
            fullscreenImage.focus();
        });
    });

    document.getElementById('fullscreenImage').addEventListener('click', function() {
        this.classList.remove('show');
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const fullscreenImage = document.getElementById('fullscreenImage');
            fullscreenImage.classList.remove('show');
        }
    });
</script>





<script>
function previewCoverPhoto(event) {
  var reader = new FileReader();
  reader.onload = function() {
    var coverPhoto = document.getElementById('cover-photo');
    coverPhoto.src = reader.result;
  };
  reader.readAsDataURL(event.target.files[0]);
}


// JavaScript function to preview the uploaded image
function previewImage(event) {
  var reader = new FileReader();
  reader.onload = function() {
    var output = document.getElementById('preview-image');
    output.src = reader.result;
  };
  reader.readAsDataURL(event.target.files[0]);
}
</script> 
<script>
        $('#user-form').on('submit', function(event) {
            event.preventDefault(); // Prevent the default form submission

            var formData = new FormData(this); // Collect form data

            $.ajax({
                url: 'update_user.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message || 'Updated successfully.',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#4281f5',
                            background: '#1c1c1c',
                            color: '#ffffff',
                            iconColor: '#2c487a',
                            customClass: {
                                title: 'swal-title',
                                text: 'swal-text',
                                confirmButton: 'swal-confirm-button'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = './';
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed!',
                            text: response.message || 'An unexpected error occurred.',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc3545',
                            background: '#1c1c1c',
                            color: '#ffffff',
                            iconColor: '#dc3545',
                            customClass: {
                                title: 'swal-title',
                                text: 'swal-text',
                                confirmButton: 'swal-confirm-button'
                            }
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An unexpected error occurred!',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#dc3545',
                        background: '#1c1c1c',
                        color: '#ffffff',
                        iconColor: '#dc3545',
                        customClass: {
                            title: 'swal-title',
                            text: 'swal-text',
                            confirmButton: 'swal-confirm-button'
                        }
                    });
                }
            });
        });
    </script>
   
</body>
</html>