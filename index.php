<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');

    mysqli_query($conn, "DELETE FROM `whishlist` WHERE pid = '$delete_id'") or die('query failed');
    mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$delete_id'") or die('query failed');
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
    <section class="home" id="home">
        <div class="home-content">
            <h3>Fresh Flower</h3>
            <span>Natural & beautiful flower</span>
            <p>
                Lorem, ipsum dolor sit amet consectetur adipisicing elit. Facilis quos possimus rem delectus eveniet voluptatum neque quisquam repudiandae ut aspernatur harum, laboriosam ratione aliquid animi dolor obcaecati perspiciatis ipsam. Quod?
                Lorem, ipsum dolor sit amet consectetur adipisicing elit. Facilis quos possimus rem delectus eveniet voluptatum neque quisquam repudiandae ut aspernatur harum, laboriosam ratione aliquid animi dolor obcaecati perspiciatis ipsam. Quod?
            </p>
            <a href="shop.php" class="btn-flower">shop now</a>
        </div>
    </section>
    <section class="home-contact">
        <div class="content">
            <h3>have any questions?</h3>
            <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ipsum, repudiandae impedit esse architecto beatae delectus nesciunt fugiat aliquid cupiditate reprehenderit.</p>
            <a href="contact.php" class="btn"><i class="fa-brands fa-rocketchat"></i> Contact us </a>
        </div>
    </section>
    <section class="review" id="title">
        <h1 class="title">customer's <span> review</span></h1>
        <div class="box-cont">
            <div class="box">
                <div class="star">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star-half-stroke"></i>
                </div>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quisquam soluta voluptatibus itaque, dolor praesentium dolores odit ipsam earum aut, illo distinctio! Iste neque eius beatae unde laborum vel omnis modi!</p>
                <div class="user">
                    <img src="./image/H1.jpg" alt="Human" class="user-img">
                    <div class="user-info">
                        <h3>John deo</h3>
                        <span>Happy Customer</span>
                    </div>
                </div>
                <div class="i">
                    <i class="fa-solid fa-quote-right"></i>
                </div>
            </div>
            <div class="box">
                <div class="star">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quisquam soluta voluptatibus itaque, dolor praesentium dolores odit ipsam earum aut, illo distinctio! Iste neque eius beatae unde laborum vel omnis modi!</p>
                <div class="user">
                    <img src="./image/H2.jpg" alt="Human" class="user-img">
                    <div class="user-info">
                        <h3>Angel</h3>
                        <span>Happy Customer</span>
                    </div>
                </div>
                <div class="i">
                    <i class="fa-solid fa-quote-right"></i>
                </div>
            </div>
            <div class="box">
                <div class="star">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quisquam soluta voluptatibus itaque, dolor praesentium dolores odit ipsam earum aut, illo distinctio! Iste neque eius beatae unde laborum vel omnis modi!</p>
                <div class="user">
                    <img src="./image/H3.jpg" alt="Human" class="user-img">
                    <div class="user-info">
                        <h3>lavandar nonh</h3>
                        <span>Happy Customer</span>
                    </div>
                </div>
                <div class="i">
                    <i class="fa-solid fa-quote-right"></i>
                </div>
            </div>
            <div class="box">
                <div class="star">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quisquam soluta voluptatibus itaque, dolor praesentium dolores odit ipsam earum aut, illo distinctio! Iste neque eius beatae unde laborum vel omnis modi!</p>
                <div class="user">
                    <img src="./image/H4.jpg" alt="Human" class="user-img">
                    <div class="user-info">
                        <h3>vinus</h3>
                        <span>Happy Customer</span>
                    </div>
                </div>
                <div class="i">
                    <i class="fa-solid fa-quote-right"></i>
                </div>
            </div>
        </div>
    </section>




    <?php @include 'footer.php'; ?>
    <script src=" ./js/script.js"></script>
</body>

</html>