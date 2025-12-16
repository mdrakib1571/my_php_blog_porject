<?php include("includes/admin_header.php"); ?>

    <div id="wrapper">

        <!-- Navigation -->
        <?php include("includes/admin_navigation.php"); ?>

        <div id="page-wrapper">

            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Welcome To Admin
                            <small><?php if(isset($_SESSION['username'])){echo $_SESSION["username"];} ?></small>
                        </h1>

                        <div class="col-xs-6">

                            <?php insert_categories(); ?>

                                <!-- CREATE CATEGORY FORM -->
                                <form action="" method="post">
                                    <div class="form-group">
                                        <label for="cat-title">Category Name</label>
                                        <input class="form-control" type="text" name="cat_title">
                                    </div>
                                    <div class="form-group">
                                        <input class="btn btn-primary" type="submit" name="submit" value="Add Category">
                                    </div>
                                </form>
                                <!-- CREATE CATEGORY FORM End -->

                                <!-- UPDATE CATEGORY FORM -->
                                <?php update_categories(); ?>
                                <!-- UPDATE CATEGORY FORM End-->

                        </div>
                        <div class="col-xs-6">

                            <!-- Categories Table  -->
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Category Title</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        <?php find_all_categories(); ?>
                                        <?php delete_categories(); deleted_message(); ?> 
                                </tbody>
                            </table>
                            <!-- Categories Table End -->
                        </div>



                    </div>
                </div>
                <!-- /.row -->

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->
<?php include("includes/admin_footer.php")?>
