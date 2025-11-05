<?php

include '../../database_connection/database_connection.php';

$regions = array("Rift Valley", "Central", "Eastern", "Western", "Nyanza", "Nairobi", "Coast", "North Eastern", "Northern", "Abroad");

$regions_2 = array("-- Select Resident Region --", "Rift Valley", "Central", "Eastern", "Western", "Nyanza", "Nairobi", "Coast", "North Eastern", "Northern", "Abroad");

// Rest of your PHP code...

?>

<!DOCTYPE html>
<html lang="en" class="bg-pink">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EUIASMS</title>

  <link rel="stylesheet" href="../../css/bootstrap-theme.min.css" />
  <link rel="stylesheet" href="../../css/bootstrap.min.css" />
  <link rel="stylesheet" href="../../css/main_page_style.css" />
  <link rel="stylesheet" href="student_stat.css" />

  <script type="text/javascript" src="../../js/jquery-3.1.1.min.js"></script>
  <script type="text/javascript" src="../../js/bootstrap.min.js"></script>

  <!-- Include Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

  <div id="top-navigation">
    <div id="student_name"><span style="color:rgb(255, 198, 0);font-size:1.1em"><em>Welcome,</em>&nbsp; </span><span
        style="font-family:serif"><?php echo "Admin"?></span></div>
  </div>

  <div id="left_side_bar">
    <ul id="menu_list">
      <a class="menu_items_link" href="../view_registered_students/view_registered_students.php">
        <li class="menu_items_list">Registered Students</li>
      </a>
      <a class="menu_items_link" href="../../add_position.php">
        <li class="menu_items_list">Add Attachment Positions</li>
      </a>
      <a class="menu_items_link" href="../students_assumptions/students_assumptions.php">
        <li class="menu_items_list">Student Assumptions</li>
      </a>
      <a class="menu_items_link" href="student_stat.php">
        <li class="menu_items_list" style="background-color:orange;padding-left:16px">Student Statistics</li>
      </a>
      <a class="menu_items_link" href="../../add_supervisor.php">
        <li class="menu_items_list">Add Supervisor</li>
      </a>
      <a class="menu_items_link" href="../visiting_score/visiting_supervisors_score.php">
        <li class="menu_items_list">Visiting Superviors Score</li>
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

      <a class="menu_items_link" href="../change_password/change_password.php">
        <li class="menu_items_list">Change Password</li>
      </a>
      <a class="menu_items_link" href="../../index.php">
        <li class="menu_items_list">Logout</li>
      </a>
    </ul>
  </div>

  <div class="container-fluid">
    <div id="main_content">
      <div class="panel">
        <div class="panel-heading phead">
          <h2 class="panel-title ptitle"> STUDENT STATISTICS</h2>
        </div>
        <div class="panel-body pbody">

          <div class="panel">
            <div class="panel-heading phead">
              <h2 class="panel-title ptitle"> Students Statistics</h2>
            </div>
            <div class="panel-body pbody">

              <table class="table table-bordered table-hover">

                <thead>
                  <tr>
                    <th style="text-align:center">Rift Valley</th>
                    <th style="text-align:center">Central</th>
                    <th style="text-align:center">Eastern</th>
                    <th style="text-align:center">Western</th>
                    <th style="text-align:center">Nyanza</th>
                    <th style="text-align:center">Nairobi</th>
                    <th style="text-align:center">Coast</th>
                    <th style="text-align:center">North Eastern</th>
                    <th style="text-align:center">Northern</th>
                    <th style="text-align:center">Abroad</th>
                  </tr>

                </thead>

                <tbody>
                  <?php
                    echo "<tr style='text-align:center;font-size:1.1em' width='100%'>";
                    $mycounter = 0;
                    $region_counts = array(); // Array to store region counts for chart
                    while($mycounter < 10){ 
                      $selected_item = $regions[$mycounter];
                      $mysql_query_command_1 = "SELECT company_region FROM students_assumption WHERE company_region='$selected_item'";               
                      $execute_result_query = mysqli_query($conn,$mysql_query_command_1);
                      $row_cnt = mysqli_num_rows($execute_result_query); 
                      echo "<td>".$row_cnt."</td>";

                      // Add region count to array for the chart
                      $region_counts[] = $row_cnt;
                      $mycounter++;  
                    }
                    echo "</tr>";
                  ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Chart.js Pie Chart Below the Table -->
          <canvas id="regionChart" width="400" height="400"></canvas>
          <script>
          // Get the region data from PHP
          var regionCounts = <?php echo json_encode($region_counts); ?>;
          var regionLabels = <?php echo json_encode($regions); ?>;

          // Create the pie chart
          var ctx = document.getElementById('regionChart').getContext('2d');
          var regionChart = new Chart(ctx, {
            type: 'pie', // Pie chart
            data: {
              labels: regionLabels, // Regions as labels
              datasets: [{
                label: 'Number of Students in Each Region',
                data: regionCounts, // Data for each region
                backgroundColor: [
                  'rgba(75, 192, 192, 0.2)',
                  'rgba(255, 99, 132, 0.2)',
                  'rgba(54, 162, 235, 0.2)',
                  'rgba(255, 159, 64, 0.2)',
                  'rgba(153, 102, 255, 0.2)',
                  'rgba(255, 159, 64, 0.2)',
                  'rgba(255, 99, 132, 0.2)',
                  'rgba(75, 192, 192, 0.2)',
                  'rgba(54, 162, 235, 0.2)',
                  'rgba(153, 102, 255, 0.2)'
                ],
                borderColor: [
                  'rgba(75, 192, 192, 1)',
                  'rgba(255, 99, 132, 1)',
                  'rgba(54, 162, 235, 1)',
                  'rgba(255, 159, 64, 1)',
                  'rgba(153, 102, 255, 1)',
                  'rgba(255, 159, 64, 1)',
                  'rgba(255, 99, 132, 1)',
                  'rgba(75, 192, 192, 1)',
                  'rgba(54, 162, 235, 1)',
                  'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 2
              }]
            },
            options: {
              responsive: true, // Make the chart responsive
              plugins: {
                legend: {
                  position: 'top',
                },
                tooltip: {
                  callbacks: {
                    label: function(tooltipItem) {
                      return tooltipItem.label + ': ' + tooltipItem.raw + ' students'; // Format tooltip
                    }
                  }
                }
              }
            }
          });
          </script>

        </div>
      </div>
    </div>
  </div>

</body>

</html>