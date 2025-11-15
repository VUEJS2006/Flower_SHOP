<?php
if (isset($message)) {
    foreach ($message as $message) {
        echo '
      <div class="message">
    <span>' . $message . '</span>
    <i class="fa-solid fa-square-xmark" onclick="this.parentElement.remove();"></i>
</div>
';
    }
};
?>
<header class="header">
    <div class="flex">
        <a href="index.php" class="logo">Polo Flowershop.</a>
        <nav class="navbar">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Pages +</a>
                    <ul>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="order.php">Order</a></li>
                <li><a href="#">Account +</a>
                    <ul>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div class="icon">
            <div id="menu-btn" class="fas fa-bars"></div>
            <a href="search.php"><i class="fa-solid fa-magnifying-glass"></i></a>
            <div id="user-btn" class="fas fa-user"></div>
             <?php
               $select_wishlist_count = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
                 $wishlist_num_row = mysqli_num_rows($select_wishlist_count);
             ?> 
            <a href="wishlist.php"><i class="fa-solid fa-heart"></i><span>(<?php echo $wishlist_num_row; ?>)</span></a>
              <?php 
               $select_cart_count = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
                $cart_num_row = mysqli_num_rows($select_cart_count);
             ?>
            <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i><span>(<?php echo $cart_num_row; ?>)</span></a>
        </div>
        <div class="account-box">
            <p>Username : <span><?php echo $_SESSION['user_name']; ?></span></p>
            <p>Email : <span><?php echo $_SESSION['user_email']; ?></span></p>
            <a href="../logout.php" class="delete-btn">Logout</a>
        </div>
    </div>
</header>