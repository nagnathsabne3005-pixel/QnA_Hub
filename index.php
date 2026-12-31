<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QnA Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <?php include('./Client/commonFiles.php'); ?>
</head>
<body>
    <?php
        session_start();
        include('./Client/header.php');

        if (isset($_GET['signup']) && empty($_SESSION['user']['username'])) {
            include('./Client/sign-up.php');
        }
        elseif (isset($_GET['login'])) {
            include('./Client/login.php'); 
        }
        elseif (isset($_GET['ask'])) {
            include('./Client/ask.php'); 
        }
        elseif (isset($_GET['q-id'])) {
            $qid = $_GET['q-id'];
            include('./Client/question-details.php'); 
        }
        elseif (isset($_GET['c-id'])) {
            $cid = $_GET['c-id'];
            include('./Client/questions.php');
        }
        elseif (isset($_GET['u-id'])) {
            $uid = $_GET['u-id'];
            include('./Client/questions.php'); 
        }
        elseif (isset($_GET['latest'])) {
            include('./Client/questions.php'); 
        }
        elseif (isset($_GET['search'])){
            $search = $_GET['search'];
            include('./Client/questions.php');
        }
        elseif(isset($_SESSION['alert'])){
            $alert = $_SESSION['alert'];
            unset($_SESSION['alert']);
    ?>
        <script>
            Swal.fire({
                icon: <?php echo json_encode($alert['icon']); ?>,
                title: <?php echo json_encode($alert['title']); ?>,
                text: <?php echo json_encode($alert['text']); ?>,
            });
        </script>
    <?php
        include('./Client/questions.php');
        }
        else{
            include('./Client/questions.php');
        }
    ?>
</body>
</html>