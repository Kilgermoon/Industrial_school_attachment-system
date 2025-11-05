<?php
// Include database connection
include 'database_connection/database_connection.php';

// Get the selected week from the form (default to Week 1 if not set)
$week_number = isset($_GET['week']) ? intval($_GET['week']) : 1;
$table_name = "week" . $week_number . "_table"; // Dynamically set table name

// Check if the table exists before querying
$check_table = mysqli_query($conn, "SHOW TABLES LIKE '$table_name'");
if (mysqli_num_rows($check_table) == 0) {
    die("<div class='alert alert-danger text-center'>Error: Table for Week $week_number does not exist!</div>");
}

// Fetch data from the selected week's table
$sql = "SELECT * FROM $table_name ORDER BY date ASC";
$result = mysqli_query($conn, $sql);

// Check if the export to Excel button is clicked
if (isset($_POST['export'])) {
    // Set the filename for the Excel file
    $filename = "Week_{$week_number}_Logbook_Report.xls";
    
    // Set the headers to force download of the file
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    
    // Output the column headers for the Excel file
    echo "Username\tIndex Number\tMonday Job\tMonday Skill\tTuesday Job\tTuesday Skill\tWednesday Job\tWednesday Skill\tThursday Job\tThursday Skill\tFriday Job\tFriday Skill\n";
    
    // Output the data rows
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "{$row['username']}\t{$row['index_number']}\t{$row['monday_job_assigned']}\t{$row['monday_special_skill_acquired']}\t";
            echo "{$row['tuesday_job_assigned']}\t{$row['tuesday_special_skill_acquired']}\t{$row['wednesday_job_assigned']}\t{$row['wednesday_special_skill_acquired']}\t";
            echo "{$row['thursday_job_assigned']}\t{$row['thursday_special_skill_acquired']}\t{$row['friday_job_assigned']}\t{$row['friday_special_skill_acquired']}\n";
        }
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Week <?php echo $week_number; ?> Logbook Report</title>

  <!-- Bootstrap CSS for professional styling -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
  body {
    background-color: #f8f9fa;
    padding: 30px;
  }

  .container {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
  }

  table {
    margin-top: 20px;
  }

  th {
    background-color: darkgreen;
    color: white;
  }

  select,
  button {
    padding: 10px;
    font-size: 16px;
  }

  .back-btn {
    margin-top: 20px;
    text-align: center;
  }
  </style>

</head>

<body>

  <div class="container">
    <h2 class="text-center text-primary">Weekly Logbook Report</h2>

    <!-- Form to select the week -->
    <form method="GET" class="text-center mb-4">
      <label for="week" class="form-label fw-bold">Choose Week:</label>
      <select name="week" id="week" class="form-select d-inline-block w-auto">
        <?php for ($i = 1; $i <= 10; $i++) { ?>
        <option value="<?php echo $i; ?>" <?php echo ($week_number == $i) ? 'selected' : ''; ?>>
          Week <?php echo $i; ?>
        </option>
        <?php } ?>
      </select>
      <button type="submit" class="btn btn-primary">View Report</button>
    </form>

    <!-- Export to Excel Button -->
    <div class="text-center mb-4">
      <form method="POST">
        <button type="submit" name="export" class="btn btn-success">Export to Excel</button>
      </form>
    </div>

    <h3 class="text-center">Week <?php echo $week_number; ?> Report</h3>

    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>Username</th>
            <th>Index Number</th>
            <th>Monday Job</th>
            <th>Monday Skill</th>
            <th>Tuesday Job</th>
            <th>Tuesday Skill</th>
            <th>Wednesday Job</th>
            <th>Wednesday Skill</th>
            <th>Thursday Job</th>
            <th>Thursday Skill</th>
            <th>Friday Job</th>
            <th>Friday Skill</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?php echo isset($row['username']) ? $row['username'] : 'N/A'; ?></td>
            <td><?php echo isset($row['index_number']) ? $row['index_number'] : 'N/A'; ?></td>
            <td><?php echo isset($row['monday_job_assigned']) ? $row['monday_job_assigned'] : 'N/A'; ?></td>
            <td>
              <?php echo isset($row['monday_special_skill_acquired']) ? $row['monday_special_skill_acquired'] : 'N/A'; ?>
            </td>
            <td><?php echo isset($row['tuesday_job_assigned']) ? $row['tuesday_job_assigned'] : 'N/A'; ?></td>
            <td>
              <?php echo isset($row['tuesday_special_skill_acquired']) ? $row['tuesday_special_skill_acquired'] : 'N/A'; ?>
            </td>
            <td><?php echo isset($row['wednesday_job_assigned']) ? $row['wednesday_job_assigned'] : 'N/A'; ?></td>
            <td>
              <?php echo isset($row['wednesday_special_skill_acquired']) ? $row['wednesday_special_skill_acquired'] : 'N/A'; ?>
            </td>
            <td><?php echo isset($row['thursday_job_assigned']) ? $row['thursday_job_assigned'] : 'N/A'; ?></td>
            <td>
              <?php echo isset($row['thursday_special_skill_acquired']) ? $row['thursday_special_skill_acquired'] : 'N/A'; ?>
            </td>
            <td><?php echo isset($row['friday_job_assigned']) ? $row['friday_job_assigned'] : 'N/A'; ?></td>
            <td>
              <?php echo isset($row['friday_special_skill_acquired']) ? $row['friday_special_skill_acquired'] : 'N/A'; ?>
            </td>
          </tr>
          <?php } 
          } else { ?>
          <tr>
            <td colspan="12" class="text-center text-danger fw-bold">No records found for Week
              <?php echo $week_number; ?>.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <!-- Back to Dashboard Button -->
    <div class="back-btn">
      <a href="../admin/view_registered_students/view_registered_students.php" class="btn btn-primary">Back to
        Dashboard</a>
    </div>

  </div>

  <!-- Bootstrap JS for better styling and responsiveness -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>