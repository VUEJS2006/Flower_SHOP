<?php
error_reporting(1);
include 'config.php';
if (isset($_POST['submit'])) {
    $filter_name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $name = mysqli_real_escape_string($conn, $filter_name);
    $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $email = mysqli_real_escape_string($conn, $filter_email);
    $filter_password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
    $password = mysqli_real_escape_string($conn, md5($filter_password));
    $filter_cpassword = filter_var($_POST['cpass'], FILTER_SANITIZE_STRING);
    $cpassword = mysqli_real_escape_string($conn, md5($filter_cpassword));
    $filter_usertype = filter_var($_POST['user_type'], FILTER_SANITIZE_STRING);
    $user_type = mysqli_real_escape_string($conn, $filter_usertype);
    // user_type
    $admin_email = array(
        "admin@gmail.com",
        "admin1@gmail.com",
        "adminhtet@gmail.com"
    );
    if (in_array(strtolower($email), $admin_email)) {
        $user_type = "admin";
    } else {
        $user_type = "user";
    }

    $select_user = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');
    if (mysqli_num_rows($select_user) > 0) {
        $message[] = 'user already exist';
    } else {
        if ($pass != $cpass) {
            $message[] = 'confirm password not matched!';
        } else {
            mysqli_query($conn, "INSERT INTO `users`(`name`,`email`,`password`,`id`,`user_type`) VALUES('$name','$email','$password','$id','$user_type')");
            $message[] = 'register successfully!';
            header('location:login.php');
        };
    };
};
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php
    if (isset($message)) {
        foreach ($message as $message) {
            echo '<div class="message"><span>' . $message . '</span> <i class="fas fa-times" onclick="this.parentElement.style.display = `none`;"></i> </div>';
        };
    };
    ?>


    ?>
    <section class="form-container">
        <form action="" method="POST" style="border: 1px solid black;">
            <h3>register now</h3>
            <input type="text" name="name" class="box" placeholder="Enter your name" required style="border:1px solid black;">
            <input type="email" name="email" class="box" placeholder="Enter your email" required style="border:1px solid black;">
            <input type="password" name="password" class="box" placeholder="Enter your password" required style="border:1px solid black;">
            <input type="password" name="cpassword" class="box" placeholder="confirm your password" required style="border:1px solid black;">
            <input type="submit" class="btn" name="submit" value="Register now">
            <p>already have an account? <a href="login.php">Login Now</a></p>
        </form>
    </section>
</body>

</html>