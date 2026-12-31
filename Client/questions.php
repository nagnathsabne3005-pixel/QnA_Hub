<div class="container">
    <div class="row">
        <div class="col-8">
            <h1 class="heading">Questions</h1>
            <?php
            include('./Common/db.php');
            if (isset($_GET['c-id'])) {
                $query = "select * from questions where category_id = $cid";
            }
            elseif (isset($_GET['u-id'])) {
                $query = "select * from questions where user_id = $uid";
            }
            elseif (isset($_GET['latest'])) {
                $query = "select * from questions order by id desc";
            }
            elseif (isset($_GET['search'])) {
                $query = "select * from questions where title LIKE '%$search%'";
            }
            else{
                $query = "select * from questions";
            }
            
            $result = $conn->query($query);

            foreach ($result as $row) {
                $title = ucfirst($row['title']);
                $id = $row['id'];
                echo "<div class='row question-list'>
                            <h4 class='my-question'><a href='?q-id=$id'>$title</a>";
                echo (isset($_GET['u-id']))?"<a href='./Server/requests.php?delete=$uid'>Delete</a>":NULL;
                echo "</h4></div>";
                            
            }
            ?>
        </div>
        <div class="col-4">
            <?php
            include('categoryList.php');

            ?>
        </div>
    </div>
</div>