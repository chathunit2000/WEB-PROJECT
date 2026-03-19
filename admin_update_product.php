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

if(isset($_POST['update_product'])){
   $pid = $_POST['pid'];
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
   $category = filter_var($_POST['category'], FILTER_SANITIZE_STRING);
   $subcategory = filter_var($_POST['subcategory'], FILTER_SANITIZE_STRING);
   $details = filter_var($_POST['details'], FILTER_SANITIZE_STRING);
   $sizes = isset($_POST['sizes']) ? implode(",", $_POST['sizes']) : "";

   $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;
   $old_image = $_POST['old_image'];

   // Update product info
   $update_product = $conn->prepare("UPDATE `products` SET name = ?, category = ?, subcategory = ?, details = ?, price = ?, sizes = ? WHERE id = ?");
   $update_product->execute([$name, $category, $subcategory, $details, $price, $sizes, $pid]);

   $message[] = 'Product updated successfully!';

   // Update image if uploaded
   if(!empty($image)){
      if($image_size > 2000000){
         $message[] = 'Image size is too large!';
      } else {
         $update_image = $conn->prepare("UPDATE `products` SET image = ? WHERE id = ?");
         $update_image->execute([$image, $pid]);
         if($update_image){
            move_uploaded_file($image_tmp_name, $image_folder);
            unlink('uploaded_img/'.$old_image);
            $message[] = 'Image updated successfully!';
         }
      }
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Product</title>
<link rel="stylesheet" href="css/admi_style.css">
<style>
.update-product {
    max-width: 900px;
    margin: 40px auto;
    padding: 25px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

.update-product .title {
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 25px;
    color: #333;
}

.update-product form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.update-product .flex {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.update-product .inputBox {
    flex: 1;
    min-width: 250px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.update-product input.box,
.update-product select.box,
.update-product textarea.box {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.3s, box-shadow 0.3s;
}

.update-product input.box:focus,
.update-product select.box:focus,
.update-product textarea.box:focus {
    border-color: #2980b9;
    box-shadow: 0 0 6px rgba(41,128,185,0.3);
    outline: none;
}

.update-product textarea.box {
    resize: none;
    height: 120px;
}

.update-product img {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
    margin-bottom: 10px;
}

.update-product .sizes-box {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.update-product .sizes-box label {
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

.update-product .sizes-box label:hover {
    background: #e0e0e0;
}

.update-product .flex-btn {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 15px;
}

.update-product .btn {
    flex: 1;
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

.update-product .btn:hover {
    background: #219150;
    transform: translateY(-2px);
}

.update-product .option-btn {
    flex: 1;
    padding: 14px;
    border-radius: 8px;
    border: none;
    background: #2980b9;
    color: #fff;
    text-align: center;
    text-decoration: none;
    font-weight: bold;
    transition: background 0.3s, transform 0.2s;
}

.update-product .option-btn:hover {
    background: #1f6391;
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

<section class="update-product">
<h1 class="title">Update Product</h1>

<?php
$update_id = $_GET['update'];
$select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
$select_products->execute([$update_id]);
if($select_products->rowCount() > 0){
   $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC);
?>
<form action="" method="post" enctype="multipart/form-data">
   <input type="hidden" name="old_image" value="<?= $fetch_products['image']; ?>">
   <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">

   <div class="flex">
       <div class="inputBox">
           <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="Product Image">
           <input type="text" name="name" class="box" placeholder="Enter product name" required value="<?= $fetch_products['name']; ?>">
           <input type="number" name="price" class="box" min="0" placeholder="Enter product price" required value="<?= $fetch_products['price']; ?>">
           <select name="category" id="category" class="box" onchange="updateSubcategories()" required>
               <option value="<?= $fetch_products['category']; ?>" selected><?= ucfirst($fetch_products['category']); ?></option>
               <?php foreach($categories as $cat => $subs): ?>
                   <option value="<?= $cat ?>"><?= ucfirst($cat) ?></option>
               <?php endforeach; ?>
           </select>
           <select name="subcategory" id="subcategory" class="box" required>
               <option value="<?= $fetch_products['subcategory']; ?>" selected><?= $fetch_products['subcategory']; ?></option>
           </select>
           <div class="sizes-box">
               <?php 
               $selected_sizes = explode(",", $fetch_products['sizes']);
               $all_sizes = ['S','M','L','XL','XXL'];
               foreach($all_sizes as $size): 
               ?>
               <label><input type="checkbox" name="sizes[]" value="<?= $size ?>" <?= in_array($size,$selected_sizes)?'checked':''; ?>> <?= $size ?></label>
               <?php endforeach; ?>
           </div>
       </div>
       <div class="inputBox">
           <textarea name="details" class="box" placeholder="Enter product details" required><?= $fetch_products['details']; ?></textarea>
           <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png">
       </div>
   </div>

   <div class="flex-btn">
       <input type="submit" value="Update Product" class="btn" name="update_product">
       <a href="admin_products.php" class="option-btn">Go Back</a>
   </div>
</form>

<?php } else { ?>
<p class="empty">No products found!</p>
<?php } ?>

</section>
</body>
</html>
