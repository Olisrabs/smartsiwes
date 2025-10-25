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
  <title>Supervisor Settings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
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

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #e9ecef;
      color: #0d6efd;
    }

    .dashboard-header {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      margin-bottom: 20px;
    }

    .present5 {
      background-color: #e9ecef;
    }

    .card {
      border-radius: 12px;
    }

    #strengthMessage {
      font-weight: bold;
    }
  </style>
</head>

<body>
  <div class="d-flex">
    <!-- Sidebar -->
    <?php include "menu.php"; ?>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
      <!-- Header -->
      <div class="dashboard-header d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0">Supervisor Settings</h2>
        <span id="welcomeUser" class="fw-bold text-primary"></span>
      </div>

      <!-- Settings Form -->
      <div class="card shadow p-4">
        <h4 class="mb-3 text-center">Update Password</h4>

        <!-- Notice -->
        <div class="alert alert-warning" role="alert">
          <strong>Notice!</strong> Your password should be personal to you alone.
          Also, be mindful of the <strong>CAPS</strong> you use because passwords are case-sensitive.
        </div>

        <form id="settingsForm" method="post">
          <?php
          error_reporting(E_ALL);
          if (isset($_REQUEST["submit"])) {
            $db_password = $rows['password'];
            $current_password = $_REQUEST['currentPassword'];
            $new_password = $_REQUEST['password'];

            if ($db_password == $current_password) {
              $sql = "UPDATE supervisors SET password=PASSWORD('$new_password') WHERE email='$email'";
              $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
              if ($result) {
                echo "<script>alert('Password updated successfully.'); window.location.href='settings.php';</script>";
              } else {
                echo "<script>alert('Error updating password. Please try again.'); window.location.href='settings.php';</script>";
              }
            } else {
              echo "<script>alert('Current password is incorrect. Please try again.'); window.location.href='settings.php';</script>";
            }
          }
          ?>
          <!-- Current Password -->
          <div class="mb-3">
            <label for="currentPassword" class="form-label">Current Password</label>
            <input type="password" name="currentPassword" class="form-control" id="currentPassword" placeholder="Enter your current password"
              required>
          </div>

          <!-- New Password -->
          <div class="mb-3">
            <label for="newPassword" class="form-label">Create New Password</label>
            <input type="password" class="form-control" id="newPassword" placeholder="Enter new password" required>
            <small id="strengthMessage" class="form-text"></small>
          </div>

          <!-- Confirm Password -->
          <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirm New Password</label>
            <input type="password" name="password" class="form-control" id="confirmPassword" placeholder="Confirm new password"
              required>
          </div>

          <button type="submit" name="submit" class="btn btn-primary w-100">Update Password</button>
        </form>
      </div>
    </div>
  </div>

</body>

</html>