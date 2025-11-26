<?php

include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
}

?>

<?php
if (isset($message)) {
    foreach ($message as $message) {
        echo '
      <div class="message">
         <span>' . $message . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
    }
}
?>

<?php
$select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
$select_profile->execute([$admin_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bảng điều khiển ADMIN</title>

    <link rel="stylesheet" href="../css/nav.css">

</head>

<body>
    <div class="container">
        <div class="navigation">
            <ul>
                <li>
                    <a href="#">
                        <img style="width: 80px;" src="../images/quan.jpg" alt="Cafe Shop 😋">
                        <P style="font-size: 1.8rem; margin-top: 1.2rem;"><span class="title">Cafe Shop 😋</span></P>
                    </a>
                </li>

                <li><a href="dashboard.php"><span class="icon"><ion-icon name="home-outline"></ion-icon></span><span class="title">Bảng điều khiển</span></a></li>
                <li><a href="products.php"><span class="icon"><ion-icon name="grid-outline"></ion-icon></span><span class="title">Sản phẩm</span></a></li>
                <li><a href="placed_orders.php"><span class="icon"><ion-icon name="receipt-outline"></ion-icon></span><span class="title">Đơn đặt hàng</span></a></li>
                <li><a href="admin_accounts.php"><span class="icon"><ion-icon name="accessibility-outline"></ion-icon></span><span class="title">Quản trị viên</span></a></li>
                <li><a href="employee_accounts.php"><span class="icon"><ion-icon name="people-outline"></ion-icon></span><span class="title">Nhân viên</span></a></li>
                <li><a href="users_accounts.php"><span class="icon"><ion-icon name="people-circle-outline"></ion-icon></span><span class="title">Người dùng</span></a></li>
                <li><a href="messages.php"><span class="icon"><ion-icon name="chatbubble-outline"></ion-icon></span><span class="title">Tin nhắn</span></a></li>

                <li>
                    <a href="../components/admin_logout.php" onclick="return confirm('Bạn có chắc muốn đăng xuất?');" class="delete-btn">
                        <span class="icon"><ion-icon name="log-out-outline"></ion-icon></span>
                        <span class="title">Đăng xuất</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="main">
            <div class="topbar">
                <div class="toggle"><ion-icon name="menu-outline"></ion-icon></div>

                <a href="dashboard.php" class="logo">
                    <h1 style="text-align: center;">Admin <span style="color: blue;">Panel</span></h1>
                </a>

                <div>
                    <p>Chào mừng ! <?= $fetch_profile['name']; ?></p>
                </div>
            </div>

            <section class="dashboard">

                <h1 class="heading" style="text-align: center; margin-top:3rem">Bảng điều khiển</h1>

                <div class="cardBox">

                    <!-- ĐƠN CHỜ -->
                    <div class="card">
                        <?php
                        $total_pendings = 0;
                        $select_pendings = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                        $select_pendings->execute(['pending']);
                        while ($fetch_pendings = $select_pendings->fetch(PDO::FETCH_ASSOC)) {
                            $total_pendings += $fetch_pendings['total_price']; // FIXED
                        }
                        ?>
                        <div>
                            <div class="numbers"><?= $total_pendings; ?>đ</div>
                            <div class="cardName">Đơn hàng chờ</div>
                        </div>
                        <div class="iconBx">
                            <a href="pending_orders.php"><ion-icon name="wallet-outline"></ion-icon></a>
                        </div>
                    </div>

                    <!-- ĐƠN HOÀN THÀNH -->
                    <div class="card">
                        <?php
                        $total_completes = 0;
                        $select_completes = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                        $select_completes->execute(['completed']);
                        while ($fetch_completes = $select_completes->fetch(PDO::FETCH_ASSOC)) {
                            $total_completes += $fetch_completes['total_price']; // FIXED
                        }
                        ?>
                        <div>
                            <div class="numbers"><?= $total_completes; ?>đ</div>
                            <div class="cardName">Đơn đã hoàn thành</div>
                        </div>
                        <div class="iconBx">
                            <a href="completed_orders.php"><ion-icon name="wallet-outline"></ion-icon></a>
                        </div>
                    </div>

                    <!-- TỔNG DOANH THU -->
                    <div class="card">
                        <div>
                            <div class="numbers"><?= ($total_completes + $total_pendings); ?>đ</div>
                            <div class="cardName">Tổng doanh thu</div>
                        </div>

                        <div class="iconBx">
                            <a href="placed_orders.php"><ion-icon name="wallet-outline"></ion-icon></a>
                        </div>
                    </div>

                    <!-- SẢN PHẨM -->
                    <div class="card">
                        <?php
                        $select_products = $conn->prepare("SELECT * FROM `products`");
                        $select_products->execute();
                        $numbers_of_products = $select_products->rowCount();
                        ?>
                        <div>
                            <div class="numbers"><?= $numbers_of_products; ?></div>
                            <div class="cardName">Sản phẩm</div>
                        </div>
                        <div class="iconBx">
                            <a href="products.php"><ion-icon name="grid-outline"></ion-icon></a>
                        </div>
                    </div>

                    <!-- NGƯỜI DÙNG -->
                    <div class="card">
                        <?php
                        $select_users = $conn->prepare("SELECT * FROM `users`");
                        $select_users->execute();
                        $numbers_of_users = $select_users->rowCount();
                        ?>
                        <div>
                            <div class="numbers"><?= $numbers_of_users; ?></div>
                            <div class="cardName">Người dùng</div>
                        </div>

                        <div class="iconBx">
                            <a href="users_accounts.php"><ion-icon name="people-circle-outline"></ion-icon></a>
                        </div>
                    </div>
<!-- ĐẶT BÀN -->
<div class="card">
    <?php
    $select_reservations = $conn->prepare("SELECT * FROM `reservations`");
    $select_reservations->execute();
    $numbers_of_reservations = $select_reservations->rowCount();
    ?>
    <div>
        <div class="numbers"><?= $numbers_of_reservations; ?></div>
        <div class="cardName">Đặt bàn</div>
    </div>

    <div class="iconBx">
        <a href="reservations.php">
            <ion-icon name="calendar-outline"></ion-icon>
        </a>
    </div>
</div>


                    <!-- ADMIN -->
                    <div class="card">
                        <?php
                        $select_admins = $conn->prepare("SELECT * FROM `admin`");
                        $select_admins->execute();
                        $numbers_of_admins = $select_admins->rowCount();
                        ?>
                        <div>
                            <div class="numbers"><?= $numbers_of_admins; ?></div>
                            <div class="cardName">Quản trị viên</div>
                        </div>

                        <div class="iconBx">
                            <a href="admin_accounts.php"><ion-icon name="accessibility-outline"></ion-icon></a>
                        </div>
                    </div>

                    <!-- NHÂN VIÊN -->
                    <div class="card">
                        <?php
                        $select_employees = $conn->prepare("SELECT * FROM `employee`");
                        $select_employees->execute();
                        $numbers_of_employees = $select_employees->rowCount();
                        ?>
                        <div>
                            <div class="numbers"><?= $numbers_of_employees; ?></div>
                            <div class="cardName">Nhân viên</div>
                        </div>

                        <div class="iconBx">
                            <a href="employee_accounts.php"><ion-icon name="people-outline"></ion-icon></a>
                        </div>
                    </div>

                    <!-- TIN NHẮN -->
                    <div class="card">
                        <?php
                        $select_messages = $conn->prepare("SELECT * FROM `messages`");
                        $select_messages->execute();
                        $numbers_of_messages = $select_messages->rowCount();
                        ?>
                        <div>
                            <div class="numbers"><?= $numbers_of_messages; ?></div>
                            <div class="cardName">Tin nhắn mới</div>
                        </div>

                        <div class="iconBx">
                            <a href="messages.php"><ion-icon name="chatbubble-outline"></ion-icon></a>
                        </div>
                    </div>

                </div>

            </section>
        </div>
    </div>

    <script src="../js/nav.js"></script>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>

</html>
