<?php
if (isset($message)) {
    foreach ($message as $message) {
        echo '
      <div class="message">
    <span>' . $message . '</span>
    <i class="fa-solid fa-square-xmark" onclick="this.parentElemet.remove();"></i>
</div>
';
    }
};
?>
<header class="header">
    <div class="flex">
        <a href="admin_page.php" class="logo">Admin <span>Panel</span></a>
        <nav class="navbar">
            <a href="admin_page.php">Home</a>
            <a href="admin_user.php">Users</a>
            <a href="admin_product.php">Products</a>
            <a href="admin_order.php">Orders</a>
            <a href="admin_contact.php">Messages</a>
        </nav>
        <div class="icons">
            <div id="menu-btn"><i class="fa-solid fa-bars"></i></div>
            <div id="user-btn"><i class="fa-solid fa-user"></i></div>
        </div>
        <div class="account-box">
            <p>Username : <span><?php echo $_SESSION['admin_name']; ?></span></p>
            <p>Email : <span><?php echo $_SESSION['admin_email']; ?></span></p>
            <a href="../logout.php" class="delete-btn">Logout</a>
            <div>New <a href="../login.php">Login</a> | <a href="../register.php">Register</a></div>
        </div>
    </div>
</header>