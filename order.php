<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');
};


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order</title>
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php @include 'header.php'; ?>
    <section class="Heading">
        <h3>your order</h3>
        <p><a href="index.php">home</a> / order </p>
    </section>
    <section class="placed-order">
        <h1 class="title">placed orders</h1>
        <div class="box-container">

            <?php
            $select_order = mysqli_query($conn, "SELECT * FROM `orders` WHERE user_id = '$user_id'") or die('query failed');
            if (mysqli_num_rows($select_order) > 0) {
                while ($fetch_place_order = mysqli_fetch_assoc($select_order)) {
            ?>
                    <div class="box">
                        <p>Placed on : <span><?php echo $fetch_place_order['placed_on']; ?></span></p>
                        <p>Name : <span><?php echo $fetch_place_order['name']; ?></span></p>
                        <p>Number : <span><?php echo $fetch_place_order['number']; ?></span></p>
                        <p>Email : <span><?php echo $fetch_place_order['email']; ?></span></p>
                        <p>Address : <span><?php echo $fetch_place_order['address']; ?></span></p>
                        <p>Payment_method : <span><?php echo $fetch_place_order['method']; ?></span></p>
                        <p>Your orders : <span><?php echo $fetch_place_order['total_products']; ?></span></p>
                        <p>Total price : <span>$<?php echo $fetch_place_order['total_price']; ?>/-</span></p>
                        <p>Admin payments confime : <span style="color:<?php if ($fetch_place_order['payment_status'] == 'pending') {
                                                                            echo 'orange';
                                                                        } else {
                                                                            echo 'red';
                                                                        } ?>"><?php echo $fetch_place_order['payment_status']; ?></span></p>
                    </div>
            <?php
                }
            } else {
                echo '<p class="empty">your order is empty!</p>';
            }
            ?>
        </div>
    </section>








    <?php @include 'footer.php'; ?>
    <script src="./js/script.js"></script>

</body>

</html>