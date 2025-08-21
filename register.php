<?php
// Initialize variables for error handling
$error = isset($error) ? $error : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
       /* General card and form styling */
.card-body {
    padding: 2.5rem;
}

.card-body img {
    max-height: 120px;
    border-radius: 50%;
}

.form-group {
    position: relative;
    margin-bottom: 1rem;
}



.username-input, .password-input {
    border-radius: 30px;
    padding-left: 37px;
    background-color: #F3F3F3;
}

.username-input::placeholder, .password-input::placeholder {
    color: #aaa; /* Placeholder text color */
}

/* Responsive adjustments for mobile */
@media (max-width: 768px) {
    .card-body img {
        max-height: 80px;
    }
    .username-input, .password-input {
        padding-left: 30px;
    }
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
        .fas.fa-user, .fas.fa-envelope {
            position: absolute;
            left: 17px; /* Adjust as needed for icon alignment */
            top: 50%;
            transform: translateY(-50%);
            color: #2c3e50; /* Adjust icon color as needed */
        }
        .input-container {
  position: relative;
  /* display: flex; */
  align-items: center;
}

.input-container input {
  width: 100%;
  padding-right: 30px; /* Adjust as needed to ensure text does not overlap icon */
}

.input-container i {
  position: absolute;
  right: 10px; /* Adjust as needed */
  top: 12px;
  cursor: pointer;
}

        .fas.fa-key {
            position: absolute;
            left: 14px; /* Adjust as needed for icon alignment */
            top: 50%;
            transform: translateY(-50%);
            color: #2c3e50; /* Adjust icon color as needed */
        }
        .username-input, .password-input {
            border-radius: 30px;
            padding-left: 37px;
            background-color: #F3F3F3;
        }
        .nav-link-p {
            color: #5163FF;
            font-family: 'Montserrat', sans-serif;
            font-size: 12px;
            font-weight: bold;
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
        .btn-link {
    text-decoration: none;
        }
       .password-input::placeholder {
    color: #aaa; /* Placeholder text color */
}

/* Text color remains black even when focused */

/* Optional: Style for when the input is not focused */
.username-input:not(:focus) {
    color: #000; /* Ensure text color remains black when not focused */
}
.username-input:focus {
    color: #000; /* Black text color on focus */
    border-color: #4c6ef5; /* Highlight border color on focus */
    outline: none; /* Remove default outline */
}

/* Optional: Style for when the input is not focused */
.password-input:not(:focus) {
    color: #000; /* Ensure text color remains black when not focused */
}
.swal-title {
        font-size: 1.5em;
        font-weight: bold;
    }
    .swal-text {
        font-size: 1em;
    }
    .swal-confirm-button {
        background-color: #4281f5; /* Esports-themed blue */
        border: none;
        color: #ffffff;
    }
    /* Styling for error messages */
.error-message {
  color: red;
  font-size: 0.875rem; /* Adjust as needed */
  margin-top: 0.25rem;
}

/* Optional: Styling for input field */
.username-input {
  padding-right: 2.5rem; /* Optional: to make space for an icon if needed */
}

    </style>
</head>
<body>
<section>
    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12 col-sm-10 col-md-8 m-auto">
                <div class="card border-0" style="box-shadow: 0 0 10px rgba(0,0,0,0.3); border-top-left-radius:30px; border-bottom-right-radius:30px;">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <img src="aaimages/a1.png" class="img-fluid" style="max-height: 110px;">
                        </div>
                        <form id="registerForm" class="p-4 rounded" method="post" action="register_user.php">
                            <div id="loadingIndicator" style="display:none; text-align: center; margin-top: 20px;">
                                <div class="spinner-border text-primary" role="status">
                                    <!-- <span class="visually-hidden">Loading...</span> -->
                                </div>
                                <p class="text-white">Please wait...</p>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <span class="fas fa-user"></span>
                                        <input type="text" name="username" id="inputUsername" class="form-control my-2 py-2 username-input" placeholder="Username" required />
                                    </div>
                                    <div id="username-error" class="error-message"></div>
                                    <span id="usernameError" class="text-danger"></span>
                                    <div class="form-group">
                                        <span class="fas fa-envelope"></span>
                                        <input type="email" name="email" id="inputEmail" class="form-control my-2 py-2 username-input" placeholder="Email" required />
                                      
                                    </div>
                                    <span id="emailError" class="text-danger"></span>
                                    <div class="form-group">
                                        <span class="fas fa-user"></span>
                                        <input type="text" name="firstname" id="firstname" class="form-control my-2 py-2 username-input" placeholder="Firstname" required />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <span class="fas fa-user"></span>
                                        <input type="text" name="lastname" id="lastname" class="form-control my-2 py-2 username-input" placeholder="Lastname" required />
                                    </div>
                                    <div class="form-group input-container">
                                        <span class="fas fa-key"></span>
                                        <input type="password" name="password" id="password" class="form-control my-1 py-2 password-input" placeholder="Password" required />
                                        <i class="fa-solid fa-eye-slash" id="password-eye" onclick="toggleVisibility('password')"></i>
                                    </div>
                                    <div class="form-group input-container">
                                        <span class="fas fa-key"></span>
                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control my-1 py-2 password-input" placeholder="Confirm Password" required />
                                        <i class="fa-solid fa-eye-slash" id="confirm-password-eye" onclick="toggleVisibility('confirm_password')"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-2">
                                <button type="submit" class="btn btn-primary form-control my-2 custom-button" id="addUserBtn" name="register_users" disabled>Register</button>
                            </div>
                            <div class="mt-3 text-center text-white">
                                <p>Already have an account? <a href="index.php" class="btn btn-link">Login here</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('registerForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent default form submission

        // Show the loading indicator
        document.getElementById('loadingIndicator').style.display = 'block';

        let formData = new FormData(this);

        fetch('register_user.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Hide the loading indicator
            document.getElementById('loadingIndicator').style.display = 'none';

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
                        window.location.href = 'index.php';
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
        })
        .catch(error => {
            // Hide the loading indicator
            document.getElementById('loadingIndicator').style.display = 'none';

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
        });
    });
