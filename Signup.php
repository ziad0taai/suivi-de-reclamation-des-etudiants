<?php

include "config.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$type = $_POST['student_type'];

$sql = "INSERT INTO users(username,email,password,student_type)

VALUES('$username','$email','$password','$type')";

if($conn->query($sql)){

echo "Account created successfully";

header("Location: login.html");

}
else{

echo "Error : ".$conn->error;

}

?>