<?php 
$host = "localhost";
$users = "root";
$password = "";
$dbname = "zomato_clone";

$conn = new mysqli($host,$users,$password,$dbname);

if($conn->connect_error){
    die("connection failed : ".$conn->connect_error);
}

?> 