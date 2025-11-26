<?php

include 'components/connect.php';

session_start();

if (!isset($_SESSION['user_id'])) {
   header('location:home.php');
   exit;
}

$user_id = $_SESSION['user_id'];

// Lấy dữ liệu cũ
$select_user = $conn->prepare("SELECT * FROM users WHERE id = ?");
$select_user->execute([$user_id]);
$fetch_user = $select_user->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {

   $flat = filter_var($_POST['flat'], FILTER_SANITIZE_STRING);
   $building = filter_var($_POST['building'], FILTER_SANITIZE_STRING);
   $area = filter_var($_POST['area'], FILTER_SANITIZE_STRING);
   $town = filter_var($_POST['town'], FILTER_SANITIZE_STRING);
   $city = filter_var($_POST['city'], FILTER_SANITIZE_STRING);
   $state = filter_var($_POST['state'], FILTER_SANITIZE_STRING);
   $country = filter_var($_POST['country'], FILTER_SANITIZE_STRING);
   $pin_code = filter_var($_POST['pin_code'], FILTER_SANITIZE_STRING);

   $full_address = "$flat, $building, $area, $town, $city, $state, $country - $pin_code";

   $update = $conn->prepare("
      UPDATE users SET 
         address = ?, 
         country = ?, 
         city = ?, 
         state = ?, 
         pin_code = ?
      WHERE id = ?
   ");

   $update->execute([$full_address, $country, $city, $state, $pin_code, $user_id]);

   $message[] = 'Cập nhật địa chỉ thành công!';
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Cập nhật địa chỉ</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php include 'components/user_header.php'; ?>

<section class="form-container">

   <form action="" method="post">
      <h3>Cập nhật địa chỉ</h3>

      <input type="text" class="box" placeholder="Căn hộ số" name="flat" required>

      <input type="text" class="box" placeholder="Tòa nhà" name="building" required>

      <input type="text" class="box" placeholder="Tên khu vực" name="area" required>

      <input type="text" class="box" placeholder="Phường / Thị trấn" name="town" required>

      <input type="text" class="box" placeholder="Thành phố" name="city" required>

      <input type="text" class="box" placeholder="Tỉnh / Bang" name="state" required>

      <input type="text" class="box" placeholder="Quốc gia" name="country" required>

      <input type="number" class="box" placeholder="Mã bưu chính" name="pin_code" required>

      <input type="submit" value="Lưu địa chỉ" name="submit" class="btn">
   </form>

</section>

<?php include 'components/footer.php'; ?>

</body>
</html>
