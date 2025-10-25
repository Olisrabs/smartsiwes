<?php
    include("db_conn.php");

    if (isset($_REQUEST["id"])) {
        $sql = "SELECT * FROM logbooks WHERE id = '$_REQUEST[id]'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);
    
?>

<?php
    $sql = "DELETE FROM logbooks WHERE id = '$_REQUEST[id]'";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Logbook entry deleted successfully'); window.location.href='dashboard.php';</script>";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
    mysqli_close($conn);
}
?>