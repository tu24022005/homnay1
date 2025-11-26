<?php
include '../components/connect.php';
session_start();

$employee_id = $_SESSION['employee_id'];

if(!isset($employee_id)){
   header('location:employee_login.php');
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_res = $conn->prepare("DELETE FROM `reservations` WHERE id = ?");
   $delete_res->execute([$delete_id]);
   header('location:reservations.php');
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
   <meta charset="UTF-8">
   <title>Quản lý đặt bàn</title>
   <link rel="stylesheet" href="../css/dashboard_style.css">
   <link rel="stylesheet" href="../css/table.css">
</head>

<body>

<?php include '../components/employee_header.php'; ?>

<section class="accounts">
   <h1 class="heading">Danh Sách Đặt Bàn Trước</h1>

   <div>
      <table class="table">
         <thead>
            <tr>
               <th>ID</th>
               <th>Tên</th>
               <th>SĐT</th>
               <th>Ngày</th>
               <th>Giờ</th>
               <th>Thời gian tạo</th>
               <th>Hành động</th>
            </tr>
         </thead>

         <tbody>
            <?php
            $select = $conn->prepare("SELECT * FROM `reservations` ORDER BY id DESC");
            $select->execute();

            if($select->rowCount() > 0){
               while($row = $select->fetch(PDO::FETCH_ASSOC)){
            ?>
            <tr>
               <td><?= $row['id']; ?></td>
               <td><?= $row['name']; ?></td>
               <td><?= $row['phone']; ?></td>
               <td><?= $row['date']; ?></td>
               <td><?= $row['time']; ?></td>
               <td><?= $row['created_at']; ?></td>
               <td>
                  <a href="reservations.php?delete=<?= $row['id']; ?>"
                     onclick="return confirm('Xóa đặt bàn này?')"
                     class="delete-btn">Xóa</a>
               </td>
            </tr>
            <?php }} else { ?>
               <tr><td colspan="7">Không có đặt bàn nào</td></tr>
            <?php } ?>
         </tbody>
      </table>
   </div>

</section>

</body>
</html>
