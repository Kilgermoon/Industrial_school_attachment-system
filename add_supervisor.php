<?php
// Include the database connection
include 'database_connection/database_connection.php';

// Define the action when the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $status = $_POST['status'];
    $date = date('Y-m-d H:i:s'); // Get the current date and time for the timestamp

    // Hash the password for secure storage
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert new record into the database
    $sql_insert = "INSERT INTO supervisors_login (username, password, date, status) VALUES (?, ?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ssss", $username, $hashed_password, $date, $status);

    // Execute the query
    if ($stmt_insert->execute()) {
        $alert_message = "<div class='alert alert-success'>New supervisor added successfully!</div>";
    } else {
        $alert_message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add New Supervisor</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../../css/bootstrap.min.css">
  <link rel="stylesheet" href="../../css/main_page_style.css">
  <link rel="stylesheet" href="view_registered_students.css">
  <style>
  /* Top Navigation Bar */
  #top-navigation {
    background-color: green;
    padding: 10px;
    text-align: center;
  }

  #top-navigation #student_name {
    color: white;
    font-size: 1.2em;
  }

  /* Left Sidebar */
  #left_side_bar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    width: 220px;
    background-color: green;
    padding-top: 10px;
  }

  #menu_list {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .menu_items_link {
    color: white;
    text-decoration: none;
  }

  .menu_items_list {
    padding: 15px;
    border-bottom: 1px solid #444;
  }

  .menu_items_list:hover {
    background-color: #555;
  }
  </style>
</head>

<body>

  <!-- Top Navigation Bar -->
  <div id="top-navigation">
    <div id="student_name">
      <span style="color:orange;font-size:1.1em"><em>Welcome,</em>&nbsp;</span>
      <span style="font-family:serif"><?php echo "Admin" ?></span>
    </div>
  </div>

  <!-- Left Sidebar -->
  <div id="left_side_bar">
    <ul id="menu_list">
      <a class="menu_items_link" href="admin/view_registered_students/view_registered_students.php">
        <li class="menu_items_list" style="background-color:orange;padding-left:16px">Registered Students</li>
      </a>
      <a class="menu_items_link" href="../../add_position.php">
        <li class="menu_items_list">Add Attachment Positions</li>
      </a>
      <a class="menu_items_link" href="admin/students_assumptions/students_assumptions.php">
        <li class="menu_items_list">Student Assumptions</li>
      </a>
      <a class="menu_items_link" href="admin/student_stat/student_stat.php">
        <li class="menu_items_list">Student Statistics</li>
      </a>
      <a class="menu_items_link" href="../../add_supervisor.php">
        <li class="menu_items_list">Add Supervisor</li>
      </a>
      <a class="menu_items_link" href="admin/visiting_score/visiting_supervisors_score.php">
        <li class="menu_items_list">Visiting Supervisors Score</li>
      </a>
      <a class="menu_items_link" href="admin/company_score/company_supervisor_score.php">
        <li class="menu_items_list">Company Supervisor Score</li>
      </a>
      <a class="menu_items_link" href="../../admin_reports.php">
        <li class="menu_items_list">Submitted Report</li>
      </a>
      <a class="menu_items_link" href="../../logbook_report.php">
        <li class="menu_items_list">Logbook Report</li>
      </a>
      <!-- New Link for Activity Logs -->

      <a class="menu_items_link" href="admin/change_password/change_password.php">
        <li class="menu_items_list">Change Password</li>
      </a>
      <a class="menu_items_link" href="../../index.php">
        <li class="menu_items_list">Logout</li>
      </a>
    </ul>
  </div>

  <!-- Main Content Section -->
  <div class="main-content" style="margin-left: 240px; padding-top: 60px;">
    <?php
    // Display alert message if it exists
    if (isset($alert_message)) {
        echo $alert_message;
    }
    ?>

    <div class="container">
      <h2>Add New Supervisor</h2>
      <form action="add_supervisor.php" method="POST" class="mt-4">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="mb-3">
          <label for="status" class="form-label">Status</label>
          <select name="status" id="status" class="form-control" required>
            <option value="Company">Company</option>
            <option value="Visiting">Visiting</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">Add Supervisor</button>
      </form>

      <div class="button-container mt-3">
        <a href="../../view_supervisor.php" class="btn btn-info w-100">View Supervisors</a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>