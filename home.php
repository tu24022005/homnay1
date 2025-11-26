<!--<?php

      include 'components/connect.php';

      session_start();

      if (isset($_SESSION['user_id'])) {
         $user_id = $_SESSION['user_id'];
      } else {
         $user_id = '';
      };

      include 'components/add_cart.php';
      if (isset($_POST['reserve'])) {

   $name = $_POST['name'];
   $phone = $_POST['phone'];
   $date = $_POST['date'];
   $time = $_POST['time'];
   $user_id = $_SESSION['user_id'] ?? null;

   $insert = $conn->prepare("INSERT INTO `reservations`(user_id, name, phone, date, time) VALUES(?,?,?,?,?)");
   $insert->execute([$user_id, $name, $phone, $date, $time]);

   $message[] = "Đặt bàn thành công!";
}


      ?> -->

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home</title>
   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <?php include 'components/user_header.php'; ?>

   <!-- showcase area -->

   <section class="hero">

      <div class="swiper hero-slider">

         <div class="swiper-wrapper">

            <div class="swiper-slide slide">
               <div class="content">
                  <span>Đặt hàng online</span>
                  <h3>Cà phê nghệ</h3>
                  <a href="menu.php" class="btn">Xem menu</a>
               </div>
               <div class="image">
                  <img src="images/cafenghe.jpg" alt="">
               </div>
            </div>

            <div class="swiper-slide slide">
               <div class="content">
                  <span>Đặt hàng online</span>
                  <h3>Pizza ngon</h3>
                  <a href="menu.php" class="btn">Xem menu</a>
               </div>
               <div class="image">
                  <img src="images/home-img-1.png" alt="">
               </div>
            </div>

            <div class="swiper-slide slide">
               <div class="content">
                  <span>Đặt hàng online</span>
                  <h3>bánh hamburger chezzy</h3>
                  <a href="menu.php" class="btn">Xem menu</a>
               </div>
               <div class="image">
                  <img src="images/home-img-2.png" alt="">
               </div>
            </div>

            <div class="swiper-slide slide">
               <div class="content">
                  <span>Đặt hàng online</span>
                  <h3>Gà nướng</h3>
                  <a href="menu.php" class="btn">Xem menu</a>
               </div>
               <div class="image">
                  <img src="images/home-img-3.png" alt="">
               </div>
            </div>

         </div>

         <div class="swiper-pagination"></div>

      </div>

   </section>

   <!-- booking Area -->

  <section class="booking">
   <h1 class="title">Đặt lịch trước</h1>

   <form action="" method="POST" class="bookinput">

      <input type="text" name="name" placeholder="Nhập tên của bạn" required>

      <label><h3>Và</h3></label>
      <input type="date" name="date" required>

      <label><h3 class="p-2">Lúc</h3></label>
      <input type="time" name="time" required>

      <input type="text" name="phone" placeholder="Số điện thoại" required>

      <input type="submit" name="reserve" class="btn" value="ĐẶT BÀN">
   </form>
