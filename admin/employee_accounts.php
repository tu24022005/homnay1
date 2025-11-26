<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
   header('location:admin_login.php');
}

// Xóa nhân viên
if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $delete_employees = $conn->prepare("DELETE FROM `employee` WHERE id = ?");
   $delete_employees->execute([$delete_id]);
   header('location:employee_accounts.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>employees accounts</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <link rel="stylesheet" href="../css/dashboard_style.css">
   <link rel="stylesheet" href="../css/table.css">

</head>

<body>

   <?php include '../components/admin_header.php' ?>

   <section class="accounts">
      <h1 class="heading">Quản lý nhân viên</h1>

      <div class="table_header">
         <p>Chi tiết nhân viên</p>
         <div>
            <input placeholder="Tên nhân viên">
            <button class="add_new">Tìm kiếm</button>
            <a href="register_employee.php">
               <button class="add_new">Thêm nhân viên</button>
            </a>
         </div>
      </div>

      <div>
         <table class="table">
            <thead>
               <tr>
                  <th>Số thứ tự</th>
                  <th>Tên</th>
                  <th>Tuổi</th>
                  <th>Giới tính</th>
                  <th>Số điện thoại</th>
                  <th>Email</th>
                  <th>Địa chỉ</th>
                  <th>Hành động</th>
               </tr>
            </thead>
            <tbody>

               <?php
               $select_account = $conn->prepare("SELECT * FROM `employee`");
               $select_account->execute();

               if ($select_account->rowCount() > 0) {
                  while ($fetch_accounts = $select_account->fetch(PDO::FETCH_ASSOC)) {
               ?>

                     <tr>
                        <td><span><?= $fetch_accounts['id']; ?></span></td>
                        <td><span><?= $fetch_accounts['name']; ?></span></td>
                        <td><span><?= $fetch_accounts['age']; ?></span></td>
                        <td><span><?= $fetch_accounts['sex']; ?></span></td>
                        <td><span><?= $fetch_accounts['phone']; ?></span></td>
                        <td><span><?= $fetch_accounts['email']; ?></span></td>
                        <td><span><?= $fetch_accounts['address']; ?></span></td>

                        <td>
                           <!-- Sửa ID sai thành fetch_accounts -->
                           <a href="update_employee.php?update=<?= $fetch_accounts['id']; ?>">
                              <button><i class="fa-solid fa-pen-to-square"></i></button>
                           </a>

                           <a href="employee_accounts.php?delete=<?= $fetch_accounts['id']; ?>"
                              onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?');">
                              <button><i class="fa-solid fa-trash"></i></button>
                           </a>
                        </td>
                     </tr>

               <?php
                  }
               } else {
                  echo '<p class="empty"> Không có tài khoản nào khả dụng</p>';
               }
               ?>

            </tbody>
         </table>
      </div>

   </section>

   <script src="../js/admin_script.js"></script>

</body>

</html>
