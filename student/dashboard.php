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
  <title>Student Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/menu.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    .present1 {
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
      <h2 class="fw-bold mb-4">Welcome, <span id="userName"><?php echo $session_fullname; ?></span></h2>

      <!-- Progress Tracker -->
      <div class="card mb-4 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Progress Tracker</h5>
          <div class="progress mb-2">
            <div class="progress-bar bg-success" id="progressBar" role="progressbar" style="width: 0%;">0%</div>
          </div>
          <small class="text-muted" id="progressText">0% Completed</small>
        </div>
      </div>

      <!-- Add Logbook Entry -->
      <div class="card mb-4 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Add Daily Activity</h5>
          <form id="logForm" method="post" class="row g-3" enctype="multipart/form-data">
            <?php
            error_reporting(E_ALL);
            $matric = $rows['matric'];
            if (isset($_REQUEST['submit'])) {
              $day = $_REQUEST['day'];
              $week = $_REQUEST['week'];
              $date = $_REQUEST['date'];
              $activity = $_REQUEST['activity'];

              $file = $matric . $_FILES["file"]["name"];
              $target = "../student_files/";
              $target = $target . basename($file);

              // Check for duplicate entry
              $check = "SELECT * FROM logbooks WHERE `day`='$day' AND `week`='$week' AND matric='$matric'";
              $checkrow = mysqli_query($conn, $check) or die(mysqli_error($conn));

              if (mysqli_num_rows($checkrow) > 0) {
                // Duplicate entry found
                echo "<script>alert('Entry for $date on $day of $week already exists.');</script>";
              } else {
                // Process the form data (e.g., save to database)
                if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
                  $query = "INSERT INTO logbooks (matric, `date`, `week`, `day`, activity, `file`, `status`) VALUES ('$matric', '$date', '$week', '$day', '$activity', '$file', 'Pending')";
                  $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
                  if ($result) {
                    echo "<script>alert('Logbook entry added successfully!');</script>";
                  } else {
                    echo "<script>alert('Error adding logbook entry!');</script>";
                  }
                } else {
                  echo "<script>alert('Error uploading attached file!');</script>";
                }
              }
            }
            ?>
            <div class="col-md-3">
              <div>
                <label for="date" class="form-label">Date</label>
                <input type="date" name="date" class="form-control" id="date" required>
              </div>
              <div>
                <label for="week" class="form-label">Week</label>
                <select name="week" id="week" class="form-select" required>
                  <option value="">Select Week</option>
                  <script>
                    for (let i = 1; i <= 24; i++) {
                      document.write(`<option value="Week ${i}">Week ${i}</option>`);
                    }
                  </script>
                </select>
              </div>
              <div>
                <label for="day" class="form-label">Day</label>
                <select name="day" id="day" class="form-select" required>
                  <option value="">Select day</option>
                  <script>
                    for (let i = 1; i <= 6; i++) {
                      document.write(`<option value="Day ${i}">Day ${i}</option>`);
                    }
                  </script>
                </select>
              </div>
            </div>
            <div class="col-md-9">
              <label for="activity" class="form-label">Activity</label>
              <textarea class="form-control" name="activity" id="activity" rows="3" placeholder="Enter activity details"
                required></textarea>
              <div class="mt-2">
                <label for="fileUpload" class="form-label">Attach File (optional)</label>
                <input type="file" name="file" class="form-control" id="fileUpload">
              </div>
            </div>
            <div class="col-12">
              <button type="submit" name="submit" class="btn btn-brand">Submit Entry</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Logbook Table -->
      <div class="card shadow-sm">
        <div class="card-body table-responsive">
          <h5 class="card-title">Submitted Logbook Entries</h5>
          <table class="table table-bordered table-hover " id="logTable">
            <thead class="table-light">
              <tr>
                <th style="width: 20%;">Date</th>
                <th style="width: 15%;">Week</th>
                <th style="width: 15%;">Day</th>
                <th style="max-width: 40%;">Activity</th>
                <th style="width: 10%;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT * FROM logbooks WHERE matric='$matric' ORDER BY id DESC";
              $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
              while ($rows = mysqli_fetch_array($result)) {
                ?>
                <tr>
                  <td><?php echo $rows['date']; ?></td>
                  <td><?php echo $rows['week']; ?></td>
                  <td><?php echo $rows['day']; ?></td>
                  <td style="max-width: 40%;"><textarea class="col-12 border-0" style="height: 100%;" name="activity[]" id="activity<?php echo $rows['id']; ?>" rows="3" readonly><?php echo $rows['activity']; ?></textarea></td>
                  <td>
                    <div class="dropdown">
                      <button class="btn btn-sm btn-success " type="button"
                        id="dropdownMenuButton<?php echo $rows['id']; ?>" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots"></i>
                      </button>
                      <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton<?php echo $rows['id']; ?>">

                        <!-- View File -->
                        <?php if (!empty($rows['file'])) { ?>
                          <li>
                            <a class="dropdown-item" href="../student_files/<?php echo $rows['file']; ?>" target="_blank">
                              <i class="bi bi-eye"></i> View File
                            </a>
                          </li>
                        <?php } else { ?>
                          <li>
                            <span class="dropdown-item text-muted"><i class="bi bi-eye-slash"></i> No File</span>
                          </li>
                        <?php } ?>

                        <!-- Edit Log -->
                        <li>
                          <a class="dropdown-item" href="edit_log.php?id=<?php echo $rows['id']; ?>">
                            <i class="bi bi-pencil-square"></i> Edit Log
                          </a>
                        </li>

                        <!-- Delete Log -->
                        <li>
                          <a class="dropdown-item text-danger" href="delete.php?id=<?php echo $rows['id']; ?>"
                            onclick="return confirm('Are you sure you want to delete this log?');">
                            <i class="bi bi-trash"></i> Delete Log
                          </a>
                        </li>

                      </ul>
                    </div>
                  </td>

                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
</body >
</html >