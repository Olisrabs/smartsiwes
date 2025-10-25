<?php
include('session_check.php');
include('db_conn.php');
$email = $_SESSION['email'];
$sql = "SELECT * FROM students WHERE email='$email'";
$result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
$rows = mysqli_fetch_array($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Logbook</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/menu.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    .present2 {
      color: #02d402;
      background-color: #02d4021a;
    }
  </style>
</head>

<body>
  <div class="d-flex flex-column flex-md-row">
    <!-- Sidebar -->
    <div class="sidebar"><?php include 'menu.php'; ?></div>

    <!-- Main Content -->
    <div class="content">
      <h2 class="fw-bold mb-4">My Logbook</h2>

      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">All Logbook Entries</h5>
          <table class="table table-bordered table-hover">
            <thead class="table-light">
              <tr>
                <th style="width: 20%;">Week</th>
                <th style="width: 20%;">Day</th>
                <th style="width: 70%;">Activity</th>
                <th style="width: 10%;">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $matric = $rows['matric'];
              $query = "SELECT * FROM logbooks WHERE matric='$matric' ORDER BY id DESC";
              $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
              while ($rows = mysqli_fetch_array($result)) {
                
                ?>
              <tr>
                <td><?php echo $rows['week']?></td>
                <td><?php echo $rows['day']?></td>
                <td><?php echo $rows['activity']?></td>
                <td><?php
                  if ($rows['status'] == "Approved") {
                    echo "<span class='badge bg-success'>Approved</span>";
                  } else if ($rows["status"] == "Pending") {
                    echo "<span class='badge bg-warning'>Pending</span>";
                  } else {
                    echo "<span class='badge bg-danger'>Rejected</span>";
                  }
                ?></td>
              </tr>
              <?php
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</body>

</html>