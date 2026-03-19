<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('location:login.php');
    exit;
}

// Add to wishlist
if(isset($_POST['add_to_wishlist'])){
    $pid = $_POST['pid'];
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_price'];
    $p_image = $_POST['p_image'];
    $p_size = $_POST['p_size'];

    $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ? AND size = ?");
    $check_wishlist->execute([$p_name, $user_id, $p_size]);

    $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ? AND size = ?");
    $check_cart->execute([$p_name, $user_id, $p_size]);

    if($check_wishlist->rowCount() > 0){
        $message[] = 'Already in wishlist with this size!';
    } elseif($check_cart->rowCount() > 0){
        $message[] = 'Already in cart with this size!';
    } else {
        $insert = $conn->prepare("INSERT INTO wishlist(user_id, pid, name, price, image, size) VALUES(?,?,?,?,?,?)");
        $insert->execute([$user_id, $pid, $p_name, $p_price, $p_image, $p_size]);
        $message[] = 'Added to wishlist!';
    }
}

// Add to cart
if(isset($_POST['add_to_cart'])){
    $pid = $_POST['pid'];
    $p_name = $_POST['p_name'];
    $p_price = $_POST['p_price'];
    $p_image = $_POST['p_image'];
    $p_qty = $_POST['p_qty'];
    $p_size = $_POST['p_size'];

    $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ? AND size = ?");
    $check_cart->execute([$p_name, $user_id, $p_size]);

    if($check_cart->rowCount() > 0){
        $message[] = 'Already in cart with this size!';
    } else {
        $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ? AND size = ?");
        $check_wishlist->execute([$p_name, $user_id, $p_size]);
        if($check_wishlist->rowCount() > 0){
            $delete_wishlist = $conn->prepare("DELETE FROM wishlist WHERE name = ? AND user_id = ? AND size = ?");
            $delete_wishlist->execute([$p_name, $user_id, $p_size]);
        }

        $insert_cart = $conn->prepare("INSERT INTO cart(user_id, pid, name, price, quantity, image, size) VALUES(?,?,?,?,?,?,?)");
        $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image, $p_size]);
        $message[] = 'Added to cart!';
    }
}

// Fetch products
$category = $_GET['category'] ?? '';
$subcategory = $_GET['subcategory'] ?? '';

$stmt = $conn->prepare("SELECT * FROM products WHERE category = ? AND subcategory = ?");
$stmt->execute([$category, $subcategory]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$heading = ucfirst($category) . " → " . $subcategory;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($heading) ?></title>
<link rel="stylesheet" href="css/style.css">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f5f7fa;
    margin: 0;
    padding: 0;
}
header h1 {
    text-align: center;
    padding: 20px;
    color: #333;
}
.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}
.grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
}
.card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.card-body {
    padding: 15px;
    text-align: center;
}
.card-body h3 {
    font-size: 1.1rem;
    color: #222;
    margin: 10px 0;
}
.card-body p {
    font-size: 0.8rem;
    color: #555;
    margin: 5px 0;
    line-height: 1.3;
    max-height: 50px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
.card-body strong {
    color: #007bff;
}
.card-body form {
    margin-top: 10px;
}
.card-body input[type=number], 
.card-body select {
    padding: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
    text-align: center;
    margin-bottom: 8px;
}
.card-body input[type=number] {
    width: 60px;
}
.card-body button {
    background: #007bff;
    border: none;
    color: white;
    padding: 8px 12px;
    margin: 5px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
}
.card-body button[name="add_to_wishlist"] {
    background: #ff4757;
}
.card-body button:hover {
    opacity: 0.9;
}
.error {
    text-align: center;
    color: red;
    font-size: 1.2rem;
}
@media(max-width:1200px){
    .grid { grid-template-columns: repeat(4,1fr); }
}
@media(max-width:992px){
    .grid { grid-template-columns: repeat(3,1fr); }
}
@media(max-width:768px){
    .grid { grid-template-columns: repeat(2,1fr); }
}
@media(max-width:500px){
    .grid { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<header>
    <h1><?= htmlspecialchars($heading) ?></h1>
</header>

<div class="container">
<?php if (!empty($products)): ?>
    <div class="grid">
    <?php foreach ($products as $product): ?>
        <div class="card">
            <img src="uploaded_img/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            <div class="card-body">
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p><?= htmlspecialchars($product['details']) ?></p>
                <p><strong>Rs. <?= htmlspecialchars($product['price']) ?></strong></p>
                <form method="POST">
                    <input type="hidden" name="pid" value="<?= $product['id'] ?>">
                    <input type="hidden" name="p_name" value="<?= $product['name'] ?>">
                    <input type="hidden" name="p_price" value="<?= $product['price'] ?>">
                    <input type="hidden" name="p_image" value="<?= $product['image'] ?>">
                    
                    <!-- Size Dropdown -->
                    <select name="p_size" required>
                        <option value="">Select Size</option>
                        <?php foreach (explode(",", $product['sizes']) as $size): ?>
                            <option value="<?= trim($size) ?>"><?= htmlspecialchars(trim($size)) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <input type="number" name="p_qty" value="1" min="1">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                    <button type="submit" name="add_to_wishlist">Wishlist</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
<?php else: ?>
    <p class="error">No products found in this subcategory.</p>
<?php endif; ?>
</div>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>
