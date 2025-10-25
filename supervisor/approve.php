<?php
    include("db_conn.php");

    if (isset($_REQUEST["id"])) {
        $sql = "SELECT * FROM logbooks WHERE id = '$_REQUEST[id]'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);
?>

<?php
    $sql = "UPDATE logbooks SET status='Approved' WHERE id = '$_REQUEST[id]'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "<script>alert('Logbook approved successfully.'); window.location.href='logbooks.php?matric=".$row['matric']."';</script>";
    } else {
        echo "<script>alert('Error approving logbook.'); window.location.href='logbooks.php?matric=".$row['matric']."';</script>";
    }
    mysqli_close($conn);
    }
?>