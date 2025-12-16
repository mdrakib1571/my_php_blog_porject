
<?php
    if(isset($_REQUEST['checkBoxArray'])){
        
        foreach($_REQUEST['checkBoxArray'] as $checkBoxValue_id){
          $bulk_options = $_REQUEST['bulk_options'];

            switch($bulk_options){
                case "published":
                    $query = "UPDATE posts SET post_status = '{$bulk_options}' WHERE post_id = {$checkBoxValue_id} ";

                    $update_to_published_status = mysqli_query($connection,$query);

                    if(!$update_to_published_status){
                        die("QUERY FAILED " . mysqli_error($connection));
                    }else{
                        echo "<div class='alert alert-success'><strong>Post Published</strong> has been completely successful ...</div>";
                    }
                break;

                case "draft":
                    $query = "UPDATE posts SET post_status = '{$bulk_options}' WHERE post_id = {$checkBoxValue_id} ";
    
                    $update_to_published_status = mysqli_query($connection,$query);
    
                    if(!$update_to_published_status){
                        die("QUERY FAILED " . mysqli_error($connection));
                    }else{
                        echo "<div class='alert alert-success'><strong>Post Draft</strong> has been completely successful ...</div>";
                    }
                break;
                
                case "delete":
                    $query = "DELETE FROM posts WHERE post_id = {$checkBoxValue_id} ";
        
                    $update_to_published_status = mysqli_query($connection,$query);
        
                    if(!$update_to_published_status){
                        die("QUERY FAILED " . mysqli_error($connection));
                    }else{
                        echo "<div class='alert alert-success'><strong>Post</strong> has been completely Deleted :( ...</div>";
                    }
                break;

                case "clone":
                    $query = "SELECT * FROM posts WHERE post_id = {$checkBoxValue_id}";
                    $select_post_query = mysqli_query($connection,$query);

                    while($row = mysqli_fetch_assoc($select_post_query)){

                        $post_title = $row['post_title'];
                        $post_author = $row['post_author'];
                        $post_category_id = $row['post_category_id'];
                        $post_status = $row['post_status'];
                        $post_image = $row['post_image'];
                        $post_tags = $row['post_tags'];
                        $post_content = $row['post_content'];
                        $post_comment_count = 0;
                    }

                    $query = "INSERT INTO posts(post_category_id, post_title, post_author, post_date, post_image, post_tags,post_content, post_comment_count, post_status) ";

                    $query .= "VALUES ('{$post_category_id}','{$post_title}','{$post_author}', now(),'{$post_image}','{$post_tags}','{$post_content}',{$post_comment_count},'{$post_status}') ";

                    $copy_query = mysqli_query($connection,$query);

                    if(!$copy_query){
                        die("QUERY FAILED " . mysqli_error($connection));
                    }else{
                        echo "<div class='alert alert-success'><strong>Post Clone</strong> has been completely successful ...</div>";
                    }
                break;

                default:
                    echo "<h4>Please Select Your Action</h4>";
                break;
                 
            }
          
        }
    }

?> 


