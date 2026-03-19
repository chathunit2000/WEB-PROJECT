<?php
include 'config.php';

if (isset($_POST['submit'])) {

    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $pass = md5(filter_var($_POST['pass'], FILTER_SANITIZE_STRING));
    $cpass = md5(filter_var($_POST['cpass'], FILTER_SANITIZE_STRING));

    // Check if email already exists
    $select = $conn->prepare("SELECT * FROM `users` WHERE email = ? OR username = ?");
    $select->execute([$email, $username]);

    // Handle image upload
    $image = '';
    $image_folder = '';

if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $image_folder = 'uploads/' . $image;
} else {
    $message = 'Please upload a profile image!';
}


    // Check if email already exists
    $select = $conn->prepare("SELECT * FROM `users` WHERE email = ? OR username = ?");
    $select->execute([$email, $username]);


    if ($select->rowCount() > 0) {
        $message = 'Email or username already exists!';
    } else {
        if ($pass != $cpass) {
            $message = 'Confirm password not matched!';
        } else {
            // Insert new user with image
            $insert = $conn->prepare("INSERT INTO `users` (name, username, email, phone, password, image) VALUES (?, ?, ?, ?, ?, ?)");
            $insert->execute([$name, $username, $email, $phone, $pass, $image]);

            if ($insert) {
                move_uploaded_file($image_tmp, $image_folder); // Save file to uploads/
                header('Location: login.php');
                exit();
            } else {
                $message = 'Registration failed!';
            }
        }
    }




    if (!empty($image)) {
    $insert = $conn->prepare("INSERT INTO `users` (name, username, email, phone, password, image) VALUES (?, ?, ?, ?, ?, ?)");
    $insert->execute([$name, $username, $email, $phone, $pass, $image]);

    if ($insert) {
        move_uploaded_file($image_tmp, $image_folder); // Save file
        header('Location: login.php');
        exit();
    } else {
        $message = 'Registration failed!';
    }
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Register</title>
   <style>
       * { margin: 0; padding: 0; box-sizing: border-box; }

       body {
           font-family: 'Segoe UI', sans-serif;
           height: 100vh;
           display: flex;
       }

       .container {
           display: flex;
           width: 100%;
           height: 120vh;
       }

       .left-section {
           flex: 1;
           position: relative;
           background-image: url('images/signup.avif');
           background-size: cover;
           background-position: center;
       }

       .right-section {
           flex: 1;
           background: white;
           padding: 70px 90px;
           display: flex;
           flex-direction: column;
           justify-content: center;
           max-width: 500px;
       }

       .form-container {
           width: 100%;
       }

       h1 {
           font-size: 2.5rem;
           font-weight: 600;
           color: #2d3748;
           margin-bottom: 30px;
       }

       .form-group {
           margin-bottom: 25px;
       }

       label {
           font-size: 0.9rem;
           font-weight: 500;
           color: #4a5568;
           margin-bottom: 8px;
           display: block;
       }

       input[type="text"],
       input[type="email"],
       input[type="password"],
       input[type="tel"] {
           width: 100%;
           padding: 12px 0;
           border: none;
           border-bottom: 2px solid #e2e8f0;
           background: transparent;
           font-size: 1rem;
           color: #2d3748;
           outline: none;
           transition: border-color 0.3s;
       }

       input:focus {
           border-bottom-color: #9f7aea;
       }

       input::placeholder {
           color: #a0aec0;
       }

       .sign-up-btn {
           background: linear-gradient(135deg, #b794f6 0%, #9f7aea 100%);
           color: white;
           border: none;
           padding: 15px 48px;
           border-radius: 50px;
           font-size: 1rem;
           font-weight: 400;
           cursor: pointer;
           width: 100%;
           margin-top: 30px;
       }

       .sign-in-link {
           margin-top: 20px;
           font-size: 0.95rem;
           color: #718096;
           text-align: center;
       }

       .sign-in-link a {
           color: #9f7aea;
           text-decoration: none;
       }

       .sign-in-link a:hover {
           text-decoration: underline;
       }

       .message-box {
           padding: 15px;
           background-color: #fed7d7;
           color: #c53030;
           border-radius: 5px;
           margin-bottom: 15px;
           text-align: center;
       }

       @media (max-width: 768px) {
           .container {
               flex-direction: column;
           }

           .left-section {
               height: 200px;
           }

           .right-section {
               padding: 40px 30px;
               max-width: 100%;
           }

           h1 {
               font-size: 2rem;
           }
       }
   </style>
</head>
<body>

<div class="container">
   <div class="left-section"></div>

   <div class="right-section">
       <div class="form-container">
           <h1>Sign Up</h1>

           <?php if (!empty($message)): ?>
               <div class="message-box"><?php echo $message; ?></div>
           <?php endif; ?>

           <form method="POST" enctype="multipart/form-data"> 
               <div class="form-group">
                   <label for="name">Full Name</label>
                   <input type="text" name="name" id="name" placeholder="Enter your name" required>
               </div>

               <div class="form-group">
                   <label for="username">Username</label>
                   <input type="text" name="username" id="username" placeholder="Choose a username" required>
               </div>

               <div class="form-group">
                   <label for="email">Email</label>
                   <input type="email" name="email" id="email" placeholder="Enter your email" required>
               </div>

               <div class="form-group">
                   <label for="phone">Phone Number</label>
                   <input type="tel" name="phone" id="phone" placeholder="Enter your phone"pattern="[0-9]{10}"maxlength="10" required>
               </div>

               <div class="form-group">
                   <label for="pass">Password</label>
                   <input type="password" name="pass" id="pass" placeholder="Enter your password" required>
               </div>

               <div class="form-group">
                   <label for="cpass">Confirm Password</label>
                   <input type="password" name="cpass" id="cpass" placeholder="Confirm your password" required>
               </div>
               <div class="form-group">
                    <label for="image">Profile Image</label>
                    <input type="file" name="image" id="image" accept="image/*" required>
                </div>

               <button type="submit" name="submit" class="sign-up-btn">Register</button>

               <div class="sign-in-link">
                   Already have an account? <a href="login.php">Login</a>
               </div>
               
           </form>
       </div>
   </div>
</div>

</body>
</html>
