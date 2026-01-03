<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "student_portal";

// Connect using system MySQL socket
$conn = mysqli_connect($host, $username, $password, $database, 3306, "/var/run/mysqld/mysqld.sock");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
