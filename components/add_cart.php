<?php

if(isset($_POST['add_to_cart'])){

   if($user_id == ''){
      header('location:login.php');
   }else{

      $pid = $_POST['pid'];
      $pid = filter_var($pid, FILTER_SANITIZE_STRING);

      $qty = $_POST['qty'];
      $qty = filter_var($qty, FILTER_SANITIZE_STRING);

      // kiểm tra sản phẩm đã tồn tại trong giỏ hay chưa
      $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE product_id = ? AND user_id = ?");
      $check_cart->execute([$pid, $user_id]);

      if($check_cart->rowCount() > 0){
         $message[] = 'Sản phẩm đã có trong giỏ hàng!';
      }else{

         // thêm sản phẩm vào giỏ hàng
         $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, product_id, quantity) VALUES(?,?,?)");
         $insert_cart->execute([$user_id, $pid, $qty]);

         $message[] = 'Đã thêm vào giỏ hàng!';
      }

   }

}
?>
