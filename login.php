<?php
session_start();
include("db.php");

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";

$result = $conn->query($sql);

if($result->num_rows > 0)
    {
        $row =$result->fetch_assoc();

    if(password_verify($password,$row['password']))
        {
            $_SESSION['users'] = $row['name'];

            header("Location:index.php");
        }
    else 
        {
            echo "Wrong Password";
        }
    }
    else 
        {
            echo "User not Found";
        }
        
        ?>