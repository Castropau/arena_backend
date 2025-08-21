<?php
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "bago";

// // Create connection
// $conn = mysqli_connect($servername, $username, $password, $dbname);

// // Check connection
// if (!$conn) {
//   die("Connection failed: " . mysqli_connect_error());
// }

// $sql = "SELECT * FROM users ORDER BY statuss='Online' DESC";
// $result = mysqli_query($conn, $sql);
// $user_id = isset($_GET['user']) ? $_GET['user'] : md5($_SESSION['id']);
// $user_qry = $conn->query("SELECT *, CONCAT(firstname, ' ', middlename, ' ', lastname) AS fullname, statuss FROM users WHERE md5(id) = '{$user_id}'");

// if ($user_qry->num_rows <= 0) {
//     echo '<script>location.replace("404.html")</script>';
// } else {
//     $user_data = $user_qry->fetch_assoc();
//     $status = $user_data['statuss'];
//     $gender = $user_data['gender'];
//     $dob = $user_data['dob'];
    
//     // Convert the DOB to YYYY-MM-DD format for HTML input
//     if ($dob) {
//         $date = new DateTime($dob);
//         $formatted_dob = $date->format('Y-m-d'); // Convert to YYYY-MM-DD format
//     } else {
//         $formatted_dob = ''; // Handle cases where DOB is not set
//     }
//     $email = $user_data['email'];
//     $contact = $user_data['contact'];
//     $fullname = $user_data['fullname'];
//     $firstname = $user_data['firstname'];
//     $lastname = $user_data['lastname'];
//     $middlename = $user_data['middlename'];
//     $verify = $user_data['verify'];
//     $ign = $user_data['ign']; // New column: In-Game Name
//     $profile_image_path = "../uploads/" . $user_data['image'] . "/" . $user_data['id'] . ".png";
//     $cover_image_path = "../uploads/cover/" . $user_data['image_cover'] . "/" . $user_data['id'] . "../logopic.jpg"; // New cover image path
//     $has_profile_image = is_file($profile_image_path);
//     $has_cover_image = is_file($cover_image_path);
// }
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bago";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM users ORDER BY statuss='Online' DESC";
$result = mysqli_query($conn, $sql);
$user_id = isset($_GET['user']) ? $_GET['user'] : md5($_SESSION['id']);
$user_qry = $conn->query("SELECT * FROM team WHERE md5(created_by) = '{$user_id}'");

if ($user_qry->num_rows <= 0) {
    // echo '<script>location.replace("404.html")</script>';
} else {
    $user_data = $user_qry->fetch_assoc();

   
    $profile_image_path = "../uploads/logo/" . $user_data['logo'] . "/" . $user_data['id'] . ".png";
    $cover_image_path = "../uploads/logo_cover/" . $user_data['cover'] . "/" . $user_data['id'] . "../logopic.jpg"; // New cover image path
    $has_profile_image = is_file($profile_image_path);
    $has_cover_image = is_file($cover_image_path);
}

?>

<style>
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
   html, body {
    height: 100%; /* Ensure the body takes full height */
    margin: 0; /* Remove default margin */
    font-family: Arial, sans-serif;
    
    
}

body {
    background:  url(../aaimages/a1.jpg);
    background-size: cover; /* Cover the entire viewport */
    background-position: center 20%; /* Adjust this value to add space at the top */
    background-repeat: no-repeat; /* Prevent tiling of the background image */
    background-blend-mode: overlay; /* Blend gradient with image */
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px auto; /* Center the table horizontally */
    background-color: #1e1e1e; /* Slightly lighter dark background for the table */
    border-radius: 8px; /* Rounded corners for the table */
    overflow: hidden; /* Ensure rounded corners are visible */
}

thead {
    background-color: #0a74da; /* Blue background for the header */
}

thead th {
    padding: 10px;
    text-align: left;
    color: #ffffff; /* White text color */
}

tbody tr:nth-child(even) {
    background-color: #2a2a2a; /* Slightly lighter dark background for alternating rows */
}

tbody tr:nth-child(odd) {
    background-color: #1e1e1e; /* Dark background for odd rows */
}

tbody td {
    padding: 10px;
    color: #ffffff; /* White text color */
}

.btn-secondary {
    background-color: #0a74da; /* Blue button background */
    border: none;
    color: #ffffff; /* White text color */
    padding: 8px 16px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    border-radius: 4px; /* Rounded corners for the button */
    cursor: pointer;
    transition: background-color 0.3s ease; /* Smooth transition for hover effect */
}

