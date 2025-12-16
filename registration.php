<?php  include "includes/db.php"; ?>
 <?php  include "includes/header.php"; ?>


<?php

if(isset($_REQUEST['submit'])){
    $user_firstname = htmlspecialchars($_REQUEST['user_firstname']);
    $user_lastname = htmlspecialchars($_REQUEST['user_lastname']);
    $username = htmlspecialchars($_REQUEST['username']);
    $email    = htmlspecialchars($_REQUEST['email']);
    $password = htmlspecialchars($_REQUEST['password']);

    if(!empty($username) && !empty($email) && !empty($password) && !empty($user_firstname) && !empty($user_lastname)){  

        $user_firstname = mysqli_real_escape_string($connection, $user_firstname);
        $user_lastname = mysqli_real_escape_string($connection, $user_lastname);
        $username = mysqli_real_escape_string($connection, $username);
        $email    = mysqli_real_escape_string($connection, $email);
        $password = mysqli_real_escape_string($connection, $password);

        $query = "SELECT randSalt FROM users";
        $select_randsalt_query = mysqli_query($connection,$query);

        if(!$select_randsalt_query){
            die("QUERY FAILED " . mysqli_error($connection));
        }

        $selt_row = mysqli_fetch_assoc($select_randsalt_query);
        $selt = $selt_row['randSalt'];
        $password = crypt($password, $selt);

        $query = "INSERT INTO users (user_firstname, user_lastname, username, user_email, user_password, user_image, user_role, user_date) ";
        $query .= "VALUES ('{$user_firstname}','{$user_lastname}','{$username}','{$email}','{$password}','', 'subscriber', now() ) ";

        $register_user_query = mysqli_query($connection,$query);

        if(!$register_user_query){
            die("QUERY FAILED " . mysqli_error($connection) . " " . mysqli_errno($connection));
        }else{
            $message = "Your Registration has been Submitted :) ...";
            $style = "color:#0fb115;";
        }

    }else if(empty($username) && empty($email) && empty($password) && empty($user_firstname) && empty($user_lastname)){
        $message = "Fields Cannot be empty :( ...";
        $style = "color:red;";
    }else if(empty($user_firstname)){
        $message = "Plese Ente Your First Name.";
        $style = "color:#9f254e;";
    }else if(empty($user_lastname)){
        $message = "Plese Ente Your Last Name.";
        $style = "color:#9f254e;";
    }else if(empty($username)){
        $message = "Plese Ente Your Username.";
        $style = "color:#dd8401;";
    }else if(empty($email)){
        $message = "Plese Ente Your Emali.";
        $style = "color:#dd8401;";
    }else if(empty($password)){
        $message = "Plese Ente Your Password.";
        $style = "color:red;";
    }
        
        
}else{
    $message = "";
}

?>


    <!-- Navigation -->
    
    <?php  include "includes/navigation.php"; ?>
    
 
    <!-- Page Content -->
    <div class="container">
    
<section id="login">
    <div class="container">
        <div class="row">
            <div class="col-xs-6 col-xs-offset-3">
                <div class="form-wrap">
                <h1>Register</h1>
                    <form role="form" action="registration.php" method="post" id="login-form" autocomplete="off">
                        <h5 class="text-center" style="<?php echo $style; ?>"><?php echo $message; ?></h5>
                        <div class="form-group">
                            <label for="firstname" class="sr-only">firstname</label>
                            <input type="text" name="user_firstname" id="username" class="form-control" placeholder="Enter Your First Name">
                            
                        </div>

                        <div class="form-group">
                            <label for="lastname" class="sr-only">lastname</label>
                            <input type="text" name="user_lastname" id="username" class="form-control" placeholder="Enter Last Name">
                        </div>

                        <div class="form-group">
                            <label for="username" class="sr-only">username</label>
                            <input type="text" name="username" id="username" class="form-control" placeholder="Enter Desired Username">
                        </div>

                         <div class="form-group">
                            <label for="email" class="sr-only">Email</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="somebody@example.com">
                        </div>

                         <div class="form-group">
                            <label for="password" class="sr-only">Password</label>
                            <input type="password" name="password" id="key" class="form-control" placeholder="Password">
                        </div>
                
                        <input type="submit" name="submit" id="btn-login" class="btn btn-custom btn-lg btn-block" value="Register">
                    </form>
                 
                </div>
            </div> <!-- /.col-xs-12 -->
        </div> <!-- /.row -->
    </div> <!-- /.container -->
</section>


        <hr>



<?php include "includes/footer.php";?>
