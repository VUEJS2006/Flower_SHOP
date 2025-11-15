<?php
@include 'config.php';
session_start();
error_reporting(1);
echo $_SESSION['admin_id'];
@include '../config.php';
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `users` WHERE id = '$delete_id'") or die('query failed');
    header('location:admin_user.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin dashboard</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php @include 'admin_header.php'; ?>
    <section class="user">
        <h1 class="title">User Account</h1>
        <div class="box-container">
            <?php
            $select_user = mysqli_query($conn, "SELECT * FROM `users`") or die('query failed');
            if (mysqli_num_rows($select_user) > 0) {
                while ($fetch_user = mysqli_fetch_assoc($select_user)) {
            ?>
                    <div class="box">
                      <p>User id : <span><?php echo $fetch_user['id']; ?></span></p>
                      <p>userame : <span><?php echo $fetch_user['name']; ?></span></p>
                      <p>Email : <span><?php echo $fetch_user['email']; ?></span></p>
                      <p>User type : <span style="color:<?php if($fetch_user['user_type'] == 'admin'){ echo 'var(--orange)';}; ?>;"><?php echo $fetch_user['user_type']; ?></span></p>
                      <a href="../admin/admin_user.php?delete=<?php echo $fetch_user['id']; ?>" onclick="return confirm('delete this user');"class="delete-btn">Delete</a>
                    </div>
            <?php

                }
            }

            ?>
        </div>
    </section>








    <script src="../js/admin.js"></script>
</body>

</html>