.btn-secondary:hover {
    background-color: #005bb5; /* Darker blue on hover */
}
/* Style the DataTable pagination controls */
.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 8px 12px;
    margin: 0 2px;
    border: 1px solid #0a74da; /* Border color */
    border-radius: 4px; /* Rounded corners */
    background-color: #1e1e1e; /* Dark background color */
    color: #ffffff; /* White text color */
    font-size: 14px;
    text-align: center;
    cursor: pointer;
    transition: background-color 0.3s ease, border-color 0.3s ease;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background-color: #0a74da; /* Blue background on hover */
    border-color: #005bb5; /* Darker blue border on hover */
}

/* Style the active page button */
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background-color: #0a74da; /* Blue background for the active page */
    border-color: #0a74da; /* Matching border color */
    color: #ffffff; /* White text color */
}

/* Hide the "Showing x to y of z entries" text if desired */
.dataTables_wrapper .dataTables_info {
    display: none;
}
/* Style the DataTable search input */
.dataTables_wrapper .dataTables_filter input {
    background-color: #333; /* Dark background for the search box */
    color: #ffffff; /* White text color for the input */
    border: 1px solid #0a74da; /* Blue border */
    border-radius: 4px; /* Rounded corners */
    padding: 5px; /* Add some padding */
    font-size: 14px; /* Font size */
}
.dataTables_wrapper .dataTables_filter label {
    color: #ffffff; /* White text color for the label */
    font-size: 14px; /* Font size for the label */
    font-weight: normal; /* Adjust font weight if necessary */
}

/* Optional: Hide the search box if not needed */
.dataTables_wrapper .dataTables_length {
    display: none; /* Hides the dropdown for changing the number of entries shown */
}

/* Hide the "Showing x to y of z entries" text if desired */
.dataTables_wrapper .dataTables_info {
    display: none; /* Hides the table information text */
}

