<?php
@include 'config.php';
session_start();
error_reporting(1);
echo $_SESSION['admin_id'];
@include '../config.php';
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
    <section class="dashboard">
        <h1 class="title">dashboard</h1>
        <div class="box-container">
            <div class="box">
                <?php
                $total_pendings = 0;
                $select_pendings = mysqli_query($conn, "SELECT * FROM `orders` WHERE payment_status =  'pending'") or die('query failed');
                while ($fetch_pendings = mysqli_fetch_assoc($select_pendings)) {
                    $total_pendings += $fetch_pendings['total_price'];
                };
                ?>
                <h3>$<?php echo $total_pendings; ?>/-</h3>
                <p>Total pendings</p>
            </div>

            <div class="box">
                <?php
                $total_completes = 0;
                $select_completes = mysqli_query($conn, "SELECT * FROM `orders` WHERE payment_status =  'completed'") or die('query failed');
                while ($fetch_completes = mysqli_fetch_assoc($select_completes)) {
                    $total_completes += $fetch_completes['total_price'];
                };
                ?>
                <h3>$<?php echo $total_completes; ?>/-</h3>
                <p>Completes Payments</p>
            </div>

            <div class="box">
                <?php
                $select_orders = mysqli_query($conn, "SELECT * FROM `orders`") or die('query failed');
                $number_of_orders = mysqli_num_rows($select_orders);

                ?>
                <h3><?php echo $number_of_orders; ?></h3>
                <p>Order Placed</p>
            </div>

            <div class="box">
                <?php
                $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'user'") or die('query failed');
                $number_of_users = mysqli_num_rows($select_users);

                ?>
                <h3><?php echo $number_of_users; ?></h3>
                <p>Normal User</p>
            </div>

            <div class="box">
                <?php
                $select_admin = mysqli_query($conn, "SELECT * FROM `users` WHERE user_type = 'admin'") or die('query failed');
                $number_of_admin = mysqli_num_rows($select_admin);

                ?>
                <h3><?php echo $number_of_admin; ?></h3>
                <p>Admin User</p>
            </div>

            <div class="box">
                <?php
                $select_account = mysqli_query($conn, "SELECT * FROM `users`") or die('query failed');
                $number_of_account = mysqli_num_rows($select_account);

                ?>
                <h3><?php echo $number_of_account; ?></h3>
                <p>Total Accounts</p>
            </div>
            <div class="box">
                <?php
                $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
                $number_of_products = mysqli_num_rows($select_products);

                ?>
                <h3><?php echo $number_of_products; ?></h3>
                <p>Added Product</p>
            </div>
            <div class="box">
                <?php
                $select_messages = mysqli_query($conn, "SELECT * FROM `message`") or die('query failed');
                $number_of_messages = mysqli_num_rows($select_messages);

                ?>
                <h3><?php echo $number_of_messages; ?></h3>
                <p>New Messages</p>
            </div>
            <!--  -->
            </div>
         
        </div>
    </section>








    <script src="../js/admin.js"></script>
</body>

</html>