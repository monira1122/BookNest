<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

if(isset($_POST['add_to_cart'])){

   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = $_POST['product_quantity'];

   $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

   if(mysqli_num_rows($check_cart_numbers) > 0){
      $message[] = 'already added to cart!';
   }else{
      mysqli_query($conn, "INSERT INTO `cart`(user_id, name, price, quantity, image) 
      VALUES('$user_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") or die('query failed');
      $message[] = 'product added to cart!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

</head>
<body>
   
<?php include 'header.php'; ?>

<section class="home">
   <div class="content">
      <h3>Hand Picked Book to your door.</h3>
      <p>Discover a world of knowledge and imagination. Browse, explore, and find your next favorite book with ease.</p>
      <a href="about.php" class="white-btn">Discover more</a>
   </div>
</section>

<section class="products">

   <h1 class="title">latest products</h1>

   <div class="box-container">

      <?php  
         $select_products = mysqli_query($conn, "SELECT * FROM `products` LIMIT 15") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
     <form action="" method="post" class="box" data-aos="fade-up" data-aos-delay="20">
        <!-- Product Image -->
        <img class="image" src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">

        <!-- Book Name -->
        <div class="name"><?php echo $fetch_products['name']; ?></div>

        <!-- Author Name (NEW) -->
        <div class="author">By: <?php echo $fetch_products['author']; ?></div>

        <!-- Price -->
        <div class="price"><?php echo $fetch_products['price']; ?>/-</div>

        <!-- Quantity and Hidden Fields -->
        <input type="number" min="1" name="product_quantity" value="1" class="qty">
        <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
        <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
        <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">

        <!-- Add to Cart Button -->
        <input type="submit" value="add to cart" name="add_to_cart" class="btn">
     </form>
      <?php
         }
      }else{
         echo '<p class="empty">no products added yet!</p>';
      }
      ?>
   </div>

   <div class="load-more" style="margin-top: 2rem; text-align:center">
      <a href="shop.php" class="option-btn">load more</a>
   </div>

</section>

<section class="about">
   <div class="flex">
      <div class="image">
         <img src="img/home (1).jpg" alt="">
      </div>
      <div class="content">
         <h3>about us</h3>
         <p>We are passionate about books and dedicated to bringing readers closer to the stories they love. Our mission is to make reading simple, enjoyable, and accessible for everyone.</p>
         <a href="about.php" class="btn">read more</a>
      </div>
   </div>
</section>

<section class="home-contact">
   <div class="content">
      <h3>Have any questions?</h3>
      <p>We’d love to hear from you. Whether it’s about books, orders, or suggestions, reach out anytime and our team will assist you as soon as possible.</p>
      <a href="contact.php" class="white-btn">contact us</a>
   </div>
</section>

<?php include 'footer.php'; ?>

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
