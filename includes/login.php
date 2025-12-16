<?php include("db.php"); ?>
<?php session_start(); ?>
<?php

if(isset($_POST['login'])){
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    $username = mysqli_real_escape_string($connection, $username);
    $password = mysqli_real_escape_string($connection, $password);
    
    $query = "SELECT * FROM users WHERE username = '{$username}'";
    $select_user_query = mysqli_query($connection,$query);

    if(!$select_user_query){
        die("QUERY FAILED" . mysqli_error($connection));
    }

    // If no user found, set flash message and redirect back
    $redirect_back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';
    if(mysqli_num_rows($select_user_query) < 1){
        $_SESSION['login_message'] = ['text' => 'Invalid username or password.', 'type' => 'danger'];
        header("Location: " . $redirect_back);
        exit;
    }

    $row = mysqli_fetch_assoc($select_user_query);
    $db_user_id = $row['user_id'];
    $db_username = $row['username'];
    $db_user_password = $row['user_password'];
    $db_user_firstname = $row['user_firstname'];
    $db_user_lastname = $row['user_lastname'];
    $db_user_role = $row['user_role'];

    // Verify password: accept modern password_hash() hashes and older crypt() hashes
    $password_ok = false;

    if(password_verify($password, $db_user_password)){
        $password_ok = true;
    } else {
        // fallback for older crypt() hashes stored in DB
        if(crypt($password, $db_user_password) === $db_user_password){
            $password_ok = true;
            // Re-hash the password with password_hash() for future logins
            if(function_exists('password_hash')){
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                if($newHash){
                    $update_sql = "UPDATE users SET user_password = '" . mysqli_real_escape_string($connection, $newHash) . "' WHERE user_id = " . intval($db_user_id);
                    @mysqli_query($connection, $update_sql);
                }
            }
        }
    }

    if(!$password_ok){
        $_SESSION['login_message'] = ['text' => 'Invalid username or password.', 'type' => 'danger'];
        header("Location: " . $redirect_back);
        exit;
    }

    // Successful login: set session and redirect
    $_SESSION["username"] = $db_username;
    $_SESSION["firstname"] = $db_user_firstname;
    $_SESSION["lastname"] = $db_user_lastname;
    $_SESSION["user_role"] = $db_user_role;

    // Set success flash message
    $_SESSION['login_message'] = ['text' => 'Welcome back, ' . $db_user_firstname . '!', 'type' => 'success'];

    // Redirect admin users to admin dashboard, others back to where they came from
    if(isset($db_user_role) && $db_user_role === 'admin'){
        header("Location: ../admin");
    } else {
        header("Location: " . $redirect_back);
    }
    exit;
}



?>