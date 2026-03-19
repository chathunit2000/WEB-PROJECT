<?php
@include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

if(isset($_POST['add_to_wishlist'])){
   $pid = filter_var($_POST['pid'], FILTER_SANITIZE_STRING);
   $p_name = filter_var($_POST['p_name'], FILTER_SANITIZE_STRING);
   $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_STRING);
   $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_STRING);

   $check_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
   $check_wishlist->execute([$p_name, $user_id]);

   $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart->execute([$p_name, $user_id]);

   if($check_wishlist->rowCount() > 0){
      $message[] = 'Already in wishlist!';
   } elseif($check_cart->rowCount() > 0){
      $message[] = 'Already in cart!';
   } else {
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

   $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart->execute([$p_name, $user_id]);

   if($check_cart->rowCount() > 0){
      $message[] = 'Already in cart!';
   } else {
      $check_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
      $check_wishlist->execute([$p_name, $user_id]);

      if($check_wishlist->rowCount() > 0){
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
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Search Products</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body style="margin:0; font-family:Arial, sans-serif; background:#f5f5f5;">

<?php include 'header.php'; ?>

<section style="padding:2rem; text-align:center; background:#fff; box-shadow:0 2px 10px rgba(0,0,0,0.1); border-radius:10px; margin:1rem;">
   <form action="" method="POST">
      <input type="text" name="search_box" placeholder="Search products..." 
         style="width:60%; padding:0.8rem 1rem; border-radius:50px; border:1px solid #ccc; outline:none; font-size:1rem;">
      <input type="submit" name="search_btn" value="Search" 
         style="padding:0.8rem 2rem; border:none; border-radius:50px; background:#ff6b6b; color:#fff; font-weight:bold; cursor:pointer; transition:0.3s;">
   </form>
</section>

<section style="padding:2rem; min-height:100vh;">
   <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:2rem;">
   <?php
      if(isset($_POST['search_btn'])){
         $search_box = filter_var($_POST['search_box'], FILTER_SANITIZE_STRING);
         $select_products = $conn->prepare("SELECT * FROM `products` WHERE name LIKE ? OR category LIKE ?");
         $select_products->execute(["%{$search_box}%", "%{$search_box}%"]);

         if($select_products->rowCount() > 0){
            while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){
   ?>
      <form action="" method="POST" style="background:#fff; border-radius:15px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); display:flex; flex-direction:column; transition:0.3s;">
         <div style="width:100%; height:200px; display:flex; justify-content:center; align-items:center; overflow:hidden;">
            <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="<?= $fetch_products['name']; ?>" style="max-width:100%; max-height:100%; object-fit:contain;">
         </div>
         <div style="padding:1rem; text-align:center;">
            <h3 style="font-size:1.2rem; margin-bottom:0.5rem; font-weight:600;"><?= $fetch_products['name']; ?></h3>
            <p style="color:#ff6b6b; font-size:1.1rem; margin-bottom:0.5rem; font-weight:bold;">Rs. <?= $fetch_products['price']; ?></p>
            <a href="view_page.php?pid=<?= $fetch_products['id']; ?>" 
               style="color:#333; font-size:1.2rem; margin-bottom:0.5rem; display:inline-block;" class="fas fa-eye"></a>
            <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
            <input type="hidden" name="p_name" value="<?= $fetch_products['name']; ?>">
            <input type="hidden" name="p_price" value="<?= $fetch_products['price']; ?>">
            <input type="hidden" name="p_image" value="<?= $fetch_products['image']; ?>">
            <input type="number" min="1" value="1" name="p_qty" style="width:60px; padding:0.3rem; margin-bottom:0.5rem; text-align:center; border-radius:5px; border:1px solid #ccc;">
            <br>
            <input type="submit" value="Add to Wishlist" name="add_to_wishlist" 
               style="display:inline-block; margin:0.3rem; padding:0.5rem 1rem; border-radius:50px; border:none; background:#eee; color:#333; font-weight:bold; cursor:pointer; transition:0.3s;">
            <input type="submit" value="Add to Cart" name="add_to_cart" 
               style="display:inline-block; margin:0.3rem; padding:0.5rem 1rem; border-radius:50px; border:none; background:#ff6b6b; color:#fff; font-weight:bold; cursor:pointer; transition:0.3s;">
         </div>
      </form>
   <?php
            }
         } else {
            echo '<p style="text-align:center; padding:3rem; font-size:1.5rem; color:#999;">No products found!</p>';
         }
      }
   ?>
   </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>
