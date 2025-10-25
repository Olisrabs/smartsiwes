<?php
session_start();
include('db_conn.php');

// 🔐 Session Timeout: 20 minutes (1200 seconds)
$timeout_duration = 1200;

// Capture the current page URL for redirect after login
$current_url = $_SERVER['REQUEST_URI'];

// ⏰ Handle session timeout
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    $_SESSION['redirect_after_login'] = $current_url;
    session_unset();
    session_destroy();
    echo "<script>
        alert('Session expired due to inactivity. Please log in again.');
        window.location.href = 'login.php';
    </script>";
    exit();
}

// ⏳ Update last activity time
$_SESSION['LAST_ACTIVITY'] = time();

// 🚫 Redirect if not logged in
if (!isset($_SESSION['email'])) {
    $_SESSION['redirect_after_login'] = $current_url;
    header("Location: login.php");
    exit();
}

// 🔄 Assign session variables
$supervisor_email = $_SESSION['email'];
$supervisor_role = $_SESSION['role'];

// ✅ Fetch user details from the database
$query = "SELECT * FROM supervisors WHERE email = ? AND role = ? AND status = 'Active'";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $supervisor_email, $supervisor_role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // ✅ Assign session data
        $session_supervisor_uin   = $row['uin'];
        $session_fullname         = $row['fullname'];
        $session_email            = $row['email'];
        $session_phone            = $row['phone'];
        $session_status           = $row['status'];
        $session_role             = $row['role'];
    } else {
        echo "<script>
            alert('Unauthorized access or inactive account.');
            window.location.href = 'login.php';
        </script>";
        exit();
    }
} else {
    echo "Error preparing query.";
    exit();
}


?>
