<div class="container">
    <h1 class="heading">Questions</h1>
    <?php
        include('./Common/db.php');
        $query = "select * from questions";
        $result = $conn->query($query);

        foreach($result as $row){
            $title = $row['title'];
            $id = $row['id'];
            echo "<div class='row question-list'>
                    <h4><a href='?q-id=$id'>$title</a></h4>
                </div>";
        }
    ?>
</div>