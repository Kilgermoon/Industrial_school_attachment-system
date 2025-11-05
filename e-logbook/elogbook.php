<?php

include '../database_connection/database_connection.php';

$btn_update_status = "";
$btn_save_status = "";

$student_fname = $_COOKIE["student_first_name"];
$student_lname = $_COOKIE["student_last_name"];
$student_full_name = $student_fname . " " . $student_lname;
$student_index_number = $_COOKIE["student_index_number"];

$check_content_existence = "SELECT * FROM week1_table WHERE index_number='$student_index_number'";
$check_existence_query = mysqli_query($conn, $check_content_existence);
$check_query_presence = mysqli_num_rows($check_existence_query);

// Initialize holders for form data
$monday_job_assigned_holder = '';
$monday_skill_acquired_holder = '';
$tuesday_job_assigned_holder = '';
$tuesday_skill_acquired_holder = '';
$wednesday_job_assigned_holder = '';
$wednesday_skill_acquired_holder = '';
$thursday_job_assigned_holder = '';
$thursday_skill_acquired_holder = '';
$friday_job_assigned_holder = '';
$friday_skill_acquired_holder = '';

if ($check_query_presence == 1) {
    $btn_update_status = "enabled";
    $btn_save_status = "disabled";

    $get_data = mysqli_fetch_assoc($check_existence_query);
    
    // Populate form data for editing
    $monday_job_assigned_holder = $get_data["monday_job_assigned"];
    $monday_skill_acquired_holder = $get_data["monday_special_skill_acquired"];
    $tuesday_job_assigned_holder = $get_data["tuesday_job_assigned"];
    $tuesday_skill_acquired_holder = $get_data["tuesday_special_skill_acquired"];
    $wednesday_job_assigned_holder = $get_data["wednesday_job_assigned"];
    $wednesday_skill_acquired_holder = $get_data["wednesday_special_skill_acquired"];
    $thursday_job_assigned_holder = $get_data["thursday_job_assigned"];
    $thursday_skill_acquired_holder = $get_data["thursday_special_skill_acquired"];
    $friday_job_assigned_holder = $get_data["friday_job_assigned"];
    $friday_skill_acquired_holder = $get_data["friday_special_skill_acquired"];
} else {
    $btn_update_status = "disabled";
    $btn_save_status = "enabled";
}

