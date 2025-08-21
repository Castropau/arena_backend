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
        <h3>Team Members</h3>
        <table id="teamMembersTable" class="" style="width: 900px;">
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
                                     WHERE tm.team_id = '$team_id' AND tm.status = 'Approved'";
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
                                   <td class='darktb' style='width: 30%;'>
                $memberId
                <button class='copy-btn' onclick='copyToClipboard(\"$memberId\")'>
                    <i class='fas fa-copy'></i>
                </button>
            </td>
                                

                                    <td class='darktb' style='width: 30%;'>
                                    
                                     <a href='../chat/?page=profile&user=$encryptedId' style='text-decoration: none;'>
                                     <img src='{$profileImage}' alt='{$memberName}' style='width: 30px; height: 30px; border-radius: 50%; margin-right: 10px;'>{$memberName}</td>
                                    <td class='darktb' style='width: 15%;'>{$ign}</td>
                                     <td class='darktb' >{$role}</td>
                                    <td class='darktb' style='width: 30%;'>
                                     <button class='action-btn approve-btn btn btn-success' data-toggle='modal' data-target='#memberModal_{$memberIds}' title='Edit'>
                               <i class='fas fa-edit'></i> Edit
                           </button>
                                          <button class='action-btn approve-btn btn btn-info' data-toggle='modal' data-target='#memberModal_{$memberIds}' title='Edit'>
                               <i class='fas fa-edit'></i> Info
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
<?php
// Fetch team members again to create modals (This could be avoided with more efficient code)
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
                        <h5 class="modal-title" id="memberModalLabel_<?php echo $memberId; ?>">Change Role for <?php echo $memberName; ?></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<script>
$(document).ready(function() {
    // Handle form submission with AJAX
    $('form[id^="role-form_"]').submit(function(e) {
        e.preventDefault(); // Prevent normal form submission

        // Get the form ID (each member's ID) and serialize the data
        var formId = $(this).attr('id');
        var formData = $(this).serialize();

        // Send AJAX request
        $.ajax({
            url: 'update_role.php',  // The PHP script that will handle the role update
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response === "success") {
                    // Show success alert with SweetAlert2
                    Swal.fire({
                        icon: 'success',
                        title: 'Role Updated!',
                        text: 'The member\'s role has been updated successfully.',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        // Reload the page after the user clicks 'OK' on the Swal alert
                        location.reload();
                    });
                } else {
                    // Show error alert
                    Swal.fire({
                        icon: 'error',
                        title: 'Something went wrong!',
                        text: response,
                        confirmButtonText: 'OK'
                    });
                }
            }
        });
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
