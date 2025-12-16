<table class="table table-bordered table-hover">
    <tehad>
        <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Firstname</th>
        <th>Lastname</th>
        <th>Email</th>       
        <th>Image</th>       
        <th>Role</th>
        <th>Date</th>
        <th>Admin</th>
        <th>Subscriber</th>
        <th>Delete</th>
        <th>Edit</th>
        </tr>
    </tehad>
    <tbody>

        <?php
            $query = "SELECT * FROM users";
            $select_all_users = mysqli_query($connection,$query);

            while ($row = mysqli_fetch_assoc($select_all_users)) {
                $user_id  = $row['user_id'];
                $username = $row['username'];
                $user_firstname = $row['user_firstname'];
                $user_lastname = $row['user_lastname'];
                $user_email = $row['user_email'];
                $user_image = $row['user_image'];
                $user_role = $row['user_role'];
                $user_date = $row['user_date'];
                
                                               
                echo "<tr>";
                echo "<td>{$user_id}</td>";
                echo "<td>{$username}</td>";                
                echo "<td>{$user_firstname}</td>";
                echo "<td>{$user_lastname}</td>";
                echo "<td>{$user_email}</td>";
                echo "<td>{$user_image}</td>";
                echo "<td>{$user_role}</td>";
                                              
                echo "<td>{$user_date}</td>";
                echo "<td><a href='users.php?change_to_admin={$user_id}'>Admin</a></td>";
                echo "<td><a href='users.php?change_to_sub={$user_id}'>Subscriber</a></td>";
                echo "<td><a href='users.php?delete_user={$user_id}&username={$username}'>Delete</a></td>";
                echo "<td><a href='users.php?source=edit_user&edit_user_id={$user_id}'>Edit</a></td>";
                echo "</tr>";

                
            }

        ?>

        <?php

            if (isset($_GET['change_to_admin'])){

                $change_user_id = $_GET['change_to_admin'];

                $query = "UPDATE users SET user_role = 'admin' WHERE user_id = {$change_user_id} ";
                $change_to_admin_user_query = mysqli_query($connection,$query);

                if(!$change_to_admin_user_query){
                    die("QUERY FAILED" . mysqli_error($connection));
                }else{
                    header("location:users.php");
                }
                
            }

            if (isset($_GET['change_to_sub'])){

                $change_user_id = $_GET['change_to_sub'];

                $query = "UPDATE users SET user_role = 'subscriber' WHERE user_id = {$change_user_id} ";
                $change_to_sub_user_query = mysqli_query($connection,$query);

                if(!$change_to_sub_user_query){
                    die("QUERY FAILED" . mysqli_error($connection));
                }else{
                    header("location:users.php");
                }
                
            }





            // DELETE POST QUERY
            if (isset($_GET['delete_user'])){

                $delete_user_id = $_GET['delete_user'];
                $delete_user_name = $_GET['username'];

                $query = "DELETE FROM users WHERE user_id = {$delete_user_id} ";

                $user_delete_query = mysqli_query($connection,$query);

                if(!$user_delete_query){
                    die("QUERY FAILED" . mysqli_error($connection));
                }
                header("location:users.php?delete_user_message={$delete_user_name}");

            }
            // Deleted message ...
            if (isset($_GET['delete_user_message'])){
                $delete_user_message = $_GET['delete_user_message'];
                echo "<div class='alert alert-success'><strong>{$delete_user_message}</strong> this User has been completely Deleted ...</div>";
            }
        ?>
                                         
    </tbody>
</table>

