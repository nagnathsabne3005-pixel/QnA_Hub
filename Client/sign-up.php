<div class="container">
    <h1 class="heading signup">Sign Up</h1>
    <form method="post" action="./server/requests.php">
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" id="username" placeholder="Enter your username">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="city" class="form-label">City</label>
            <input type="city" name="city" class="form-control" id="city" placeholder="Enter your City">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="email" class="form-label">User Email</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your Email">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="Password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="Password" placeholder="Enter your Password">
        </div>
        <div class="col-6 offset-sm-3">
            <button type="submit" name="signup" class="btn btn-primary">Sign Up</button>
        </div>
        
    </form>
</div>