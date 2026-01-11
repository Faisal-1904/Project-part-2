<?php
$host = "localhost";
$user = "root";
$pwd  = "";
$sql_db = "ctrlaltelite";

$conn = mysqli_connect($host, $user, $pwd, $sql_db);

if (!$conn) {
    die("Database connection failed");
}
?>
