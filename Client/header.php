<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
        <img src="./Public/QnA-Hub-Education-Logo.png" alt="QnA Hub Logo">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="./">Home</a>
        </li>
        <?php
        if(!empty($_SESSION['user']['username'])){ ?>
          <li class="nav-item">
            <a class="nav-link" href="./Server/requests.php?logout=true">Logout</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="?ask=true">Ask a Question </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="?u-id=<?php echo $_SESSION['user']['user_id'] ?>">My Questions </a>
          </li>
        <?php }?>
        <?php
        if(empty($_SESSION['user']['username'])){ ?>
          <li class="nav-item">
          <a class="nav-link" href="?login=true">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?signup=true">Sign Up</a>
        </li>
        <?php }?>
        <li class="nav-item">
          <a class="nav-link" href="#">Category</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?latest=true">Latest Questions</a>
        </li>
      </ul>
      <form class="d-flex" action="">
        <input class="form-control me-2" type="search" name="search" placeholder="Search Questions" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>