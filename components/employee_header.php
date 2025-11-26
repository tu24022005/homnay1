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

      <a href="employee_dashboard.php" class="logo">Bảng nhân viên <span>Cafe</span></a>

      <nav class="navbar">

         <a href="employee_dashboard.php">Trang chủ</a>

         <!-- Nút Đặt Bàn thêm vào cho nhân viên -->
         <a href="reservations.php" class="active-menu">
            <i class="fas fa-chair"></i> Đặt bàn
         </a>

         <a href="products.php">Sản phẩm</a>
         <a href="placed_orders.php">Đơn hàng</a>

      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
      </div>

      <div class="profile">
         <?php
         $select_profile = $conn->prepare("SELECT * FROM `employee` WHERE id = ?");
         $select_profile->execute([$employee_id]);
         $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <p><?= $fetch_profile['name']; ?></p>

         <a href="../components/employee_logout.php" onclick="return confirm('Bạn có chắc muốn đăng xuất?');" class="delete-btn">
            Đăng xuất
         </a>
      </div>

   </section>

</header>
