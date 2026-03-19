<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_POST['add_to_wishlist'])){
   $pid = filter_var($_POST['pid'], FILTER_SANITIZE_STRING);
   $p_name = filter_var($_POST['p_name'], FILTER_SANITIZE_STRING);
   $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_STRING);
   $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_STRING);

   $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
   $check_wishlist_numbers->execute([$p_name, $user_id]);

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if($check_wishlist_numbers->rowCount() > 0){
      $message[] = 'Already added to wishlist!';
   }elseif($check_cart_numbers->rowCount() > 0){
      $message[] = 'Already added to cart!';
   }else{
      $insert_wishlist = $conn->prepare("INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
      $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
      $message[] = 'Added to wishlist!';
   }
}

if(isset($_POST['add_to_cart'])){
   $pid = filter_var($_POST['pid'], FILTER_SANITIZE_STRING);
   $p_name = filter_var($_POST['p_name'], FILTER_SANITIZE_STRING);
   $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_STRING);
   $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_STRING);
   $p_qty = filter_var($_POST['p_qty'], FILTER_SANITIZE_STRING);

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shop</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <style>
      body {
         font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
         margin: 0;
         padding: 0;
         background: #f9f9fb;
         color: #333;
      }

      h1.title {
         text-align: center;
         font-size: 2rem;
         margin: 40px 0 20px;
         color: #222;
         letter-spacing: 1px;
         position: relative;
      }
      h1.title::after {
         content: "";
         display: block;
         width: 80px;
         height: 4px;
         background: linear-gradient(135deg, #ff7eb3, #ff758c);
         margin: 10px auto 0;
         border-radius: 2px;
      }

      .products {
         padding: 40px 8%;
      }

      .products .box-container {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
         gap: 25px;
      }

      .products .box {
         background: #fff;
         border-radius: 15px;
         box-shadow: 0 6px 20px rgba(0,0,0,0.08);
         padding: 20px;
         text-align: center;
         transition: transform 0.3s ease, box-shadow 0.3s ease;
         position: relative;
      }

      .products .box:hover {
         transform: translateY(-8px);
         box-shadow: 0 12px 30px rgba(0,0,0,0.12);
      }

      .products .box img {
         width: 100%;
         max-height: 200px;
         object-fit: contain;
         margin-bottom: 15px;
      }

      .products .box .name {
         font-size: 1.1rem;
         font-weight: 600;
         color: #444;
         margin-bottom: 8px;
      }

      .products .box .price {
         font-size: 1rem;
         font-weight: bold;
         color: #ff4e78;
         margin-bottom: 12px;
      }

      .products .box .qty {
         width: 60px;
         padding: 5px;
         border: 1px solid #ddd;
         border-radius: 8px;
         margin: 10px 0;
         text-align: center;
      }

      .products .box a.fas.fa-eye {
         position: absolute;
         top: 15px;
         right: 15px;
         color: #999;
         font-size: 1.2rem;
         transition: color 0.3s ease;
      }
      .products .box a.fas.fa-eye:hover {
         color: #ff4e78;
      }

      /* Buttons */
      .btn,
      .option-btn {
         display: inline-block;
         margin: 5px 5px;
         padding: 10px 18px;
         font-size: 0.9rem;
         border-radius: 25px;
         cursor: pointer;
         border: none;
         font-weight: bold;
         transition: all 0.3s ease;
      }

      .btn {
         background: linear-gradient(135deg, #ff7eb3, #ff758c);
         color: #fff;
      }
      .btn:hover {
         background: linear-gradient(135deg, #ff4e78, #ff005e);
      }

      .option-btn {
         background: #eee;
         color: #333;
      }
      .option-btn:hover {
         background: #ddd;
      }

      .empty {
         text-align: center;
         font-size: 1rem;
         color: #777;
         margin-top: 30px;
      }

      @media(max-width: 600px){
         h1.title { font-size: 1.6rem; }
      }
   </style>
</head>
<body>
   
<?php include 'header.php'; ?>

<section class="products">
   <h1 class="title">Latest Products</h1>
   <div class="box-container">

   <?php
      $select_products = $conn->prepare("SELECT * FROM `products`");
      $select_products->execute();
      if($select_products->rowCount() > 0){
         while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){ 
   ?>
   <form action="" class="box" method="POST">
      <div class="price">$<span><?= $fetch_products['price']; ?></span>/-</div>
      <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" class="fas fa-eye"></a>
      <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
      <div class="name"><?= $fetch_products['name']; ?></div>
      <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
      <input type="hidden" name="p_name" value="<?= $fetch_products['name']; ?>">
      <input type="hidden" name="p_price" value="<?= $fetch_products['price']; ?>">
      <input type="hidden" name="p_image" value="<?= $fetch_products['image']; ?>">
      <input type="number" min="1" value="1" name="p_qty" class="qty">
      <input type="submit" value="Add to Wishlist" class="option-btn" name="add_to_wishlist">
      <input type="submit" value="Add to Cart" class="btn" name="add_to_cart">
   </form>
   <?php
      }
   }else{
      echo '<p class="empty">No products added yet!</p>';
   }
   ?>
   </div>
</section>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
