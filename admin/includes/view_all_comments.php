<table class="table table-bordered table-hover">
    <tehad>
        <tr>
        <th>ID</th>
        <th>Author</th>
        <th>Comment</th>
        <th>Email</th>
        <th>Status</th>       
        <th>In Response To</th>
        <th>Date</th>
        <th>Approve</th>
        <th>Unapprove</th>
        <th>Delete</th>
        </tr>
    </tehad>
    <tbody>

        <?php
            $query = "SELECT * FROM comments";
            $select_all_comment_query = mysqli_query($connection,$query);

            

            while ($row = mysqli_fetch_assoc($select_all_comment_query)) {
                $comment_id  = $row['comment_id'];
                $comment_post_id = $row['comment_post_id'];
                $comment_author = $row['comment_author'];
                $comment_email = $row['comment_email'];
                $comment_content = $row['comment_content'];
                $comment_status = $row['comment_status'];
                $comment_date = $row['comment_date'];
                                               
                echo "<tr>";
                echo "<td>{$comment_id}</td>";
                echo "<td>{$comment_author}</td>";                
                echo "<td>{$comment_content}</td>";
                echo "<td>{$comment_email}</td>";
                echo "<td>{$comment_status}</td>";

                $comment_post_query = "SELECT * FROM posts WHERE post_id = $comment_post_id";
                $run_comment_post_query = mysqli_query($connection,$comment_post_query);

                while($post_title_row = mysqli_fetch_assoc($run_comment_post_query)){
                    $comment_post_id = $post_title_row['post_id'];
                    $comment_post_title = $post_title_row['post_title'];
                    echo "<td> <a href='../post.php?post_id={$comment_post_id}'>$comment_post_title</a></td>";
                }
                                              
                echo "<td>{$comment_date}</td>";
                echo "<td><a href='comments.php?approve={$comment_id}'>Approve</a></td>";
                echo "<td><a href='comments.php?unapprove={$comment_id}'>Unapprove</a></td>";
                echo "<td><a href='comments.php?delete_comment={$comment_id}&author={$comment_author}'>Delete</a></td>";
                echo "</tr>";

                
            }

        ?>

        <?php

            if (isset($_GET['approve'])){

                $approve_comment_id = $_GET['approve'];

                $query = "UPDATE comments SET comment_status = 'approve' WHERE comment_id = {$approve_comment_id} ";
                $approve_comment_query = mysqli_query($connection,$query);

                if(!$approve_comment_query){
                    die("QUERY FAILED" . mysqli_error($connection));
                }else{
                    header("location:comments.php");
                }
                
            }

            if (isset($_GET['unapprove'])){

                $unapprove_comment_id = $_GET['unapprove'];

                $query = "UPDATE comments SET comment_status = 'unapprove' WHERE comment_id = {$unapprove_comment_id} ";
                $unapprove_comment_query = mysqli_query($connection,$query);

                if(!$unapprove_comment_query){
                    die("QUERY FAILED" . mysqli_error($connection));
                }else{
                    header("location:comments.php");
                }
                
            }





            // DELETE POST QUERY
            if (isset($_GET['delete_comment'])){

                $delete_comment_id = $_GET['delete_comment'];
                $delete_comment_author = $_GET['author'];

                $query = "DELETE FROM comments WHERE comment_id = {$delete_comment_id} ";

                $post_delete_query = mysqli_query($connection,$query);

                if(!$post_delete_query){
                    die("QUERY FAILED" . mysqli_error($connection));
                }
                header("location:comments.php?delete_comment_message={$delete_comment_author}");

            }
            // Deleted message ...
            if (isset($_GET['delete_comment_message'])){
                $delete_comment_message = $_GET['delete_comment_message'];
                echo "<div class='alert alert-success'><strong>{$delete_comment_message}</strong> Your Comment has been completely Deleted ...</div>";
            }
        ?>
                                         
    </tbody>
</table>

