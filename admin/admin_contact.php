<?php
@include 'config.php';
session_start();
error_reporting(1);
echo $_SESSION['admin_id'];
@include '../config.php';

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `message` WHERE id = '$delete_id'") or die('query failed');
    header('location:admin_contact.php');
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
    <section class="messages">
        <h1 class="title">Messages</h1>
        <div class="box-container">
            <?php
            $select_messages = mysqli_query($conn, "SELECT * FROM `message`") or die('query failed');
            if (mysqli_num_rows($select_messages) > 0) {
                while ($fetch_messages = mysqli_fetch_assoc($select_messages)) {
            ?>
            <div class="box">
              <p>User id : <span><?php echo $fetch_messages['user_id']; ?></span></p>
              <p>Name : <span><?php echo $fetch_messages['name']; ?></span></p>
              <p>Number : <span><?php echo $fetch_messages['number']; ?></span></p>
              <p>Email : <span><?php echo $fetch_messages['email']; ?></span></p>
              <p>Message : <span><?php echo $fetch_messages['message']; ?></span></p>
              <a href="../admin/admin_contact.php?delete=<?php echo $fetch_messages['id']; ?>" onclick="return confirm('delete this message');" class="delete-btn">Delete</a>
            </div>
            <?php

                }
            }else{
                echo '<p class="empty">you have no message!</p>';
            }
            ?>
        </div>
    </section>
    <script src="../js/admin.js"></script>
</body>

</html>