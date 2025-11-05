<?php
// Include necessary files
require_once 'C:\Users\LE\Desktop\EUIAMS\Industrial Attachment Management System (1)\Industrial Attachment Management System\vendor\autoload.php'; // PHPMailer autoload
require_once 'database_connection/database_connection.php'; // Database connection script

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Initialize variables
$password = "";
$password_confirm = "";
$errors = array();

// Validate and process form submission
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if token exists and is valid
    $check_token_query = "SELECT * FROM registered_students WHERE reset_token_hash='$token' AND reset_token_expires_at > NOW()";
    $result = mysqli_query($conn, $check_token_query);

    if (mysqli_num_rows($result) == 1) {
        // Token is valid, allow password reset
        if (isset($_POST['btn_reset'])) {
            $password = mysqli_real_escape_string($conn, $_POST['password']);
            $password_confirm = mysqli_real_escape_string($conn, $_POST['password_confirm']);

            // Password validation
            if (strlen($password) < 6) {
                $errors[] = "Password must be at least 6 characters long.";
            }
            if (!preg_match("#[0-9]+#", $password)) {
                $errors[] = "Password must include at least one number.";
            }
            if (!preg_match("#[A-Z]+#", $password)) {
                $errors[] = "Password must include at least one uppercase letter.";
            }
            if (!preg_match("#[a-z]+#", $password)) {
                $errors[] = "Password must include at least one lowercase letter.";
            }
            if (!preg_match('/[\'^£$%&*()}{@#~?><>,|=_+¬-]/', $password)) {
  $errors[] = "Password must include at least one special character.";
  }
  if ($password !== $password_confirm) {
  $errors[] = "Passwords do not match.";
  }

  // If no errors, proceed to update password
  if (empty($errors)) {
  $password_hash = password_hash($password, PASSWORD_DEFAULT);

  // Update password and clear reset token
  $update_query = "UPDATE registered_students SET password='$password_hash', reset_token_hash=NULL,
  reset_token_expires_at=NULL WHERE reset_token_hash='$token'";
  if (mysqli_query($conn, $update_query)) {
  echo "<script>
  document.addEventListener('DOMContentLoaded', function() {
    var msg = document.createElement('div');
    msg.style.backgroundColor = 'green';
    msg.style.color = 'white';
    msg.style.padding = '10px';
    msg.style.marginTop = '10px';
    msg.style.borderRadius = '5px';
    msg.textContent = 'Password reset successfully. Please login with your new password.';
    document.body.prepend(msg);
    setTimeout(function() {
      window.location.href = 'index.php';
    }, 3000);
  });
  </script>";
  exit();
  } else {
  echo "<script>
  document.addEventListener('DOMContentLoaded', function() {
    var msg = document.createElement('div');
    msg.style.backgroundColor = 'red';
    msg.style.color = 'white';
    msg.style.padding = '10px';
    msg.style.marginTop = '10px';
    msg.style.borderRadius = '5px';
    msg.textContent = 'Failed to update password. Please try again later.';
    document.body.prepend(msg);
    setTimeout(function() {
      window.location.href = 'index.php';
    }, 3000);
  });
  </script>";
  exit();
  }
  }
  }
  } else {
  // Invalid or expired token
  echo "<script>
  document.addEventListener('DOMContentLoaded', function() {
    alert('Invalid or expired reset token.');
    window.location.href = 'index.php';
  });
  </script>";
  exit();
  }
  } else {
  // Token not provided
  echo "<script>
  document.addEventListener('DOMContentLoaded', function() {
    alert('Token not provided.');
    window.location.href = 'index.php';
  });
  </script>";
  exit();
  }
  ?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #e0e0e0;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .reset-container {
      background-color: #00a651;
      padding: 40px 30px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      width: 400px;
      max-width: 100%;
      text-align: center;
      color: white;
    }

    .reset-container h2 {
      margin-bottom: 20px;
      color: #fff;
    }

    .reset-container form {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .reset-container label {
      font-weight: bold;
      margin-bottom: 10px;
      color: #fff;
    }

    .reset-container input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
      font-size: 16px;
      background-color: #444;
      color: #fff;
    }

    .reset-container .error {
      color: red;
      margin-bottom: 10px;
      text-align: left;
      width: 100%;
    }

    .reset-container button[type="submit"] {
      background-color: #007BFF;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
    }

    .reset-container button[type="submit"]:hover {
      background-color: #0056b3;
    }

    .password-toggle {
      position: relative;
      width: 100%;
    }

    .password-toggle input[type="password"] {
      padding-right: 40px;
    }

    .password-toggle .toggle-password {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-70%);
      cursor: pointer;
      font-size: 18px;
      color: #fff;
    }

    .reset-container .success {
      background-color: green;
      color: white;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
    }

    .reset-container .failure {
      background-color: red;
      color: white;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
    }
    </style>
  </head>

  <body>
    <div class="reset-container">
      <h2>Reset Your Password</h2>
      <form method="POST" action="">
        <label for="password">Enter New Password:</label><br>
        <div class="password-toggle">
          <input type="password" id="password" name="password" required>
          <span class="toggle-password" onclick="togglePasswordVisibility('password')">👁️</span>
        </div><br>
        <label for="password_confirm">Confirm New Password:</label><br>
        <div class="password-toggle">
          <input type="password" id="password_confirm" name="password_confirm" required>
          <span class="toggle-password" onclick="togglePasswordVisibility('password_confirm')">👁️</span>
        </div><br>
        <?php if (!empty($errors)) : ?>
        <div class="error">
          <?php foreach ($errors as $error) : ?>
          <p><?php echo $error; ?></p>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <button type="submit" name="btn_reset">Reset Password</button>
      </form>
    </div>

    <script>
    function togglePasswordVisibility(inputId) {
      var input = document.getElementById(inputId);
      var icon = input.nextElementSibling;
      if (input.type === "password") {
        input.type = "text";
        icon.textContent = "🙈";
      } else {
        input.type = "password";
        icon.textContent = "👁️";
      }
    }
    </script>
  </body>

  </html>