<?php
        if(isset($_GET['update'])){
            global $update_cat_id;
            $update_cat_id = $_GET['update'];
        
            $show_cat_query = "SELECT * FROM categories WHERE cat_id = {$update_cat_id} ";
            $run_show_cat_query = mysqli_query($connection,$show_cat_query);
            $row = mysqli_fetch_assoc($run_show_cat_query);


        }
?>

<form action="" method="get">
    <div class="form-group">
        <label for="cat-title">Update Category</label>
        <input class="form-control" type="text" value="<?php echo $row['cat_title']; ?>" name="update_cat_title">
        <input class="form-control" type="hidden" value="<?php echo $update_cat_id; ?>" name="id">
    </div>
    <div class="form-group">
        <input class="btn btn-warning" type="submit" name="update_cat" value="Update">
    </div>
</form>