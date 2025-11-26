<?php
include 'components/connect.php';

session_start();

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   $user_id = '';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Về Chúng Tôi</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">

   <style>
      /* Ông Chủ */
      .card {
         max-width: 950px;
         margin: 50px auto;
         display: flex;
         gap: 40px;
         align-items: center;
         padding: 20px;
      }

      .card-img {
         width: 300px;
         height: 330px;
         object-fit: cover;
         border-radius: 15px;
      }

      .doc {
         flex: 1;
      }

    /* TEAM SECTION – CĂN GIỮA ĐẸP */
.team {
   text-align: center;
   padding: 40px 0;
   display: flex;
   flex-direction: column;
   align-items: center;
}

.team-wrapper {
   width: 100%;
   max-width: 1100px;
   display: flex;
   justify-content: center;     /* căn giữa ngang */
   align-items: flex-start;
   gap: 30px;
   flex-wrap: wrap;
}

.team .box {
   width: 220px;
   text-align: center;
}

.team .box img {
   width: 220px;
   height: 240px;
   border-radius: 12px;
   object-fit: cover;
   box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}


      .team h2 {
         margin-top: 10px;
         font-size: 18px;
      }

      /* Mission Section */
      .about .row {
         max-width: 1100px;
         margin: auto;
         display: flex;
         align-items: center;
         gap: 40px;
         padding: 40px 20px;
      }

      .about .image img {
         width: 450px;
         border-radius: 15px;
      }
   </style>

</head>

<body>

   <?php include 'components/user_header.php'; ?>

   <div class="heading">
      <h3>Về Chúng Tôi</h3>
      <p><a href="home.php">Trang chủ</a> <span> / Về</span></p>
   </div>

   <!-- ÔNG CHỦ -->
   <section class="card">
      <img src="images/tuan.JPG" class="card-img">

      <div class="doc">
         <h3 class="title">Ông Chủ</h3>
         <p><b>Tuấn Hải Phòng</b></p>
         <p>
            Lông Bông,<br>
            Đại học Tài Nguyên và Môi Trường Hà Nội <br>
            <b>Nơi ở:</b> Cổng sau trường Hunre <br>
            <b>Email:</b> tuanhp@gmail.com
         </p>
         <br>
         <a href="https://www.facebook.com/nguyen.tuan.677452?locale=vi_VN" target="_blank" class="btn">Tìm hiểu thêm</a>
      </div>

   </section>

   <!-- ĐỘI NGŨ HỖ TRỢ -->
   <section class="team">
      <h1 class="title">Đội Ngũ Hỗ Trợ</h1>

      <div class="swiper-wrapper">
         <div class="box">
            <img src="images/anh1.jpg">
            <h2>Nguyễn Văn Tú</h2>
            <h3>ID: 24-02-2005</h3>
         </div>

         <div class="box">
            <img src="images/sifat.jpg">
            <h2>Đỗ Thị Thu</h2>
            <h3>ID: 15-02-2005</h3>
         </div>

         <div class="box">
            <img src="images/nijor.jpg">
            <h2>Nguyễn Trung Hiếu</h2>
            <h3>ID: 20-08-2005</h3>
         </div>

         <div class="box">
            <img src="images/Niloy.jpg">
            <h2>Nguyễn Văn Nam</h2>
            <h3>ID: 26-12-2005</h3>
         </div>
      </div>
   </section>

   <!-- Sứ Mệnh -->
   <section class="about">
      <div class="row">

         <div class="image">
            <img src="images/about-card.jpg">
         </div>

         <div class="content">
            <h3>Sứ mệnh của chúng tôi</h3>
            <p>Tại quán cà phê, sứ mệnh của chúng tôi là lan tỏa năng lượng tích cực.</p>
            <br><br>
            <p>Chúng tôi đã sử dụng cà phê như một chất xúc tác để truyền cảm hứng cho cộng đồng, các mối quan hệ và những chuyến phiêu lưu.</p>
            <a href="menu.php" class="btn">Thực đơn của chúng tôi</a>
         </div>

      </div>
   </section>

   <!-- Steps -->
   <?php include 'components/footer.php'; ?>

   <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
   <script src="js/script.js"></script>

</body>

</html>
