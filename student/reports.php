<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/menu.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <style>
    .present3 {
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
      <h2 class="fw-bold mb-4">My Reports</h2>

      <!-- Upload Report -->
      <div class="card mb-4 shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Upload Report</h5>
          <form>
            <div class="mb-3">
              <label for="reportFile" class="form-label">Choose Report File</label>
              <input type="file" class="form-control" id="reportFile" required>
            </div>
            <button type="submit" class="btn btn-brand">Upload</button>
          </form>
        </div>
      </div>

      <!-- Report History -->
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Submitted Reports</h5>
          <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between align-items-center">
              First Report <span class="badge bg-success">Approved</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              Mid-Term Report <span class="badge bg-warning text-dark">Pending</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</body>

</html>