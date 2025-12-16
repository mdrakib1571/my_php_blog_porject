<?php if(session_status() == PHP_SESSION_NONE) session_start(); ?>
<div class="col-md-4">



<!-- Blog Search Well -->
<div class="well">
    <h4>Blog Search</h4>
    <!-- search form -->
    <form action="search.php" method="post">
        <div class="input-group">
            <input name="search" type="text" class="form-control">
            <span class="input-group-btn">
                <button name="submit" class="btn btn-default" type="submit`">
                    <span class="glyphicon glyphicon-search"></span>
            </button>
            </span>
        </div>
    </form>
    <!-- search form end -->
    <!-- /.input-group -->
</div>




<!-- Blog Search Well -->
<div class="well">
    <h4>Login</h4>
    <!-- login form / status -->
    <?php
        // show flash message if present
        if(isset($_SESSION['login_message'])){
            $msg = $_SESSION['login_message'];
            $type = ($msg['type'] === 'success') ? 'success' : 'danger';
            echo "<div class='alert alert-{$type}' role='alert'>{$msg['text']}</div>";
            unset($_SESSION['login_message']);
        }

        if(isset($_SESSION['username']) && !empty($_SESSION['username'])){
            // logged-in view
            $u = htmlspecialchars($_SESSION['username']);
            $fn = isset($_SESSION['firstname']) ? htmlspecialchars($_SESSION['firstname']) : '';
            echo "<p class='text-muted'>Logged in as <strong>{$fn} ({$u})</strong></p>";
            echo "<p><a href='includes/logout.php' class='btn btn-danger btn-block'>Log out</a></p>";
        } else {
            // login form
            ?>
            <form action="includes/login.php" method="post">
                <div class="form-group">
                    <input name="username" type="text" class="form-control" placeholder="Enter Your Username">
                </div>
                <div class="input-group">
                    <input name="password" type="password" class="form-control" placeholder="Enter Your Password">
                    <span class="input-group-btn">
                        <button name="login" class="btn btn-success" type="submit">Submit</button>
                    </span>
                </div>
            </form>
            <?php
        }
    ?>
    <!-- login form end -->
    <!-- /.input-group -->
</div>





<!-- Blog Categories Well -->
<div class="well">
    <h4>Blog Categories</h4>
    <div class="row">
        <div class="col-lg-6">
            <ul class="list-unstyled">
                <?php
                    $query = "SELECT * FROM categories LIMIT 10 ";
                    $select_categories_sidebar = mysqli_query($connection,$query);

                    while($row = mysqli_fetch_assoc($select_categories_sidebar)){
                    $cat_title = $row['cat_title'];
                    $cat_id = $row['cat_id'];
                    echo "<li><a href='category.php?category={$cat_title}'>{$cat_title}</a></li>";
                    }
                ?>
            </ul>
        </div>
        <!-- /.col-lg-6 -->
        <div class="col-lg-6">
            <ul class="list-unstyled">
                <li><a href="#">Category Name</a>
                </li>
                <li><a href="#">Category Name</a>
                </li>
                <li><a href="#">Category Name</a>
                </li>
                <li><a href="#">Category Name</a>
                </li>
            </ul>
        </div>
        <!-- /.col-lg-6 -->
    </div>
    <!-- /.row -->
</div>

<!-- Side Widget Well -->
<?php include("includes/widget.php"); ?>

</div>