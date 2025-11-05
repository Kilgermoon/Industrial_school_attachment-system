<?php
// Include database connection
include 'database_connection/database_connection.php';

// Initialize alert message
$alertMessage = "";

// Fetch the position data based on the ID from URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM attachment_positions WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $position = mysqli_fetch_assoc($result);
} else {
    die("Invalid request.");
}

// Handle form submission to update position
if (isset($_POST['update_position'])) {
    $position_name = trim($_POST['position_name']);
    $department = trim($_POST['department']);
    $start_date = trim($_POST['start_date']);
    $end_date = trim($_POST['end_date']);
    $description = trim($_POST['description']);
    $available_positions = trim($_POST['available_positions']);
    $organization_name = trim($_POST['organization_name']);
    $organization_email = trim($_POST['organization_email']);

    $sql = "UPDATE attachment_positions SET position_name=?, department=?, start_date=?, 
            end_date=?, description=?, available_positions=?, organization_name=?, 
            organization_email=? WHERE id=?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssisii", $position_name, $department, $start_date, 
                            $end_date, $description, $available_positions, 
                            $organization_name, $organization_email, $id);

    if (mysqli_stmt_execute($stmt)) {
        $alertMessage = "<div class='alert alert-success'>Position updated successfully!</div>";
    } else {
        $alertMessage = "<div class='alert alert-danger'>Error updating position: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Position</title>
  <link rel="stylesheet" href="../../css/bootstrap.min.css">
  <link rel="stylesheet" href="../../css/main_page_style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #f8f9fc;
  }

  .container {
    max-width: 800px;
    background-color: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    animation: fadeIn 0.8s ease-in-out;
    margin-top: 50px;
  }

  .form-input {
    border-radius: 10px;
    border: 1px solid #ddd;
    padding: 12px;
    font-size: 15px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
  }

  .form-input:focus {
    border-color: #007bff;
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.4);
    outline: none;
    transform: scale(1.02);
  }

  .btn-gradient {
    background: linear-gradient(135deg, #007bff, #0056b3);
    padding: 12px 30px;
    font-size: 18px;
    color: white;
    border-radius: 30px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  }

  .btn-gradient:hover {
    background: linear-gradient(135deg, #0056b3, #003d82);
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
  }
  </style>
</head>

<body>

  <!-- Top Navigation -->
  <div id="top-navigation">
    <div id="student_name">
      <span style="color:rgb(255, 198, 0);font-size:1.1em"><em>Welcome,</em>&nbsp;</span>
      <span style="font-family:serif"><?php echo "Admin"; ?></span>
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

  <div class="container">
    <h2 class="text-center">Edit Position</h2>

    <?php echo $alertMessage; ?>

    <form method="POST" action="">
      <div class="mb-4">
        <label for="position_name" class="form-label">Position Name</label>
        <input type="text" class="form-control form-input" id="position_name" name="position_name"
          value="<?php echo htmlspecialchars($position['position_name'] ?? ''); ?>" required>
      </div>

      <div class="mb-4">
        <label for="department" class="form-label">Department</label>
        <input type="text" class="form-control form-input" id="department" name="department"
          value="<?php echo htmlspecialchars($position['department'] ?? ''); ?>" required>
      </div>

      <div class="mb-4">
        <label for="start_date" class="form-label">Start Date</label>
        <input type="date" class="form-control form-input" id="start_date" name="start_date"
          value="<?php echo htmlspecialchars($position['start_date'] ?? ''); ?>" required>
      </div>

      <div class="mb-4">
        <label for="end_date" class="form-label">End Date</label>
        <input type="date" class="form-control form-input" id="end_date" name="end_date"
          value="<?php echo htmlspecialchars($position['end_date'] ?? ''); ?>" required>
      </div>

      <div class="mb-4">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control form-input" id="description" name="description" rows="4"
          required><?php echo htmlspecialchars($position['description'] ?? ''); ?></textarea>
      </div>

      <div class="mb-4">
        <label for="available_positions" class="form-label">Available Positions</label>
        <input type="number" class="form-control form-input" id="available_positions" name="available_positions"
          value="<?php echo htmlspecialchars($position['available_positions'] ?? ''); ?>" required>
      </div>

      <div class="text-center">
        <button type="submit" name="update_position" class="btn btn-gradient">Update Position</button>
      </div>
    </form>
  </div>

</body>

</html>