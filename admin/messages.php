<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
   header('location:admin_login.php');
}

// Xóa tin nhắn
if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $delete_message = $conn->prepare("DELETE FROM `messages` WHERE id = ?");
   $delete_message->execute([$delete_id]);
   header('location:messages.php');
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Quản lý tin nhắn</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/dashboard_style.css">
   <link rel="stylesheet" href="../css/table.css">
</head>

<body>

   <?php include '../components/admin_header.php' ?>

   <!-- messages section starts  -->
   <section class="messages">

      <h1 class="heading">Quản lý tin nhắn</h1>

      <div class="table_header">
         <p>Chi tiết tin nhắn</p>
         <div>
            <input placeholder="Tên khách hàng">
            <button class="add_new">Tìm kiếm</button>
         </div>
      </div>

      <div>
         <table class="table">
            <thead>
               <tr>
                  <th>Tên khách</th>
                  <th>Số điện thoại</th>
                  <th>Email</th>
                  <th>Nội dung</th>
                  <th>Hành động</th>
               </tr>
            </thead>

            <tbody>
               <?php
               $select_messages = $conn->prepare("SELECT * FROM `messages`");
               $select_messages->execute();

               if ($select_messages->rowCount() > 0) {
                  while ($fetch_messages = $select_messages->fetch(PDO::FETCH_ASSOC)) {
               ?>
                        <tr>
                           <td><?= $fetch_messages['name']; ?></td>
                           <td><?= $fetch_messages['number']; ?></td>
                           <td><?= $fetch_messages['email']; ?></td>
                           <td><?= $fetch_messages['message']; ?></td>
                           <td>
                              <a href="messages.php?delete=<?= $fetch_messages['id']; ?>"
                                 onclick="return confirm('Bạn có chắc muốn xóa tin nhắn này không?');">
                                 <button><i class="fa-solid fa-trash"></i></button>
                              </a>
                           </td>
                        </tr>
               <?php
                  }
               } else {
                  echo '<p class="empty">Hiện chưa có tin nhắn nào!</p>';
               }
               ?>
            </tbody>
         </table>
      </div>

   </section>

   <script src="../js/admin_script.js"></script>

</body>

</html>
