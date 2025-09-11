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

   <div class="flex">

      <a href="admin_page.php" class="logo">Admin<span>Panel</span></a>

      <nav class="navbar">
         <a href="admin_page.php" class="<?= ($page=='admin_page.php')?'active':'' ?>">Home</a>
         <a href="admin_products.php" class="<?= ($page=='admin_products.php')?'active':'' ?>">Products</a>
         <a href="admin_orders.php" class="<?= ($page=='admin_orders.php')?'active':'' ?>">Orders</a>
         <a href="admin_users.php" class="<?= ($page=='admin_users.php')?'active':'' ?>">Users</a>
         <a href="admin_contacts.php" class="<?= ($page=='admin_contacts.php')?'active':'' ?>">Messages</a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
      </div>

      <div class="account-box" style="text-align: left;">
         <p>Username : <span><?php echo $_SESSION['admin_name']; ?></span></p>
         <p>Email : <span><?php echo $_SESSION['admin_email']; ?></span></p>
         <a href="logout.php" class="delete-btn">logout</a>
       

   </div>

</header>