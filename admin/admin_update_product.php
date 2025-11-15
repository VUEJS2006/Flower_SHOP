<?php
@include 'config.php';
session_start();
error_reporting(1);
echo $_SESSION['admin_id'];
@include '../config.php';


if (isset($_POST['update_product'])) {
    $update_p_id = $_POST['update_p_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    mysqli_query($conn, "UPDATE `products` SET name = '$name', details = '$details', price = '$price' WHERE id = '$update_p_id'") or die('qusry failed');

    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folter = 'uploaded_img/' . $image;
    $old_image = $_POST['update_p_image'];

    if (!empty($image)) {
        if ($image_size > 2000000) {
            $message = 'image file size is too large!';
        } else
            mysqli_query($conn, "UPDATE `products` SET image = '$image' WHERE id = '$update_p_id'") or die('query failed');
        move_uploaded_file($image_tmp_name, $image_folter);
        unlink('uploaded_img/' . $old_image);
        $message = 'image updated successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php @include 'admin_header.php'; ?>
    <section class="update_product">
    <?php if (!empty($message)) { ?>
            <div class="message__container">
                <?php echo $message; ?>
            </div>
        <?php } ?>
        <?php
        
        $update_id = $_GET['update'];
        $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$update_id'") or die('query failed');
        if (mysqli_num_rows($select_products) > 0) {
            while ($fetch_products = mysqli_fetch_assoc($select_products)) {
        ?>
                <form action="" method="POST" enctype="multipart/form-data">
                    <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="" class="image">
                    <input type="hidden" value="<?php echo $fetch_products['id']; ?>" name="update_p_id">
                    <input type="hidden" value="<?php echo $fetch_products['image']; ?>" name="update_p_image">
                    <input type="text" class="box" value="<?php echo $fetch_products['name']; ?>" required placeholder="Update Product Name" name="name">
                    <input type="number" min="0" class="box" value="<?php echo $fetch_products['price']; ?>" required placeholder="Update Product Price" name="price">
                    <textarea name="details" class="boxs" cols="30" rows="10" required placeholder="Update Product Details"><?php echo $fetch_products['details']; ?></textarea>
                    <input type="file" accept="image/jpg, image/jpeg, image/png" class="box" name="image">
                    <input type="submit" value="Update Product" name="update_product" class="btn">
                    <a href="../admin/admin_product.php" class="option-btn">Go Back</a>
                </form>
        <?php
            }
        } else {
            echo '<p class="empty">No Update Product Select</p>';
        }
        ?>
    </section>
    <script src="../js/admin.js"></script>
</body>

</html>