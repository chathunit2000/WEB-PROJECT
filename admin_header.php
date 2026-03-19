<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Admin Panel</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      * {
         margin: 0;
         padding: 0;
         box-sizing: border-box;
         font-family: 'Segoe UI', sans-serif;
      }

      body {
         display: flex;
         background: #f1f1f1;
      }

      .sidebar {
         width: 220px;
         height: 100vh;
         background: #2c3e50;
         color: white;
         position: fixed;
         left: 0;
         top: 0;
         padding: 20px 0;
      }

      .sidebar .logo {
         text-align: center;
         font-size: 30px;
         font-weight: bold;
         margin-bottom: 30px;
         color: #fff;
      }

      .sidebar a {
         display: flex;
         align-items: center;
         padding: 15px 20px;
         color: #ecf0f1;
         text-decoration: none;
         transition: background 0.3s;
      }

      .sidebar a i {
         margin-right: 10px;
         width: 20px;
         text-align: center;
      }

      .sidebar a:hover {
         background: #34495e;
      }

      .main-content {
         margin-left: 220px;
         padding: 20px;
         width: 100%;
      }

      .topbar {
         display: flex;
         justify-content: flex-end;
         align-items: center;
         padding: 10px 20px;
         background: #fff;
         box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      }

      .topbar .user-icon {
         font-size: 20px;
         cursor: pointer;
         position: relative;
      }

      .profile-box {
         display: none;
         position: absolute;
         top: 40px;
         right: 0;
         background: #fff;
         box-shadow: 0 0 10px rgba(0,0,0,0.1);
         padding: 15px;
         width: 200px;
         z-index: 10;
      }

      .profile-box img {
         width: 60px;
         height: 60px;
         border-radius: 50%;
         object-fit: cover;
         margin-bottom: 10px;
      }

      .profile-box p {
         margin: 5px 0;
         font-weight: bold;
      }

      .profile-box a {
         display: block;
         margin-top: 10px;
         text-decoration: none;
         color: #2c3e50;
         font-size: 14px;
      }

      .flex-btn a {
         display: inline-block;
         margin-right: 10px;
         color: #2980b9;
         font-size: 14px;
      }
   </style>
</head>
<body>

<div class="sidebar">
   <div class="logo">Admin<span>Panel</span></div>
   <a href="admin_page.php"><i class="fas fa-home"></i> Home</a>
   <a href="admin_products.php"><i class="fas fa-box"></i> Products</a>
   <a href="admin_orders.php"><i class="fas fa-shopping-cart"></i> Orders</a>
   <a href="admin_users.php"><i class="fas fa-users"></i> Users</a>
   <a href="admin_contacts.php"><i class="fas fa-envelope"></i> Messages</a>
</div>

<div class="main-content">
   <div class="topbar">
      <div class="user-icon" onclick="toggleProfile()">
         <i class="fas fa-user"></i>
         <div class="profile-box" id="profileBox">
            <?php
               $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
               $select_profile->execute([$admin_id]);
               $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
            ?>
            <img src="uploaded_img/<?= $fetch_profile['image']; ?>" alt="">
            <p><?= $fetch_profile['name']; ?></p>
            <a href="admin_update_profile.php">Update Profile</a>
            <a href="logout.php" style="color:red;">Logout</a>
            <div class="flex-btn">
               <a href="login.php">Login</a>
               <a href="register.php">Register</a>
            </div>
         </div>
      </div>
   </div>

   <!-- Page content continues here -->
<script>
   function toggleProfile() {
      const box = document.getElementById("profileBox");
      box.style.display = (box.style.display === "block") ? "none" : "block";
   }

   // Optional: Hide when clicked outside
   document.addEventListener('click', function(e) {
      const icon = document.querySelector('.user-icon');
      const box = document.getElementById("profileBox");
      if (!icon.contains(e.target)) {
         box.style.display = "none";
      }
   });
</script>
</body>
</html>