<form action="" method="get">
    

    <table class="table table-bordered table-hover">
    <div class="container" style="width:100%;padding: 0px">
        <div id="bulkOptionContainer" class="col-xs-4" style="margin-bottom: 20px;padding:0px">
            <select class="form-control" name="bulk_options" id="">
                <option value="">Select Options</option>
                <option value="published">Publish</option>
                <option value="draft">Draft</option>
                <option value="delete">Delete</option>
                <option value="clone">Clone</option>
            </select>                           
        </div>

        <div class="col-xs-6" style="margin-bottom: 20px;">
            <input onclick="return confirm('Are you sure?');" type="submit" name="submit" class="btn btn-success" value="Apply">
            <a class="btn btn-primary" href="posts.php?source=add_post">Add New</a>          
        </div>
    </div>

        <thead>
            <tr>    
                <th><input type="checkbox" name="" id="selectAllBoxes"></th>
                <th>ID</th>
                <th>Author</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Image</th>
                <th>Tags</th>
                <th>Comments</th>
                <th>PostViews</th>
                <th>Date</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>

            <?php
                $query = "SELECT * FROM posts ORDER BY post_id DESC";
                $select_all_posts_query = mysqli_query($connection,$query);

                while ($row = mysqli_fetch_assoc($select_all_posts_query)) {
                    $post_id = $row['post_id'];
                    $post_title = $row['post_title'];
                    $post_author = $row['post_author'];
                    $post_category = $row['post_category_id'];
                    $post_status = $row['post_status'];
                    $post_image = $row['post_image'];
                    $post_tags = $row['post_tags'];
                    $post_comment = $row['post_comment_count'];
                    $post_views_count = $row['post_views_count'];
                    $post_date = $row['post_date'];
                    $post_content = $row['post_content'];
                                        
                    echo "<tr>";
                    echo "<td><input class='checkBoxes' name='checkBoxArray[]' value='{$post_id}' type='checkbox'></td>";
                    echo "<td>{$post_id}</td>";
                    echo "<td>{$post_author}</td>";
                    echo "<td><a href='../post.php?post_id={$post_id}' target='_blank'>{$post_title}</a></td>";
                    echo "<td>{$post_category}</td>";
                    echo "<td>{$post_status}</td>";
                    echo "<td><img style='width:60px;' src='../images/{$post_image}' alt='image' ></td>";
                    echo "<td>{$post_tags}</td>";
                    echo "<td>{$post_comment}</td>";
                    echo "<td>{$post_views_count} <a onClick=\"javascript: return confirm('Are you sure you want to Reset'); \" href='posts.php?reset_post_views={$post_id}&reset_post_title={$post_title}'>Reset</a></td>";
                    echo "<td>{$post_date}</td>";
                    echo "<td><a href='posts.php?source=edit_post&edit_post_id={$post_id}'>Edit</a></td>";
                    echo "<td><a onClick=\"javascript: return confirm('Are you sure you want to Delete'); \" href='posts.php?delete_post={$post_id}&delete_post_title={$post_title}'>Delete</a></td>";
                    echo "</tr>";
                }

            ?>

            <?php
                // DELETE POST QUERY
                if (isset($_GET['delete_post'])){

                    $delete_post_id = $_GET['delete_post'];
                    $delete_post_title = $_GET['delete_post_title'];

                    $query = "DELETE FROM posts WHERE post_id = {$delete_post_id} ";

                    $post_delete_query = mysqli_query($connection,$query);

                    if(!$post_delete_query){
                        die("QUERY FAILED" . mysqli_error($connection));
                    }
                    header("location:posts.php?delete_post_message={$delete_post_title}");

                }
                // Deleted message ...
                if (isset($_GET['delete_post_message'])){
                    $delete_post_message = $_GET['delete_post_message'];
                    echo "<div class='alert alert-success'><strong>{$delete_post_message}</strong> Post has been completely Deleted ...</div>";
                }

                // Reset POST VIEWS QUERY
                if (isset($_GET['reset_post_views'])){

                    $reset_post_views = $_GET['reset_post_views'];
                    $reset_post_title = $_GET['reset_post_title'];

                    $query = "UPDATE posts SET post_views_count = 0 WHERE post_id = {$reset_post_views} ";

                    $reset_post_views_query = mysqli_query($connection,$query);

                    if(!$reset_post_views_query){
                        die("QUERY FAILED" . mysqli_error($connection));
                    }else{
                        header("location:posts.php?reset_post_views_message={$reset_post_title}");
                    }
                    
                }
                // Reset POST VIEWS message ...
                if (isset($_GET['reset_post_views_message'])){
                    $reset_post_views_message = $_GET['reset_post_views_message'];
                    echo "<div class='alert alert-success'><strong>{$reset_post_views_message}</strong> This Post Views has been completely Reset ...</div>";
                }
            ?>
                                            
        </tbody>
    </table>
</form>