if (isset($_POST["btn_save"]) || isset($_POST["btn_update"])) {
    $monday_job_assigned = $_POST["job_assigned_1"];
    $monday_skill_acquired = $_POST["skill_acquired_1"];
    $tuesday_job_assigned = $_POST["job_assigned_2"];
    $tuesday_skill_acquired = $_POST["skill_acquired_2"];
    $wednesday_job_assigned = $_POST["job_assigned_3"];
    $wednesday_skill_acquired = $_POST["skill_acquired_3"];
    $thursday_job_assigned = $_POST["job_assigned_4"];
    $thursday_skill_acquired = $_POST["skill_acquired_4"];
    $friday_job_assigned = $_POST["job_assigned_5"];
    $friday_skill_acquired = $_POST["skill_acquired_5"];

    // Check if all fields are filled
    if (!empty($monday_job_assigned) && !empty($monday_skill_acquired) &&
        !empty($tuesday_job_assigned) && !empty($tuesday_skill_acquired) &&
        !empty($wednesday_job_assigned) && !empty($wednesday_skill_acquired) &&
        !empty($thursday_job_assigned) && !empty($thursday_skill_acquired) &&
        !empty($friday_job_assigned) && !empty($friday_skill_acquired)) {
        
        if (isset($_POST["btn_save"])) {
            $insert_details_command = "INSERT INTO week1_table (id, username, index_number, monday_job_assigned, date, monday_special_skill_acquired, tuesday_job_assigned, tuesday_special_skill_acquired, wednesday_job_assigned, wednesday_special_skill_acquired, thursday_job_assigned, thursday_special_skill_acquired, friday_job_assigned, friday_special_skill_acquired) VALUES (NULL, '$student_full_name', '$student_index_number', '$monday_job_assigned', CURRENT_TIMESTAMP, '$monday_skill_acquired', '$tuesday_job_assigned', '$tuesday_skill_acquired', '$wednesday_job_assigned', '$wednesday_skill_acquired', '$thursday_job_assigned', '$thursday_skill_acquired', '$friday_job_assigned', '$friday_skill_acquired')";
            
            $execute_insert_query = mysqli_query($conn, $insert_details_command);
            if ($execute_insert_query) {
                echo "<script>alert('Data saved successfully.');</script>";
            } else {
                echo "<script>alert('Error saving data.');</script>";
            }
        } elseif (isset($_POST["btn_update"])) {
            $update_details_command = "UPDATE week1_table SET 
                monday_job_assigned = '$monday_job_assigned', 
                monday_special_skill_acquired = '$monday_skill_acquired', 
                tuesday_job_assigned = '$tuesday_job_assigned', 
                tuesday_special_skill_acquired = '$tuesday_skill_acquired', 
                wednesday_job_assigned = '$wednesday_job_assigned', 
                wednesday_special_skill_acquired = '$wednesday_skill_acquired', 
                thursday_job_assigned = '$thursday_job_assigned', 
                thursday_special_skill_acquired = '$thursday_skill_acquired', 
                friday_job_assigned = '$friday_job_assigned', 
                friday_special_skill_acquired = '$friday_skill_acquired' 
                WHERE index_number='$student_index_number'";

            $execute_update_query = mysqli_query($conn, $update_details_command);
            if ($execute_update_query) {
                echo "<script>alert('Data updated successfully.');</script>";
            } else {
                echo "<script>alert('Error updating data.');</script>";
            }
        }
    } else {
        echo "<script>alert('You need to fill all spaces.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EUIAMS</title>

  <link rel="stylesheet" href="../css/bootstrap-theme.min.css" />
  <link rel="stylesheet" href="../css/bootstrap.min.css" />
  <link rel="stylesheet" href="../css/bootstrap-select.css" />
  <link rel="stylesheet" href="../css/main_page_style.css" />
  <link rel="stylesheet" href="elogbook.css" />

  <script type="text/javascript" src="../js/jquery-3.1.1.min.js"></script>
  <script type="text/javascript" src="../js/bootstrap.min.js"></script>

</head>

<body>

  <div id="top-navigation">

    <div id="student_name"><span style="color:rgb(255, 198, 0);font-size:1.1em"><em>Welcome,</em>&nbsp; </span><span
        style="font-family:serif"><?php echo htmlspecialchars($student_full_name); ?></span></div>
  </div>

  <div id="left_side_bar">
    <ul id="menu_list">
      <a class="menu_items_link" href="../instructions_page/instructions_page.php">
        <li class="menu_items_list">Instructions</li>
      </a>
      <a class="menu_items_link" href="../view_position.php">
        <li class="menu_items_list" style="background-color:orange;padding-left:16px">Available Attachment Positions
        </li>
      </a>
      <a class="menu_items_link" href="../Register_page/Register_page.php">
        <li class="menu_items_list">Register</li>
      </a>
      <a class="menu_items_link" href="../student_assumption/student_assumption.php">
        <li class="menu_items_list">Submit Assumption</li>
      </a>
      <a class="menu_items_link" href="elogbook.php">
        <li class="menu_items_list" style="background-color:orange;padding-left:16px">E-Logbook</li>
      </a>
      <a class="menu_items_link" href="../company_supervisor/company_supervisor_login.php">
        <li class="menu_items_list">Company Supervisor</li>
      </a>
      <a class="menu_items_link" href="../visiting_supervisor/visiting_supervisor_login.php">
        <li class="menu_items_list">Visiting Supervisor</li>
      </a>
      <a class="menu_items_link" href="../submit_report/submit_report.php">
        <li class="menu_items_list">Submit Report</li>
      </a>
      <a class="menu_items_link" href="../index.php">
        <li class="menu_items_list">Logout</li>
      </a>
    </ul>
  </div>

  <div id="main_content">
    <div class="container-fluid">
      <div class="panel">
        <div class="panel-heading phead">
          <h2 class="panel-title ptitle">E-LogBook - Week 1</h2>
        </div>
        <div class="panel-body pbody">
          <div id="navigation_holder">
            <ul class="pager">
              <li class="previous disabled"><a href="#">&larr; Previous</a></li>
              <li class="next"><a href="elogbook_week2.php">Next &rarr;</a></li>
            </ul>
          </div>
          <form method="post" action="">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th style='text-align:center'>Day</th>
                  <th style='text-align:center'>Job Assigned To Student</th>
                  <th style='text-align:center'>Special Skill Acquired</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style='padding:20px;text-align:center'>Monday</td>
                  <td><textarea name='job_assigned_1'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($monday_job_assigned_holder); ?></textarea>
                  </td>
                  <td><textarea name='skill_acquired_1'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($monday_skill_acquired_holder); ?></textarea>
                  </td>
                </tr>
                <tr>
                  <td style='padding:20px;text-align:center'>Tuesday</td>
                  <td><textarea name='job_assigned_2'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($tuesday_job_assigned_holder); ?></textarea>
                  </td>
                  <td><textarea name='skill_acquired_2'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($tuesday_skill_acquired_holder); ?></textarea>
                  </td>
                </tr>
                <tr>
                  <td style='padding:20px;text-align:center'>Wednesday</td>
                  <td><textarea name='job_assigned_3'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($wednesday_job_assigned_holder); ?></textarea>
                  </td>
                  <td><textarea name='skill_acquired_3'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($wednesday_skill_acquired_holder); ?></textarea>
                  </td>
                </tr>
                <tr>
                  <td style='padding:20px;text-align:center'>Thursday</td>
                  <td><textarea name='job_assigned_4'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($thursday_job_assigned_holder); ?></textarea>
                  </td>
                  <td><textarea name='skill_acquired_4'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($thursday_skill_acquired_holder); ?></textarea>
                  </td>
                </tr>
                <tr>
                  <td style='padding:20px;text-align:center'>Friday</td>
                  <td><textarea name='job_assigned_5'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($friday_job_assigned_holder); ?></textarea>
                  </td>
                  <td><textarea name='skill_acquired_5'
                      class='form-control adjusted_text_area'><?php echo htmlspecialchars($friday_skill_acquired_holder); ?></textarea>
                  </td>
                </tr>
              </tbody>
            </table>
            <div id="buttons_holder">
              <input type="submit" value="Update" class="btn btn-primary" name="btn_update"
                <?php echo $btn_update_status; ?>>
              <input type="submit" value="Save" class="btn btn-primary" name="btn_save" <?php echo $btn_save_status; ?>>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</body>

</html>