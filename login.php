<?php
include 'components/connect.php';
session_start();

if(isset($_POST['submit'])){

   $role = $_POST['role'];
   $username = $_POST['email']; 
   $password = $_POST['pass'];

   // Lọc input
   $username = filter_var($username, FILTER_SANITIZE_STRING);
   $password = filter_var($password, FILTER_SANITIZE_STRING);

   // ==========================
   // 1) ĐĂNG NHẬP KHÁCH HÀNG
   // ==========================
   if($role == "user"){
      $select_user = $conn->prepare("SELECT * FROM `users` WHERE (email = ? OR username = ?) AND password = ?");
      $select_user->execute([$username, $username, $password]);

      if($select_user->rowCount() > 0){
         $row = $select_user->fetch(PDO::FETCH_ASSOC);
         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');
         exit;
      } else {
         $message[] = "Sai email/username hoặc mật khẩu!";
      }
   }

   // ==========================
   // 2) ĐĂNG NHẬP ADMIN
   // ==========================
   if($role == "admin"){
      $login_admin = $conn->prepare("SELECT * FROM `admin` WHERE username = ? AND password = ?");
      $login_admin->execute([$username, $password]);

      if($login_admin->rowCount() > 0){
         $fetch_admin = $login_admin->fetch(PDO::FETCH_ASSOC);
         $_SESSION['admin_id'] = $fetch_admin['id'];
         header('location:admin/dashboard.php');
         exit;
      } else {
         $message[] = "Sai tài khoản hoặc mật khẩu (Admin)!";
      }
   }

   // ==========================
   // 3) ĐĂNG NHẬP NHÂN VIÊN
   // ==========================
   if($role == "employee"){
      $login_emp = $conn->prepare("SELECT * FROM `employee` WHERE email = ? AND password = ?");
      $login_emp->execute([$username, $password]);

      if($login_emp->rowCount() > 0){
         $fetch_employee = $login_emp->fetch(PDO::FETCH_ASSOC);
         $_SESSION['employee_id'] = $fetch_employee['id'];
         header('location:employee/employee_dashboard.php');
         exit;
      } else {
         $message[] = "Sai email hoặc mật khẩu (Nhân viên)!";
      }
   }

}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Đăng nhập</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include 'components/user_header.php'; ?>

<section class="form-container">

   <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="message"><span>'.$msg.'</span></div>';
         }
      }
   ?>

   <form action="" method="post">
      <h3>Đăng nhập hệ thống</h3>

      <!-- Select loại tài khoản -->
      <select name="role" class="box" required>
         <option value="user">Khách hàng</option>
         <option value="admin">Quản trị viên</option>
         <option value="employee">Nhân viên</option>
      </select>

      <input type="text" name="email" required placeholder="Nhập email / username" class="box">

      <input type="password" name="pass" required placeholder="Nhập mật khẩu" class="box">

      <input type="submit" value="Đăng nhập ngay" name="submit" class="btn">

      <p>Không nhớ tài khoản? <a href="register.php">Tạo tài khoản</a></p>
   </form>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
