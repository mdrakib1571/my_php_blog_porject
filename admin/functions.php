<?php

// ======================= USER ONLINE ============================

function users_online(){
    global $connection;
    $session = session_id();
    $time = time();
    $time_out_in_seconds = 30;
    $time_out = $time - $time_out_in_seconds;

    $query = "SELECT * FROM users_online WHERE session = '{$session}' ";
    $send_query = mysqli_query($connection, $query);
    $count = mysqli_num_rows($send_query);

    if($count == NULL){
        $query = "INSERT INTO users_online(session,time) VALUES('{$session}','{$time}')";
        mysqli_query($connection, $query);

    }else{
        $query = "UPDATE users_online SET time = '{$time}' WHERE session = '{$session}' ";
        mysqli_query($connection, $query);

    }
    $query = "SELECT * FROM users_online WHERE time > {$time_out} ";
    $user_online = mysqli_query($connection, $query);

    $count_users = mysqli_num_rows($user_online);
    return $count_users;

}

// ======================= USER ONLINE END ========================


// ========== This Function Is INSERT The Categories on Databases ==========

function insert_categories(){
    global $connection;

    if(isset($_POST['submit'])){
        $cat_title = $_POST['cat_title'];

        if($cat_title == "" || empty($cat_title)){
            echo "<h4 style='color:#c80909;'>This field should not be empty !</h4>";
        }else{
            $query = "INSERT INTO categories(cat_title) ";
            $query .= "VALUE ('{$cat_title}') ";

            $create_category_query = mysqli_query($connection,$query);
            if(!$create_category_query){
                die('QUERY FAILED ' . mysqli_error($connection));
            }
        }
    }
}
// ================================= End ===================================

// ========== This Function Is UPDATE The Categories on Databases ==========

function update_categories(){

    global $connection;

    if(isset($_GET['update'])){
        include("includes/update_category.php");
    }

    if(isset($_GET['update_cat_title'])){
        $update_cat_id = $_GET['id'];
        $update_cat_title = $_GET['update_cat_title'];

        $update_cat_query = "UPDATE categories SET cat_title = ('$update_cat_title') ";
        $update_cat_query .= "WHERE cat_id = $update_cat_id";
        
        $run_update_cat_query = mysqli_query($connection,$update_cat_query);

        if(!$run_update_cat_query){
            die('QUERY FAILED ' . mysqli_error($connection));
        }elseif($run_update_cat_query){
            echo "<div class='alert alert-success'>
            <strong>Category</strong> updated .
          </div>";
        }
    }
}
// ================================= End ===================================

// ========== This Function Is Find The All Categories on Databases ==========

function find_all_categories(){
    // FIND ALL CATEGORIES QUERY

    global $connection;

    $query = "SELECT * FROM categories ";
    $select_categories = mysqli_query($connection,$query);

    while ($row = mysqli_fetch_assoc($select_categories)) {
        $cat_id = $row['cat_id'];
        $cat_title = $row['cat_title'];

        echo "<tr>";
        echo "<td>{$cat_id}</td>";
        echo "<td>{$cat_title}</td>";
        echo "<td><a href='categories.php?delete_category={$cat_id}&delete_cat_title={$cat_title}'>Dlete</a></td>";
        echo "<td><a href='categories.php?update={$cat_id}'>Edit</a></td>";
        echo "</tr>";
    }
}
// ================================= End ===================================

// ========== This Function Is DELETE The Categories on Databases ==========

function delete_categories(){

    global $connection;

    // DELETE CATEGORY QUERY
    if(isset($_GET['delete_category'])){
        $delete_cat_id = $_GET['delete_category'];
        $delete_cat_title = $_GET['delete_cat_title'];
        $delete_cat_query = "DELETE FROM categories WHERE cat_id={$delete_cat_id} ";

        $run_delete_query = mysqli_query($connection,$delete_cat_query);
        header("location:categories.php?Completelydeleted={$delete_cat_title}");
    }
}
// Deleted message ...
function deleted_message(){
    if(isset($_GET['Completelydeleted'])){
        $delete_cat_title = $_GET['Completelydeleted'];
        echo "<div class='alert alert-success'><strong>{$delete_cat_title}</strong> Category has been completely deleted</div>";
    }
}
// ================================= End ===================================



?>