<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudentSettings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/menu.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    .present4 {
        color: #02d402;
        background-color: #02d4021a;
    }
  </style>
</head>
<body>
  <div class="d-flex flex-column flex-md-row">
     <!-- Sidebar -->
    <div class="sidebar position-sticky"><?php include 'menu.php'; ?></div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
      <!-- Header -->
      <div class="dashboard-header d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0">Student Settings</h2>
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

        <form id="settingsForm">
          <!-- Current Password -->
          <div class="mb-3">
            <label for="currentPassword" class="form-label">Current Password</label>
            <input type="password" class="form-control" id="currentPassword" placeholder="Enter your current password" required>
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
            <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm new password" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">Update Password</button>
        </form>
      </div>
    </div>
  </div>
  
</body>
</html>
