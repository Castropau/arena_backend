<?php 
session_start();
include('../name.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Website</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-7KFAK4dPeC6W3OtF5a5x7oMIZd9exz3v9W02BnuvyCFUJpS06C3uV5Od4tI4LCE6eNbQ8jS7uR56oY3CmkjC1g==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <!-- Bootstrap CSS -->
     <!-- SweetAlert CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.css" rel="stylesheet">

<!-- SweetAlert JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js"></script>

    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome CSS (assuming you are using it for icons) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

<!-- Your HTML code for the dropdown -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Custom fonts for this template-->
   
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
   
    <link href="css/sb-admin-2.min.css" rel="stylesheet">


    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

   
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<style>
    /* Style for the copy button */
.copy-btn {
    background: transparent;
    border: none;
    color: #ffffff;
    cursor: pointer;
    font-size: 16px;
    margin-left: 10px;
    transition: color 0.3s;
}

.copy-btn:hover {
    color: blue; /* Change color on hover */
}

/* Tooltip styling */
.tooltip {
    position: absolute;
    padding: 5px 10px;
    background-color: #333;
    color: #fff;
    border-radius: 5px;
    font-size: 14px;
    pointer-events: none; /* Prevent interference with cursor interaction */
    transform: translate(-50%, -100%); /* Adjust positioning */
    transition: opacity 0.3s;
    opacity: 1;
}

</style>
<body>
    <?php include('topnavbar.php'); ?>

    <div style="display: flex;">
        <?php include('sidebar.php'); ?>
       <!-- main.php -->
       <main id="main-content" style="margin-left: 150px; padding: 20px;">
    <!-- Team Members Table -->
    <section>
        <h3>Application</h3>
        <table id="teamMembersTable" class="" style="width: 1000px;">
            <thead>
                <tr>
                    <th style="width: 10%;">ID</th>
                    <th style="width: 30%;">Name</th>
                    <th style="width: 30%;">IGN</th>
                    <th style="width: 40%;">Role</th>
                    <th style="width: 40%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Assuming the user is logged in and $current_user_id is available
                $current_user_id = $_SESSION['id'];

                // Fetch the team_id based on the current user's team membership
                $team_check_query = "SELECT t.*, u.firstname, u.lastname
                                     FROM team t
                                     JOIN users u ON t.created_by = u.id
                                     JOIN team_members tm ON t.id = tm.team_id
                                     WHERE tm.member_name = '$current_user_id'";
                $team_result = mysqli_query($conn, $team_check_query);

                if (mysqli_num_rows($team_result) > 0) {
                    $team_row = mysqli_fetch_assoc($team_result);
                    $team_id = $team_row['id'];

                    // Fetch the members of the team
                    $member_query = "SELECT tm.*, u.*
                                     FROM team_members tm
                                     JOIN users u ON tm.member_name = u.id
                                     WHERE tm.team_id = '$team_id' and tm.status = 'Pending'";
                    $member_result = mysqli_query($conn, $member_query);

                    if (mysqli_num_rows($member_result) > 0) {
                        while ($member_row = mysqli_fetch_assoc($member_result)) {
                            $memberId = htmlspecialchars($member_row['users_id']);
                            $memberIds = htmlspecialchars($member_row['id']);
                            $ign = htmlspecialchars($member_row['ign']);
                            $profileImage = !empty($member_row['image_cropped']) ? '../uploads/' . $member_row['image_cropped'] : '../uploads/default_profile.png'; // Fallback to default profile image

                            $memberName = htmlspecialchars($member_row['firstname'] . ' ' . $member_row['lastname']);
                            $role = htmlspecialchars($member_row['role']);
                            $encryptedId = md5($memberIds);

                            echo "<tr>
                                   <td class='darktb' style='width: 25%;'>
                $memberId
                <button class='copy-btn' onclick='copyToClipboard(\"$memberId\")'>
                    <i class='fas fa-copy'></i>
                </button>
            </td>
                                

                                    <td class='darktb' style='width: 20%;'>
                                    
                                     <a href='../chat/?page=profile&user=$encryptedId' style='text-decoration: none;'>
                                     <img src='{$profileImage}' alt='{$memberName}' style='width: 30px; height: 30px; border-radius: 50%; margin-right: 10px;'>{$memberName}</td>
                                    <td class='darktb' style='width: 15%;'>{$ign}</td>
                                     <td class='darktb' >{$role}</td>
                                    <td class='darktb' style='width: 50%;'>
                
                <!-- Approve Button -->
<button class='action-btn approve-btn btn btn-success' data-toggle='modal' data-target='#ApprovedModal' data-id='{$memberId}' title='Approve'>
    <i class='fas fa-check-circle'></i> Approve
</button>

                
                <button class='action-btn remove-btn btn btn-danger' data-toggle='modal' data-target='#RemoveModal' data-id='{$memberId}'  title='Remove'>
                    <i class='fas fa-trash-alt'></i> Remove
                </button>
                
                <button class='action-btn info-btn btn btn-info' onclick='window.location.href=\"remove_member.php?id={$memberId}\"' title='Info'>
                    <i class='fas fa-info-circle'></i> Info
                </button>
            </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No team members found.</td></tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </section>
</main>
<!-- Approval Modal with Form -->
<?php
// Check if the memberId is passed in the URL
if (isset($_GET['id'])) {
    $memberId = $_GET['id'];

    // Fetch the member details from the database
    $member_query = "SELECT tm.*, u.*
                     FROM team_members tm
                     JOIN users u ON tm.member_name = u.id
                     WHERE tm.id = '$memberId'";
    $member_result = mysqli_query($conn, $member_query);

    if (mysqli_num_rows($member_result) > 0) {
        $member_row = mysqli_fetch_assoc($member_result);
        $memberName = htmlspecialchars($member_row['firstname'] . ' ' . $member_row['lastname']);
        $role = htmlspecialchars($member_row['role']);
        $ign = htmlspecialchars($member_row['ign']);
        $profileImage = !empty($member_row['image_cropped']) ? '../uploads/' . $member_row['image_cropped'] : '../uploads/default_profile.png'; // Default profile if not available
    } else {
        // Handle case if member is not found
        echo "Member not found.";
        exit;
    }
}
?>
<!-- Approved Modal HTML -->
<div class="modal fade" id="ApprovedModal" tabindex="-1" role="dialog" aria-labelledby="ApprovedModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ApprovedModalLabel">Confirm Approval</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Form to approve member -->
                <form id="approveForm" method="POST">
                <div class="form-group">
                        <label for="profileImage">Profile Image</label><br>
                        <img src="<?php echo $profileImage; ?>" alt="Profile Image" style="width: 100px; height: 100px; border-radius: 50%;"><br>
                    </div>
                    <div class="form-group">
                        <label for="memberName">Name</label>
                        <input type="text" class="form-control" id="memberName" name="name" value="<?php echo $memberName; ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="memberRole">Role</label>
                        <input type="text" class="form-control" id="memberRole" name="role" value="<?php echo $role; ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="memberIGN">IGN</label>
                        <input type="text" class="form-control" id="memberIGN" name="ign" value="<?php echo $ign; ?>" disabled>
                    </div>
                    
                    <input type="hidden" name="id" value="<?php echo $memberIds; ?>">
                    <p>Are you sure you want to approve this member?</p>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="approveButton">Approve</button>
            </div>
        </div>
    </div>
</div>
<script>
$('#approveButton').click(function() {
    var formData = $('#approveForm').serialize();

    $.ajax({
        url: 'approve_member.php', // Approve member
        method: 'POST',
        data: formData,
        success: function(response) {
            if(response === "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'Member Approved!',
                    text: 'The member has been successfully approved.',
                    showConfirmButton: true, // Show the OK button
                    confirmButtonText: 'OK' // Customize the text on the OK button
                }).then((result) => {
                    if (result.isConfirmed) {
                        // When OK is clicked, reload the page
                        location.reload();
                    }
                });
                // Close the modal
                // $('#ApprovedModal').modal('hide');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Something went wrong!',
                    text: response, // Show the error message returned from PHP
                });
            }
        }
    });
});
</script>

