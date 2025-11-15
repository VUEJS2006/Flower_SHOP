<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');
};
// delete 
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$delete_id'") or die('query failed');
    header('location:cart.php');
}
// delete all
if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE  FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
    header('location:cart.php');
}
// update quantity
if (isset($_POST['update_quantity'])) {
    $cart_id = $_POST['cart_id'];
    $cart_quantity = $_POST['cart_quantity'];
    mysqli_query($conn, "UPDATE `cart` SET quantity = '$cart_quantity' WHERE id = '$cart_id'") or die('query failed');
    $message[] = 'cart quantity update';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping cart</title>
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php @include 'header.php'; ?>
    <section class="Heading">
        <h3>your shopping cart</h3>
        <p><a href="index.php">home</a> / cart </p>
    </section>
    <section class="cart">
        <h1 class="title">products added</h1>

        <div class="box-container">
            <?php
            $grand_total = 0;
            $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
            if (mysqli_num_rows($select_cart) > 0) {
                while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
            ?>
                    <div class="box">
                        <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" class="fas fa-times" onclick="return confirm('delete this from cart?')"></a>
                        <a href="view.php?pid=<?php echo $fetch_cart['pid']; ?>" class="fas fa-eye"></a>
                        <img src="./admin/uploaded_img/<?php echo $fetch_cart['image']; ?>" alt="" class="image">
                        <div class="name"><?php echo $fetch_cart['name']; ?></div>
                        <div class="price">$<?php echo $fetch_cart['price']; ?>/-</div>
                        <form action="" method="POST">
                            <input type="hidden" value="<?php echo $fetch_cart['id']; ?>" name="cart_id">
                            <input type="number" class="qty" min="1" value="<?php echo $fetch_cart['quantity']; ?>" name="cart_quantity">
                            <input type="submit" value="update" name="update_quantity" class="option-btn">
                        </form>
                        <div class="sub-total">sub-total : <span>$<?php echo $sub_total =  ($fetch_cart['price']) * ($fetch_cart['quantity']); ?>/-</span></div>

                    </div>
            <?php
                    $grand_total += $sub_total;
                }
            } else {
                echo '<p class="empty">your cart is empty!</p>';
            }
            ?>
        </div>
        <div class="more-btn">
            <a href="cart.php?delete_all" class="delete-btn <?php echo ($grand_total > 1) ? '' : 'disabled' ?>" onclick="return confirm('delete this from the cart')">delete all</a>
        </div>
        <div class="cart-total">
            <p>Grand Total : <span>$<?php echo $grand_total; ?>/-</span></p>
            <a href="shop.php" class="option-btn">continue shopping</a>
            <a href="checkout.php" class="btn <?php echo ($grand_total > 1) ? '' : 'disabled' ?>">proceed to checkout</a>
        </div>
    </section>



    <?php @include 'footer.php'; ?>
    <script src="./js/script.js"></script>

</body>

</html>