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
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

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

<section class="reviews">

   <h1 class="title">client's reviews</h1>

   <div class="box-container">

      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/pic-2.png" alt="">
         <p>I recently bought a book from BookNest and the process was really smooth.My order was delivered quickly, and overall I’m very satisfied with the service.
</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Maria</h3>
      </div>

      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/pic-1.png" alt="">
         <p>I recently bought a book from BookNest and the process was really smooth.My order was delivered quickly, and overall I’m very satisfied with the service.
</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>John deo</h3>
      </div>

      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/pic-3.png" alt="">
         <p>I recently bought a book from BookNest and the process was really smooth.My order was delivered quickly, and overall I’m very satisfied with the service.
</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Jacky</h3>
      </div>

      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/pic-4.png" alt="">
         <p>I recently bought a book from BookNest and the process was really smooth.My order was delivered quickly, and overall I’m very satisfied with the service.
</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Natalia</h3>
      </div>

      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/pic-5.png" alt="">
         <p>I recently bought a book from BookNest and the process was really smooth.My order was delivered quickly, and overall I’m very satisfied with the service.
</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Charlie</h3>
      </div>

      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/pic-6.png" alt="">
         <p>I recently bought a book from BookNest and the process was really smooth.My order was delivered quickly, and overall I’m very satisfied with the service.
</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Luci</h3>
      </div>

   </div>

</section>

<section class="authors" data-aos="fade-up" data-aos-delay="20">

   <h1 class="title">great authors</h1>

   <div class="box-container" >


      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/author-2.jpg" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>Ave Gomes</h3>
      </div>
      
      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/humayun_ahmed-transformed.jpeg" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>Humayun Ahmed</h3>
      </div>

      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/author-4.jpg" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>Victoria</h3>
      </div>

      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/author-5.jpg" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>Mark Devid</h3>
      </div>

      <div class="box" data-aos="fade-up" data-aos-delay="20">
         <img src="img/author-6.jpg" alt="">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>
         <h3>Richard Belly</h3>
      </div>

   </div>

</section>


<?php include 'footer.php'; ?>

<!-- custom js file link  -->
<!-- custom js file link  -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="js/script.js"></script>
<script>
   AOS.init({
      duration: 2000,
      once: false
   });
</script>

</body>
</html>
