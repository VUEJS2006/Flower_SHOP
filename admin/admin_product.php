<?php
@include 'config.php';
session_start();
error_reporting(1);
echo $_SESSION['admin_id'];
//if(!isset($admin_id)){
// header('location:login.php');
//};
@include '../config.php';
if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folter = 'uploaded_img/' . $image;

    $message = '';
    // Product Create
    $select_product_name = mysqli_query($conn, "SELECT * FROM `products` WHERE name = '$name'") or die('query failed');
    if (mysqli_num_rows($select_product_name) > 0) {
        $message = 'product name already exist!';
    } else {
        $insert_product = mysqli_query($conn, "INSERT INTO `products`(name,price,details,image) VALUE('$name', '$price', '$details', '$image')") or die('query faied');
        if ($insert_product) {
            if ($image_size > 2000000) {
                $message = 'image size is too large';
            } else {
                move_uploaded_file($image_tmp_name, $image_folter);
                $message = 'product add successfully!';
            }
        }
    }
}
// Product Delete
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $select_image_delete = mysqli_query($conn, "SELECT image FROM  `products` WHERE id = '$delete_id'") or die('query failed');
    $fetch_delete_image = mysqli_fetch_assoc($select_image_delete);
    unlink('uploaded_img/' . $fetch_delete_image['image']);
    mysqli_query($conn, "DELETE FROM `products` WHERE id = '$delete_id'") or die('query failed');
    header('location:admin_product.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php @include 'admin_header.php'; ?>
    <section class="add-product">
        <form action="" method="POST" enctype="multipart/form-data">
            <h3>Add new Product</h3>
            <input type="text" class="box" required placeholder="Enter Product Name" name="name">
            <input type="number" min="0" class="box" required placeholder="Enter Product Price" name="price">
            <textarea name="details" class="boxs" cols="30" rows="10" required placeholder="Enter Product Details"></textarea>
            <input type="file" accept="image/jpg, image/jpeg, image/png" required class="box" name="image">
            <input type="submit" value="Add Product" name="add_product" class="btn">
        </form>
    </section>
    <section class="show_product">
        <div class="box_container">
            <?php
            $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
            if (mysqli_num_rows($select_products) > 0) {
                while ($fetch_products = mysqli_fetch_assoc($select_products)) {
            ?>
                    <div class="box">
                        <div class="price">$<?php echo $fetch_products['price']; ?>/-</div>
                        <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">
                        <div class="name"><?php echo $fetch_products['name']; ?></div>
                        <div class="details"><?php echo $fetch_products['details']; ?></div>
                        <a href="../admin/admin_update_product.php?update=<?php echo $fetch_products['id']; ?>" class="option-btn">Update</a>
                        <a href="../admin/admin_product.php?delete=<?php echo $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">Delete</a>
                    </div>
            <?php
                }
            } else {
                echo ' <p class="empty">No Product added yet!</p>';
            }
            ?>
        </div>
    </section>





    <script src="../js/admin.js"></script>
</body>

</html>