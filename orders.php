<?php

include 'components/connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
   header('location:home.php');
   exit;
}

$user_id = $_SESSION['user_id'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Đơn đặt hàng</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'components/user_header.php'; ?>

<div class="heading">
   <h3>Đơn đặt hàng</h3>
   <p><a href="home.php">Trang chủ</a> <span>/ Đơn hàng</span></p>
</div>

<section class="orders">

   <h1 class="title">Đơn hàng của bạn</h1>

   <div class="box-container">

      <?php
      // Lấy danh sách đơn hàng của user
      $select_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
      $select_orders->execute([$user_id]);

      if ($select_orders->rowCount() > 0) {

         while ($order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
            $order_id = $order['id'];
      ?>

         <div class="box">
            <p><b>Mã đơn hàng:</b> <span><?= $order['order_code']; ?></span></p>
            <p><b>Ngày tạo:</b> <span><?= $order['created_at']; ?></span></p>
            <p><b>Tổng tiền:</b> <span>$<?= $order['total']; ?></span></p>

            <br>
            <h4>Sản phẩm:</h4>

            <?php
            // Lấy danh sách sản phẩm trong đơn hàng
            $get_items = $conn->prepare("SELECT order_items.qty, order_items.price, products.name
                                         FROM order_items 
                                         JOIN products ON order_items.product_id = products.id
                                         WHERE order_items.order_id = ?");
            $get_items->execute([$order_id]);

            while ($item = $get_items->fetch(PDO::FETCH_ASSOC)) {
            ?>
               <p>
                  • <?= $item['name']; ?>  
                  (<?= $item['qty']; ?> x $<?= $item['price']; ?>)
               </p>
            <?php } ?>

         </div>

      <?php
         }
      } else {
         echo '<p class="empty">No Orders Placed Yet!</p>';
      }
      ?>

   </div>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
