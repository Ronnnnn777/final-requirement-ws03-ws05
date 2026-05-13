<?php
// -- db_conn.php --

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "gadget_inventory";

$conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
