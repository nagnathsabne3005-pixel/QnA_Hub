<div class="container">
    <h1 class="heading login">Login</h1>
    <form action="./Server/requests.php" method="post">
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="email" class="form-label">User Email</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your Email">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="Password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="Password" placeholder="Enter your Password">
        </div>
        <div class="col-6 offset-sm-3">
            <button type="submit" name="login" class="btn btn-primary">Login</button>
        </div>
    </form>
</div>