</script>
<script>
document.getElementById('inputUsername').addEventListener('input', function() {
  const username = this.value;
  const errorMessageElement = document.getElementById('username-error');
  const usernameRegex = /^[a-zA-Z0-9]+(\.[a-zA-Z0-9]+)*$/;

  if (username === '') {
    errorMessageElement.textContent = '';
  } else if (!usernameRegex.test(username)) {
    errorMessageElement.textContent = 'Invalid username. Usernames can contain letters (a-z), numbers (0-9), and periods (.), but not consecutive periods or special characters.';
  } else {
    errorMessageElement.textContent = '';
  }
});



</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function checkEnableAddUserBtn() {
        var usernameError = $('#usernameError').text();
        var emailError = $('#emailError').text();
        
        if (usernameError === '' && emailError === '') {
            $('#addUserBtn').prop('disabled', false);
        } else {
            $('#addUserBtn').prop('disabled', true);
        }
    }

    $('#inputUsername, #inputEmail').blur(function() {
        var username = $('#inputUsername').val();
        var email = $('#inputEmail').val();

        // Check username validity
        if (username.length === 0) {
            $('#usernameError').text('');
        } else if (username.length < 3) {
            $('#usernameError').text('Username must be at least 3 characters');
        } else {
            $.ajax({
                url: 'check_username.php',
                method: 'POST',
                data: { username: username },
                success: function(response) {
                    if (response == 'taken') {
                        $('#usernameError').text('Username is already taken');
                    } else if (response == 'short') {
                        $('#usernameError').text('Username must be at least 3 characters');
                    } else {
                        $('#usernameError').text('');
                    }
                    checkEnableAddUserBtn();
                }
            });
        }

        // Check email validity
        if (email.length === 0) {
            $('#emailError').text('');
        } else {
            $.ajax({
                url: 'check_email.php',
                method: 'POST',
                data: { email: email },
                success: function(response) {
                    if (response == 'taken') {
                        $('#emailError').text('Email is already taken');
                    } else {
                        $('#emailError').text('');
                    }
                    checkEnableAddUserBtn();
                }
            });
        }
    });

    $('#inputUsername, #inputEmail').on('input', function() {
        // Clear error messages and disable button initially on input
        $('#usernameError').text('');
        $('#emailError').text('');
        $('#addUserBtn').prop('disabled', true);
    });
});
</script>


<script>
function toggleVisibility(fieldId) {
  let field = document.getElementById(fieldId);
  let eyeIcon = document.getElementById(fieldId + "-eye");
  
  if (field.type === "password") {
    field.type = "text";
    eyeIcon.classList.remove("fa-eye-slash");
    eyeIcon.classList.add("fa-eye");
  } else {
    field.type = "password";
    eyeIcon.classList.remove("fa-eye");
    eyeIcon.classList.add("fa-eye-slash");
  }
}
</script>
 
</body>
</html>
