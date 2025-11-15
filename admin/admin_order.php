<?php
@include 'config.php';
session_start();
error_reporting(1);
echo $_SESSION['admin_id'];
@include '../config.php';
// update
if(isset($_POST['update_order'])){
    $update_payment = $_POST['update_payment'];
    $order_id = $_POST['order_id'];
    mysqli_query($conn, "UPDATE `orders` SET payment_status = '$update_payment' WHERE id = '$order_id'") or die('query failed');
    $message[] = 'Payment status has been updated';
}
// delete
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM`orders` WHERE id = '$delete_id'") or die('query failed');
    header('location:admin_order.php');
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
    <section class="place_order">
        <h1 class="title">placed Orders</h1>

        <div class="box-container">
            <?php
            $select_order = mysqli_query($conn, "SELECT * FROM `orders`") or die('query failed');
            if (mysqli_num_rows($select_order) > 0) {
                while ($fetch_orders = mysqli_fetch_assoc($select_order)) {

            ?>
                    <div class="box">
                        <p>User id : <span><?php echo $fetch_orders['user_id']; ?></span></p>
                        <p>Placed on : <span><?php echo $fetch_orders['place_on']; ?></span></p>
                        <p>Name : <span><?php echo $fetch_orders['name']; ?></span></p>
                        <p>Number : <span><?php echo $fetch_orders['number']; ?></span></p>
                        <p>Email : <span><?php echo $fetch_orders['email']; ?></span></p>
                        <p>Address : <span><?php echo $fetch_orders['address']; ?></span></p>
                        <p>Total products : <span><?php echo $fetch_orders['total_products']; ?></span></p>
                        <p>Total price: <span>$<?php echo $fetch_orders['total_price']; ?>/-</span></p>
                        <p>Payment method: <span><?php echo $fetch_orders['method']; ?></span></p>
                        <form action="" method="POST">
                            <input type="hidden" name="order_id" value="<?php echo $fetch_orders['id']; ?>">
                            <select name="update_payment">
                                <option disabled selected><?php echo $fetch_orders['payment_status']; ?></option>
                                <option value="pending">pending</option>
                                <option value="completed">completed</option>
                            </select>
                            <input type="submit" name="update_order" value="update" class="option-btn">
                            <a href="../admin/admin_order.php?delete=<?php echo $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('delete this order')">Delete</a>
                        </form>
                    </div>
            <?php
                }
            } else {
                echo '<p class="empty">No Orders Placed Yet!</p>';
            }
            ?>
        </div>
    </section>

    <script src="../js/admin.js"></script>
</body>

</html>