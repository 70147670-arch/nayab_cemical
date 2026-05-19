<?php

$host = "sql303.infinityfree.com";
$user = "if0_41966200";
$password = "aTED83QRKY1j7W";
$database = "if0_41966200_XXX";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if(!$conn){

    die("Database Connection Failed");

}

?>