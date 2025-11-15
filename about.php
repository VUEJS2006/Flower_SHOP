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
    <title>Home</title>
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php @include 'header.php'; ?>
    <section class="about" id="about">
        <h1 class="title"> <span>About</span>Us</h1>
        <div class="row">
            <div class="image-container">
                <img src="./image/bgflower.jpeg" alt="image">
                <h3>Best Flower sellers</h3>
            </div>
            <div class="content">
                <h3>Why choose us?</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quas, repellendus vero eum quos doloribus ex nostrum necessitatibus, quidem tenetur culpa dolore cupiditate atque quis earum aperiam illum fugit similique. Voluptate!
                </p>
                <a href="#" class="btn-flower">Learn more</a>
            </div>
        </div>
    </section>
    <section class="main-about">
        <div class="flexs">
            <div class="images">
                <img src="./image/F1.png" alt="DFDFED" class="about-image">
            </div>
            <div class="main-content">
                <h3>Creative of website?</h3>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quidem voluptates quisquam deserunt id vel, unde porro exercitationem, repellendus eligendi dicta accusantium ab nihil optio repellat nobis odit possimus ut soluta!</p>
                <a href="index.php" class="green-btn">home page</a>
            </div>
        </div>
          <div class="flexs">
            <div class="main-content">
                <h3>what we provide?</h3>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quidem voluptates quisquam deserunt id vel, unde porro exercitationem, repellendus eligendi dicta accusantium ab nihil optio repellat nobis odit possimus ut soluta!</p>
                <a href="contact.php" class="yellow-btn">contact us</a>
            </div>
             <div class="images">
                <img src="./image/F3.jpg" alt="DFDFED" class="about-image">
            </div>
        </div>
        <div class="flexs">
             <div class="images">
                <img src="./image/F5.jpg" alt="DFDFED" class="about-image">
            </div>
            <div class="main-content">
                <h3>customers orders?</h3>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quidem voluptates quisquam deserunt id vel, unde porro exercitationem, repellendus eligendi dicta accusantium ab nihil optio repellat nobis odit possimus ut soluta!</p>
                <a href="order.php" class="blue-btn">my order</a>
            </div>
            
        </div>
    </section>



    <section class="icon-container">
        <div class="icons">
            <img src="./image/deli.png" alt="img" style="width: 80px;">
            <div class="info">
                <h3>free delivery</h3>
                <span>on all orders</span>
            </div>
        </div>
        <div class="icons">
            <img src="./image/m.png" alt="img" style="width: 80px;">
            <div class="info">
                <h3>10 days returns</h3>
                <span>moneyback garantee</span>
            </div>
        </div>
        <div class="icons">
            <img src="./image/gift.png" alt="img" style="width: 80px;">
            <div class="info">
                <h3>offer & gifts</h3>
                <span>on all orders</span>
            </div>
        </div>
        <div class="icons">
            <img src="./image/pay.png" alt="img" style="width: 105px;">
            <div class="info">
                <h3>secure payment</h3>
                <span>KBZ pay & CB pay</span>
            </div>
        </div>
    </section>









    <?php @include 'footer.php'; ?>
    <script src="./js/script.js"></script>

</body>

</html>