<?php
include("db.php");

$name = $_POST['name'];
$email =  $_POST['email'];
$phone = $_POST['phone'];
$password = password_hash($_POST ['password'],PASSWORD_DEFAULT);

$sql = "INSERT INTO users(name,email,phone,password)VALUES('$name','$email','$phone','password')";

if($conn->query($sql))
    {
        echo "Account created Successfully <br>";
        echo "<a href='index.php'>Login NOW</a>";
    }
else
    {
        echo "ERROR :".$conn->error;
    }

?>