<?php

$host = "localhost";
$user = "root";
$password = "msjeev5359";
$database = "EMPLOYEE_MANAGEMENT";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if(!$conn){
    die("Connection Failed");
}

?>