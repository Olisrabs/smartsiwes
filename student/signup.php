<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - Smart Digital Logbook</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .hidden {
      display: none;
    }
    .brand-alert {
      background: linear-gradient(45deg, #007500, #02d402);
      color: white;
      font-family: "ClashDisplay", sans-serif;
      font-size: 1rem;
      padding: 15px 20px;
      border-radius: 8px;
      box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      margin-bottom: 20px;
      display: none;
      /* hidden by default */
    }
  </style>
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

  <!-- Sign Up Section -->
  <section class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="login-card text-start">
      <h2 class="text-center">Create Your Account</h2>
      <p class="mb-4 text-center">Sign up to access your SIWES Digital Logbook</p>

      <form id="signupForm" method="post" enctype="multipart/form-data">
        <?php
          include("db_conn.php");
          error_reporting(E_ALL);
          $rand = rand(1000, 9999);
          $today = date("dmy");
          $ID = "SLB" . $today . $rand;
          if (isset($_REQUEST["submit"])) {
            $uin = $_REQUEST["uin"];
            $fname = $_REQUEST["fullname"];
            $email = $_REQUEST["email"];
            $phone = $_REQUEST["phone"];
            $department = $_REQUEST["department"];
            $level = $_REQUEST["level"] . " Level";
            $matric = $_REQUEST["matric"];
            $password = $_REQUEST["password"];

            $passport = $uin . $_FILES["passport"]["name"];
            $target = "../student_passports/";
            $target = $target . $uin . $_FILES["passport"]["name"];
            
            // Check for duplicate records
            $check = mysqli_query($conn, "SELECT * FROM students WHERE email='$email' OR matric='$matric' OR phone='$phone'");
            if (mysqli_num_rows($check) > 0) {
              echo '<div class="brand-alert" style="display:block; background: #ffcccc; color: #cc0000;">Error: Email, Matric, or Phone already exists!</div>';
            } else {
              // Validate and process the form data
              if (move_uploaded_file($_FILES["passport"]["tmp_name"], $target)) {
                $sql = "INSERT INTO students (uin, fullname, email, phone, department, `level`, matric, passport, `password`, `status`) VALUES ('$uin', '$fname', '$email', '$phone', '$department', '$level', '$matric', '$passport', PASSWORD('$password'), 'Active')";
                if (mysqli_query($conn, $sql)) {
                  echo '<div class="brand-alert btn-success" style="display:block; background: #28a745; color: #fff;">Registration successful! You can now <a href="login.php" style="color: #fff; text-decoration: underline;">login</a>.</div>';
                } else {
                  echo '<div class="brand-alert" style="display:block; background: #ffcccc; color: #cc0000;">Error: ' . mysqli_error($conn) . '</div>';
                }
              } else {
                echo '<div class="brand-alert" style="display:block; background: #ffcccc; color: #cc0000;">Error uploading passport image.</div>';
              }
            }
          }
        ?>

        <!-- Step 1 -->
        <div id="step1">
          <!-- UIN -->
           <input type="hidden" name="uin" value="<?php echo $ID; ?>">
          <!-- Full Name -->
          <div class="mb-3">
            <label for="fullname" class="form-label">Full Name</label>
            <input type="text" name="fullname" class="form-control" id="fullname" placeholder="Enter your full name"
              required>
          </div>
          <!-- Email -->
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
          </div>
          <!-- Phone Number -->
          <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" id="phone" placeholder="Enter your Phone Number"
              required>
          </div>
          <!-- Department -->
          <div class="mb-3">
            <label for="department" class="form-label">Department</label>
            <input type="text" name="department" class="form-control" id="department" placeholder="Enter your Department"
              required>
          </div>
          <!-- Show Next -->
          <div class="mb-3">
            <button type="button" class="btn btn-brand w-100" onclick="showStep(2)">Next</button>
          </div>
        </div>
        <!-- Step 2 -->
        <div id="step2" class="hidden">
          <!-- Show Previous -->
           <h2 onclick="showStep(1)" style="cursor: pointer">&larr;</h2>
          <!-- Level -->
          <div class="mb-3">
            <label for="level" class="form-label">Level</label>
            <input type="text" name="level" class="form-control" id="level" placeholder="Enter your Level"
              required>
          </div>
          <!-- Matric -->
          <div class="mb-3">
            <label for="matric" class="form-label">Matric</label>
            <input type="text" name="matric" class="form-control" id="matric" placeholder="Enter your matric" required>
          </div>
          <!-- Passport -->
          <div class="mb-3">
            <label for="passport" class="form-label">Passport</label>
            <input type="file" name="passport" class="form-control" id="passport" accept="image/.jpg,.jpeg,.png,.JPG,.JPEG,.PNG" required>
          </div>
          <!-- Password -->
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Create a password"
              required>
          </div>
          <!-- Submit -->
        <button type="submit" name="submit" class="btn btn-brand w-100" onclick="return confirm('Are you sure you want to submit this form?')">Sign Up</button>
        </div>
        <p class="mt-3 text-center">Already have an account? <a href="login.php">Login here</a></p>
      </form>
    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Sign Up Script -->
  <script>
    function showStep(step) {
    const fullname = document.getElementById('fullname').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const department = document.getElementById('department').value;

      if (!fullname || !email || !phone || !department) {
        alert('Please fill in all fields!');
        return false;
      } else {
        document.getElementById('step1').classList.toggle('hidden', step !== 1);
        document.getElementById('step2').classList.toggle('hidden', step !== 2);
      }
    }
  </script>

</body>

</html>