<?php
// Initialize variables for error handling
$error = isset($error) ? $error : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" href="aaimages/a1.png" type="image/svg+xml">
    
    <style>
        body {
            /* backdrop-filter: blur(3px);  */
            font-family: 'Montserrat', sans-serif;
            background: radial-gradient(circle, #1a1a1a, #121212);
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            height: 100vh;
        }
        .card {
            background: rgba(25, 25, 25, 0.9); /* Semi-transparent background for the card */
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.7); /* More pronounced shadow */
            border-radius: 20px;
        }
        .card-body {
            padding: 2.5rem;
        }
        .card img {
            max-height: 120px;
            border-radius: 50%;
        }
        .form-control {
            background-color: #333;
            color: #fff;
            border: 1px solid #555;
            border-radius: 10px;
            padding: 0.75rem 1rem;
        }
        .form-control::placeholder {
            color: #aaa;
        }
        .input-group-text {
            background-color: #444;
            border: 1px solid #555;
            border-radius: 10px 0 0 10px;
            color: #fff;
        }
        .btn-primary {
            background-color: #4c6ef5;
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
        }
        .btn-primary:hover {
            background-color: #3b5bdb;
        }
        .nav-link-p {
            color: #bbb;
            text-decoration: none;
        }
        .nav-link-p:hover {
            color: #fff;
            text-decoration: underline;
        }
        .form-label {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .username {
            padding: 1px;
            margin: 20px;
            position: relative;
        }
        .password {
            padding: 1px;
            margin: 20px;
            position: relative;
        }
        .fas.fa-user {
            position: absolute;
            left: 17px; /* Adjust as needed for icon alignment */
            top: 50%;
            transform: translateY(-50%);
            color: #2c3e50; /* Adjust icon color as needed */
        }
        .username-input {
            border-radius: 30px;
            padding-left: 37px;
            background-color: #F3F3F3;
        }
        .username-input:not(:focus) {
    color: #000; /* Ensure text color remains black when not focused */
}
.username-input:focus {
    color: #000; /* Black text color on focus */
    border-color: #4c6ef5; /* Highlight border color on focus */
    outline: none; /* Remove default outline */
}
        .nav-link-p {
            color: #5163FF;
            font-family: 'Montserrat', sans-serif;
            font-size: 12px;
            font-weight: bold;
        }
        .custom-button {
            font-family: 'Montserrat', sans-serif;
            font-weight: bold;
            font-size: 17px;
            box-shadow: 0 0 10px rgba(105,105,105);
        }
        .dropdown-item {
            color: #2c3e50;
        }
        .dropdown-item:hover {
            background-color: #EAEBEF;
        }
        .dark-mode .dropdown-item {
            color: #e4e4e4;
        }
        .dark-mode .dropdown-item:hover {
            background-color: #363636;
        }
        .custom-button {
            background-color: #5163FF; /* Primary color */
            border: none;
            border-radius: 20px; /* Rounded corners */
            color: #fff; /* Text color */
            font-weight: bold; /* Font weight */
            font-size: 1rem; /* Font size */
            padding: 0.75rem 1.5rem; /* Padding */
            text-transform: uppercase; /* Uppercase text */
            transition: background-color 0.3s ease, box-shadow 0.3s ease; /* Smooth transition */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); /* Subtle shadow */
        }
        .custom-button:hover {
            background-color: #3b5bdb; /* Darker shade on hover */
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3); /* Enhanced shadow on hover */
        }
        .custom-button:focus {
            outline: none; /* Remove default outline */
            box-shadow: 0 0 0 3px rgba(81, 99, 255, 0.5); /* Custom focus shadow */
        }
        .custom-button:disabled {
            background-color: #9bb3ff; /* Disabled color */
            cursor: not-allowed; /* Disabled cursor */
            box-shadow: none; /* No shadow for disabled */
        }
    </style>
</head>
<body>
    <section>
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-12 col-sm-7 col-md-6 m-auto">
                    <div class="card border-0" style="box-shadow: 0 0 10px rgba(0,0,0,0.3); border-top-left-radius:30px; border-bottom-right-radius:30px;">
                        <div class="card-body">
                            <center><img src="aaimages/a1.png" class="img-fluid" style="max-height: 110px;"></center>
                            <form method="post" action="reset_password.php" class="p-4 rounded">
                            <input type="hidden" name="firstname" value="">
    <input type="hidden" name="lastname" value="">
    <input type="hidden" name="username" value="">
                                <?php if ($error): ?>
                                    <div class="alert alert-danger mb-3 bg-dark text-danger" role="alert">
                                        <?php echo htmlspecialchars($error); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="username">
        <span class="fas fa-user"></span>
        <input type="text" name="email" id="email" class="form-control my-2 py-2 username-input" placeholder="Enter your registered Email" required />
    </div>
    <small class="text-white" id="email-availability"></small>
                                <div class="mt-3">
                                    <button class="btn btn-primary form-control my-2 custom-button" name="forgot_password" id="sendEmailBtn" disabled>Submit</button>
                                </div>
                                <div class="mt-3 text-center text-white">
                                    <p>Remember your password? <a href="index.php" class="btn btn-link">Login here</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"> -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Function to check email availability
    function checkEmailAvailability() {
        var email = $("#email").val().trim(); // Trim spaces

        if (email === "") {
            $("#email-availability").html(""); // Clear message if input is empty
            $("#sendEmailBtn").prop("disabled", true);
            return;
        }

        // Optional: Basic email format validation (simple check)
       

        $.ajax({
            type: "POST",
            url: "check-email.php",
            data: { email: email },
            success: function(response) {
                if (response.trim() === "exists") {
                    $("#email-availability").html("Email is registered.").css("color", "red");
                    $("#sendEmailBtn").prop("disabled", false);
                } else {
                    $("#email-availability").html("Email is not registered.").css("color", "green");
                    $("#sendEmailBtn").prop("disabled", true);
                }
            },
            error: function() {
                $("#email-availability").html("Error checking email availability.").css("color", "orange");
            }
        });
    }

    // Event listener for email input
    $("#email").on("input", function() {
        checkEmailAvailability();
    });

    // Disable space bar in email input field
    $("#email").on("keydown", function(event) {
        if (event.which === 32) { // 32 is the key code for space bar
            event.preventDefault(); // Prevent the space bar from being added to the input
        }
    });
});
</script>
<script>
$(document).ready(function() {
    // Triggered when the email input field loses focus
    $('#email').blur(function() {
        // Get the value of the email input
        var email = $(this).val();

        // Make an Ajax request to fetch the firstname from the server
        $.ajax({
            url: 'fetch_firstname.php', // Replace with the actual server-side script
            method: 'POST',
            data: { email: email },
            dataType: 'json',
            success: function(response) {
                // Check if the server returned a valid response
                if (response.success) {
                    // Autofill the firstname input with the retrieved value
                    $('input[name="firstname"]').val(response.firstname);
                    $('input[name="lastname"]').val(response.lastname);
                    $('input[name="username"]').val(response.username);
                    
                }
            }
        });
    });
});
</script>
<script>
        $(document).ready(function() {
            $('#forgotPasswordForm').on('submit', function(event) {
                event.preventDefault(); // Prevent default form submission

                $.ajax({
                    url: 'reset_password.php',
                    method: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json', // Expect JSON response
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                text: response.message,
                                showConfirmButton: true,
                            }).then(function() {
                                window.location.href = 'index.php';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                text: response.message,
                                showConfirmButton: true,
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            text: 'An error occurred while sending the email. Please try again.',
                            showConfirmButton: true,
                        });
                    }
                });
            });
        });
    </script>

</body>
</html>
