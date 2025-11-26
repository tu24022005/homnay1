<?php

include 'components/connect.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location:home.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// LẤY THÔNG TIN USER
$select_profile = $conn->prepare("SELECT * FROM users WHERE id = ?");
$select_profile->execute([$user_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

// XỬ LÝ ĐẶT HÀNG
if (isset($_POST['submit'])) {

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $method = filter_var($_POST['method'], FILTER_SANITIZE_STRING);
    $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);

    $total_products = $_POST['total_products'];
    $total_price = $_POST['total_price'];

    // kiểm tra giỏ hàng
    $check_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
    $check_cart->execute([$user_id]);

    if ($check_cart->rowCount() == 0) {
        $message[] = 'Giỏ hàng đang trống!';
    } else {

        if ($address == '') {
            $message[] = 'Vui lòng thêm địa chỉ giao hàng!';
        } else {

            // Nếu chọn MOMO → bật popup QR
            if ($method == "momo") {
                echo "
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        document.getElementById('momoPopup').style.display = 'flex';
                    });
                </script>
                ";
            }

            // Tạo mã đơn hàng
            $order_code = "ORD-" . rand(100000, 999999);

            // LƯU ĐƠN HÀNG
            $insert_order = $conn->prepare("
                INSERT INTO orders 
                (user_id, order_code, name, email, number, address, method, total_products, total_price, placed_on) 
                VALUES 
                (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            $insert_order->execute([
                $user_id,
                $order_code,
                $name,
                $email,
                $number,
                $address,
                $method,
                $total_products,
                $total_price
            ]);

            // Lấy id đơn hàng
            $order_id = $conn->lastInsertId();

            // Lưu từng item thuộc đơn hàng
            $select_cart = $conn->prepare("
                SELECT cart.quantity, products.id AS product_id, products.price 
                FROM cart
                JOIN products ON cart.product_id = products.id
                WHERE cart.user_id = ?
            ");
            $select_cart->execute([$user_id]);

            while ($item = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                $insert_item = $conn->prepare("
                    INSERT INTO order_items (order_id, product_id, qty, price)
                    VALUES (?, ?, ?, ?)
                ");
                $insert_item->execute([
                    $order_id,
                    $item['product_id'],
                    $item['quantity'],
                    $item['price']
                ]);
            }

            // Xóa giỏ hàng
            $delete_cart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            $delete_cart->execute([$user_id]);

            $message[] = 'Đặt hàng thành công!';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Thanh toán</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'components/user_header.php'; ?>

<div class="heading">
   <h3>Thanh toán</h3>
   <p><a href="home.php">Trang chủ</a> <span> / Thanh toán</span></p>
</div>

<section class="checkout">

   <h1 class="title">Tóm tắt đơn hàng</h1>

   <form action="" method="post">

      <div class="cart-items">
         <h3>Các mặt hàng</h3>

         <?php
         $grand_total = 0;
         $cart_list = [];

         $select_cart = $conn->prepare("
            SELECT cart.quantity, products.name, products.price 
            FROM cart 
            JOIN products ON cart.product_id = products.id
            WHERE cart.user_id = ?
         ");
         $select_cart->execute([$user_id]);

         if ($select_cart->rowCount() > 0) {
            while ($row = $select_cart->fetch(PDO::FETCH_ASSOC)) {

               $cart_list[] = $row['name'] . ' (' . $row['price'] . ' x ' . $row['quantity'] . ')';
               $grand_total += $row['price'] * $row['quantity'];
         ?>
               <p>
                  <span class="name"><?= $row['name']; ?></span>
                  <span class="price">$<?= $row['price']; ?> x <?= $row['quantity']; ?></span>
               </p>
         <?php
            }
         } else {
            echo '<p class="empty">Giỏ hàng đang trống!</p>';
         }
         ?>

         <p class="grand-total">
            <span class="name">Tổng cộng :</span>
            <span class="price">$<?= $grand_total; ?></span>
         </p>

         <a href="cart.php" class="btn">Xem giỏ hàng</a>
      </div>

      <!-- hidden values -->
      <input type="hidden" name="total_products" value="<?= implode(', ', $cart_list); ?>">
      <input type="hidden" name="total_price" value="<?= $grand_total; ?>">

      <input type="hidden" name="name" value="<?= $fetch_profile['name']; ?>">
      <input type="hidden" name="number" value="<?= $fetch_profile['number']; ?>">
      <input type="hidden" name="email" value="<?= $fetch_profile['email']; ?>">
      <input type="hidden" name="address" value="<?= $fetch_profile['address']; ?>">

      <div class="user-info">
         <h3>Thông tin của bạn</h3>

         <p><i class="fas fa-user"></i><span><?= $fetch_profile['name']; ?></span></p>

         <p><i class="fas fa-envelope"></i><span><?= $fetch_profile['email']; ?></span></p>

         <a href="update_profile.php" class="btn">Chỉnh sửa thông tin</a>

         <h3>Địa chỉ giao hàng</h3>

         <p><i class="fas fa-map-marker-alt"></i>
            <span>
               <?= ($fetch_profile['address'] == '') ? 'Vui lòng thêm địa chỉ' : $fetch_profile['address']; ?>
            </span>
         </p>

         <a href="update_address.php" class="btn">Chỉnh sửa địa chỉ</a>

         <select name="method" class="box" required>
            <option value="" disabled selected>Chọn phương thức thanh toán</option>
            <option value="COD">Thanh toán khi nhận hàng</option>
            <option value="momo">Momo</option>
         </select>

         <input type="submit"
            value="Đặt hàng"
            name="submit"
            style="width:100%; background:var(--red); color:var(--white);"
            class="btn <?php echo ($fetch_profile['address'] == '') ? 'disabled' : ''; ?>">

      </div>

   </form>

</section>

<?php include 'components/footer.php'; ?>

<!-- POPUP QR MOMO -->
<div id="momoPopup" style="
    display:none;
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:rgba(0,0,0,.7);
    justify-content:center;
    align-items:center;
    z-index:9999;">
    
    <div style="background:#fff; padding:20px; border-radius:10px; text-align:center; width:350px;">
        <h2>Quét mã để thanh toán</h2>
        <img src="images/vcb.jpg" style="width:100%; border-radius:10px; margin:15px 0;">
        <button onclick="document.getElementById('momoPopup').style.display='none'"
                style="padding:10px 20px; font-size:18px; cursor:pointer;">
            Đóng
        </button>
    </div>
</div>

</body>
</html>
