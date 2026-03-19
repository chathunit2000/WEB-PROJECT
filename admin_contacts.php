<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
   header('location:login.php');
   exit;
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_message = $conn->prepare("DELETE FROM `message` WHERE id = ?");
   $delete_message->execute([$delete_id]);
   header('location:admin_contacts.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages</title>

<!-- font awesome cdn link  -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

<style>
body {
    font-family: 'Rubik', sans-serif;
    background: #f0f2f5;
    margin: 0;
}

.messages {
    padding: 2rem;
    margin-left: 250px; /* Adjust if you have a sidebar */
}

.messages .title {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 2rem;
    color: #2c3e50;
}

.messages .box-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    padding: 0 1rem;
}

.messages .box {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    padding: 1rem;
    position: relative;
    display: flex;
    flex-direction: column;
    transition: transform 0.2s;
    max-height: 450px;
}

.messages .box:hover {
    transform: scale(1.02);
}

/* Status light (sentiment) */
.messages .box .status-light {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
}

.messages .box .positive { background-color: #2ecc71; }  /* Green */
.messages .box .neutral { background-color: #f39c12; }   /* Orange */
.messages .box .negative { background-color: #e74c3c; }  /* Red */

/* Sender details */
.messages .box .sender-details {
    border-bottom: 1px solid #ddd;
    padding-bottom: 0.8rem;
    margin-bottom: 0.8rem;
}

.messages .box .sender-details p {
    font-size: 0.9rem;
    color: #333;
    margin-bottom: 0.3rem;
}

.messages .box .sender-details span {
    font-weight: 600;
    color: #2980b9;
}

/* Message content scrollable */
.messages .box .message-content {
    max-height: 150px;
    overflow-y: auto;
    padding: 0.5rem;
    background: #f9f9f9;
    border-radius: 8px;
    font-size: 0.9rem;
    color: #333;
    line-height: 1.4;
}

/* Delete button */
.messages .delete-btn {
    margin-top: 0.5rem;
    padding: 0.3rem 0.6rem; /* smaller padding */
    font-size: 0.75rem;     /* smaller font */
    background: #e74c3c;
    color: #fff;
    text-align: center;
    border-radius: 5px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
    text-decoration: none;
    align-self: flex-start; /* align button to left */
}

.messages .delete-btn:hover {
    background: #c0392b;
    transform: scale(1.05); /* slight hover effect */
}


/* Responsive */
@media screen and (max-width: 768px){
    .messages {
        margin-left: 0;
    }
    .messages .box-container {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }
}
</style>
</head>
<body>

<?php include 'admin_header.php'; ?>

<?php
if (isset($_POST['update_sentiment'])) {
    $command = escapeshellcmd('python sentiment_analysis.py');
    $output = shell_exec($command);
    echo "<p>Sentiment analysis updated!</p>";
}
?>
<form method="post">
    <button type="submit" name="update_sentiment">Run Sentiment Analysis</button>
</form>








<section class="messages">
   <h1 class="title">Messages</h1>
   <div class="box-container">

   <?php
      $select_message = $conn->prepare("SELECT * FROM `message`");
      $select_message->execute();
      if($select_message->rowCount() > 0){
         while($fetch_message = $select_message->fetch(PDO::FETCH_ASSOC)){
             // Determine sentiment class for status light
             $sentiment = 'neutral'; // default
             if(isset($fetch_message['sentiment'])){
                 if($fetch_message['sentiment'] == 'positive') $sentiment = 'positive';
                 elseif($fetch_message['sentiment'] == 'negative') $sentiment = 'negative';
             }
   ?>
   <div class="box">
      <span class="status-light <?= $sentiment; ?>"></span>

      <div class="sender-details">
         <p>User ID: <span><?= $fetch_message['user_id']; ?></span></p>
         <p>Name: <span><?= $fetch_message['name']; ?></span></p>
         <p>Email: <span><?= $fetch_message['email']; ?></span></p>
         <p>Number: <span><?= $fetch_message['number']; ?></span></p>
      </div>

      <div class="message-content">
         <?= htmlspecialchars($fetch_message['message']); ?>
      </div>

      <a href="admin_contacts.php?delete=<?= $fetch_message['id']; ?>" onclick="return confirm('Delete this message?');" class="delete-btn">Delete</a>
   </div>
   <?php
         }
      }else{
         echo '<p class="empty" style="text-align:center;">No messages available!</p>';
      }
   ?>

   </div>
</section>

<script src="js/script.js"></script>
</body>
</html>
