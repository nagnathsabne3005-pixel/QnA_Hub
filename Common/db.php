<?php
$host = "localhost";
$username = "root";
$password = null;
$database = "qna_hub";

$conn = new mysqli($host, $username, $password, $database);

if($conn->connect_error){
    die("Not connected with database.", $conn->connect_error);
}
?>