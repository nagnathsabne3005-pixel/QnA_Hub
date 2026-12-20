<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QnA Hub</title>
    <?php include('./Client/commonFiles.php'); ?>
</head>
<body>
    <?php 
        include('./Client/header.php');

        if (isset($_GET['signup'])) {
            include('./Client/sign-up.php'); 
        }
        elseif (isset($_GET['login'])) {
            include('./Client/login.php'); 
        }
        else {
            # code...
        }
    ?>
</body>
</html>