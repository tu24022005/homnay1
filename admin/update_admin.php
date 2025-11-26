<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
}

if(isset($_GET['update'])){
   $update_id = $_GET['update'];
   $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
   $select_admin->execute([$update_id]);
   $fetch_admin = $select_admin->fetch(PDO::FETCH_ASSOC);
}

if(isset($_POST['update_admin'])){
   $id = $_POST['id'];
   $name = $_POST['name'];
   $password = $_POST['password'];

   $update_query = $conn->prepare("UPDATE `admin` SET name = ?, password = ? WHERE id = ?");
   $update_query->execute([$name, $password, $id]);

   $message[] = 'Cập nhật tài khoản thành công!';
   header('location:admin_accounts.php');
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
   <meta charset="UTF-8">
   <title>Cập nhật tài khoản admin</title>
   <link rel="stylesheet" href="../css/dashboard_style.css">
</head>

<body>

<?php include '../components/admin_header.php'; ?>

<section class="form-container">

   <form action="" method="POST">
      <h3>Cập nhật tài khoản</h3>

      <input type="hidden" name="id" value="<?= $fetch_admin['id']; ?>">

      <input type="text" name="name" value="<?= $fetch_admin['name']; ?>" required class="box">

      <input type="text" name="password" value="<?= $fetch_admin['password']; ?>" required class="box">

      <input type="submit" name="update_admin" class="btn" value="Cập nhật">
   </form>

</section>

</body>
</html>
