<?php

@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
   header('location:login.php');
   exit;
}

$categories = [
    'women' => ['Dresses','Tops','Trousers'],
    'men' => ['Shirts','Trousers','T-Shirts'],
    'kids' => ['Girls','Boys'],
    'accessories' => ['Accessories','Footwear','Bags']
];

if(isset($_POST['add_product'])){
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $category = filter_var($_POST['category'], FILTER_SANITIZE_STRING);
   $subcategory = filter_var($_POST['subcategory'], FILTER_SANITIZE_STRING);
   $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
   $details = filter_var($_POST['details'], FILTER_SANITIZE_STRING);
   $sizes = isset($_POST['sizes']) ? implode(",", $_POST['sizes']) : "";

   $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;

   $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ?");
   $select_products->execute([$name]);

   if($select_products->rowCount() > 0){
      $message[] = 'Product name already exists!';
   } else {
      $insert_products = $conn->prepare("INSERT INTO `products` (name, category, subcategory, details, price, image, sizes) VALUES (?, ?, ?, ?, ?, ?, ?)");
      $insert_products->execute([$name, $category, $subcategory, $details, $price, $image, $sizes]);

      if($insert_products){
         if($image_size > 2000000){
            $message[] = 'Image size is too large!';
         } else {
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'New product added successfully!';
         }
      }
   }
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $select_delete_image = $conn->prepare("SELECT image FROM `products` WHERE id = ?");
   $select_delete_image->execute([$delete_id]);
   $fetch_delete_image = $select_delete_image->fetch(PDO::FETCH_ASSOC);
   if($fetch_delete_image){
      unlink('uploaded_img/'.$fetch_delete_image['image']);
   }
   $delete_products = $conn->prepare("DELETE FROM `products` WHERE id = ?");
   $delete_products->execute([$delete_id]);
   $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE pid = ?");
   $delete_wishlist->execute([$delete_id]);
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
   $delete_cart->execute([$delete_id]);
   header('location:admin_products.php');
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Products</title>
<link rel="stylesheet" href="css/admi_style.css">
<style>
/* ===== Add Products Section ===== */
.add-products {
  max-width: 900px;
  margin: 30px auto;
  padding: 25px;
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

.add-products .title {
  text-align: center;
  font-size: 26px;
  font-weight: bold;
  margin-bottom: 25px;
  color: #333;
}

.add-products form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.add-products .flex {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
}

.add-products .inputBox {
  flex: 1;
  min-width: 250px;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.add-products .inputBox input,
.add-products .inputBox select,
.add-products textarea {
  width: 100%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 15px;
  transition: border-color 0.3s, box-shadow 0.3s;
}

.add-products .inputBox input:focus,
.add-products .inputBox select:focus,
.add-products textarea:focus {
  border-color: #2980b9;
  box-shadow: 0 0 6px rgba(41, 128, 185, 0.3);
  outline: none;
}

.add-products textarea {
  resize: none;
  height: 120px;
}

.add-products .sizes-box {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-top: 8px;
}

.add-products .sizes-box label {
  display: flex;
  align-items: center;
  gap: 5px;
  font-size: 14px;
  background: #f8f8f8;
  padding: 6px 10px;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.3s;
}

.add-products .sizes-box label:hover {
  background: #e0e0e0;
}

.add-products .btn {
  padding: 14px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: bold;
  background: #27ae60;
  color: #fff;
  cursor: pointer;
  transition: background 0.3s, transform 0.2s;
}

.add-products .btn:hover {
  background: #219150;
  transform: translateY(-2px);
}

/* ===== Show Products Section ===== */
.show-products {
  max-width: 1200px;
  margin: 40px auto;
  padding: 20px;
}

.show-products .title {
  text-align: center;
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 25px;
  color: #333;
}

.show-products .box-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
}

.show-products .box {
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 12px;
  padding: 15px;
  text-align: center;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.show-products .box:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
}

.show-products .box img {
  width: 100%;
  height: 150px;
  object-fit: cover;
  border-radius: 8px;
  margin-bottom: 10px;
}

.show-products .box .name {
  font-size: 16px;
  font-weight: bold;
  margin: 8px 0;
  color: #444;
}

.show-products .box .price {
  font-size: 15px;
  color: #27ae60;
  font-weight: bold;
  margin-bottom: 10px;
}

.show-products .box .cat,
.show-products .box .details,
.show-products .box .sizes {
  font-size: 13px;
  color: #555;
  margin-bottom: 5px;
}

.show-products .box .flex-btn {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-top: 10px;
}

.show-products .box .flex-btn a {
  flex: 1;
  padding: 10px 0;
  font-size: 14px;
  border-radius: 8px;
  text-decoration: none;
  color: #fff;
  transition: background 0.3s;
}

.show-products .box .option-btn {
  background-color: #2980b9;
}

.show-products .box .option-btn:hover {
  background-color: #1f6391;
}

.show-products .box .delete-btn {
  background-color: #e74c3c;
}

.show-products .box .delete-btn:hover {
  background-color: #c0392b;
}

.empty {
  text-align: center;
  font-size: 18px;
  color: #555;
  margin-top: 30px;
}
</style>
<script>
function updateSubcategories(){
    const categorySelect = document.getElementById('category');
    const subcategorySelect = document.getElementById('subcategory');
    const subcategories = <?php echo json_encode($categories); ?>;
    const selectedCat = categorySelect.value;

    subcategorySelect.innerHTML = '<option value="" disabled selected>Select Subcategory</option>';

    if(subcategories[selectedCat]){
        subcategories[selectedCat].forEach(sub => {
            const option = document.createElement('option');
            option.value = sub;
            option.textContent = sub;
            subcategorySelect.appendChild(option);
        });
    }
}
</script>
</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="add-products">
<h1 class="title">Add New Product</h1>
<form action="" method="POST" enctype="multipart/form-data">
   <div class="flex">
      <div class="inputBox">
         <input type="text" name="name" class="box" required placeholder="Enter product name">
         <select name="category" id="category" class="box" onchange="updateSubcategories()" required>
            <option value="" selected disabled>Select Category</option>
            <?php foreach($categories as $cat => $subs): ?>
               <option value="<?= $cat ?>"><?= ucfirst($cat) ?></option>
            <?php endforeach; ?>
         </select>
         <select name="subcategory" id="subcategory" class="box" required>
            <option value="" selected disabled>Select Subcategory</option>
         </select>
      </div>
      <div class="inputBox">
         <input type="number" min="0" name="price" class="box" required placeholder="Enter product price">
         <input type="file" name="image" required class="box" accept="image/jpg, image/jpeg, image/png">
         <label style="margin-top:8px;">Select Available Sizes:</label>
         <div class="sizes-box">
            <label><input type="checkbox" name="sizes[]" value="S"> S</label>
            <label><input type="checkbox" name="sizes[]" value="M"> M</label>
            <label><input type="checkbox" name="sizes[]" value="L"> L</label>
            <label><input type="checkbox" name="sizes[]" value="XL"> XL</label>
            <label><input type="checkbox" name="sizes[]" value="XXL"> XXL</label>
         </div>
      </div>
   </div>
   <textarea name="details" class="box" required placeholder="Enter product details"></textarea>
   <input type="submit" class="btn" value="Add Product" name="add_product">
</form>
</section>

<section class="show-products">
<h1 class="title">Products Added</h1>
<div class="box-container">
<?php
$show_products = $conn->prepare("SELECT * FROM `products`");
$show_products->execute();
if($show_products->rowCount() > 0){
   while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){
?>
<div class="box">
   <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
   <div class="name"><?= $fetch_products['name']; ?></div>
   <div class="cat"><?= ucfirst($fetch_products['category']); ?> → <?= $fetch_products['subcategory']; ?></div>
   <div class="details"><?= $fetch_products['details']; ?></div>
   <div class="sizes"><b>Sizes:</b> <?= $fetch_products['sizes']; ?></div>
   <div class="price">Rs. <?= $fetch_products['price']; ?>/-</div>
   <div class="flex-btn">
      <a href="admin_update_product.php?update=<?= $fetch_products['id']; ?>" class="option-btn">Update</a>
      <a href="admin_products.php?delete=<?= $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('Delete this product?');">Delete</a>
   </div>
</div>
<?php
   }
} else {
   echo '<p class="empty">No products added yet!</p>';
}
?>
</div>
</section>

</body>
</html>
