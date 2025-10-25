<?php
include("db_conn.php");

if (isset($_REQUEST["matric"])) {
    $query = "SELECT * FROM students WHERE matric = '$_REQUEST[matric]'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_array($result);
}
?>

<?php
    $query = "";
?>