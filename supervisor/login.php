<?php
session_start();
require('db_conn.php');

if (isset($_POST['identifier']) && isset($_POST['password'])) {
  $identifier = stripslashes($_POST['identifier']);
  $identifier = mysqli_real_escape_string($conn, $identifier);

  $password = stripslashes($_POST['password']);
  $password = mysqli_real_escape_string($conn, $password);

  // Check if identifier matches either email or phone
  $query = "
        SELECT * FROM supervisors 
        WHERE (`email` = '$identifier' OR `phone` = '$identifier') 
        AND password = PASSWORD('$password') 
        AND `status` = 'Active' 
        LIMIT 1
    ";

  $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
  $rows = mysqli_num_rows($result);

  if ($rows == 1) {
    $user = mysqli_fetch_assoc($result);

    // ✅ Set session variables
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    // $_SESSION['fullname'] = $user['fullname'];

    // ✅ Redirect
    if (isset($_SESSION['redirect_after_login'])) {
      $redirect_url = $_SESSION['redirect_after_login'];
      unset($_SESSION['redirect_after_login']);
      header("Location: $redirect_url");
      exit();
    }

    // ✅ Role-based redirection
    if ($user['role'] == 'Supervisor') {
      header("Location: dashboard.php");
    } elseif ($user['role'] == 'Admin') {
      header("Location: ../dashboard/staff_dashboard.php");
    } else {
      echo "<script>alert('Unauthorized role. Please contact admin.'); location.href='login.php';</script>";
    }
  } else {
    echo "<script>alert('Invalid login credentials.'); location.href='login.php';</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Supervisor Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    crossorigin="anonymous">
  <link rel="stylesheet" href="../css/style.css">
</head>

<body>

  <!-- Top nav: link back to landing page -->
  <nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="../">Smart Digital Logbook</a>
      <div class="d-flex">
        <a class="btn btn-light" href="../">Back to Home</a>
      </div>
    </div>
  </nav>

  <!-- Supervisor Login Section -->
  <section id="login" class="section-padding bg-white">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="card shadow p-4">
            <h4 class="mb-3 text-center">Supervisor Login</h4>
            <form id="loginForm" method="post">
              <div class="mb-3">
                <label for="identifier" class="form-label">Email / Phone</label>
                <input type="text" name="identifier" class="form-control" id="identifier" placeholder="Email or phone number" required>
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password"
                  required>
              </div>
              <div class="text-end mt-2">
                <a href="settings.php">Forgot Password?</a>
              </div>
              <button type="submit" name="submit" class="btn btn-brand w-100">Login</button>
              <div class="text-center mt-3">
                <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    crossorigin="anonymous"></script>
</body>

</html>