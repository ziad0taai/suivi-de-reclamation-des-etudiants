<?php

include "config.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";

$result = $conn->query($sql);

if($result->num_rows > 0){

    $row = $result->fetch_assoc();

    if($row['student_type'] == "interne"){
        header("Location: interne.html");
    }else{
        header("Location: externe.html");
    }

}else{

    echo "Email ou mot de passe incorrect";

}

$conn->close();

?>