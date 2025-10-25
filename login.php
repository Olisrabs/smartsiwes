<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Digital Logbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Smart Digital Logbook</a>
  </div>
</nav>

<!-- Login Options Section -->
<section class="min-vh-100 d-flex align-items-center bg-light">
  <div class="container text-center">
    <h2 class="mb-4">Choose Your Login Type</h2>
    <p class="mb-5">Please select whether you are a student or a supervisor to log in.</p>
    <div class="d-flex justify-content-center gap-3">
      <a href="student/login.php" class="btn btn-brand btn-lg">Student Login</a>
      <a href="supervisor/login.php" class="btn btn-outline-dark btn-lg">Supervisor Login</a>
    </div>
  </div>
</section>
<section>
  <div class="container">
    
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
  <p class="mb-0">&copy; 2025 Smart Digital Logbook | All Rights Reserved</p>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
