<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_POST['add_to_wishlist'])){

   $pid = $_POST['pid'];
   $pid = filter_var($pid, FILTER_SANITIZE_STRING);
   $p_name = $_POST['p_name'];
   $p_name = filter_var($p_name, FILTER_SANITIZE_STRING);
   $p_price = $_POST['p_price'];
   $p_price = filter_var($p_price, FILTER_SANITIZE_STRING);
   $p_image = $_POST['p_image'];
   $p_image = filter_var($p_image, FILTER_SANITIZE_STRING);

   $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
   $check_wishlist_numbers->execute([$p_name, $user_id]);

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if($check_wishlist_numbers->rowCount() > 0){
      $message[] = 'already added to wishlist!';
   }elseif($check_cart_numbers->rowCount() > 0){
      $message[] = 'already added to cart!';
   }else{
      $insert_wishlist = $conn->prepare("INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
      $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
      $message[] = 'added to wishlist!';
   }

}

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
      $message[] = 'already added to cart!';
   }else{

      $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
      $check_wishlist_numbers->execute([$p_name, $user_id]);

      if($check_wishlist_numbers->rowCount() > 0){
         $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE name = ? AND user_id = ?");
         $delete_wishlist->execute([$p_name, $user_id]);
      }

      $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
      $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
      $message[] = 'added to cart!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home page</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->

   <link rel="stylesheet" href="css/style.css">
   <style>
      .btn,
.delete-btn,
.option-btn{
   display: block;
   width: 100%;
   margin-top: 1rem;
   border-radius: .5rem;
   color:var(--white);
   font-size: 2rem;
   padding:1.3rem 3rem;
   text-transform: capitalize;
   cursor: pointer;
   text-align: center;
   background-color: transparent;
   border: 2px solid transparent;
   backdrop-filter: blur(8px); /* optional glass effect */
   transition: all 0.3s ease;
}

.btn{
   /*background-color: var(--black);*/
   border-color: rgba(51, 51, 51, 0.3);
   background-color: rgba(51, 51, 51, 0.2);
}

.delete-btn{
   /*background-color: var(--red);*/
   border-color: rgba(231, 76, 60, 0.3);
   background-color: rgba(231, 76, 60, 0.2);
}

.option-btn{
   /*background-color: var(--orange);*/
   border-color: rgba(243, 156, 18, 0.3);
   background-color: rgba(243, 156, 18, 0.2);

}

.btn:hover,
.delete-btn:hover,
.option-btn:hover{
   background-color: var(--black);
}

.flex-btn{
   display: flex;
   flex-wrap: wrap;
   gap:1rem;
}

.flex-btn > *{
   flex:1;
}
.home-category .box img {
   width: 100%;
   max-height: 200px;         /* limit image height */
   object-fit: cover;         /* crop instead of stretch */
   border-radius: 0.5rem;     /* optional: rounded corners */
   margin-bottom: 1.5rem;     /* space below image */
   background-color:;    /* fallback if image is missing */
}
.home-category .title {
   color: black; /* override default color */
}

.home-category .box-container .box {
   padding: 2rem;
   text-align: center;
   background-color: rgba(255, 255, 255, 0.05);
   border: 1px solid rgba(255, 255, 255, 0.1);
   border-radius: 0.5rem;
   transition: transform 0.3s ease, box-shadow 0.3s ease;
   color: #fff;
   backdrop-filter: blur(10px);
}

.home-category .box-container .box:hover {
   transform: translateY(-8px) scale(1.03);
   box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
}








   </style>



</head>
<body>
   
<?php include 'header.php'; ?>


<div class="home-bg">
   <section class="home">
      
      <div class="content text-black"> <!-- You can keep or remove text-black -->
         <h3 class="text-4xl md:text-5xl font-serif mb-4">Be Perfect with Mandela</h3>
         
         <p class="mb-8" style="color:#010406;">
            Discover our exclusive collection featuring premium fabrics and timeless designs. Elevate your style with Mandela's latest fashion trends.
         </p>

         <a href="about.php" class="btn">about us</a>
      </div>

   </section>
</div>

<section class="home-category" style="padding: 40px 20px; text-align: center; font-family: 'Segoe UI', sans-serif;">

   <h1 class="title" style="font-size: 28px; margin-bottom: 30px; text-transform: uppercase;">Shop by Categories</h1>

   <div class="box-container" style="
      display: flex;
      justify-content: space-between;
      gap: 20px;
      flex-wrap: nowrap;
      overflow-x: auto;
   ">

      <div class="box" style="
         flex: 1;
         min-width: 200px;
         max-width: 250px;
         background-color: #fff;
         padding: 20px;
         border: 1px solid #ccc;
         border-radius: 10px;
         text-align: center;
      ">
         <img src="images/dress.jpg" alt="Women" style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px;">
         <h3 style="margin: 15px 0 10px; font-size: 18px;">Women</h3>
         <a href="cat.php?category=women" class="btn" style="
            display: inline-block;
            padding: 10px 20px;
            background-color: #252b30;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
         ">Check It Out</a>
      </div>

      <div class="box" style="flex: 1; min-width: 200px; max-width: 250px; background-color: #fff; padding: 20px; border: 1px solid #ccc; border-radius: 10px; text-align: center;">
         <img src="images/men2.jpg" alt="Men" style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px;">
         <h3 style="margin: 15px 0 10px; font-size: 18px;">Men</h3>
         <a href="cat.php?category=men" class="btn" style="
            display: inline-block;
            padding: 10px 20px;
            background-color: #252b30;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
         ">Check It Out</a>
      </div>

      <div class="box" style="flex: 1; min-width: 200px; max-width: 250px; background-color: #fff; padding: 20px; border: 1px solid #ccc; border-radius: 10px; text-align: center;">
         <img src="images/kids.jpg" alt="Kids" style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px;">
         <h3 style="margin: 15px 0 10px; font-size: 18px;">Kids</h3>
         <a href="cat.php?category=kids" class="btn" style="
            display: inline-block;
            padding: 10px 20px;
            background-color:#252b30;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
         ">Check It Out</a>
      </div>

      <div class="box" style="flex: 1; min-width: 200px; max-width: 250px; background-color: #fff; padding: 20px; border: 1px solid #ccc; border-radius: 10px; text-align: center;">
         <img src="images/accessories2.jpg" alt="Others" style="width: 100%; height: 200px; object-fit: cover; border-radius: 10px;">
         <h3 style="margin: 15px 0 10px; font-size: 18px;">Accessories</h3>
         <a href="cat.php?category=accessories" class="btn" style="
            display: inline-block;
            padding: 10px 20px;
            background-color: #252b30;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
         ">Check It Out</a>
      </div>

   </div>

</section>
<br>
<br>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Image Grid Section</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      * {
         margin: 0;
         padding: 0;
         box-sizing: border-box;
         font-family: 'Segoe UI', sans-serif;
      }

      body {
         background: #f8f8f8;
         padding: 60px 40px; /* Increased padding for top and bottom */
      }

      .promo-grid {
         display: grid;
         grid-template-columns: repeat(4, 1fr);
         grid-template-rows: repeat(2, 250px);
         gap: 30px 20px; /* row gap = 30px, column gap = 20px */
         grid-template-areas:
            "couples couples jacket jacket"
            "watch bag jacket jacket";
         margin-bottom: 60px; /* Additional bottom spacing */
      }

      .card {
         position: relative;
         border-radius: 12px;
         overflow: hidden;
         color: #fff;
         display: flex;
         align-items: flex-end;
         padding: 20px;
         background-size: cover;
         background-position: center;
         transition: transform 0.3s;
      }

      .card:hover {
         transform: scale(1.02);
      }

      .card h2 {
         font-size: 20px;
         font-weight: bold;
         margin-bottom: 10px;
         color:#ffffff
      }

      .card p {
         font-size: 14px;
         margin-bottom: 10px;
         opacity: 0.9;
         color:#ffffff;
      }

      .card a {
         background: #fff;
         color: #000;
         padding: 8px 15px;
         font-size: 13px;
         border-radius: 5px;
         text-decoration: none;
         font-weight: 500;
         display: inline-block;
      }

      .card.couples { grid-area: couples; background-image: url('images/couple1.jpg'); }
      .card.jacket  { grid-area: jacket;  background-image: url('images/place.jpg'); }
      .card.watch   { grid-area: watch;   background-image: url('images/partywear.jpg'); }
      .card.bag     { grid-area: bag;     background-image: url('images/accessories.jpg'); }

      .card::before {
         content: "";
         position: absolute;
         top: 0; left: 0;
         width: 100%;
         height: 100%;
         background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
         z-index: 1;
      }

      .card-content {
         position: relative;
         z-index: 2;
      }

      .latest-products {
   padding: 3rem 7%;
   background: #fdfdfd;
}

.latest-products .title {
   font-size: 2.2rem;
   font-weight: 600;
   margin-bottom: 2rem;
   text-align: center;
   color: #333;
}

.latest-products .box-container {
   display: grid;
   grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
   gap: 1.5rem;
}

.latest-products .box {
   background: #fff;
   border-radius: 12px;
   box-shadow: 0 4px 12px rgba(0,0,0,0.08);
   padding: 1.5rem;
   text-align: center;
   position: relative;
   transition: 0.3s;
}

.latest-products .box:hover {
   transform: translateY(-5px);
   box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}

.latest-products .box img {
   height: 200px;
   object-fit: contain;
   margin-bottom: 1rem;
}

.latest-products .box .fas.fa-eye {
   position: absolute;
   top: 12px;
   right: 12px;
   font-size: 1.2rem;
   color: #333;
   background: #fff;
   border-radius: 50%;
   padding: 6px;
   box-shadow: 0 2px 6px rgba(0,0,0,0.1);
   transition: 0.3s;
}

.latest-products .box .fas.fa-eye:hover {
   background: #333;
   color: #fff;
}

.latest-products .box .name {
   font-size: 1.1rem;
   font-weight: 600;
   margin: 0.5rem 0;
   color: #222;
}

.latest-products .box .price {
   font-size: 1.1rem;
   font-weight: bold;
   color: #27ae60;
   margin-bottom: 1rem;
}

.latest-products .qty {
   width: 60px;
   text-align: center;
   padding: 6px;
   border: 1px solid #ddd;
   border-radius: 6px;
   margin-bottom: 1rem;
}

.latest-products .btn,
.latest-products .option-btn {
   display: inline-block;
   margin: 0.3rem;
   padding: 10px 16px;
   border-radius: 8px;
   text-decoration: none;
   font-size: 0.9rem;
   transition: 0.3s;
}

.latest-products .btn {
   background: #27ae60;
   color: #fff;
}

.latest-products .btn:hover {
   background: #219150;
}

.latest-products .option-btn {
   background: #3498db;
   color: #fff;
}

.latest-products .option-btn:hover {
   background: #2980b9;
}

   </style>

</head>
<body>


<!-- Latest Fashionable Items Section -->
<section class="latest-products">
   <h1 class="title">Latest Fashionable Items</h1>
   <div class="box-container">
      <?php
         $select_products = $conn->prepare("SELECT * FROM `products` ORDER BY id DESC LIMIT 6");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){ 
      ?>
      <form action="" method="post" class="box">
         <a href="view_page.php?pid=<?= $fetch_product['id']; ?>" class="fas fa-eye"></a>
         <img src="uploaded_img/<?= $fetch_product['image']; ?>" alt="">
         <div class="name"><?= $fetch_product['name']; ?></div>
         <div class="price">Rs. <?= $fetch_product['price']; ?>/-</div>
         <input type="number" min="1" value="1" name="p_qty" class="qty">
         <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
         <input type="hidden" name="p_name" value="<?= $fetch_product['name']; ?>">
         <input type="hidden" name="p_price" value="<?= $fetch_product['price']; ?>">
         <input type="hidden" name="p_image" value="<?= $fetch_product['image']; ?>">
         <input type="submit" value="Add to Wishlist" name="add_to_wishlist" class="option-btn">
         <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
      </form>
      <?php
            }
         }else{
            echo '<p class="empty">No fashionable items available yet!</p>';
         }
      ?>
   </div>