<!-- Approved Modal HTML -->
<div class="modal fade" id="RemoveModal" tabindex="-1" role="dialog" aria-labelledby="RemoveModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="RemoveModalLabel">Confirm delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Form to approve member -->
                <!-- <form action="approve_member.php" method="POST"> -->
                <form id="DeleteForm" method="POST">
                <div class="form-group">
                        <label for="profileImage">Profile Image</label><br>
                        <img src="<?php echo $profileImage; ?>" alt="Profile Image" style="width: 100px; height: 100px; border-radius: 50%;"><br>
                    </div>
                    <div class="form-group">
                        <label for="memberName">Name</label>
                        <input type="text" class="form-control" id="memberName" name="name" value="<?php echo $memberName; ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="memberRole">Role</label>
                        <input type="text" class="form-control" id="memberRole" name="role" value="<?php echo $role; ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="memberIGN">IGN</label>
                        <input type="text" class="form-control" id="memberIGN" name="ign" value="<?php echo $ign; ?>" disabled>
                    </div>
                    
                    <input type="hidden" name="id" value="<?php echo $memberIds; ?>">
                    <p>Are you sure you want to delete this member?</p>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="DeleteBForm">delete</button>
            </div>
        </div>
    </div>
</div>
<script>
$('#DeleteBForm').click(function() {
    var formData = $('#DeleteForm').serialize();

    $.ajax({
        url: 'delete_member.php', // Approve member
        method: 'POST',
        data: formData,
        success: function(response) {
            if(response === "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'Member Deleted!',
                    text: 'The member has been successfully approved.',
                    showConfirmButton: true, // Show the OK button
                    confirmButtonText: 'OK' // Customize the text on the OK button
                }).then((result) => {
                    if (result.isConfirmed) {
                        // When OK is clicked, reload the page
                        location.reload();
                    }
                });
                // Close the modal
                // $('#ApprovedModal').modal('hide');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Something went wrong!',
                    text: response, // Show the error message returned from PHP
                });
            }
        }
    });
});
</script>

<script>
// JavaScript function to copy text to clipboard
function copyToClipboard(memberId) {
    // Create a temporary input element to hold the memberId
    var tempInput = document.createElement("input");
    document.body.appendChild(tempInput);
    tempInput.value = memberId;
    tempInput.select();
    document.execCommand("copy");
    document.body.removeChild(tempInput);

    // Optionally, show a message or tooltip to confirm copying
    alert('ID copied to clipboard!');
}
</script>
<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Include DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

<!-- Include DataTables JS -->
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<!-- Initialize DataTable -->
<script>
    $(document).ready(function() {
        $('#teamMembersTable').DataTable({
            "paging": true,  // Enable pagination
            "searching": true,  // Enable searching
            "ordering": true,  // Enable sorting
            "info": true  // Display table info
        });
    });
</script>


    </div>

    <style>
        /* CSS file (e.g., styles.css) */
.topbar {
    background-color: #333;
    color: white;
    padding: 10px;
}

.topbar a {
    color: white;
}

.topbar a:hover {
    color: #5163FF; /* Hover effect color */
}

.btn-link.text-white {
    color: white;
}

.navbar-nav.ml-auto .nav-item {
    margin-left: 15px;
}

    </style>
</body>
</html>
