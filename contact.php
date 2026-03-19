<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

if(isset($_POST['send'])){

   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
   $number = filter_var($_POST['number'], FILTER_SANITIZE_STRING);
   $msg = filter_var($_POST['msg'], FILTER_SANITIZE_STRING);

   // ✅ Server-side validation for 10-digit number
   if(!preg_match('/^[0-9]{10}$/', $number)){
      $message[] = 'Phone number must be exactly 10 digits!';
   } else {
      $select_message = $conn->prepare("SELECT * FROM `message` WHERE name = ? AND email = ? AND number = ? AND message = ?");
      $select_message->execute([$name, $email, $number, $msg]);

      if($select_message->rowCount() > 0){
         $message[] = 'You already sent this message!';
      }else{
         $insert_message = $conn->prepare("INSERT INTO `message`(user_id, name, email, number, message) VALUES(?,?,?,?,?)");
         $insert_message->execute([$user_id, $name, $email, $number, $msg]);
         $message[] = 'Message sent successfully!';
      }
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact</title>

   <!-- font awesome cdn link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      .contact {
         max-width: 700px;
         margin: 50px auto;
         padding: 30px;
         background: #fff;
         border-radius: 15px;
         box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      }
      .contact h1 {
         text-align: center;
         font-size: 28px;
         margin-bottom: 20px;
         color: #333;
      }
      .contact form {
         display: flex;
         flex-direction: column;
         gap: 20px;
      }
      .contact .input-group {
         position: relative;
      }
      .contact .input-group i {
         position: absolute;
         top: 50%;
         left: 15px;
         transform: translateY(-50%);
         color: #666;
      }
      .contact .box {
         width: 100%;
         padding: 12px 15px 12px 45px;
         border: 1px solid #ccc;
         border-radius: 10px;
         font-size: 16px;
         outline: none;
         transition: border-color 0.3s;
      }
      .contact .box:focus {
         border-color: #007bff;
      }
      .contact textarea.box {
         resize: none;
         height: 150px;
      }
      .contact .btn {
         background: #007bff;
         color: #fff;
         border: none;
         padding: 12px;
         border-radius: 10px;
         font-size: 16px;
         cursor: pointer;
         transition: background 0.3s;
      }
      .contact .btn:hover {
         background: #0056b3;
      }
   </style>
</head>
<body>
   
<?php include 'header.php'; ?>

<section class="contact">
   <h1 class="title">Get in Touch</h1>

   <form action="" method="POST">
      <div class="input-group">
         <i class="fas fa-user"></i>
         <input type="text" name="name" class="box" required placeholder="Your Name">
      </div>

      <div class="input-group">
         <i class="fas fa-envelope"></i>
         <input type="email" name="email" class="box" required placeholder="Your Email">
      </div>

      <div class="input-group">
         <i class="fas fa-phone"></i>
         <input type="tel" name="number" 
                pattern="[0-9]{10}" 
                maxlength="10" 
                class="box" 
                required 
                placeholder="Your Phone Number">
      </div>

      <div class="input-group">
         <i class="fas fa-comment-dots"></i>
         <textarea name="msg" class="box" required placeholder="Your Message"></textarea>
      </div>

      <input type="submit" value="Send Message" class="btn" name="send">
   </form>
</section>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
