<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'header.php'; ?>

<div class="heading-slider">
    <div class="slides">
        <img src="img/new.jpg" alt="Slide 1" class="first">
        <img src="img/img10.jpg" alt="Slide 2">
        <img src="img/img1.jpg" alt="Slide 3">
        <img src="img/img7.jpg" alt="Slide 4">
    </div>
   
</div>



<section class="about">

   <div class="flex">

      <div class="image">
         <img src="img/all1.jpg" alt="img">
      </div>

      <div class="content">
         <h3>Why choose us?</h3>
         <p>We are passionate about books and dedicated to bringing readers closer to the stories they love. Our mission is to make reading simple, enjoyable, and accessible for everyone.</p>
         
      </div>

   </div>

</section>


<?php include 'footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>