</section>

   <!-- category Area -->

   <section class="category">

      <h1 class="title">Danh mục món ăn</h1>

      <div class="box-container">

         <a href="category.php?category=Coffee" class="box">
            <img src="images/cat-1.png" alt="">
            <h3>Coffee</h3>
         </a>

         <a href="category.php?category=Món ăn đặc biệt" class="box">
            <img src="images/cat-2.png" alt="">
            <h3>Món ăn đặc biệt</h3>
         </a>

         <a href="category.php?category=Đồ uống" class="box">
            <img src="images/cat-3.png" alt="">
            <h3>Đồ uống</h3>
         </a>

         <a href="category.php?category=Món tráng miệng" class="box">
            <img src="images/cat-4.png" alt="">
            <h3>Món tráng miệng</h3>
         </a>

      </div>

   </section>
   <!-- give way -->

   <!-- products -->

   <section class="products">

      <h1 class="title">Món ăn mới nhất</h1>

      <div class="box-container">

         <?php
         $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 8");
         $select_products->execute();
         if ($select_products->rowCount() > 0) {
            while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
         ?>
               <form action="" method="post" class="box">
                  <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
                  <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
                  <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
                  <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
                  <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
                  <button type="submit" class="fas fa-shopping-cart" name="add_to_cart"></button>
                  <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
                  <a href="category.php?category=<?= $fetch_products['category']; ?>" class="cat"><?= $fetch_products['category']; ?></a>
                  <div class="name"><?= $fetch_products['name']; ?></div>
                  <div class="flex">
                     <div class="price"><span>$</span><?= $fetch_products['price']; ?></div>
                     <input type="number" name="qty" class="qty" min="1" max="99" value="1" maxlength="2">
                  </div>
               </form>
         <?php
            }
         } else {
            echo '<p class="empty">no products added yet!</p>';
         }
         ?>

      </div>

      <div class="more-btn">
         <a href="menu.php" class="btn">Xem tất cả</a>
      </div>

   </section>


   

   <section class="products">

      <h1 class="title">Khám phá cửa hàng của chúng tôi</h1>

      <div class="box-container">

         <?php
         $select_products = $conn->prepare("SELECT * FROM `products` LIMIT 12");
         $select_products->execute();
         if ($select_products->rowCount() > 0) {
            while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) {
         ?>
               <form action="" method="post" class="box">
                  <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
                  <input type="hidden" name="name" value="<?= $fetch_products['name']; ?>">
                  <input type="hidden" name="price" value="<?= $fetch_products['price']; ?>">
                  <input type="hidden" name="image" value="<?= $fetch_products['image']; ?>">
                  <a href="quick_view.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
                  <button type="submit" class="fas fa-shopping-cart" name="add_to_cart"></button>
                  <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
                  <a href="category.php?category=<?= $fetch_products['category']; ?>" class="cat"><?= $fetch_products['category']; ?></a>
                  <div class="name"><?= $fetch_products['name']; ?></div>
                  <div class="flex">
                     <div class="price"><span>$</span><?= $fetch_products['price']; ?></div>
                     <input type="number" name="qty" class="qty" min="1" max="99" value="1" maxlength="2">
                  </div>
               </form>
         <?php
            }
         } else {
            echo '<p class="empty">no products added yet!</p>';
         }
         ?>

      </div>

      <div class="more-btn">
         <a href="product.php" class="btn">Xem tất cả</a>
      </div>

   </section>

   <!-- about section starts  -->

   <section class="about">

      <div class="row">

         <div class="image">
            <img src="images/whychoose.jpg" alt="">
         </div>

         <div class="content">
            <h3>Tại sao chọn chúng tôi?</h3>
            <p>Ngon</p>
            <a href="menu.php" class="btn">Thực đơn của chúng tôi</a>
         </div>

      </div>

   </section>

   <!-- about section ends -->

   <!-- steps section starts  -->

   <section class="steps">

      <h1 class="title">Các bước đơn giản</h1>

      <div class="box-container">

         <div class="box">
            <img src="images/step-1.png" alt="">
            <h3>Chọn thứ tự</h3>
            <p>Nhanh chóng , tiện lợi , dễ hiểu</p>
         </div>

         <div class="box">
            <img src="images/step-2.png" alt="">
            <h3>Giao hàng nhanh</h3>
            <p>Ship hỏa tốc , đồ nóng còn nguyên vị</p>
         </div>

         <div class="box">
            <img src="images/step-3.png" alt="">
            <h3>Món yêu thích</h3>
            <p>Dễ mê người uống</p>
         </div>

      </div>

   </section>
   <!-- For News Letter -->
  <section class="subscribe">
   <h1 class="title">Bảng tin</h1>
   <p>Đăng ký để nhận thông tin mới nhất</p>

   <form action="" method="post" class="sub-form">
      <input type="email" name="sub_email" placeholder="Vui lòng nhập email" class="email" required>
      <input type="submit" value="Đăng ký" name="send_subscribe" class="btn">
   </form>
</section>

   <!-- Map  -->



   <section class="contact">

      <div class="row">

         <div class="map">
            <iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3723.5439763625797!2d105.7469373150142!3d21.04647929251551!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x313455a5c9d63b87%3A0x3565c6e59c87e4ad!2sTrường%20Đại%20học%20Tài%20nguyên%20và%20Môi%20trường%20Hà%20Nội%20(HUNRE)!5e0!3m2!1svi!2svi!4v1700000000000!5m2!1svi!2svi" 
  width="600" 
  height="450" 
  style="border:0;"
  allowfullscreen="" 
  loading="lazy" 
  referrerpolicy="no-referrer-when-downgrade">
</iframe>


         </div>

         <form action="" method="post">
            <h3>Thông tin liên lạc thêm</h3>
            <input type="text" name="name" maxlength="50" class="box" placeholder="Vui lòng nhập tên" required>
            <input type="email" name="email" maxlength="50" class="box" placeholder="Vui lòng nhập Email" required>
            <textarea name="msg" class="box" required placeholder="Để lại tin nhắn " maxlength="500" cols="30" rows="10"></textarea>
            <input type="submit" value="Gửi" name="Gửi" class="btn">
         </form>

      </div>

   </section>


   <!-- steps section ends -->


   <?php include 'components/footer.php'; ?>


   <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
   <!-- custom js file link  -->
   <script src="js/script.js"></script>

   <script>
      var swiper = new Swiper(".hero-slider", {
         loop: true,
         grabCursor: true,
         effect: "flip",
         pagination: {
            el: ".swiper-pagination",
            clickable: true,
         },
      });
   </script>

</body>

</html>