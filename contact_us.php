<?php
include 'database_connection/database_connection.php';
require 'C:\Users\LE\Downloads\Industrial Attachment Management System (1)\Industrial Attachment Management System\vendor\autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Function to send email
function sendContactEmail($name, $email, $message) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'coheights254@gmail.com'; // Change to your email
        $mail->Password = 'zzkkkhbhpascoyqf'; // Change to your app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom($email, $name);
        $mail->addAddress('collinsheights@gmail.com'); // Admin email

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Us Message';
        $mail->Body = "<strong>Name:</strong> $name <br> <strong>Email:</strong> $email <br> <strong>Message:</strong> $message";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Handle Form Submission
$messageStatus = "";
if (isset($_POST["btn_contact"])) {
    $contact_name = mysqli_real_escape_string($conn, $_POST['contact_name']);
    $contact_email = mysqli_real_escape_string($conn, $_POST['contact_email']);
    $contact_message = mysqli_real_escape_string($conn, $_POST['contact_message']);

    if (!empty($contact_name) && !empty($contact_email) && !empty($contact_message)) {
        if (filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
            $insert_query = "INSERT INTO contact_us (name, email, message) VALUES ('$contact_name', '$contact_email', '$contact_message')";
            
            if (mysqli_query($conn, $insert_query)) {
                sendContactEmail($contact_name, $contact_email, $contact_message);
                $messageStatus = "<p class='success-msg'>✅ Message sent successfully!</p>";
            } else {
                $messageStatus = "<p class='error-msg'>❌ Failed to send message. Try again.</p>";
            }
        } else {
            $messageStatus = "<p class='error-msg'>❌ Invalid email format.</p>";
        }
    } else {
        $messageStatus = "<p class='error-msg'>❌ Please fill all fields.</p>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Contact Us</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
  body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 0;
  }

  .contact-wrap {
    width: 40%;
    margin: 50px auto;
    padding: 25px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    text-align: center;
    transition: transform 0.3s ease;
  }

  .contact-wrap:hover {
    transform: translateY(-5px);
  }

  .contact-wrap h2 {
    color: #333;
    margin-bottom: 20px;
  }

  .contact-wrap .group {
    margin-bottom: 15px;
    text-align: left;
  }

  .contact-wrap .label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
  }

  .contact-wrap .input,
  .contact-wrap textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    transition: border 0.3s ease-in-out;
  }

  .contact-wrap .input:focus,
  .contact-wrap textarea:focus {
    border-color: #ff9800;
    outline: none;
  }

  .contact-wrap .button {
    width: 100%;
    padding: 12px;
    background: #ff9800;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease-in-out;
  }

  .contact-wrap .button:hover {
    background: #e68900;
  }

  .message-container {
    margin-top: 15px;
    font-size: 14px;
    font-weight: bold;
  }

  .success-msg {
    color: #28a745;
    background: #d4edda;
    padding: 10px;
    border-radius: 5px;
  }

  .error-msg {
    color: #dc3545;
    background: #f8d7da;
    padding: 10px;
    border-radius: 5px;
  }

  .back-home {
    display: block;
    margin-top: 20px;
    text-decoration: none;
    color: #007bff;
    font-weight: bold;
    transition: color 0.3s;
  }

  .back-home:hover {
    color: #0056b3;
  }
  </style>

  <script>
  function validateEmail(emailField) {
    const email = emailField.value;
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      alert("❌ Invalid email format. Please enter a valid email.");
      emailField.focus();
      return false;
    }
    return true;
  }

  function validateForm() {
    const emailField = document.getElementById("contact_email");
    return validateEmail(emailField);
  }
  </script>
</head>

<body>
  <div class="contact-wrap">
    <h2>Contact Us</h2>

    <form method="post" action="" onsubmit="return validateForm()">
      <div class="group">
        <label for="contact_name" class="label">Your Name</label>
        <input id="contact_name" type="text" class="input" name="contact_name" required>
      </div>
      <div class="group">
        <label for="contact_email" class="label">Your Email</label>
        <input id="contact_email" type="email" class="input" name="contact_email" required>
      </div>
      <div class="group">
        <label for="contact_message" class="label">Message</label>
        <textarea id="contact_message" class="input" name="contact_message" rows="4" required></textarea>
      </div>
      <div class="group">
        <input type="submit" class="button" value="Send Message" name="btn_contact">
      </div>
    </form>

    <div class="message-container">
      <?php echo $messageStatus; ?>
    </div>

    <a href="index.php" class="back-home">⬅ Back to Home</a>
  </div>
</body>

</html>