<?php
// Include database connection (Not used for statistics in this version)
include 'database_connection/database_connection.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Industrial Attachment Management System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <!-- Icons -->
  <style>
  /* Global Styles */
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background: #f4f4f4;
  }

  /* Header */
  header {
    background: rgb(15, 0, 102);
    color: #fff;
    padding: 15px 0;
    text-align: center;
  }

  .container {
    max-width: 1200px;
    margin: auto;
    padding: 0 20px;
  }

  .header-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .logo {
    display: flex;
    align-items: center;
  }

  .logo img {
    height: 50px;
    margin-right: 10px;
  }

  .btn {
    background: #f39c12;
    padding: 10px 20px;
    color: white;
    text-decoration: none;
    margin-left: 10px;
    border-radius: 5px;
  }

  /* Hero Section */
  .hero {
    background: url('background.jpg') no-repeat center center/cover;
    text-align: center;
    padding: 100px 20px;
  }

  .hero .cta {
    background: #f39c12;
    padding: 15px 30px;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 18px;
  }

  /* About */
  .about,
  .contact {
    padding: 50px 20px;
    text-align: center;
    background: #fff;
  }

  /* Statistics */
  .stats {
    background: #003366;
    color: white;
    padding: 50px 20px;
    text-align: center;
  }

  .stats-grid {
    display: flex;
    justify-content: space-around;
    max-width: 1000px;
    margin: auto;
    flex-wrap: wrap;
  }

  .stat-box {
    text-align: center;
    padding: 20px;
    flex: 1;
    min-width: 200px;
  }

  .stat-box i {
    font-size: 40px;
    color: #f39c12;
  }

  .stat-box h3 {
    margin: 10px 0;
    font-size: 28px;
  }

  /* Contact */
  .contact ul {
    list-style: none;
    padding: 0;
  }

  .contact ul li {
    margin: 10px 0;
    font-size: 18px;
  }

  /* Footer */
  footer {
    background: #222;
    color: white;
    text-align: center;
    padding: 20px;
  }

  /* Cookie Consent */
  .cookie-consent {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    text-align: center;
    padding: 15px;
    display: none;
  }

  .cookie-consent button {
    margin: 10px;
    padding: 10px 20px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
  }

  .accept {
    background: rgb(100, 219, 100);
    color: white;
  }

  .decline {
    background: rgb(221, 78, 67);
    color: white;
  }
  </style>
</head>

<body>

  <!-- Header Section -->
  <header>
    <div class="container header-container">
      <div class="logo">
        <h1>Industrial Attachment Management System</h1>
      </div>
      <nav>
        <a href="/index.php" class="btn">Register</a>
        <a href="/index.php" class="btn">Login</a>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h2>Welcome to IASMS</h2>
      <p>Effortlessly manage industrial attachment applications, logbooks, and evaluations.</p>
      <a href="/index.php" class="cta">Get Started</a>
    </div>
  </section>

  <!-- About Us Section -->
  <section class="about">
    <div class="container">
      <h2>About Us</h2>
      <p>IASMS is a platform designed to streamline industrial attachment processes for students, supervisors, and
        administrators.</p>
    </div>
  </section>

  <!-- Statistics Section -->
  <section class="stats">
    <div class="container">
      <h2>Statistics</h2>
      <div class="stats-grid">
        <div class="stat-box">
          <i class="fa fa-users"></i>
          <h3 id="students-count">0</h3>
          <p>Registered Students</p>
        </div>
        <div class="stat-box">
          <i class="fa fa-building"></i>
          <h3 id="companies-count">0</h3>
          <p>Companies Offering Attachments</p>
        </div>
        <div class="stat-box">
          <i class="fa fa-book"></i>
          <h3 id="logbooks-count">0</h3>
          <p>Logbook Entries Submitted</p>
        </div>
        <div class="stat-box">
          <i class="fa fa-check-circle"></i>
          <h3 id="completed-count">0</h3>
          <p>Attachments Completed</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="contact">
    <div class="container">
      <h2>Contact Us</h2>
      <p>Need assistance? Get in touch with us.</p>
      <ul>
        <li><i class="fa fa-envelope"></i> Email: support@university.edu</li>
        <li><i class="fa fa-phone"></i> Phone: +254 700 123 456</li>
        <li><i class="fa fa-map-marker"></i> Location: Egerton University, Industrial Attachment Office</li>
      </ul>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>© 2025 Industrial Attachment Management System. All rights reserved.</p>
  </footer>

  <!-- Cookie Consent -->
  <div class="cookie-consent" id="cookieConsent">
    <p>This website uses cookies to improve your experience. Accept cookies to continue using the site.</p>
    <button class="accept" onclick="acceptCookies()">Accept</button>
    <button class="decline" onclick="declineCookies()">Decline</button>
  </div>

  <script>
  function acceptCookies() {
    localStorage.setItem("cookieConsent", "accepted");
    document.getElementById("cookieConsent").style.display = "none";
  }

  function declineCookies() {
    localStorage.setItem("cookieConsent", "declined");
    document.getElementById("cookieConsent").style.display = "none";
  }

  document.addEventListener("DOMContentLoaded", function() {
    if (!localStorage.getItem("cookieConsent")) {
      document.getElementById("cookieConsent").style.display = "block";
    }
  });
  </script>

</body>

</html>