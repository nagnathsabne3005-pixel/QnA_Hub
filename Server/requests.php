<?php
session_start();
include("../Common/db.php");
if(isset($_POST['signup'])){

    $username = $_POST['username'];
    $city = $_POST['city'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = $conn->prepare("INSERT INTO `users` (`id`, `username`, `city`, `email`, `password`) VALUES (NULL, '$username', '$city', '$email', '$password');");
    
    $result = $user->execute();

    if($result){
        $_SESSION["user"] = ["username"=>$username, "email"=>$email];
        header("Location: /QnA_Hub");
    }else{
        echo "New user not registered.";
    }
}
?>