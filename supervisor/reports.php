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
  <title>Supervisor - Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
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

    .present4 {
      background-color: #e9ecef;
    }

    .dashboard-header {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      margin-bottom: 20px;
    }
  </style>
</head>

<body>
  <div class="d-flex">
    <!-- Sidebar -->
    <?php include "menu.php"; ?>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
      <div class="dashboard-header d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0">Student Reports</h2>
        <span id="welcomeUser" class="fw-bold text-primary"></span>
      </div>

      <!-- Reports List -->
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="mb-3">Submitted Reports</h5>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>Student</th>
                  <th>Report Title</th>
                  <th>Date Submitted</th>
                  <th>File</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>John Doe (2021/12345)</td>
                  <td>Weekly Report - Week 5</td>
                  <td>05/09/2025</td>
                  <td><a href="#" class="btn btn-sm btn-primary">View</a> <a href="#"
                      class="btn btn-sm btn-success">Download</a></td>
                </tr>
                <tr>
                  <td>Mary Jane (2021/67890)</td>
                  <td>Final Report</td>
                  <td>30/08/2025</td>
                  <td><a href="#" class="btn btn-sm btn-primary">View</a> <a href="#"
                      class="btn btn-sm btn-success">Download</a></td>
                </tr>
                <tr>
                  <td>Ali Musa (2021/54321)</td>
                  <td>Mid-Term Report</td>
                  <td>20/08/2025</td>
                  <td><a href="#" class="btn btn-sm btn-primary">View</a> <a href="#"
                      class="btn btn-sm btn-success">Download</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    crossorigin="anonymous"></script>
</body>

</html>