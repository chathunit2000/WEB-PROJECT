<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header('location:login.php');
    exit;
}

$category = $_GET['category'] ?? '';

$categories = [
    'women' => [
        ['name' => 'Dresses', 'desc' => 'Chic and elegant dresses.', 'img' => 'images/women_dress.jpg'],
        ['name' => 'Tops', 'desc' => 'Stylish tops for all occasions.', 'img' => 'images/women_top.jpg'],
        ['name' => 'Trousers', 'desc' => 'Trendy and comfy trousers.', 'img' => 'images/women_trouser.jpg']
    ],
    'men' => [
        ['name' => 'Shirts', 'desc' => 'Smart casuals and formals.', 'img' => 'images/men_shirt.jpg'],
        ['name' => 'Trousers', 'desc' => 'Modern fits and styles.', 'img' => 'images/men_trousers.jpg'],
        ['name' => 'T-Shirts', 'desc' => 'Stylish warmers.', 'img' => 'images/men_tshirt.jpg']
    ],
    'kids' => [
        ['name' => 'Girls', 'desc' => 'Colorful and fun designs.', 'img' => 'images/girl.jpg'],
        ['name' => 'Boys', 'desc' => 'Perfect for playtime.', 'img' => 'images/boy.jpg'],
    ],
    'accessories' => [
        ['name' => 'Accessories', 'desc' => 'Belts, hats, and more.', 'img' => 'images/others_accessories.jpg'],
        ['name' => 'Footwear', 'desc' => 'Style & comfort.', 'img' => 'images/others_footwear.jpg'],
        ['name' => 'Bags', 'desc' => 'Trendy carry-ons.', 'img' => 'images/others_bags.jpg']
    ]
];

$heading = ucfirst($category) . " Collection";
$items = $categories[$category] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $heading ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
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

      header { background-color: #c0c0c0; text-align: center; padding: 40px 10px; }
      header h1 { margin: 0; color: #800000; font-size: 36px; }

      .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
      .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
      .card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 16px rgba(0,0,0,0.1); transition: transform 0.2s; text-align: center; }
      .card:hover { transform: translateY(-5px); }
      .card img { width: 100%; height: 200px; object-fit: cover; }
      .card-body { padding: 20px; }
      .card-body h3 { margin: 10px 0 5px; color: #c2185b; font-size: 24px; }
      .card-body p { font-size: 14px; color: #555; }
      .card-body button { margin-top: 15px; padding: 10px 20px; background-color: #2196f3; color: white; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; transition: background-color 0.3s; }
      .card-body button:hover { background-color: #1565c0; }
      .error { text-align: center; color: red; font-size: 20px; margin-top: 50px; }

      /* Promo Grid Section */
      .promo-grid {
         display: grid;
         grid-template-columns: repeat(4, 1fr);
         grid-template-rows: repeat(2, 250px);
         gap: 30px 20px;
         grid-template-areas:
            "couples couples jacket jacket"
            "watch bag jacket jacket";
         margin-bottom: 60px;
      }
      .card.promo {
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
      .card.promo:hover { transform: scale(1.02); }
      .card.promo h2 { font-size: 20px; font-weight: bold; margin-bottom: 10px; color:#ffffff }
      .card.promo p { font-size: 14px; margin-bottom: 10px; opacity: 0.9; color:#ffffff; }
      .card.promo a {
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
      .card.promo::before {
         content: "";
         position: absolute;
         top: 0; left: 0;
         width: 100%;
         height: 100%;
         background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
         z-index: 1;
      }
      .card-content { position: relative; z-index: 2; }

      /* Latest Products Section */
      .latest-products { padding: 3rem 7%; background: #fdfdfd; }
      .latest-products .title { font-size: 2.2rem; font-weight: 600; margin-bottom: 2rem; text-align: center; color: #333; }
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
      .latest-products .box:hover { transform: translateY(-5px); box-shadow: 0 6px 18px rgba(0,0,0,0.12); }
      .latest-products .box img { height: 200px; object-fit: contain; margin-bottom: 1rem; }
      .latest-products .box .fas.fa-eye {
         position: absolute; top: 12px; right: 12px; font-size: 1.2rem; color: #333;
         background: #fff; border-radius: 50%; padding: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); transition: 0.3s;
      }
      .latest-products .box .fas.fa-eye:hover { background: #333; color: #fff; }
      .latest-products .box .name { font-size: 1.1rem; font-weight: 600; margin: 0.5rem 0; color: #222; }
      .latest-products .box .price { font-size: 1.1rem; font-weight: bold; color: #27ae60; margin-bottom: 1rem; }
      .latest-products .qty {
         width: 60px; text-align: center; padding: 6px; border: 1px solid #ddd;
         border-radius: 6px; margin-bottom: 1rem;
      }
      .latest-products .btn,
      .latest-products .option-btn {
         display: inline-block; margin: 0.3rem; padding: 10px 16px; border-radius: 8px;
         text-decoration: none; font-size: 0.9rem; transition: 0.3s;
      }
      .latest-products .btn { background: #27ae60; color: #fff; }
      .latest-products .btn:hover { background: #219150; }
      .latest-products .option-btn { background: #3498db; color: #fff; }
      .latest-products .option-btn:hover { background: #2980b9; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<header>
    <h1><?= htmlspecialchars($heading) ?></h1>
</header>

<div class="container">
    <?php if (!empty($items)): ?>
        <div class="grid">
            <?php foreach ($items as $item): ?>
                <div class="card">
                    <img src="<?= htmlspecialchars($item['img']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    <div class="card-body">
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <p><?= htmlspecialchars($item['desc']) ?></p>
                        <button onclick="window.location.href='subcategory.php?category=<?= urlencode($category) ?>&subcategory=<?= urlencode($item['name']) ?>'">
                            Shop Now
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="error">Invalid category selected.</div>
    <?php endif; ?>
</div>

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

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>
</body>
</html>