.dataTables_wrapper .dataTables_empty {
            background-color: #343a40; /* Dark background */
            color: white; /* White text */
            padding: 10px; /* Optional padding */
            text-align: center; /* Center the text */
        }
        .esports:focus {
    border-color: #00bfff; /* Highlight border on focus */
    background-color: #2c2c2c; /* Slightly lighter background on focus */
    color: white;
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
.preview-container {
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
}

.preview-image {
  max-width: 100%;
  object-fit: cover;
  display: none; /* Hidden by default */
}

</style>
<script type="text/javascript" src="js/dt-1.10.25datatables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Include SweetAlert CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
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
<!-- Modal -->
<script>
    $(document).ready(function() {
    $('#create').on('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission

        var formData = $(this).serialize(); // Serialize the form data

        $.ajax({
            type: 'POST',
            url: 'create_team.php',
            data: formData,
            success: function(response) {
                // Parse the JSON response
                const data = JSON.parse(response);
                
                // Check if the operation was successful
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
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
                            window.location.href = './'; // Change this to your desired URL
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed!',
                        text: data.message || 'An unexpected error occurred.',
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
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while submitting the form.',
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
});

    </script>

<div class="modal fade" id="createTeam" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Create Team</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="create" action="create_team.php" method="POST" enctype="multipart/form-data">
          <!-- Short Team Name Input -->
          <div class="mb-3">
            <label for="shortTeamName" class="form-label">Short Team Name</label>
            <input type="text" class="form-control esports" id="shortTeamName" name="short" required>
            <input type="hidden" name="created" value="<?php echo $_SESSION['id']; ?>">
            <input type="hidden" name="member_name" value="<?php echo $_SESSION['id']; ?>">
          </div>

          <!-- Full Team Name Input -->
          <div class="mb-3">
            <label for="teamName" class="form-label">Team Name</label>
            <input type="text" class="form-control esports" id="teamName" name="full" required>
          </div>

          <!-- Profile Picture Upload -->
          <div class="mb-3">
            <label for="profile-picture" class="form-label">Your Team Logo</label>
            <div class="d-flex align-items-center">
              <label for="profile-picture" class="btn btn-outline-secondary me-2">
                <i class="fas fa-camera"></i> Upload Team Logo
                <input type="file" name="profile-picture" id="profile-picture" onchange="openCropper(event, 'profile')" accept=".jpg, .jpeg, .png" style="display: none;">
              </label>
            </div>
            <!-- Profile Preview Below -->
            <div class="mt-2 text-center">
            <label for="profile-image-preview">Logo Preview:</label>
            <div class="preview-container">

            <img id="preview-image" class="preview-image" src="" alt="Profile Preview" style="display: none; width: 100px; height: 100px; object-fit: cover;">
          </div>
          </div>

          </div>

          <!-- Cover Photo Upload -->
          <div class="mb-3">
            <label for="cover-photo-upload" class="form-label">Your Cover Photo</label>
            <div class="d-flex align-items-center">
              <label for="cover-photo-upload" class="btn btn-outline-secondary me-2">
                <i class="fas fa-camera"></i> Upload Cover Photo
                <input type="file" name="cover-photo-upload" id="cover-photo-upload" onchange="openCropper(event, 'cover')" accept=".jpg, .jpeg, .png" style="display: none;">
              </label>
            </div>
            <!-- Cover Photo Preview Below -->
            <div class="mt-2 text-center">
            <label for="cover-image-preview">Cover Image Preview:</label>
            <div class="preview-container">
            <img id="cover-photo" class="preview-image" src="" alt="Cover Preview" style="display: none; width: 100%; height: 150px; object-fit: cover;">
          </div>
          </div>
          </div>

          <!-- Hidden Inputs for Storing Image Data -->
          <input type="hidden" name="profile-picture-data" id="profile-picture-data">
          <input type="hidden" name="profile-picture-original" id="profile-picture-original">
          <input type="hidden" name="profile-picture-cropped" id="profile-picture-cropped">
          <input type="hidden" name="cover-photo-data" id="cover-photo-data">
          <input type="hidden" name="cover-photo-original" id="cover-photo-original">
          <input type="hidden" name="cover-photo-cropped" id="cover-photo-cropped">

          <!-- Modal Footer with Buttons -->
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" id="saveChanges">Create</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div id="cropper-modal" class="modal" tabindex="-1" style="display:none;">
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
<script>
    let croppie;
const cropperModal = document.getElementById('cropper-modal');
let currentCropType = '';
let currentFileInput = null; // Track the current file input
let originalImagePath = ''; // Original image base64 path

// Open cropper when the user selects a file for cropping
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
            closeCropper();  // Ensure the cropper is closed before opening a new one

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

// Crop image and save the result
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
            // Show the profile image preview and update it with the cropped image
            const profileImage = document.getElementById('preview-image');
            profileImage.src = croppedImage;  // Set the cropped image source
            profileImage.alt = "Profile Preview";  // Set the alt text for accessibility
            profileImage.style.display = 'block';  // Make the preview image visible

            // Set hidden input values for form submission
            document.getElementById('profile-picture-data').value = croppedImage;
            document.getElementById('profile-picture-original').value = originalImagePath;
            document.getElementById('profile-picture-cropped').value = 'logo_cropped/' + new Date().getTime() + '.png';
        } else if (currentCropType === 'cover') {
            // Show the cover photo preview and update it with the cropped image
            const coverImage = document.getElementById('cover-photo');
            coverImage.src = croppedImage;  // Set the cropped cover image source
            coverImage.alt = "Cover Preview";  // Set the alt text for accessibility
            coverImage.style.display = 'block';  // Make the cover photo visible

            // Set hidden input values for form submission
            document.getElementById('cover-photo-data').value = croppedImage;
            document.getElementById('cover-photo-original').value = originalImagePath;
            document.getElementById('cover-photo-cropped').value = 'cover_cropped/' + new Date().getTime() + '.png';
        }
        closeCropper(); 
    }).catch(function(error) {
        console.error("Error cropping image:", error);
    });
}

// Close the cropper modal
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
<!-- <script>
let croppie;
const cropperModal = document.getElementById('cropper-modal');
let currentCropType = '';
let currentFileInput = null; // Track the current file input
let originalImagePath = ''; // Original image base64 path

// Dynamically create the preview image elements if they don't exist
const createImageElement = (id) => {
    const imgElement = document.createElement('img');
    imgElement.id = id;
    document.body.appendChild(imgElement);
    return imgElement;
};

let previewImage = document.getElementById('preview-image') || createImageElement('preview-image');
let coverPhoto = document.getElementById('cover-photo') || createImageElement('cover-photo');

// Open cropper when the user selects a file for cropping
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
            closeCropper();  // Ensure the cropper is closed before opening a new one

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

// Crop image and save the result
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
            // Set cropped image for profile
            previewImage.src = croppedImage;
            document.getElementById('profile-picture-data').value = croppedImage;
            document.getElementById('profile-picture-original').value = originalImagePath;
            document.getElementById('profile-picture-cropped').value = 'logo_cropped/' + new Date().getTime() + '.png';  // Cropped image in the logo_cropped folder
        } else if (currentCropType === 'cover') {
            // Set cropped image for cover
            coverPhoto.src = croppedImage;
            document.getElementById('cover-photo-data').value = croppedImage;
            document.getElementById('cover-photo-original').value = originalImagePath;
            document.getElementById('cover-photo-cropped').value = 'cover_cropped/' + new Date().getTime() + '.png'; // Cropped cover image
        }
        closeCropper(); 
    }).catch(function(error) {
        console.error("Error cropping image:", error);
    });
}

