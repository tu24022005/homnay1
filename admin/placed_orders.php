<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
   header('location:admin_login.php');
   exit;
}

if (isset($_POST['update_payment'])) {

   if (!isset($_POST['payment_status']) || $_POST['payment_status'] == '') {
      $message[] = 'Vui lòng chọn trạng thái thanh toán!';
   } else {
      $order_id = $_POST['order_id'];
      $payment_status = $_POST['payment_status'];

      $update_status = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
      $update_status->execute([$payment_status, $order_id]);

      $message[] = 'Cập nhật trạng thái thanh toán thành công!';
   }
}


if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];

   // Xóa item con trước
   $delete_items = $conn->prepare("DELETE FROM `order_items` WHERE order_id = ?");
   $delete_items->execute([$delete_id]);

   // Sau đó mới xóa đơn
   $delete_order = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
   $delete_order->execute([$delete_id]);

   $message[] = 'Xóa đơn hàng thành công!';
   header('location:placed_orders.php');
   exit;
}


?>

<!DOCTYPE html>
<html lang="vi">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Đơn hàng đã đặt</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/dashboard_style.css">
   <link rel="stylesheet" href="../css/table.css">
</head>

<body>

<?php include '../components/admin_header.php'; ?>

<section class="placed-orders">

   <h1 class="heading">Danh sách đơn hàng</h1>

   <div class="table_header">
      <p>Chi tiết đơn hàng</p>
      <div>
         <input placeholder="Nhập mã đơn hàng">
         <button class="add_new">Tìm kiếm</button>
      </div>
   </div>

   <div>
      <table class="table">
         <thead>
            <tr>
               <th>ID KH</th>
               <th>Ngày đặt</th>
               <th>Tên khách hàng</th>
               <th>Email</th>
               <th>Số điện thoại</th>
               <th>Địa chỉ</th>
               <th>Sản phẩm</th>
               <th>Tổng giá</th>
               <th>Phương thức</th>
               <th>Thao tác</th>
            </tr>
         </thead>

         <tbody>
            <?php
            $select_orders = $conn->prepare("SELECT * FROM `orders` ORDER BY id DESC");
            $select_orders->execute();

            if ($select_orders->rowCount() > 0) {
               while ($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)) {
            ?>
                  <tr>
                     <td><?= $fetch_orders['user_id']; ?></td>
                     <td><?= $fetch_orders['placed_on']; ?></td>
                     <td><?= $fetch_orders['name']; ?></td>
                     <td><?= $fetch_orders['email']; ?></td>
                     <td><?= $fetch_orders['number']; ?></td>
                     <td><?= $fetch_orders['address']; ?></td>
                     <td><?= $fetch_orders['total_products']; ?></td>
                     <td>$<?= $fetch_orders['total_price']; ?></td>
                     <td><?= $fetch_orders['method']; ?></td>

                     <td>
                        <form action="" method="POST">
                           <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">

                           <select name="payment_status" class="drop-down">
                              <option value="" disabled selected>
                                 <?=
                                    $fetch_orders['payment_status'] == 'pending'
                                    ? 'Chưa xử lý'
                                    : 'Đã thanh toán';
                                 ?>
                              </option>
                              <option value="pending">Chưa xử lý</option>
                              <option value="completed">Đã thanh toán</option>
                           </select>

                           <div class="flex-btn">
                              <input type="submit" class="btn" name="update_payment" value="Cập nhật">

                              <a href="placed_orders.php?delete=<?= $fetch_orders['id']; ?>"
                                 class="delete-btn"
                                 onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?');">
                                 Xóa
                              </a>
                           </div>
                        </form>
                     </td>
                  </tr>
            <?php
               }
            } else {
               echo '<p class="empty">Chưa có đơn hàng nào!</p>';
            }
            ?>
         </tbody>
      </table>
   </div>

</section>

<script src="../js/admin_script.js"></script>

</body>
</html>
