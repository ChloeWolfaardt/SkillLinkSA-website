<?php
$host = "127.0.0.1";
$dbname = "skilllinksa";
$username = "root";
$password = "";
$port = 3306;
 
$conn = mysqli_connect($host, $username, $password, $dbname, $port);
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>








