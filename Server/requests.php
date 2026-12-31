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
        $_SESSION["user"] = ["username"=>$username, "email"=>$email, "user_id"=>$user->insert_id];
        $_SESSION['alert'] = [
            'icon' => 'success',
            'title' => 'Welcome..',
            'text' => 'User registered!'
        ];
        header("Location: /QnA_Hub");
    }else{
        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'Oops...',
            'text' => 'Something went wrong!'
        ];

        header("Location: /QnA_Hub");
    }
}
elseif(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "select * from `users` where email = '$email' and password = '$password'";
    $result = $conn->query($query);
    $user_id = 0;
    if($result->num_rows == 1){
        foreach($result as $row){
            $username = $row['username'];
            $user_id = $row['id'];
        }
        $_SESSION["user"] = ["username"=>$username, "email"=>$email, "user_id"=>$user_id];
        header("Location: /QnA_Hub");
    }
    else{
        $_SESSION['alert'] = [
            'icon' => 'error',
            'title' => 'Oops...',
            'text' => 'Invalid email or password!'
        ];

        header("Location: /QnA_Hub");
        
    }
}
elseif(isset($_GET['logout'])){
    session_unset();
    header("Location: /QnA_Hub");
}
elseif(isset($_POST['ask'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $category_id = $_POST['category'];
    $user_id = $_SESSION['user']['user_id'];

    $question = $conn->prepare("INSERT INTO `questions` (`id`, `title`, `description`, `category_id`, `user_id`) VALUES (NULL, '$title', '$description', '$category_id', '$user_id');");
    
    $result = $question->execute();

    if($result){
        header("Location: /QnA_Hub");
    }else{
        echo "An error occurred.";
    }
}
elseif(isset($_POST['answer'])){
    $answer = $_POST['answer'];
    $question_id = $_POST['question_id'];
    $user_id = $_SESSION['user']['user_id'];

    $query = $conn->prepare("INSERT INTO `answers` (`id`, `answer`, `question_id`, `user_id`) VALUES (NULL, '$answer', '$question_id', '$user_id');");
    
    $result = $query->execute();

    if($result){
        
        header("Location: /QnA_Hub/?q-id=$question_id");
    }else{
        echo "An error occurred.";
    }
}
elseif(isset($_GET['delete'])){
    $question_id = $_GET['delete'];
    $query = "DELETE FROM questions WHERE id = $question_id";
    $result = $conn->query($query);
    if($result){
        header("Location: /QnA_Hub/?u-id=".$_SESSION['user']['user_id']);
    }else{
        echo "An error occurred.";
    }
}
?>