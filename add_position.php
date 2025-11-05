<?php
// Include database connection
include 'database_connection/database_connection.php';

// Handle form submission to add new attachment position
if (isset($_POST['add_position'])) {
    $position_name = mysqli_real_escape_string($conn, $_POST['position_name']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $available_positions = mysqli_real_escape_string($conn, $_POST['available_positions']);
    $organization_name = mysqli_real_escape_string($conn, $_POST['organization_name']);
    $organization_email = mysqli_real_escape_string($conn, $_POST['organization_email']);
    
    // Insert into the database
    $sql = "INSERT INTO attachment_positions (position_name, department, start_date, end_date, description, available_positions, organization_name, organization_email, status)
            VALUES ('$position_name', '$department', '$start_date', '$end_date', '$description', '$available_positions', '$organization_name', '$organization_email', 'active')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<div class='alert alert-success'>Position added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error adding position: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EUIAMS - Add Position</title>

  <link rel="stylesheet" href="../../css/bootstrap-theme.min.css" />
  <link rel="stylesheet" href="../../css/bootstrap.min.css" />
  <link rel="stylesheet" href="../../css/main_page_style.css" />
  <link rel="stylesheet" href="view_registered_students.css" />

  <script type="text/javascript" src="../../js/jquery-3.1.1.min.js"></script>
  <script type="text/javascript" src="../../js/bootstrap.min.js"></script>
</head>

<body>

  <!-- Top Navigation -->
  <div id="top-navigation">
    <div id="student_name">
      <span style="color:rgb(255, 198, 0);font-size:1.1em"><em>Welcome,</em>&nbsp;</span>
      <span style="font-family:serif"><?php echo "Admin" ?></span>
    </div>
  </div>

  <div id="left_side_bar">
    <ul id="menu_list">
      <a class="menu_items_link" href="admin/view_registered_students/view_registered_students.php">
        <li class="menu_items_list">Registered Students</li>
      </a>
      <a class="menu_items_link" href="../../add_position.php">
        <li class="menu_items_list" style="background-color:orange;">Add Attachment Positions</li>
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
      <a class="menu_items_link" href="#">
        <li class="menu_items_list">Visiting Supervisors Score</li>
      </a>
      <a class="menu_items_link" href="../company_score/company_supervisor_score.php">
        <li class="menu_items_list">Company Supervisor Score</li>
      </a>
      <a class="menu_items_link" href="../../admin_reports.php">
        <li class="menu_items_list">Submitted Report</li>
      </a>
      <a class="menu_items_link" href="../../logbook_report.php">
        <li class="menu_items_list">Logbook Report</li>
      </a>

      <a class="menu_items_link" href="admin/change_password/change_password.php">
        <li class="menu_items_list">Change Password</li>
      </a>
      <a class="menu_items_link" href="../../index.php">
        <li class="menu_items_list">Logout</li>
      </a>
    </ul>
  </div>

  <!-- Main Content -->
  <div id="main_content">
    <div class="container mt-5">
      <div class="panel">
        <div class="panel-heading phead">
          <h2 class="panel-title ptitle">Add New Attachment Position</h2>
        </div>
        <div class="panel-body pbody">
          <form method="POST" action="">
            <div class="mb-3">
              <label for="position_name" class="form-label">Position Name</label>
              <input type="text" class="form-control form-control-lg" id="position_name" name="position_name" required>
            </div>

            <div class="mb-3">
              <label for="department" class="form-label">Department</label>
              <input type="text" class="form-control form-control-lg" id="department" name="department" required>
            </div>

            <div class="mb-3">
              <label for="start_date" class="form-label">Start Date</label>
              <input type="date" class="form-control form-control-lg" id="start_date" name="start_date" required>
            </div>

            <div class="mb-3">
              <label for="end_date" class="form-label">End Date</label>
              <input type="date" class="form-control form-control-lg" id="end_date" name="end_date" required>
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control form-control-lg" id="description" name="description" rows="4"
                required></textarea>
            </div>

            <div class="mb-3">
              <label for="available_positions" class="form-label">Available Positions</label>
              <input type="number" class="form-control form-control-lg" id="available_positions"
                name="available_positions" required>
            </div>

            <div class="mb-3">
              <label for="organization_name" class="form-label">Organization Name</label>
              <input type="text" class="form-control form-control-lg" id="organization_name" name="organization_name"
                required>
            </div>

            <div class="mb-3">
              <label for="organization_email" class="form-label">Organization Email</label>
              <input type="email" class="form-control form-control-lg" id="organization_email" name="organization_email"
                required>
            </div>

            <div class="text-center">
              <button type="submit" name="add_position" class="btn btn-primary btn-lg w-100">Add Position</button>
            </div>

            <div class="text-center mt-3">
              <a href="view_added_position.php" class="btn btn-secondary btn-lg w-100">Manage Added Positions</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: rgb(244, 252, 246);
  }

  .panel {
    border-radius: 10px;
    box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
    background: white;
    padding: 20px;
  }

  .phead {
    background: linear-gradient(45deg, #007bff, #00c6ff);
    padding: 20px;
    color: white;
  }

  .pbody {
    padding: 40px;
  }

  .form-label {
    font-weight: 600;
    color: #333;
  }

  .form-control-lg {
    font-size: 18px;
    padding: 12px;
    border-radius: 8px;
  }

  .btn-primary,
  .btn-secondary {
    font-size: 18px;
    padding: 12px;
    transition: all 0.3s ease;
  }

  .btn-primary:hover,
  .btn-secondary:hover {
    background-color: #0056b3;
  }
  </style>

</body>

</html>