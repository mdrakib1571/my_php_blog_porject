<?php

if(isset($_GET['edit_post_id'])){

    $edit_post_id = $_GET['edit_post_id'];

    $select_query = "SELECT * FROM posts WHERE post_id = {$edit_post_id}";
    $run_select_query = mysqli_query($connection,$select_query);

    

    if(!$run_select_query){
        die("QUERY FAILED" . mysqli_error($connection));
    }

    $row = mysqli_fetch_array($run_select_query);

    $post_id = $row['post_id'];
    $post_title = $row['post_title'];
    $post_author = $row['post_author'];
    $post_category = $row['post_category_id'];
    $post_status = $row['post_status'];
    $post_image = $row['post_image'];
    $post_tags = $row['post_tags'];
    $post_comment = $row['post_comment_count'];
    $post_date = $row['post_date'];
    $post_content = $row['post_content'];

    
    
}

if(isset($_POST['update_post'])){
       
    $post_title = $_POST['title'];
    $post_category_id = $_POST['post_category_id'];
    $post_author = $_POST['author'];   
    $post_status = $_POST['post_status'];

    $post_image = $_FILES['image']['name'];
    $post_image_temp = $_FILES['image']['tmp_name'];
    move_uploaded_file($post_image_temp,"../images/{$post_image}");

    if(empty($post_image)){

      $select_img_query = "SELECT * FROM posts WHERE post_id = {$edit_post_id}";
      $run_select_img_query = mysqli_query($connection,$select_query);
      $post_image = $row['post_image'];


    }

    $post_tags =$_POST['post_tags'];
    $post_content = $_POST['post_content'];
    $post_date = date('d-m-y');


    $update_query = "UPDATE posts SET ";
    $update_query .= "post_category_id = '{$post_category_id}', ";
    $update_query .= "post_title = '{$post_title}', ";
    $update_query .= "post_author = '{$post_author}', ";
    $update_query .= "post_date = now(), ";
    $update_query .= "post_image = '{$post_image}', ";
    $update_query .= "post_tags = '{$post_tags}', ";
    $update_query .= "post_content = '{$post_content}', ";
    $update_query .= "post_status = '{$post_status}' ";
    $update_query .= "WHERE post_id = {$edit_post_id}";
    
    $run_update_query = mysqli_query($connection,$update_query);

    if(!$run_update_query){
        die("QUERY FAILED" . mysqli_error($connection));
       
    }elseif($run_update_query){
      echo "<div class='alert alert-success'><strong>{$post_title}</strong> Post has been completely Updated. <a href='../post.php?post_id={$edit_post_id}' target='_blank'> View Post</a></div>";
        
    }
}    

?>




<form action="" method="post" enctype="multipart/form-data">

<div class="form-group">
  <label for="title">Post Title</label>
  <input type="text" class="form-control" name="title" id="" placeholder="" value="<?php echo $post_title; ?>">
</div>

<div class="form-group">
    <label for="">Post category</label>
    <select class="form-control" style="width: 40%;" name="post_category_id" id="">
    <option value="<?php echo $post_category; ?>"><?php echo $post_category; ?></option>
    <?php
        $query = "SELECT * FROM categories ";
        $select_categories = mysqli_query($connection,$query);

        while ($row = mysqli_fetch_assoc($select_categories)) {
            $cat_id = $row['cat_id'];
            $cat_title = $row['cat_title'];
            
            echo "<option value='{$cat_title}'>{$cat_title}</option>";   
        }
    ?>
    </select>
  </div>

<div class="form-group">
  <label for="author">Post Author</label>
  <input type="text" class="form-control" name="author" id="" placeholder="" value="<?php echo $post_author; ?>">
</div>





<div class="form-group">
  <label for="post_status">Post Status</label>


  <select class="form-control" style="width: 40%;" name="post_status" id="">
    

    <?php
      echo "<option value='{$post_status}'>{$post_status}</option>";

        if(isset($_GET['edit_post_id'])){    

          if($post_status == 'published'){
            echo "<option value='draft'>Draft</option>";
          }else{
            echo "<option value='published'>Published</option>";
          }

        }      
    ?>
        
       
    </select>
</div>







<div class="form-group">
<div style="width: 50%;" >
  <label for="image">Post Image</label> 
  <input type="file" class="form-control-file" name="image" id="" placeholder="" >  
  <small id="fileHelpId" class="form-text text-muted">Help text</small>
  </div>
  <div style="width:150px;">
    <img style="width:100px;" src="../images/<?php echo $post_image; ?>" alt="image">
  </div>
</div>


<div class="form-group">
  <label for="post_tags">Post Tags</label>
  <input type="text" class="form-control" name="post_tags" id="" placeholder="" value="<?php echo $post_tags; ?>">
</div>


<div class="form-group">
  <label for="post_content">Post Content</label>
  <textarea class="form-control" style="resize: none;" name="post_content" id="text_body" clos="30" rows="10" placeholder=""><?php echo $post_content; ?></textarea>
</div>


<div class="form-group">
  <input class="btn btn-primary" type="submit" name="update_post" value="Update Post">
</div>

</form>