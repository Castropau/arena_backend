<?php
session_start();
require 'database/connect.php';

// Initialize error variable
$error = '';

if (isset($_SESSION['id'])) {
    header('Location: chat/');
    exit();
}

if (isset($_POST['login_quer'])) {
    $username_or_email = $_POST['username'];
    $password = $_POST['password']; 

    // Query to check if the username or email exists
    $query = $conn->prepare("SELECT * FROM `users` WHERE `username` = ? OR `email` = ?");
    $query->bind_param('ss', $username_or_email, $username_or_email);
    $query->execute();
    $result = $query->get_result();
    $fetch = $result->fetch_assoc();
    $row = $result->num_rows;

    if ($row > 0) {
        // Username or email exists, check the password
        if (password_verify($password, $fetch['password'])) {
            // Successful login
            $_SESSION['id'] = $fetch['id'];
            $_SESSION['firstname'] = $fetch['firstname'];
            $user_id = $fetch['id'];
            $current_time = time();
            $conn->query("UPDATE `users` SET `statuss` = 'Online', `last_access` = '$current_time' WHERE `id` = '$user_id'") or die(mysqli_error($conn));
            header('location: chat/');
            exit();
        } else {
            // Incorrect password
            $error = 'Incorrect password.';
        }
    } else {
        // Username or email does not exist
        $error = 'Username or email is not registered.';
    }

    // Close the statement
    $query->close();
}

// Close the connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
  
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEAg3QhqLMpG8r+8fhAXLRk2vvoC2f3B09zVXn8CA5QIVfZOJ3BCsw2P0p/We" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="shortcut icon" href="aaimages/a1.png" type="image/svg+xml">
    <!-- <link rel="shortcut icon" href="aaimages/aalogo.jpg width='16' height='16' viewBox='0 0 16 16'><circle cx='8' cy='8' r='8' fill='%23yourColor' /></svg>" type="image/svg+xml"> -->

    <title>AlliesArena</title>
  </head>
  <style>
    .circular-favicon {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    overflow: hidden;
  }
  .circular-favicon img {
    width: 100%;
    height: auto;
  }
   body {
    
    backdrop-filter: blur(3px); 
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
.username{
  padding: 1px;
  margin: 20px;
  position: relative;
}
.password{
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
  .fas.fa-key {
    position: absolute;
    left: 17px; /* Adjust as needed for icon alignment */
    top: 50%;
    transform: translateY(-50%);
    color: #2c3e50; /* Adjust icon color as needed */
  }
.custom-input {
            width: 200px; /* Set the desired width for the input field */
        }

        .custom-dropdown {
            width: 200px; /* Set the desired width for the dropdown */
        }

        .username-input {
        border-radius: 30px;
        padding-left: 37px;
        background-color: #F3F3F3;
       
    
    }



/* Ensure text color is always black */
.password-input {
    border-radius: 30px;
    padding-left: 37px;
    padding-right: 50px; /* Space for the eye icon */
    background-color: #F3F3F3; /* Input background color */
    color: #000; /* Text color black */
    border: 1px solid #555; /* Border color */
}

/* Placeholder text styling */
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


    .password-input {
    border-radius: 30px;
    padding-left: 37px;
    padding-right: 50px; /* Space for the eye icon */
    background-color: #F3F3F3;
    color: #fff; /* Ensure text color is white */
    border: 1px solid #555;
}

    /* .nav-link-p{
  color: #5163FF;
  font-family: 'Montserrat', sans-serif;
  font-size:12px;
  font-weight: bold;
} */
.custom-button {
        font-family: 'Montserrat', sans-serif;
        font-weight: bold;
        font-size:17px;
        box-shadow: 0 0 10px rgba(105,105,105);
    }
    .dropdown-item{     
color:#2c3e50;
    }
    .dropdown-item:hover{
 background-color: #EAEBEF;
    } 
    .dark-mode .dropdown-item{
        color: #e4e4e4; 
    }
.dark-mode .dropdown-item:hover{
background-color:#363636; 
}
/* General Button Styling */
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
.password .fa-eye-slash, .password .fa-eye {
    position: absolute;
    right: 15px;
    top: 20px;
    cursor: pointer;
    color: #2c3e50; /* Adjust icon color as needed */
}
.btn-link {
    text-decoration: none;
}

.btn-link:hover {
    text-decoration: underline; /* Optional: add underline on hover for accessibility */
}


  </style>
  <body>
  <section>
 
    <div class="container mt-5 pt-5">
    <div class="row">
        
        <div class="col-12 col-sm-7 col-md-6 m-auto" >
      
            <div class="card border-0" style=" box-shadow: 0 0 10px rgba(0,0,0,0.3); border-top-left-radius:30px; border-bottom-right-radius:30px;">
            
                <div class="card-body">
                <center><img src="aaimages/a1.jpg" class="img-fluid" style="max-height: 110px;"></img></center>
                    
                    
                <form method="post" class="p-4 rounded">
    <?php if ($error): ?>
        <div class="alert alert-danger mb-3 bg-dark text-danger" role="alert">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="username">
        <span class="fas fa-user"></span>
        <input type="text" name="username" id="username" class="form-control my-2 py-2 username-input" placeholder="Email or Username" required/>
    </div>

    <div class="password">
        <span class="fas fa-key"></span>
        <input type="password" name="password" id="password" class="form-control my-1 py-2 password-input" placeholder="Password" required/>
        <i class="fa-solid fa-eye-slash" id="password-eye" onclick="toggleVisibility('password')"></i>
    </div>

    <div class="mb-3 d-flex justify-content-between align-items-center username">
        <a href="forgot_account.php" class="ml-3 nav-link-p">Forgot Password?</a>
    </div>

    <div class="username mt-2">
        <button class="btn btn-primary form-control my-2 custom-button" name="login_quer">Login</button>
    </div>
    <div class="mt-3 text-center text-white">
                <p>Don't have an account? <a href="register.php" class="btn btn-link">Register here</a></p>
            </div>
</form>

                </div>
          
      
    
            </div>
     
        </div>
        
    </div>
</div>

        
</section>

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
