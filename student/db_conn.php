<?php
// database connection: username, password, database name
  $conn = new mysqli("localhost", "smartsiwes", "smartsiwes@25", "smartsiwes_db");
  if (mysqli_connect_errno()) {
    printf("Connect failed: %s\n", mysqli_connect_error());
    exit();
  }
?>