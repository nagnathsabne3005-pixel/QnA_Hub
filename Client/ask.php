<div class="container">
    <h1 class="heading login">Ask a Question </h1>
    <form action="./Server/requests.php" method="post">
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" id="title" placeholder="Enter your Question">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="description" class="form-label">Description</label>
            <input type="description" name="description" class="form-control" id="description" placeholder="Description...">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="category" class="form-label">Category</label>
            <select class="form-control" name="category" id="category">
                <option value="">College</option>
                <option value="">Coding</option>
                <option value="">Science</option>
                <option value="">Creative</option>
            </select>
        </div>
        <div class="col-6 offset-sm-3">
            <button type="submit" name="login" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>