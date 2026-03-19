<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_POST['add_to_cart'])){

   $pid = $_POST['pid'];
   $pid = filter_var($pid, FILTER_SANITIZE_STRING);
   $p_name = $_POST['p_name'];
   $p_name = filter_var($p_name, FILTER_SANITIZE_STRING);
   $p_price = $_POST['p_price'];
   $p_price = filter_var($p_price, FILTER_SANITIZE_STRING);
   $p_image = $_POST['p_image'];
   $p_image = filter_var($p_image, FILTER_SANITIZE_STRING);
   $p_qty = $_POST['p_qty'];
   $p_qty = filter_var($p_qty, FILTER_SANITIZE_STRING);

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if($check_cart_numbers->rowCount() > 0){
      $message[] = 'Already added to cart!';
   }else{
      $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
      $check_wishlist_numbers->execute([$p_name, $user_id]);

      if($check_wishlist_numbers->rowCount() > 0){
         $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE name = ? AND user_id = ?");
         $delete_wishlist->execute([$p_name, $user_id]);
      }

      $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
      $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
      $message[] = 'Added to cart!';
   }

}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_wishlist_item = $conn->prepare("DELETE FROM `wishlist` WHERE id = ?");
   $delete_wishlist_item->execute([$delete_id]);
   header('location:wishlist.php');
}

if(isset($_GET['delete_all'])){
   $delete_wishlist_item = $conn->prepare("DELETE FROM `wishlist` WHERE user_id = ?");
   $delete_wishlist_item->execute([$user_id]);
   header('location:wishlist.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Wishlist</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      /* Wishlist Modern Look */
      .wishlist {
         padding: 3rem 7%;
         background: #f8f9fb;
         min-height: 80vh;
      }

      .wishlist h1.title {
         font-size: 2.2rem;
         font-weight: 600;
         margin-bottom: 2rem;
         text-align: center;
         color: #333;
      }

      .wishlist .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
         gap: 1.5rem;
      }

      .wishlist .box {
         background: #fff;
         border-radius: 12px;
         box-shadow: 0 4px 15px rgba(0,0,0,0.08);
         padding: 1.5rem;
         text-align: center;
         position: relative;
         transition: 0.3s;
      }

      .wishlist .box:hover {
         transform: translateY(-5px);
         box-shadow: 0 6px 18px rgba(0,0,0,0.12);
      }

      .wishlist .box img {
         height: 180px;
         object-fit: contain;
         margin-bottom: 1rem;
      }

      .wishlist .box .fas.fa-times {
         position: absolute;
         top: 12px;
         right: 12px;
         font-size: 1.2rem;
         color: #ff4d4d;
         background: #fff;
         border-radius: 50%;
         padding: 6px;
         box-shadow: 0 2px 6px rgba(0,0,0,0.1);
         transition: 0.3s;
      }

      .wishlist .box .fas.fa-times:hover {
         background: #ff4d4d;
         color: #fff;
      }

      .wishlist .box .fas.fa-eye {
         position: absolute;
         top: 12px;
         left: 12px;
         font-size: 1.2rem;
         color: #333;
         background: #fff;
         border-radius: 50%;
         padding: 6px;
         box-shadow: 0 2px 6px rgba(0,0,0,0.1);
         transition: 0.3s;
      }

      .wishlist .box .fas.fa-eye:hover {
         background: #333;
         color: #fff;
      }

      .wishlist .box .name {
         font-size: 1.2rem;
         font-weight: 600;
         margin-bottom: 0.5rem;
         color: #222;
      }

      .wishlist .box .price {
         font-size: 1.1rem;
         font-weight: bold;
         margin-bottom: 1rem;
         color: #27ae60;
      }

      .wishlist .qty {
         width: 60px;
         text-align: center;
         padding: 6px;
         border: 1px solid #ddd;
         border-radius: 6px;
         margin-bottom: 1rem;
      }

      .wishlist .btn {
         background: #27ae60;
         color: #fff;
         padding: 10px 18px;
         border-radius: 8px;
         text-decoration: none;
         transition: 0.3s;
         font-size: 0.9rem;
      }

      .wishlist .btn:hover {
         background: #219150;
      }

      .wishlist-total {
         margin-top: 2rem;
         text-align: center;
         background: #fff;
         padding: 1.5rem;
         border-radius: 12px;
         box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      }

      .wishlist-total p {
         font-size: 1.2rem;
         margin-bottom: 1.2rem;
      }

      .wishlist-total .option-btn,
      .wishlist-total .delete-btn {
         margin: 0 0.5rem;
         padding: 10px 20px;
         border-radius: 8px;
         text-decoration: none;
         font-weight: 500;
         transition: 0.3s;
      }

      .wishlist-total .option-btn {
         background: #3498db;
         color: #fff;
      }

      .wishlist-total .option-btn:hover {
         background: #2980b9;
      }

      .wishlist-total .delete-btn {
         background: #e74c3c;
         color: #fff;
      }

      .wishlist-total .delete-btn:hover {
         background: #c0392b;
      }

      .empty {
         text-align: center;
         font-size: 1.2rem;
         padding: 2rem;
         color: #777;
      }
   </style>
</head>
<body>
   
<?php include 'header.php'; ?>

<section class="wishlist">
   <h1 class="title">My Wishlist</h1>

   <div class="box-container">
   <?php
      $grand_total = 0;
      $select_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
      $select_wishlist->execute([$user_id]);
      if($select_wishlist->rowCount() > 0){
         while($fetch_wishlist = $select_wishlist->fetch(PDO::FETCH_ASSOC)){ 
   ?>
   <form action="" method="POST" class="box">
      <a href="wishlist.php?delete=<?= $fetch_wishlist['id']; ?>" class="fas fa-times" onclick="return confirm('Delete this from wishlist?');"></a>
      <a href="view_page.php?pid=<?= $fetch_wishlist['pid']; ?>" class="fas fa-eye"></a>
      <img src="uploaded_img/<?= $fetch_wishlist['image']; ?>" alt="">
      <div class="name"><?= $fetch_wishlist['name']; ?></div>
      <div class="price">$<?= $fetch_wishlist['price']; ?>/-</div>
      <input type="number" min="1" value="1" class="qty" name="p_qty">
      <input type="hidden" name="pid" value="<?= $fetch_wishlist['pid']; ?>">
      <input type="hidden" name="p_name" value="<?= $fetch_wishlist['name']; ?>">
      <input type="hidden" name="p_price" value="<?= $fetch_wishlist['price']; ?>">
      <input type="hidden" name="p_image" value="<?= $fetch_wishlist['image']; ?>">
      <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
   </form>
   <?php
      $grand_total += $fetch_wishlist['price'];
      }
   }else{
      echo '<p class="empty">Your wishlist is empty</p>';
   }
   ?>
   </div>

   <div class="wishlist-total">
      <p>Grand Total : <span>$<?= $grand_total; ?>/-</span></p>
      <a href="shop.php" class="option-btn">Continue Shopping</a>
      <a href="wishlist.php?delete_all" class="delete-btn <?= ($grand_total > 1)?'':'disabled'; ?>">Delete All</a>
   </div>
</section>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
