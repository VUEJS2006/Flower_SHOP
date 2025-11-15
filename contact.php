<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    header('location:login.php');
};

if (isset($_POST['send'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $number = mysqli_real_escape_string($conn, $_POST['number']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $select_message = mysqli_query($conn, "SELECT * FROM `message` WHERE name = '$name' AND email = '$email' AND number = '$number' AND message = '$msg'") or die('query failed');
    
   if(mysqli_num_rows($select_message) > 0){
      $message[] = 'message send already';
   }else{
    mysqli_query($conn, "INSERT INTO `message`(user_id, name, email, number, message) VALUES ('$user_id', '$name', '$email', '$number', '$msg')") or die('query failed');
    $message[] = 'message sent successfully!';
   }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" type="text/css" href="./css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <?php @include 'header.php'; ?>
    <section class="Heading">
        <h3>contact us</h3>
        <p><a href="index.php">home</a> / contact </p>
    </section>
    <section id="contact" class="contact">
        <form action="" method="POST">
            <h3>send us message!</h3>
            <input type="text" placeholder="Enter your name" class="boxs" name="name" class="boxs" required>
            <input type="email" placeholder="Enter your Email" class="boxs" name="email" class="boxs" required>
            <input type="number" placeholder="Enter your mobile" class="boxs" name="number" class="boxs" required>
            <textarea name="message" class="boxs" cols="30" rows="10" placeholder="Enter your message" required></textarea>
            <input type="submit" value="send message" class="btn" name="send">
        </form>
    </section>
    









    <?php @include 'footer.php'; ?>
    <script src="./js/script.js"></script>

</body>

</html>