</section>



   <div class="promo-grid">

      <div class="card couples">
         <div class="card-content">
            <h2>Collection For Couples</h2>
            <p>Perfectly paired fashion sets that speak love and style.</p>
            <a href="cat.php?category=women">Shop Now</a>
         </div>
      </div>

      <div class="card jacket">
         <div class="card-content">
            <h2>Kaluwarippuwa east,Katana,Negombo,Sri Lanka</h2>
            <p>Bold, sleek, and built to stand out.</p>
            <a href="cat.php?category=men">Explore</a>
         </div>
      </div>

      <div class="card watch">
         <div class="card-content">
            <h2>Dress To Impress</h2>
            <a href="cat.php?category=women">Shop Now</a>
         </div>
      </div>

      <div class="card bag">
         <div class="card-content">
            <h2>Style-Add-Ons</h2>
            <a href="cat.php?category=women">See More</a>
         </div>
      </div>

   </div>

</body>
</html>


<?php include 'footer.php'; ?>

<script src="js/script.js"></script>
<script>
   const homeBg = document.querySelector('.home-bg');
   const images = [
      'images/image2 (2).jpg',
      'images/image3 (2).jpg',
      'images/cover.jpg',
      'images/image1new.jpg'
   ];

   let currentImageIndex = 0;

   function changeBackgroundImage() {
      homeBg.style.backgroundImage = `url('${images[currentImageIndex]}')`;
      currentImageIndex = (currentImageIndex + 1) % images.length;
   }

   // Set an initial image
   changeBackgroundImage();

   // Change background every 3 seconds
   setInterval(changeBackgroundImage, 3000);
</script>




</body>
</html>