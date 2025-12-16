
<?php

if(isset($_POST['create_user'])){

    $user_firstname = $_POST['user_firstname'];
    $user_lastname = $_POST['user_lastname'];
    $user_role = $_POST['user_role'];   
    $username = $_POST['username'];
    $user_password =$_POST['user_password'];
    $user_email = $_POST['user_email'];

    // $post_image = $_FILES['image']['name'];
    // $post_image_temp = $_FILES['image']['tmp_name'];
    // move_uploaded_file($post_image_temp,"../images/{$post_image}");


    $query = "INSERT INTO users (user_firstname, user_lastname, user_role, username, user_password, user_email,user_date) ";

    $query .= "VALUES ('{$user_firstname}','{$user_lastname}','{$user_role}','{$username}','{$user_password}','{$user_email}', now() )";

    $create_user_query = mysqli_query($connection, $query);

    if(!$create_user_query){
        die("QUERY FAILED " . mysqli_error($connection));
    }else{
        echo "User created: " . "<a href='users.php'>View Users</a>";
    }
    
}

?>


<form action="" method="post" enctype="multipart/form-data">


<div class="form-group">
  <label for="user_firstname">Firstname</label>
  <input type="text" class="form-control" name="user_firstname" id="" placeholder="">
</div>

<div class="form-group">
  <label for="user_lastname">Lastname</label>
  <input type="text" class="form-control" name="user_lastname" id="" placeholder="">
</div>


<div class="form-group" style="width:40%">
    <label for="role">Select User Role :</label>
    <select class="form-control" name="user_role" id="">
        <option value="subscriber">Select</option>
    <?php
        // $query = "SELECT * FROM users ";
        // $select_role = mysqli_query($connection,$query);

        // while ($row = mysqli_fetch_assoc($select_role)) {
        //     $user_id = $row['user_id'];
        //     $user_role = $row['user_role'];
            
        //     echo "<option value='{$user_id}'>{$user_role}</option>";   
        // }
    ?>
        <option value='admin'>Admin</option>
        <option value='subscriber'>Subscriber</option>
    </select>
</div>


<div class="form-group">
  <label for="username">Username</label>
  <input type="text" class="form-control" name="username" id="" placeholder="">
</div>

<div class="form-group">
  <label for="user_passwoed">Password</label>
  <input type="text" class="form-control" name="user_password" id="" placeholder="">
</div>


<div class="form-group">
  <label for="user_email">Email</label>
  <input type="text" class="form-control" name="user_email" id="" placeholder="">
</div>


<!-- <div class="form-group">
  <label for="image">Post Image</label>
  <input type="file" class="form-control-file" name="image" id="" placeholder="">
  <small id="fileHelpId" class="form-text text-muted">Help text</small>
</div> -->

<div class="form-group">
  <input class="btn btn-primary" type="submit" name="create_user" value="Add User">
</div>

</form>
