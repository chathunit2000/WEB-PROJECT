<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if(!isset($user_id)){
   header('location:login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

   <!-- Inline CSS -->
   <style>
      body {
         font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
         margin: 0;
         padding: 0;
         background: linear-gradient(135deg, #fdfbfb, #ebedee);
         color: #333;
      }

      .about {
         padding: 60px 10%;
         background: #fff;
         text-align: center;
      }

      .about .row {
         display: flex;
         flex-wrap: wrap;
         justify-content: center;
         gap: 30px;
      }

      .about .box {
         background: #eed4d4ff;
         border-radius: 15px;
         box-shadow: 0 6px 20px rgba(0,0,0,0.1);
         padding: 25px;
         flex: 1 1 300px;
         max-width: 400px;
         transition: transform 0.3s ease, box-shadow 0.3s ease;
      }

      .about .box:hover {
         transform: translateY(-8px);
         box-shadow: 0 12px 30px rgba(0,0,0,0.15);
      }

      .about img {
         width: 100px;
         margin-bottom: 20px;
      }

      .about h3 {
         color: #222;
         margin-bottom: 15px;
         font-size: 1.4rem;
      }

      .about p {
         font-size: 0.95rem;
         line-height: 1.6;
         color: #555;
      }

      .btn {
         display: inline-block;
         margin-top: 15px;
         padding: 10px 20px;
         border-radius: 25px;
         background: linear-gradient(135deg, #ff7eb3, #ff758c);
         color: #fff;
         text-decoration: none;
         font-weight: bold;
         transition: background 0.3s ease;
      }

      .btn:hover {
         background: linear-gradient(135deg, #ff4e78, #ff005e);
      }

      /* Reviews Section */
      .reviews {
         padding: 60px 10%;
         background: #fdf6f6;
         text-align: center;
      }

      .reviews .title {
         font-size: 2rem;
         margin-bottom: 40px;
         color: #222;
         position: relative;
      }

      .reviews .title::after {
         content: "";
         display: block;
         width: 60px;
         height: 4px;
         background: #ff758c;
         margin: 10px auto 0;
         border-radius: 2px;
      }

      .reviews .box-container {
         display: flex;
         flex-wrap: wrap;
         justify-content: center;
         gap: 25px;
      }

      .reviews .box {
         background: #e3bbbbff;
         border-radius: 15px;
         padding: 25px;
         max-width: 350px;
         flex: 1 1 280px;
         box-shadow: 0 5px 15px rgba(0,0,0,0.1);
         transition: transform 0.3s ease;
      }

      .reviews .box:hover {
         transform: scale(1.05);
      }

      .reviews .box p {
         font-size: 0.95rem;
         color: #555;
         margin-bottom: 20px;
         line-height: 1.5;
      }

      .reviews .stars {
         color: #ffb400;
         margin-bottom: 10px;
      }

      .reviews h3 {
         font-size: 1.1rem;
         color: #333;
         font-weight: 600;
      }

      /* Responsive */
      @media (max-width: 768px) {
         .about .row, .reviews .box-container {
            flex-direction: column;
            align-items: center;
         }
      }
   </style>
</head>
<body>
   
<?php include 'header.php'; ?>

<section class="about">
   <div class="row">
      <div class="box">
         <img src="images/about-img-1.png" alt="">
         <h3>Why choose us?</h3>
         <p>"Discover fashion that fits your style and budget — shop with us for quality, affordability, and the latest trends all in one place."</p>
         <a href="contact.php" class="btn">Contact Us</a>
      </div>

      <div class="box">
         <img src="images/about-img-2.png" alt="">
         <h3>What we provide?</h3>
         <p>We offer a wide range of stylish apparel for men, women, and kids — including casual wear, formal outfits, accessories, and seasonal collections — all designed with comfort, quality, and affordability in mind.</p>
         <a href="shop.php" class="btn">Our Shop</a>
      </div>
   </div>
</section>

<section class="reviews">
   <h1 class="title">Client Reviews</h1>

   <div class="box-container">
      <div class="box">
         <p>"Absolutely love the quality! The clothes look exactly like the pictures and fit perfectly. This is my new go-to store!"</p>
         <div class="stars">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star-half-stroke"></i>
         </div>
         <h3>Amali Perera</h3>
      </div>

      <div class="box">
         <p>"Good variety and stylish collections. I just wish there were more plus-size options, but overall a great experience."</p>
         <div class="stars">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star-half-stroke"></i>
         </div>
         <h3>Shehani Peris</h3>
      </div>

      <div class="box">
         <p>"Trendy and affordable! I always find something new every time I visit. Highly recommend for anyone who loves fashion."</p>
         <div class="stars">
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star-half-stroke"></i>
         </div>
         <h3>Kavindu Bandara</h3>
      </div>
   </div>
</section>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
