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
  <title>Supervisor - Logbooks</title>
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

    .dashboard-header {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      margin-bottom: 20px;
    }

    .present3 {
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
      <div class="dashboard-header d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-0">Submitted Logbook Entries</h2>
        <span id="welcomeUser" class="fw-bold text-primary"></span>
      </div>

      <!-- Logbooks table -->
      <div class="card shadow-sm">
        <div class="card-body table-responsive">
          <?php
            $sql = "SELECT * FROM students WHERE matric='$_REQUEST[matric]'";
            $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
            while($row = mysqli_fetch_array($result)) {
          ?>
          <h5 class="card-title"><?php echo $row['fullname']; ?> Logbook Entries</h5>
          <?php } ?>
          <table class="table table-bordered table-hover " id="logTable">
            <thead class="table-light">
              <tr>
                <th style="width: 20%;">Date</th>
                <th style="width: 15%;">Week</th>
                <th style="width: 15%;">Day</th>
                <th style="max-width: 40%;">Activity</th>
                <th style="max-width: 40%;">Status</th>
                <th style="width: 10%;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if (isset($_REQUEST["matric"])) {
                $sql = "SELECT * FROM logbooks WHERE matric='$_REQUEST[matric]'";
                $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
                while ($rows = mysqli_fetch_array($result)) {


                  ?>
                  <tr>
                    <td><?php echo $rows['date']; ?></td>
                    <td><?php echo $rows['week']; ?></td>
                    <td><?php echo $rows['day']; ?></td>
                    <td style="max-width: 40%;"><textarea class="col-12 border-0" style="height: 100%;" name="activity[]"
                        id="activity<?php echo $rows['id']; ?>" rows="3"
                        readonly><?php echo $rows['activity']; ?></textarea></td>
                    <td>
                      <?php
                      if ($rows['status'] == "Approved") {
                        echo "<span class='badge bg-success'>Approved</span>";
                      } else if ($rows["status"] == "Pending") {
                        echo "<span class='badge bg-warning'>Pending</span>";
                      } else {
                        echo "<span class='badge bg-danger'>Rejected</span>";
                      }
                      ?>
                    </td>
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

                          <!-- Approve Log -->
                          <li>
                            <a class="dropdown-item" onclick="return confirm('Are you sure you want to approve this log?');" href="approve.php?id=<?php echo $rows['id']; ?>">
                              <i class="bi bi-check-square"></i> Approve Log
                            </a>
                          </li>

                          <!-- Reject Log -->
                          <li>
                            <a class="dropdown-item" onclick="return confirm('Are you sure you want to reject this log?');" href="reject.php?id=<?php echo $rows['id']; ?>">
                              <i class="bi bi-x-square"></i> Reject Log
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
                <?php }
              } ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal -->
      <div class="modal fade" id="logbookModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
          <div class="modal-content">
            <div class="modal-header">
              <h5 id="modalTitle" class="modal-title">Student Logbook</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div id="studentInfo" class="mb-3"></div>
              <table class="table">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Activity</th>
                    <th>Status</th>
                    <th>Supervisor Feedback</th>
                  </tr>
                </thead>
                <tbody id="modalEntries"></tbody>
              </table>
            </div>
            <div class="modal-footer">
              <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button class="btn btn-primary" id="saveFeedback">Save Feedback</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    crossorigin="anonymous"></script>
</body>

</html>