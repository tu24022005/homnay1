<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
   header('location:admin_login.php');
}

$update_id = $_GET['update'] ?? 0;

// Khi bấm "Cập nhật"
if (isset($_POST['update_employee'])) {

   $id = $_POST['id'];
   $name = $_POST['name'];
   $age = $_POST['age'];
   $sex = $_POST['sex'];
   $phone = $_POST['phone'];
   $email = $_POST['email'];
   $address = $_POST['address'];

   $update = $conn->prepare("UPDATE employee SET 
      name = ?, 
      age = ?, 
      sex = ?, 
      phone = ?, 
      email = ?, 
      address = ?
      WHERE id = ?
   ");

   $update->execute([$name, $age, $sex, $phone, $email, $address, $id]);

   $message[] = 'Cập nhật nhân viên thành công!';
   header('location:employee_accounts.php');
}

$select = $conn->prepare("SELECT * FROM employee WHERE id = ?");
$select->execute([$update_id]);
$employee = $select->fetch(PDO::FETCH_ASSOC);

if (!$employee) {
   echo "<h1>Không tìm thấy nhân viên!</h1>";
   exit;
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
   <meta charset="UTF-8">
   <title>Cập nhật nhân viên</title>
   <link rel="stylesheet" href="../css/dashboard_style.css">
</head>

<body>

<?php include '../components/admin_header.php'; ?>

<section class="update-form">

   <h1 class="heading">Cập nhật nhân viên</h1>

   <form action="" method="post" class="box">

      <input type="hidden" name="id" value="<?= $employee['id']; ?>">

      <span>Tên nhân viên:</span>
      <input type="text" name="name" class="box" required value="<?= $employee['name']; ?>">

      <span>Tuổi:</span>
      <input type="number" name="age" class="box" required value="<?= $employee['age']; ?>">

      <span>Giới tính:</span>
      <select name="sex" class="box" required>
         <option value="Nam" <?= $employee['sex']=="Nam" ? "selected":"" ?>>Nam</option>
         <option value="Nữ" <?= $employee['sex']=="Nữ" ? "selected":"" ?>>Nữ</option>
      </select>

      <span>Số điện thoại:</span>
      <input type="text" name="phone" class="box" required value="<?= $employee['phone']; ?>">

      <span>Email:</span>
      <input type="email" name="email" class="box" required value="<?= $employee['email']; ?>">

      <span>Địa chỉ:</span>
      <input type="text" name="address" class="box" required value="<?= $employee['address']; ?>">

      <input type="submit" name="update_employee" value="Cập nhật" class="btn">
      <a href="employee_accounts.php" class="delete-btn">Quay lại</a>

   </form>

</section>

</body>
</html>
