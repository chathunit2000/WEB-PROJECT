<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_POST['update_order'])){

   $order_id = $_POST['order_id'];
   $update_payment = $_POST['update_payment'];
   $update_payment = filter_var($update_payment, FILTER_SANITIZE_STRING);
   $update_orders = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
   $update_orders->execute([$update_payment, $order_id]);
   $message[] = 'payment has been updated!';

};

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $delete_orders = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
   $delete_orders->execute([$delete_id]);
   header('location:admin_orders.php');

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>orders</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/admi_style.css">
   <style>
      <style>
.placed-orders {
    padding: 20px;
    background: #f8f9fa;
    min-height: 100vh;
}

.placed-orders .title {
    text-align: center;
    font-size: 28px;
    margin-bottom: 20px;
    color: #333;
}

.placed-orders .box-container {
    display: grid;
    grid-template-columns: repeat(6, 1fr); /* 6 cards per row */
    gap: 15px;
}

.placed-orders .box {
    background: #fff;
    border-radius: 10px;
    padding: 12px;
    text-align: left;
    box-shadow: 0 3px 8px rgba(0,0,0,0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    font-size: 13px;
    line-height: 1.3;
}

.placed-orders .box:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.placed-orders .box p {
    margin: 4px 0;
    color: #555;
}

.placed-orders .box span {
    font-weight: 600;
    color: #222;
}

.placed-orders .drop-down {
    width: 100%;
    padding: 6px 8px;
    margin: 8px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 13px;
}

.placed-orders .flex-btn {
    display: flex;
    justify-content: space-between;
    gap: 6px;
    margin-top: 8px;
}

.placed-orders .option-btn,
.placed-orders .delete-btn {
    flex: 1;
    padding: 6px 8px;
    border: none;
    border-radius: 5px;
    font-size: 13px;
    cursor: pointer;
    text-align: center;
    transition: background 0.3s ease;
    text-decoration: none;
}

.placed-orders .option-btn {
    background-color: #2980b9;
    color: #fff;
}

.placed-orders .delete-btn {
    background-color: #e63946;
    color: #fff;
}

.placed-orders .option-btn:hover {
    background-color: #1f5f8b;
}

.placed-orders .delete-btn:hover {
    background-color: #c92a34;
}

/* Responsive adjustments */
@media screen and (max-width: 1400px) {
    .placed-orders .box-container {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media screen and (max-width: 992px) {
    .placed-orders .box-container {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media screen and (max-width: 768px) {
    .placed-orders .box-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media screen and (max-width: 480px) {
    .placed-orders .box-container {
        grid-template-columns: 1fr;
    }
}
</style>

   </style>
</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="placed-orders">

   <h1 class="title">placed orders</h1>

   <div class="box-container">

      <?php
         $select_orders = $conn->prepare("SELECT * FROM `orders`");
         $select_orders->execute();
         if($select_orders->rowCount() > 0){
            while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
      ?>
      <div class="box">
         <p> user id : <span><?= $fetch_orders['user_id']; ?></span> </p>
         <p> placed on : <span><?= $fetch_orders['placed_on']; ?></span> </p>
         <p> name : <span><?= $fetch_orders['name']; ?></span> </p>
         <p> email : <span><?= $fetch_orders['email']; ?></span> </p>
         <p> number : <span><?= $fetch_orders['number']; ?></span> </p>
         <p> address : <span><?= $fetch_orders['address']; ?></span> </p>
         <p> total products : <span><?= $fetch_orders['total_products']; ?></span> </p>
         <p> total price : <span>$<?= $fetch_orders['total_price']; ?>/-</span> </p>
         <p> payment method : <span><?= $fetch_orders['method']; ?></span> </p>
         <form action="" method="POST">
            <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">
            <select name="update_payment" class="drop-down">
               <option value="" selected disabled><?= $fetch_orders['payment_status']; ?></option>
               <option value="pending">pending</option>
               <option value="completed">completed</option>
            </select>
            <div class="flex-btn">
               <input type="submit" name="update_order" class="option-btn" value="update">
               <a href="admin_orders.php?delete=<?= $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('delete this order?');">delete</a>
            </div>
         </form>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">no orders placed yet!</p>';
      }
      ?>

   </div>

</section>












<script src="js/script.js"></script>

</body>
</html>