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

                    





<form action="" method="post" enctype="multipart/form-data">

<?php

// UPDATE USER DATA...
if(isset($_POST['update_profile'])){
    $update_profile_user = $_SESSION['username'];

    $user_firstname = $_POST['user_firstname'];
    $user_lastname = $_POST['user_lastname'];
    $user_role = $_POST['user_role'];   
    $username = $_POST['username'];
    $user_password =$_POST['user_password'];
    $user_email = $_POST['user_email'];

    // $post_image = $_FILES['image']['name'];
    // $post_image_temp = $_FILES['image']['tmp_name'];
    // move_uploaded_file($post_image_temp,"../images/{$post_image}");


    $query = "UPDATE users SET ";
    $query .= "user_firstname = '{$user_firstname}', ";
    $query .= "user_lastname = '{$user_lastname}', ";
    $query .= "user_role = '{$user_role}', ";
    $query .= "username = '{$username}', ";
    $query .= "user_password = '{$user_password}', ";
    $query .= "user_email = '{$user_email}' ";
    $query .= "WHERE username = '{$update_profile_user}'";

    $update_user_profile_query = mysqli_query($connection, $query);

    if(!$update_user_profile_query){
        die("QUERY FAILED " . mysqli_error($connection));
    }else{
        echo "User Profile is Updated";
    }
    
}







// SELECT USER DB DATA 
if(isset($_SESSION['username'])){

  $username = $_SESSION['username'];

  $query = "SELECT * FROM users WHERE username = '{$username}' ";
  $select_user_profile_query = mysqli_query($connection,$query);
  $row = mysqli_fetch_assoc($select_user_profile_query);

}


?>   

<div class="form-group">
  <label for="user_firstname">Firstname</label>
  <input type="text" class="form-control" name="user_firstname" id="" placeholder="" value="<?php echo $row['user_firstname']; ?>">
</div>

<div class="form-group">
  <label for="user_lastname">Lastname</label>
  <input type="text" class="form-control" name="user_lastname" id="" placeholder="" value="<?php echo $row['user_lastname']; ?>" >
</div>


<div class="form-group" style="width:40%">
    <label for="role">Select User Role :</label>
    <select class="form-control" name="user_role" id="">
    <option value="<?php echo $row['user_role']; ?>"><?php echo $row['user_role']; ?></option>

    <?php

          if($row['user_role'] == 'admin'){
            echo "<option value='subscriber'>subscriber</option>";
          }else{
            echo "<option value='admin'>admin</option>";
          }
          
    ?>
        
       
    </select>
</div>


<div class="form-group">
  <label for="username">Username</label>
  <input type="text" class="form-control" name="username" id="" placeholder="" value="<?php echo $row['username']; ?>" >
</div>

<div class="form-group">
  <label for="user_passwoed">Password</label>
  <input type="text" class="form-control" name="user_password" id="" placeholder="" value="<?php echo $row['user_password']; ?>" >
</div>


<div class="form-group">
  <label for="user_email">Email</label>
  <input type="text" class="form-control" name="user_email" id="" placeholder="" value="<?php echo $row['user_email']; ?>" >
</div>


<!-- <div class="form-group">
  <label for="image">Post Image</label>
  <input type="file" class="form-control-file" name="image" id="" placeholder="">
  <small id="fileHelpId" class="form-text text-muted">Help text</small>
</div> -->

<div class="form-group">
  <input class="btn btn-primary" type="submit" name="update_profile" value="Update Profile">
</div>

</form>





                        

                        
                        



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
