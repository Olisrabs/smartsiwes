<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Digital Logbook System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" 
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">Smart Digital Logbook</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" 
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button> 
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#Hero">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about">About</a>
          
            <li class="nav-item">
              <a class="nav-link" href="#">ITF Form</a>
            </li>
           
          </ul>
          <a href="login.php" class="btn btn-brand ms-lg-3">Login</a>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section id="Hero" class="min-vh-100 d-flex align-items-center text-center text-white" 
             style="background: linear-gradient(#000000a1,#000000a1), url('images/l.png') center/cover no-repeat;">
      <div class="container">
        <h1 class="display-1 fw-bold text-uppercase">Welcome to Digital SIWES Logbook</h1>
        <h5 class="mt-3 mb-4">Digitizing Industrial Training for a Smarter Future</h5>
        <a href="student/login.php" class="btn btn-brand me-2">Student Login</a>
        <a href="supervisor/login.php" class="btn btn-light ms-2">Supervisor Login</a>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-4 mb-lg-0">
            <img src="images/about-logbook.png" alt="Smart SIWES Digital Logbook" class="img-fluid rounded shadow">
          </div>
          <div class="col-lg-6">
            <h2 class="mb-3 text-white">About the Smart Digital Logbook</h2>
            <p class="text-white">
              The Smart Digital Logbook System simplifies the <strong>Students Industrial Work Experience Scheme (SIWES)</strong> 
              by enabling students to log their activities online, supervisors to monitor progress remotely, and 
              institutions to generate instant reports—all in one platform.
            </p>
            <p class="text-white">
              Say goodbye to lost logbooks, delayed feedback, and unnecessary travel for supervision. Our system 
              makes SIWES seamless, secure, and accessible anywhere.
            </p>
          </div>
        </div>
      </div>
    </section>

   

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
      <p class="mb-0">&copy; <script>document.write(new Date().getFullYear())</script> Smart Digital Logbook System | All Rights Reserved</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
