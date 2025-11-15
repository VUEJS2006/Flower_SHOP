<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');
};
// auto pincode
function generatePinCode($length = 4)
{
    return str_pad(mt_rand(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
}
$pincode = generatePinCode();


if (isset($_POST['order'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $address = mysqli_real_escape_string($conn, 'flat no.' . $_POST['flat'] . ', ' . $_POST['street'] . ', ' . $_POST['city'] . ', ' . $_POST['pin_code']);
    $placed_on = date('d-M-Y');

    $cart_total = 0;
    $cart_products[] = '';

    $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
    if (mysqli_num_rows($cart_query) > 0) {
        while ($cart_item = mysqli_fetch_assoc($cart_query)) {
            $cart_products[] = $cart_item['name'] . ' (' . $cart_item['quantity'] . ')';
            $sub_total = ($cart_item['price'] * $cart_item['quantity']);
            $cart_total +=  $sub_total;
        }
    }
    $total_products = implode(',', $cart_products);
    $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE name = '$name' AND number = '$number' AND email = '$email' AND method = '$method' AND address = '$address' AND total_products = '$total_products' AND total_price = '$cart_total'") or die('query failed');

    if ($cart_total == 0) {
        $message = 'your cart is empty';
    } elseif (mysqli_num_rows($order_query) > 0) {
        $message = 'order placed already!';
    } else {
        mysqli_query($conn, "INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES ('$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products', '$cart_total', '$placed_on')") or die('query failed');
        mysqli_query($conn, "DELETE  FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        $message[] = 'order placed successfully';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php @include 'header.php'; ?>
    <section class="Heading">
        <h3>checkout order</h3>
        <p><a href="index.php">home</a> / checkout </p>
    </section>
    <section class="display-order">
        <?php
        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        if (mysqli_num_rows($select_cart) > 0) {
            while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
                $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
                $grand_total += $total_price;
        ?>
                <p><?php echo $fetch_cart['name']; ?> <span>(<?php echo '$' . $fetch_cart['price'] . '/-' . 'x' . $fetch_cart['price'] ?> )</span></p>
        <?php
            }
        } else {
            echo '<p class="empty">your cart is empty!</p>';
        }
        ?>
        <div class="grand-total">Grand Total : <span>$<?php echo $grand_total; ?>/-</span></div>
    </section>
    <section class="checkout">
        <form action="" method="POST">
            <h3>place your order</h3>
            <div class="flex">
                <div class="input-box">
                    <span>your name :</span>
                    <input type="text" name="name" placeholder="Enter your name">
                </div>
                <div class="input-box">
                    <span>your number :</span>
                    <input type="number" name="number" placeholder="Enter your mobile" min="0">
                </div>
                <div class="input-box">
                    <span>your email :</span>
                    <input type="email" name="email" placeholder="Enter your email">
                </div>
                <div class="input-box">
                    <span>payment method :</span>
                    <select name="method">
                        <option value="KBZ pay">KBZ pay</option>
                        <option value="CB pay">CB pay</option>
                        <option value="Ayeyar pay">Ayeyar pay</option>
                        <option value="credit card">credit card</option>
                    </select>
                </div>
                <div class="input-box">
                    <span>address line 01 :</span>
                    <input type="text" name="flat" placeholder="Enter your  home no.">
                </div>
                <div class="input-box">
                    <span>address line 02 :</span>
                    <input type="text" name="street" placeholder="Enter your street name">
                </div>
                <div class="input-box">
                    <span>city :</span>
                    <input type="text" name="city" placeholder="Enter your city name">
                </div>
                <div class="input-box">
                    <span>state :</span>
                    <input type="text" name="state" placeholder="Enter your state name">
                </div>
                <div class="input-box">
                    <span>pin code :</span>
                    <input type="number" name="pin_code" placeholder="Enter yout pin code" min="0" value="<?= $pincode ?>" readonly>
                </div>
            </div>
            <input type="submit" name="order" value="order now" class="btn">
        </form>
    </section>






    <?php @include 'footer.php'; ?>
    <script src="./js/script.js"></script>

</body>

</html>