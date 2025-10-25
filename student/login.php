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
        SELECT * FROM students
        WHERE (`email` = '$identifier' OR `matric` = '$identifier') 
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
        $_SESSION['status'] = $user['status'];
        $_SESSION['uin'] = $user['uin'];
        $_SESSION['matric'] = $user['matric'];

        // ✅ Role-based redirection
        if ($user['status'] == 'Active') {
            echo "<script>alert('Login successful!'); location.href='dashboard.php';</script>";
        } else {
            echo "<script>alert('You are not an active member.'); location.href='login.php';</script>";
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
    <title>Student Login - Smart Digital Logbook</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="login-page">

    <!-- Top nav: link back to landing page -->
    <nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="../">Smart Digital Logbook</a>
        <div class="d-flex">
          <a class="btn btn-light" href="../">Back to Home</a>
        </div>
      </div>
    </nav>

    <!-- Student Login Section -->
    <section id="student-login" class="section-padding bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow p-4">
                        <h4 class="mb-3 text-center">Student Login</h4>
                        <form id="loginForm" method="post">
                            <div class="mb-3">
                                <label for="studentEmail" class="form-label">Email / Matric</label>
                                <input type="text" name="identifier" class="form-control" id="studentEmail" placeholder="Enter your email or matric number" required>
                            </div>
                            <div class="mb-3">
                                <label for="studentPassword" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" id="studentPassword" placeholder="Enter your password" required>
                            </div>
                            <div class="text-end mt-2">
                                <a href="#">Forgot Password?</a>
                            </div>
                            <button type="submit" name="submit" class="btn btn-brand w-100 mt-3">Login</button>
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
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
            crossorigin="anonymous"></script>
</body>
</html>
