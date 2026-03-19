<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id = ?");
   $delete_cart_item->execute([$delete_id]);
   header('location:cart.php');
}

if(isset($_GET['delete_all'])){
   $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
   $delete_cart_item->execute([$user_id]);
   header('location:cart.php');
}

if(isset($_POST['update_qty'])){
   $cart_id = $_POST['cart_id'];
   $p_qty = $_POST['p_qty'];
   $p_qty = filter_var($p_qty, FILTER_SANITIZE_STRING);
   $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id = ?");
   $update_qty->execute([$p_qty, $cart_id]);
   $message[] = 'Cart quantity updated';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shopping Cart</title>

   <!-- font awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <style>
      body {
         font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
         background: #f8f9fc;
         margin: 0;
         padding: 0;
      }

      .shopping-cart {
         max-width: 1200px;
         margin: 40px auto;
         padding: 20px;
         background: #fff;
         border-radius: 12px;
         box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      }

      .shopping-cart .title {
         font-size: 28px;
         font-weight: bold;
         margin-bottom: 20px;
         text-align: center;
         color: #333;
         border-bottom: 2px solid #eee;
         padding-bottom: 10px;
      }

      .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
         gap: 20px;
         margin-bottom: 30px;
      }

      .box {
         background: #fff;
         border: 1px solid #e5e5e5;
         border-radius: 10px;
         padding: 15px;
         position: relative;
         transition: 0.3s;
      }

      .box:hover {
         box-shadow: 0 4px 15px rgba(0,0,0,0.1);
         transform: translateY(-2px);
      }

      .box img {
         width: 100%;
         height: 200px;
         object-fit: cover;
         border-radius: 10px;
         margin-bottom: 15px;
      }

      .box .name {
         font-size: 18px;
         font-weight: 600;
         margin: 5px 0;
         color: #222;
      }

      .box .price {
         font-size: 16px;
         color: #28a745;
         font-weight: bold;
         margin-bottom: 10px;
      }

      .flex-btn {
         display: flex;
         gap: 10px;
         margin: 10px 0;
      }

      .qty {
         width: 70px;
         padding: 8px;
         border-radius: 6px;
         border: 1px solid #ccc;
         font-size: 15px;
         text-align: center;
      }

      .option-btn {
         background: #007bff;
         color: #fff;
         border: none;
         padding: 8px 14px;
         border-radius: 6px;
         cursor: pointer;
         transition: 0.3s;
      }

      .option-btn:hover {
         background: #0056b3;
      }

      .sub-total {
         font-size: 15px;
         color: #444;
         margin-top: 10px;
         font-weight: 500;
      }

      .fa-times, .fa-eye {
         position: absolute;
         top: 10px;
         width: 30px;
         height: 30px;
         line-height: 30px;
         text-align: center;
         border-radius: 50%;
         background: #f1f1f1;
         color: #555;
         transition: 0.3s;
      }

      .fa-times {
         right: 10px;
      }

      .fa-eye {
         right: 50px;
      }

      .fa-times:hover {
         background: #dc3545;
         color: #fff;
      }

      .fa-eye:hover {
         background: #28a745;
         color: #fff;
      }

      .cart-total {
         text-align: center;
         padding: 20px;
         border-top: 2px solid #eee;
      }

      .cart-total p {
         font-size: 20px;
         font-weight: bold;
         margin-bottom: 20px;
         color: #333;
      }

      .cart-total a {
         display: inline-block;
         margin: 5px;
         padding: 12px 25px;
         font-size: 16px;
         font-weight: 600;
         text-decoration: none;
         border-radius: 6px;
         transition: 0.3s;
      }

      .cart-total .option-btn {
         background: #6c757d;
         color: #fff;
      }

      .cart-total .option-btn:hover {
         background: #5a6268;
      }

      .cart-total .delete-btn {
         background: #dc3545;
         color: #fff;
      }

      .cart-total .delete-btn:hover {
         background: #b52b39;
      }

      .cart-total .btn {
         background: #28a745;
         color: #fff;
      }

      .cart-total .btn:hover {
         background: #1e7e34;
      }

      .disabled {
         opacity: 0.5;
         pointer-events: none;
      }

      .empty {
         text-align: center;
         font-size: 18px;
         padding: 20px;
         color: #888;
      }
   </style>
</head>
<body>
   
<?php include 'header.php'; ?>

<section class="shopping-cart">

   <h1 class="title">🛒 Your Shopping Cart</h1>

   <div class="box-container">

   <?php
      $grand_total = 0;
      $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
      $select_cart->execute([$user_id]);
      if($select_cart->rowCount() > 0){
         while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){ 
   ?>
   <form action="" method="POST" class="box">
      <a href="cart.php?delete=<?= $fetch_cart['id']; ?>" class="fas fa-times" onclick="return confirm('Delete this item from cart?');"></a>
      <a href="view_page.php?pid=<?= $fetch_cart['pid']; ?>" class="fas fa-eye"></a>
      <img src="uploaded_img/<?= $fetch_cart['image']; ?>" alt="">
      <div class="name"><?= $fetch_cart['name']; ?></div>
      <div class="price">Rs. <?= $fetch_cart['price']; ?>/-</div>
      <input type="hidden" name="cart_id" value="<?= $fetch_cart['id']; ?>">
      <div class="flex-btn">
         <input type="number" min="1" value="<?= $fetch_cart['quantity']; ?>" class="qty" name="p_qty">
         <input type="submit" value="Update" name="update_qty" class="option-btn">
      </div>
      <div class="sub-total"> Sub Total: <span>Rs. <?= $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?>/-</span> </div>
   </form>
   <?php
      $grand_total += $sub_total;
      }
   }else{
      echo '<p class="empty">Your cart is empty 🛍️</p>';
   }
   ?>
   </div>

   <div class="cart-total">
      <p>Grand Total : <span>Rs. <?= $grand_total; ?>/-</span></p>
      <a href="home.php" class="option-btn">Continue Shopping</a>
      <a href="cart.php?delete_all" class="delete-btn <?= ($grand_total > 1)?'':'disabled'; ?>">Delete All</a>
      <a href="checkout.php" class="btn <?= ($grand_total > 1)?'':'disabled'; ?>">Proceed to Checkout</a>
   </div>

</section>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
