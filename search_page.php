<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit();
}

// ---------- Add to Cart ----------
if(isset($_POST['add_to_cart'])){
   $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
   $product_price = $_POST['product_price'];
   $product_image = $_POST['product_image'];
   $product_quantity = $_POST['product_quantity'];

   $check_cart_numbers = mysqli_query($conn, "SELECT * FROM cart WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

   if(mysqli_num_rows($check_cart_numbers) > 0){
      $message[] = 'already added to cart!';
   }else{
      mysqli_query($conn, "INSERT INTO cart(user_id, name, price, quantity, image) 
         VALUES('$user_id', '$product_name', '$product_price', '$product_quantity', '$product_image')") 
         or die('query failed');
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
   <title>Search Books</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

<section class="search-form">
   <form action="" method="post">
      <input type="text" name="search" placeholder="Search by book title or author..." class="box" required>
      <input type="submit" name="submit" value="Search" class="btn">
   </form>
</section>

<section class="search-products" style="padding-top: 0;">
 
   <div class="box-container">
   <?php
   if(isset($_POST['submit'])){
      $search_item = trim($_POST['search']);

      // -------- Database Search ----------
      $search_item_db = mysqli_real_escape_string($conn, $search_item);
      $select_products = mysqli_query($conn, "
         SELECT * FROM products 
         WHERE name LIKE '%$search_item_db%' OR author LIKE '%$search_item_db%'
      ") or die('query failed');

      $matched_products = [];
      while($row = mysqli_fetch_assoc($select_products)){
         $matched_products[] = $row;
      }

      // ---- Show Database Books ----
      if(count($matched_products) > 0){
         foreach($matched_products as $fetch_product){
   ?>
      <form action="" method="post" class="box">
         <img src="uploaded_img/<?php echo $fetch_product['image']; ?>" alt="" class="image">
         <div class="name"><?php echo $fetch_product['name']; ?></div>
         <div class="author">By: <?php echo $fetch_product['author']; ?></div>
         <div class="price"><?php echo $fetch_product['price']; ?>/-</div>
         <input type="number" class="qty" name="product_quantity" min="1" value="1">
         <input type="hidden" name="product_name" value="<?php echo $fetch_product['name']; ?>">
         <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
         <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">
         <input type="submit" class="btn" value="Add to Cart" name="add_to_cart">
      </form>
   <?php
         }
      }

      // -------- Google Books API Search ----------
      $api_url = "https://www.googleapis.com/books/v1/volumes?q=".urlencode($search_item)."&maxResults=20";
      $api_response = file_get_contents($api_url);
      $api_data = json_decode($api_response, true);

      if(isset($api_data['items'])){
         $api_books = [];

         foreach($api_data['items'] as $book){
            $title = $book['volumeInfo']['title'] ?? 'No Title';
            $authors = isset($book['volumeInfo']['authors']) ? implode(", ", $book['volumeInfo']['authors']) : 'Unknown Author';
            $thumbnail = $book['volumeInfo']['imageLinks']['thumbnail'] ?? 'https://via.placeholder.com/150';
            $price = rand(10,50);

            // check title or author match
            if(stripos($title, $search_item) !== false || stripos($authors, $search_item) !== false){
               $api_books[] = [
                  'title' => $title,
                  'authors' => $authors,
                  'thumbnail' => $thumbnail,
                  'price' => $price
               ];
            }
         }

         // ---- Show API Books ----
         if(count($api_books) > 0){
            foreach($api_books as $book){
   ?>
      <form action="" method="post" class="box">
         <img src="<?php echo $book['thumbnail']; ?>" alt="" class="image">
         <div class="name"><?php echo $book['title']; ?></div>
         <div class="author">By: <?php echo $book['authors']; ?></div>
         <div class="price"><?php echo $book['price']; ?>/-</div>
         
         <input type="number" class="qty" name="product_quantity" min="1" value="1">
         <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($book['title']); ?>">
         <input type="hidden" name="product_price" value="<?php echo $book['price']; ?>">
         <input type="hidden" name="product_image" value="<?php echo $book['thumbnail']; ?>">
         <input type="submit" class="btn" value="Add to Cart" name="add_to_cart">
      </form>
   <?php
            }
         }
      }

      // -------- No Results Message ----------
      if(count($matched_products) == 0 && (!isset($api_books) || count($api_books) == 0)){
         echo '<p class="empty">No result found!</p>';
      }

   }else{
      echo '<p class="empty">Search something!</p>';
   }
   ?>
   </div>
</section>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
