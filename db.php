<?php

$host_name = "localhost";
$db_name = "periodic_table";
$user_name = "root";
$password = "";

$connection = new mysqli($host_name, $user_name, $password, $db_name);

if ($connection->connect_error) {
    die("Connection failed:" . $connection->connect_error);
}
//calculate number of proton and nutron also check that how many electron in valance shell and how many shell this elecmnt hain 
