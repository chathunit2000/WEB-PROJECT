<?php

@include 'config.php';

session_start();

if (isset($_POST['submit'])) {

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = md5($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING);

   $sql = "SELECT * FROM `users` WHERE email = ? AND password = ?";
   $stmt = $conn->prepare($sql);
   $stmt->execute([$email, $pass]);
   $rowCount = $stmt->rowCount();

   $row = $stmt->fetch(PDO::FETCH_ASSOC);

   if ($rowCount > 0) {

      if ($row['user_type'] == 'admin') {
         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_page.php');
         exit();
      } elseif ($row['user_type'] == 'user') {
         $_SESSION['user_id'] = $row['id'];
         header('location:home.php');
         exit();
      } else {
         $message[] = 'no user found!';
      }

   } else {
      $message[] = 'incorrect email or password!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Popup Login</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <style>
      body {
         margin: 0;
         font-family: 'Segoe UI', sans-serif;
         background: #f0f0f0;
      }

      .signin-btn {
         padding: 10px 20px;
         background-color: #333;
         color: white;
         border-radius: 20px;
         text-decoration: none;
         font-size: 16px;
         position: absolute;
         top: 20px;
         right: 20px;
         cursor: pointer;
      }

      .signin-btn:hover {
         background-color: #555;
      }

      .modal {
         display: none;
         position: fixed;
         z-index: 999;
         top: 0; left: 0;
         width: 100%; height: 100%;
         background-color: rgba(0, 0, 0, 0.5);
         backdrop-filter: blur(4px);
         justify-content: center;
         align-items: center;
      }

      .modal-content {
         background-color: rgba(255, 255, 255, 0.95);
         padding: 30px;
         border-radius: 16px;
         width: 350px;
         position: relative;
         box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      }

      .modal-content h3 {
         text-align: center;
         margin-bottom: 20px;
      }

      .box {
         width: 100%;
         padding: 12px;
         margin: 10px 0;
         border: 1px solid #ccc;
         border-radius: 8px;
         font-size: 14px;
      }

      .btn {
         width: 100%;
         padding: 12px;
         background-color: #2b547e;
         color: white;
         font-weight: bold;
         border: none;
         border-radius: 30px;
         cursor: pointer;
         margin-top: 10px;
      }

      .btn:hover {
         background-color: #1e3a60;
      }

      .close {
         position: absolute;
         top: 10px;
         right: 15px;
         font-size: 22px;
         color: #333;
         cursor: pointer;
      }

      .form-container p {
         text-align: center;
         margin-top: 10px;
      }

      .form-container p a {
         color: #2b547e;
         text-decoration: none;
         font-weight: bold;
      }

      .message {
         background: #f8d7da;
         color: #721c24;
         padding: 10px 20px;
         margin: 10px auto;
         width: fit-content;
         border-radius: 8px;
         position: relative;
         font-size: 14px;
      }

      .message i {
         position: absolute;
         top: 5px;
         right: 10px;
         cursor: pointer;
      }
   </style>
</head>
<body>

<!-- Sign In Button -->
<script>
   // Auto open modal on page load
   window.onload = function () {
      document.getElementById('loginModal').style.display = 'flex';
   };

   function openModal() {
      document.getElementById('loginModal').style.display = 'flex';
   }

   function closeModal() {
      document.getElementById('loginModal').style.display = 'none';
   }

   // Close if clicked outside
   window.onclick = function (event) {
      const modal = document.getElementById('loginModal');
      if (event.target === modal) {
         closeModal();
      }
   }
   
</script>

<!-- Show Message -->
<?php

if (isset($message)) {
   foreach ($message as $msg) {
      echo '
      <div class="message">
         <span>' . $msg . '</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>';
   }
}
?>

<!-- Popup Login Modal -->
<div id="loginModal" class="modal">
   <div class="modal-content">
      <span class="close" onclick="window.location.href='home.php'">&times;</span>
      <form action="" method="POST">
         <h3>Login Now</h3>
         <input type="email" name="email" class="box" placeholder="Enter your email" required>
         <input type="password" name="pass" class="box" placeholder="Enter your password" required>
         <input type="submit" value="login now" class="btn" name="submit">
         <p>Don't have an account? <a href="register.php">Register now</a></p>
      </form>
   </div>
</div>

<!-- JavaScript -->
<script>
   function openModal() {
      document.getElementById('loginModal').style.display = 'flex';
   }

   function closeModal() {
      document.getElementById('loginModal').style.display = 'none';
   }

   // Close if clicked outside
   window.onclick = function (event) {
      const modal = document.getElementById('loginModal');
      if (event.target === modal) {
         closeModal();
      }
   }
</script>

</body>
</html>