// Close the cropper modal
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
</script> -->



<div class="container">
<div class="container mt-5">
    <?php
    // Check if the current user is part of any team
    $current_user_id = $_SESSION['id'];
    $team_check_query = "SELECT t.*, u.firstname, u.lastname, tm.status, u.id as ids
                         FROM team t
                         JOIN users u ON t.created_by = u.id
                         JOIN team_members tm ON t.id = tm.team_id
                         WHERE tm.member_name = '$current_user_id'";
    $team_check_result = mysqli_query($conn, $team_check_query);
    
    if (mysqli_num_rows($team_check_result) > 0) {
        // Fetch the team information and membership status
        $team_row = mysqli_fetch_assoc($team_check_result);
        $status = $team_row['status']; // The status column
        $team_name = $team_row['full_name'];

        
        if ($status == 'Pending') {
            // If status is 'Pending', show the heading and team name
            echo '<div class="container mt-5">';
            echo '  <div class="text-center">';
            echo '    <h2 class="text-warning">Your application is pending, please wait for approval.</h2>';
            echo '    <h4 class="text-white mb-4"><strong>' . htmlspecialchars($team_name) . '</strong></h4>';
        
            // Display the "Cancel" button that triggers the modal
            echo '    <div class="mb-4">';
            echo '      <button class="btn btn-danger btn-lg" data-toggle="modal" data-target="#cancelModal">Cancel Application</button>';
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
            
            // Modal for confirmation
            echo '<div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalLabel" aria-hidden="true">';
            echo '  <div class="modal-dialog" role="document">';
            echo '    <div class="modal-content bg-dark text-white">';
            echo '      <div class="modal-header">';
            echo '        <h5 class="modal-title" id="cancelModalLabel">Confirm Cancellation</h5>';
            echo '      </div>';
            echo '      <div class="modal-body">';
            echo '        <p>Are you sure you want to cancel your application to <strong>' . htmlspecialchars($team_name) . '</strong>?</p>';
            echo '      </div>';
            echo '      <div class="modal-footer">';
            echo '        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>';
            echo '        <form id="cancel-btn" action="cancel_application.php" method="POST" class="d-inline" data-id="' . $_SESSION['id'] . '">';
            echo '          <input type="hidden" name="id" value="' . $_SESSION['id'] . '">';  // Pass the user ID
            echo '          <button type="submit" class="btn btn-danger">Yes, Cancel</button>';
            echo '        </form>';
            echo '      </div>';
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        } elseif ($status == 'Approved') {
            // If status is 'Approved', show the team management content
            echo '<h2 class="text-center text-white">Team Management</h2>';
            
            $full_name = $team_row['firstname'] . ' ' . $team_row['lastname'];

            // Paths for team cover and profile images
            $profile_image_path = "../uploads/logo/" . $team_row['logo'] . "/" . $team_row['id'] . ".png";
            $cover_image_path = "../uploads/logo_cover/" . $team_row['cover'] . "/" . $team_row['id'] . "/logopic.jpg";
            $has_profile_image = is_file($profile_image_path);
            $has_cover_image = is_file($cover_image_path);
            ?>
            <div class="card mb-4 bg-dark text-white">
                <div class="position-relative">
                    <img src="<?php echo $has_cover_image ? $cover_image_path . '?v=' . (strtotime(!is_null($team_row['date_updated']) ? $team_row['date_updated'] : $team_row['date_created'])) : '../uploads/' . $team_row['cover_cropped']; ?>" 
                         class="w-100" alt="Cover Photo" 
                         style="height: 400px; object-fit: cover;">
                    <img src="<?php echo $has_profile_image ? $profile_image_path . '?v=' . (strtotime(!is_null($team_row['date_updated']) ? $team_row['date_updated'] : $team_row['date_created'])) : '../uploads/' . $team_row['logo_cropped']; ?>" 
                         class="rounded-circle border" alt="Profile Picture" 
                         style="width: 150px; height: 150px; position: absolute; top: 300px; left: 50px; border: 2px solid white;">
                </div>
                <br>
                <div class="card-body mt-4">
                    <h5 class="card-title"  style="margin-top: 70px;"><?php echo htmlspecialchars($team_row['full_name']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($team_row['short_name']); ?></p>
                    <p class="card-text"><strong>Team Creator:</strong> <?php echo htmlspecialchars($full_name); ?></p>
                    <?php
                        // Check the session role of the user for this team
                        $role_check_query = "SELECT role FROM team_members WHERE member_name = '$current_user_id' AND team_id = '{$team_row['id']}'";
                        $role_check_result = mysqli_query($conn, $role_check_query);

                        if ($role_check_row = mysqli_fetch_assoc($role_check_result)) {
                            $session_role = $role_check_row['role'];
                        }

                        // Only display the "Manage" button if the session user is a 'Leader'
                        if ($session_role === 'Leader') {
                            echo '<a href="../team_manage/index.php?team_id=' . $team_row['id'] . '" class="btn btn-warning mb-3">Manage Team</a>';
                        }
                        
                    ?>
                    <!-- Add Leave Button if the user is part of the team -->
        <?php if ($session_role !== null): ?>
            <form id="leave_team" action="leave_team.php" method="POST" class="d-inline">
                
                <input type="hidden" name="id" value="<?php echo $current_user_id; ?>">
                <button type="submit" class="btn btn-danger">Leave Team</button>
            </form>
        <?php endif; ?>
                    <h6>Members:</h6>
                    <table id="membersTable" class="table table-dark">
                        <thead>
                            <tr>
                                <th>Member Name</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch team members
                            $team_id = $team_row['id'];
                            $member_query = "SELECT tm.*, u.* FROM team_members tm JOIN users u ON tm.member_name = u.id WHERE tm.team_id = '$team_id'";
                            $member_result = mysqli_query($conn, $member_query);
                            
                            if (mysqli_num_rows($member_result) > 0) {
                                while ($member_row = mysqli_fetch_assoc($member_result)) {
                                    $memberId = htmlspecialchars($member_row['id']);
                                    $memberName = htmlspecialchars($member_row['firstname']);
                                    $role = htmlspecialchars($member_row['role']);
                                    
                                    echo "<tr>
                                    <td class='text-white'>$memberName</td>
                                    <td class='text-white'>$role</td>
                                    <td>
                                        <button type='button' class='btn btn-secondary' 
                                                data-toggle='modal' 
                                                data-target='#memberModal_$memberId'>
                                            View
                                        </button>";
                    
                                        $role_check_query = "SELECT role FROM team_members WHERE member_name = '$current_user_id' AND team_id = '$team_id'";
                                        $role_check_result = mysqli_query($conn, $role_check_query);
                                      
                                        if ($role_check_row = mysqli_fetch_assoc($role_check_result)) {
                                            $session_role = $role_check_row['role'];
                                        }

                                        if ($session_role === 'Leader' && $role !== 'Leader') {
                                            echo "<button type='button' class='btn btn-secondary' 
                                                        data-toggle='modal' 
                                                        data-target='#memberModals_$memberId' style='margin-left: 10px;'>
                                                    Change
                                                  </button>";
                                        }
                                    echo "</td></tr>";
                                }
                            } else {
                                echo "<tr><td class='text-white' colspan='3'>No members found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php
            $member_result = mysqli_query($conn, $member_query);
            if (mysqli_num_rows($member_result) > 0) {
                while ($member_row = mysqli_fetch_assoc($member_result)) {
                    $memberId = htmlspecialchars($member_row['id']);
                    $memberName = htmlspecialchars($member_row['firstname']);
                    $role = htmlspecialchars($member_row['role']);
                    ?>
                    <div class="modal fade" id="memberModal_<?php echo $memberId; ?>" tabindex="-1" role="dialog" aria-labelledby="memberModalLabel_<?php echo $memberId; ?>" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="memberModalLabel_<?php echo $memberId; ?>">Member Details</h5>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Name:</strong> <?php echo $memberName; ?></p>
                                    <p><strong>Role:</strong> <?php echo $role; ?></p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
       
    ?>
    <?php
            $member_result = mysqli_query($conn, $member_query);
            if (mysqli_num_rows($member_result) > 0) {
                while ($member_row = mysqli_fetch_assoc($member_result)) {
                    $memberId = htmlspecialchars($member_row['id']);
                    $memberName = htmlspecialchars($member_row['firstname']);
                    $role = htmlspecialchars($member_row['role']);
                    ?>
                    <div class="modal fade" id="memberModals_<?php echo $memberId; ?>" tabindex="-1" role="dialog" aria-labelledby="memberModalLabel_<?php echo $memberId; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="memberModalLabel_<?php echo $memberId; ?>">Change Role for <?php echo $memberName; ?></h5>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>Member Name:</strong> <span id="memberName_<?php echo $memberId; ?>"><?php echo $memberName; ?></span></p>
                <form id="role-form_<?php echo $memberId; ?>" method="POST">
                    <input type="hidden" name="id" value="<?php echo $memberId; ?>" />
                    <div class="form-group">
                        <label for="role_<?php echo $memberId; ?>">Role:</label>
                        <select id="role_<?php echo $memberId; ?>" name="role" class="form-control" required>
                            <option value="Member" <?php echo ($role == 'Member') ? 'selected' : ''; ?>>Member</option>
                            <option value="Player" <?php echo ($role == 'Player') ? 'selected' : ''; ?>>Player</option>
                        </select>
                    </div>
                   
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary">Update Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

                    <?php
                }
            }
       
    ?>
        <?php
        }
    } else {
        // User is not part of any team, show Create Team button and table with available teams
        ?>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTeam">
            Create team
        </button>
        <table id="myTable" class="table table-striped table-bordered mt-4">
            <thead>
                <tr class="text-white">
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Short Name</th>
                    <th>Info</th>
                </tr>
            </thead>
            <tbody>
            <?php
            // Query to fetch all available teams
            $team_query = "SELECT * FROM team"; 
            $team_result = mysqli_query($conn, $team_query);

            if ($team_result && mysqli_num_rows($team_result) > 0) {
                while ($row = mysqli_fetch_assoc($team_result)) {
                    $memberId = htmlspecialchars($row["id"]);
                    $fullName = htmlspecialchars($row["full_name"]);
                    $shortName = htmlspecialchars($row["short_name"]);
                    ?>
                    <tr class="bg-dark">
                        <td><?php echo $memberId; ?></td>
                        <td><?php echo $fullName; ?></td>
                        <td><?php echo $shortName; ?></td>
                        <td>
                            <button id='<?php echo $memberId; ?>' class='btn btn-secondary' data-toggle="modal" data-target="#myModals<?php echo $memberId; ?>">View</button>
                            <button id='<?php echo $memberId; ?>' class='btn btn-secondary' data-toggle="modal" data-target="#join<?php echo $memberId; ?>">Join</button>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr class='bg-dark-custom'><td colspan='4' class='text-center'>No teams available.</td></tr>";
            }
            ?>
            </tbody>
        </table>
        <?php
    }
    ?>
</div>

<?php
$team_querys = "SELECT * FROM team";
$team_results = mysqli_query($conn, $team_querys);
if ($team_results && mysqli_num_rows($team_results) > 0) {
    while ($row = mysqli_fetch_assoc($team_results)) {
        $modalId = htmlspecialchars($row["id"]);
        $team_name = htmlspecialchars($row["full_name"]);
        ?>
<div class="modal fade" id="join<?php echo $modalId; ?>" tabindex="-1" role="dialog" aria-labelledby="join<?php echo $modalId; ?>" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title" id="myModal<?php echo $modalId; ?>">Join Team</h5>
               
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to join <strong><?php echo htmlspecialchars($team_name); ?>?</strong></p>
                <form id="join-form" action="join_team.php" method="post">
                    <input type="hidden" name="id" value="<?php echo $_SESSION['id']; ?>">
                    <input type="hidden" name="team_id" value="<?php echo $modalId; ?>">
                    <input type="hidden" name="role" value="Member">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-light" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Join</button>
            </div>
                </form>
        </div>
    </div>
</div>

        <?php
    }
} else {
    // Handle the case when no members are found or if the query fails
    echo '<p>No members found or query failed.</p>';
}
?>
<?php
// Query to fetch all teams
$team_query = "SELECT t.*, u.firstname, u.lastname
               FROM team t
               JOIN users u ON t.created_by = u.id
               ";
$team_results = mysqli_query($conn, $team_query);

if ($team_results && mysqli_num_rows($team_results) > 0) {
    while ($row = mysqli_fetch_assoc($team_results)) {
        // Extract team information from the result
        $modalId = htmlspecialchars($row["id"]);
        $fullName = htmlspecialchars($row["full_name"]);
        $shortName = htmlspecialchars($row["short_name"]);
       $teamCreator = htmlspecialchars($row["firstname"] . ' ' . $row["lastname"]);

        
        // Define image paths (these should be from the database or a predefined folder)
        $profile_image_path = "../uploads/" . $row['logo_cropped'];
        $cover_image_path = "../uploads/" . $row['cover_cropped'];
        
        $has_profile_image = is_file($profile_image_path);
        $has_cover_image = is_file($cover_image_path);
        ?>
        
        <!-- Modal for team information -->
        <div class="modal fade" id="myModals<?php echo $modalId; ?>" tabindex="-1" role="dialog" aria-labelledby="myModals<?php echo $modalId; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content esports-modal-content">
                    <div class="modal-header esports-modal-header">
                        <h5 class="modal-title" id="infoModalLabel">Team Information</h5>
                        <button type="button" class="btn-close btn-close-white" data-dismiss="modal"></button>
                    </div>
                    <div class="modal-body esports-modal-body">
                        <!-- Cover Photo with Profile Picture Overlay -->
                        <div class="cover-profile-containers">
                            <!-- Cover Photo -->
                            <div class="cover-photosa">
                                <img src="<?php echo $has_cover_image ? $cover_image_path : '../uploads/default_cover.jpg'; ?>" class="cover-imgg" alt="Cover Photo">
                            </div>

                            <!-- Profile Picture -->
                            <div class="profile-picturee">
                                <img src="<?php echo $has_profile_image ? $profile_image_path : '../uploads/default_logo.jpg'; ?>" class="profile-imges" alt="Profile Picture">
                            </div>
                            <div class="team-name">
                            <h4><?php echo $fullName . ' (' . ($shortName) . ')'; ?></h4>
                            </div>

                        </div>

                        <!-- Team Leader -->
                        <div class="team-info mb-3">
                            <h6>Team Leader:</h6>
                            <p><?php echo $teamCreator; ?></p>
                        </div>

                        <!-- About Team -->
                        <div class="about-team mb-4">
                            <h6>About the Team:</h6>
                            <p><?php echo $shortName; ?></p>
                        </div>

                        <!-- List of Main Players -->
                       <div class="team-players">
    <h6>Main Players:</h6>
    <ul>
        <?php
        // Fetch members for this team and display them
        $member_query = "SELECT u.id, u.firstname, u.lastname, u.image_cropped FROM team_members tm JOIN users u ON tm.member_name = u.id WHERE tm.team_id = '$modalId' AND tm.role = 'Player'";
        $member_result = mysqli_query($conn, $member_query);

        if (mysqli_num_rows($member_result) > 0) {
            while ($member_row = mysqli_fetch_assoc($member_result)) {
                $memberId = htmlspecialchars($member_row['id']);
                $memberName = htmlspecialchars($member_row['firstname'] . ' ' . $member_row['lastname']);
                $profileImage = !empty($member_row['image_cropped']) ? '../uploads/' . $member_row['image_cropped'] : '../uploads/default_profile.png'; // Fallback to a default profile image

                // Display the player's name and profile image
                $encryptedId = md5($memberId);

                // Display the player's name and profile image
                echo "<li>";
                echo "<a href='../chat/?page=profile&user=$encryptedId' style='text-decoration: none;'>";  // Update link here
                echo "<img src='$profileImage' alt='$memberName' style='width: 30px; height: 30px; border-radius: 50%; margin-right: 10px;'>";
                echo "$memberName</a>";
                echo "</li>";
            }
        } else {
            echo "<li>No main players listed.</li>";
        }
        ?>
    </ul>
</div>

                    </div>
                    <div class="modal-footer esports-modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <?php
    }
} else {
    // Handle the case when no teams are found or if the query fails
    echo '<p>No teams found or query failed.</p>';
}
?>
<script>
    $('form[id^="role-form_"]').on('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission

        var formData = new FormData(this); // Collect form data

        $.ajax({
            url: 'update_role.php',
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
                    }).then(() => {
                        location.reload(); // Reload the page to reflect the updated role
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
<script>
    $('#join-form').on('submit', function(event) {
        event.preventDefault(); // Prevent the default form submission

        var formData = new FormData(this); // Collect form data

        $.ajax({
            url: 'join_team.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Wait for approval.',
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
                            window.location.href = './'; // Redirect on confirmation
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
<script type="text/javascript">
    $(document).ready(function() {
    // When the user submits the leave team form
    $("#leave_team").submit(function(e) {
        e.preventDefault();  // Prevent default form submission
        
        // Get the user ID from the form data
        var memberId = $("input[name='id']").val();  // Get the value of the hidden input field

        // Ask for confirmation using SweetAlert
        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to leave the team!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, leave it!',
            cancelButtonText: 'No, cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // If confirmed, send the AJAX request to leave the team
                $.ajax({
                    url: 'leave_team.php',
                    type: 'POST',
                    data: {
                        id: memberId  // Send the user ID as part of the request
                    },
                    success: function(response) {
                        var res = JSON.parse(response); // Parse the response
                        if (res.status == "success") {
                            // Show success SweetAlert if the user has successfully left the team
                            Swal.fire({
                                icon: 'success',
                                title: 'Leave Success!',
                                text: res.message,
                                showConfirmButton: true,  // Show the "OK" button
                                confirmButtonText: 'OK',
                            }).then(() => {
                                location.reload();  // Reload the page to reflect changes after clicking "OK"
                            });
                        } else {
                            // If error, show error SweetAlert
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: res.message,
                                showConfirmButton: false,
                                timer: 3000
                            });
                        }
                    },
                    error: function() {
                        // Handle error in the AJAX request
                        Swal.fire({
                            icon: 'error',
                            title: 'Something went wrong!',
                            text: 'Unable to leave the team. Please try again later.',
                            showConfirmButton: true
                        });
                    }
                });
            } else {
                // If the user cancels, show a cancel confirmation
                Swal.fire({
                    icon: 'info',
                    title: 'Cancelled',
                    text: 'You are still in the team.',
                    showConfirmButton: true
                });
            }
        });
    });
});


</script>
<script type="text/javascript">
    $(document).ready(function() {
        // When the user clicks the cancel button
        $("#cancel-btn").click(function(e) {
            e.preventDefault();
            
            var memberId = $(this).data("id");  // Get the user ID from the button's data attribute
            
            // Send the AJAX request to cancel the application immediately
            $.ajax({
                url: 'cancel_application.php',
                type: 'POST',
                data: {
                    id: memberId  // Send the user ID as part of the request
                },
                success: function(response) {
                    var res = JSON.parse(response); // Parse the response
                    if (res.status == "success") {
                        // Show success SweetAlert if the cancellation was successful
                        Swal.fire({
                            icon: 'success',
                            title: 'Application Canceled!',
                            text: res.message,
                            showConfirmButton: true,  // Show the "OK" button
                            confirmButtonText: 'OK',
                        }).then(() => {
                            location.reload();  // Reload the page to reflect changes after clicking "OK"
                        });
                    } else {
                        // If error, show error SweetAlert
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: res.message,
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                },
                error: function() {
                    // Handle error in the AJAX request
                    Swal.fire({
                        icon: 'error',
                        title: 'Something went wrong!',
                        text: 'Unable to cancel your application. Please try again later.',
                        showConfirmButton: true
                    });
                }
            });
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    
    <!-- Bootstrap JS (optional) -->
    <!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript">
  $(document).ready(function() {
    $('#myTable').DataTable({
      "language": {
                "emptyTable": "No team registered" // Custom message
            }
    });
  });
  let table = new DataTable('#myTable');
  
</script>
<script type="text/javascript">
  $(document).ready(function() {
    // Initialize DataTable for the main team table
    $('#myTable').DataTable({
      "language": {
        "emptyTable": "No team registered" // Custom message when no teams are available
      }
    });

    // Initialize DataTable for the members table
    $('#membersTable').DataTable({
      "language": {
        "emptyTable": "No members in this team" // Custom message for members table
      }
    });
  });

  // Optional: You can also initialize using the DataTable constructor if needed
  let teamTable = new DataTable('#myTable');
  let membersTable = new DataTable('#membersTable');
</script>
