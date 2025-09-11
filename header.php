<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

// current page detect করলাম
$page = basename($_SERVER['PHP_SELF']);
?>

<header class="header">

   <div class="header-2">
      <div class="flex">
         <a href="home.php" class="logo">BookNest</a>

         <nav class="navbar">
            <a href="home.php" class="<?= ($page=='home.php')?'active':'' ?>">Home</a>
            <a href="about.php" class="<?= ($page=='about.php')?'active':'' ?>">About</a>
            <a href="shop.php" class="<?= ($page=='shop.php')?'active':'' ?>">Shop</a>
            <a href="contact.php" class="<?= ($page=='contact.php')?'active':'' ?>">Contact</a>
            <a href="orders.php" class="<?= ($page=='orders.php')?'active':'' ?>">Orders</a>
         </nav>

         <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <a href="search_page.php" class="fas fa-search"></a>
            <div id="user-btn" class="fas fa-user"></div>
            <?php
               $select_cart_number = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
               $cart_rows_number = mysqli_num_rows($select_cart_number); 
            ?>
            <a href="cart.php"> <i class="fas fa-shopping-cart"></i> <span>(<?php echo $cart_rows_number; ?>)</span> </a>
         </div>

         <div class="user-box" style="z-index: 100;">
            <p style="text-align: left;">Username : <span><?php echo $_SESSION['user_name']; ?></span></p>
            <p style="text-align: left;">Email : <span><?php echo $_SESSION['user_email']; ?></span></p>
            <a href="logout.php" class="delete-btn">logout</a>
         </div>
      </div>
   </div>

</header>
