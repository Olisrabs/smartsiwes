<?php
include('session_check.php');
include('db_conn.php');
$email = $_SESSION['email'];
$sql = "SELECT * FROM supervisors WHERE email='$email'";
$result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
$rows = mysqli_fetch_array($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Supervisor - Students</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 250px;
      min-height: 100vh;
      background: #fff;
      border-right: 1px solid #dee2e6;
    }
    .sidebar h4 {
      font-weight: 700;
    }
    .sidebar a {
      display: block;
      padding: 10px 15px;
      color: #333;
      text-decoration: none;
      border-radius: 6px;
      margin-bottom: 8px;
      transition: all 0.2s ease;
    }
    .sidebar a:hover {
      background-color: #e9ecef;
      color: #0d6efd;
    }
    .dashboard-header {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }
    .present2 {
      background-color: #e9ecef;
    }
    .card {
      border-radius: 12px;
    }
  </style>
</head>
<body>
  <div class="d-flex">
   <!-- Sidebar -->
    <?php include "menu.php"; ?>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
      <!-- Page Header -->
      <div class="dashboard-header d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0">Assigned Students</h2>
        <span id="welcomeUser" class="fw-bold text-primary"></span>
      </div>

      <!-- Students Table -->
      <div class="card shadow-sm">
        <div class="card-body">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Name</th>
                <th>Matric</th>
                <th>Department</th>
                <th>Progress</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $sql = "SELECT * FROM students WHERE matric='$_REQUEST[matric]'";
                $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                while ($row = mysqli_fetch_array($result)) {
                  
              ?>
              <tr>
                <td><?php echo $row['fullname'] ?></td>
                <td><?php echo $row['matric'] ?></td>
                <td><?php echo $row['department'] ?></td>
                <td>
                  <div class="progress" style="height: 20px;">
                    <div class="progress-bar bg-success" style="width: 80%;">80%</div>
                  </div>
                </td>
                <td>
                  <a href="#" class="btn btn-sm btn-primary">View Logbook</a>
                  <a href="#" class="btn btn-sm btn-secondary">Message</a>
                  <a href="#" class="btn btn-sm btn-danger">Remove</a>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

</body>
</html>
