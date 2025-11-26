<?php
// đảm bảo biến $user_id luôn tồn tại
if(!isset($user_id)){
   $user_id = '';
}

// hiển thị thông báo nếu có
if (isset($message)) {
   foreach ($message as $msg) {
      echo '
      <div class="message">
         <span>' . $msg . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <section class="flex">

      <a href="home.php" class="logo">
         <img src="images/logo.png" alt="Cafe Shop 😋">
      </a>

      <nav class="navbar">
         <a href="home.php">Trang chủ</a>
         <a href="about.php">Giới thiệu</a>
         <a href="product.php">Sản phẩm</a>
         <a href="menu.php">Thực đơn</a>
         <a href="orders.php">Đặt hàng</a>
         <a href="contact.php">Liên hệ</a>
      </nav>

      <div class="icons">
         <?php
         $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
         $count_cart_items->execute([$user_id]);
         $total_cart_items = $count_cart_items->rowCount();
         ?>
         <a href="search.php"><i class="fas fa-search"></i></a>
         <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?= $total_cart_items; ?>)</span></a>

         <!-- Nhấn icon user → luôn mở profile box -->
         <div id="user-btn" class="fas fa-user"></div>

         <div id="menu-btn" class="fas fa-bars"></div>
      </div>

      <div class="profile">

         <?php
         // Nếu tài khoản user đã đăng nhập → show thông tin
         $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
         $select_profile->execute([$user_id]);

         if ($select_profile->rowCount() > 0) {
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
            <p class="name"><?= $fetch_profile['name']; ?></p>
            <div class="flex">
               <a href="profile.php" class="btn">Tài khoản</a>
               <a href="components/user_logout.php"
                  onclick="return confirm('Bạn có chắc muốn đăng xuất?');"
                  class="delete-btn">Đăng xuất</a>
            </div>

         <?php } else { ?>

            <!-- Chưa đăng nhập → chuyển sang login chung -->
            <p class="name">Vui lòng đăng nhập</p>
            <a href="login.php" class="btn">Đăng nhập</a>

         <?php } ?>

      </div>

   </section>

</header>
