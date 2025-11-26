<?php
if (isset($message)) {
   foreach ($message as $message) {
      echo '
      <div class="message">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <section class="flex">

      <a href="dashboard.php" class="logo">Người dùng <span>Panel</span></a>

      <nav class="navbar">

         <a href="dashboard.php">Trang chủ</a>

         <!-- Nút Đặt Bàn – To – Nổi Bật -->
         <a href="reservations.php" class="active-menu">
            <i class="fas fa-chair"></i> Đặt bàn
         </a>

         <a href="products.php">Sản phẩm</a>
         <a href="placed_orders.php">Đặt hàng</a>
         <a href="admin_accounts.php">Quản trị viên</a>
         <a href="users_accounts.php">Người dùng</a>
         <a href="employee_accounts.php">Nhân viên</a>
         <a href="messages.php">Tin nhắn</a>

      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
      </div>

      <div class="profile">
         <?php
         $select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
         $select_profile->execute([$admin_id]);
         $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <p><?= $fetch_profile['name']; ?></p>
         <a href="update_profile.php" class="btn">Cập nhật</a>
         <a href="../components/admin_logout.php"
            onclick="return confirm('Bạn chắc chắn muốn đăng xuất?');"
            class="delete-btn">Đăng xuất</a>
      </div>

   </section>

</header>
