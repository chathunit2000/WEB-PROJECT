

<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:login.php');
    exit;
}






// Fetch messages
$result = $conn->query("SELECT * FROM message ORDER BY id DESC");

// Fetch sentiment summary for chart
$sentimentResult = $conn->query("SELECT sentiment, COUNT(*) AS count FROM message GROUP BY sentiment");
$sentimentData = ['positive' => 0, 'neutral' => 0, 'negative' => 0];

while ($row = $sentimentResult->fetch(PDO::FETCH_ASSOC)) {
    $sentimentData[$row['sentiment']] = $row['count'];
}
?>








 








<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>admin page</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/admi_style.css">
   
<Style>
   /* General body */
body {
    background-color: #1e1e2f;
    color: #fff;
    font-family: 'Rubik', sans-serif;
    margin: 0;
    padding: 0;
}


.dashboard {
    width: 50%;       /* full width of page */
    float:left;
    padding: 2rem;
    border: 2px solid #00bcd4;   /* border around dashboard */
    border-radius: 12px; 
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    background: #1e1e2f; 
    box-sizing: border-box;
    overflow: auto;
     max-height: 90vh; 
     margin-left:20px;
}

/* Flex container to separate left/right halves */
.dashboard-flex {
    display: flex;
    gap: 20px;
}

/* Left side: 50% width of dashboard, stacked 2x1 */
.left-side {
    width: 50%;        /* half dashboard width */
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.left-side .box {
    height: 150px;
}

/* Right side: 50% width of dashboard, 2x2 grid */
.right-side {
    width: 50%;       /* half dashboard width */
    display: grid;
    grid-template-columns: 1fr 1fr;
    grid-template-rows: 1fr 1fr;
    gap: 15px;
}

.right-side .box {
    height: 150px;
}

/* Common box styling */
.box {
    background: #1e1e2f;
    color: #fff;
    border-radius: 12px;
    text-align: center;
    padding: 15px;
    font-family: "Rubik", sans-serif;
    font-size: 1rem;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.box:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.25);
}

.box h3 {
    font-size: 1.5rem;
    color: #00bcd4;
    margin-bottom: 5px;
}

.box p {
    font-size: 0.9rem;
    color: #ccc;
}










/*

@media screen and (max-width: 768px) {
    .dashboard {
        margin-left: 0;
        padding: 1rem;
    }
    .dashboard .box-container {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }
    .message-box {
        max-width: 100%;
    }
}
*/












.pie {
    width: 50%;                  /* same width as dashboard */
    margin: 20px 0 0 20px;       /* spacing under dashboard */
    border: 2px solid #00bcd4;
    border-radius: 12px;
    padding: 20px;
    background: #1e1e2f;
    box-sizing: border-box;
    display: flex;               /* flex for left/right split */
    gap: 20px;
    clear: both;
}

.pie-left {
    width: 50%;                  /* left half */
}

.pie-left canvas {
    width: 100% !important;
    height: 200px !important;    /* small chart */
}

.pie-right {
    width: 50%;                  /* right half */
    background: #2a2a3d;
    border-radius: 12px;
    padding: 10px;
    min-height: 400px;           /* same height as chart */
    max-height: 400px; 
    overflow-y: auto;
}


.bar-chart-container {
    
    width: 50%;           /* same width as dashboard */
    margin: 20px;         /* space from other sections */
    padding: 20px;
    border: 2px solid #00bcd4;
    border-radius: 12px;
    background: #1e1e2f;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    box-sizing: border-box;
}



.bar-chart-container canvas {
    width: 100% !important;
    height: 250px !important;
}
/*new */











</style>




<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>






</head>
<body>
   
<?php include 'admin_header.php'; ?>

<div style="display: flex; gap: 20px; align-items: flex-start;">

<section class="dashboard">

   <h1 class="title">dashboards</h1>

   <div class="dashboard-flex">
    <div class="left-side">
      <div class="box pending">
        <i class="fas fa-hourglass-half"></i> <!-- suitable icon -->
      <?php
         $total_pendings = 0;
         $select_pendings = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
         $select_pendings->execute(['pending']);
         while($fetch_pendings = $select_pendings->fetch(PDO::FETCH_ASSOC)){
            $total_pendings += $fetch_pendings['total_price'];
         };
      ?>
      <h3>$<?= $total_pendings; ?>/-</h3>
      <p>total pendings</p>
      <a href="admin_orders.php" class="btn">see orders</a>
      </div>


      <div class="box completed">
        <i class="fas fa-check-circle"></i>
      <?php
         $total_completed = 0;
         $select_completed = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
         $select_completed->execute(['completed']);
         while($fetch_completed = $select_completed->fetch(PDO::FETCH_ASSOC)){
            $total_completed += $fetch_completed['total_price'];
         };
      ?>
      <h3>$<?= $total_completed; ?>/-</h3>
      <p>completed orders</p>
      <a href="admin_orders.php" class="btn">see orders</a>
      </div>

    </div>
    

    <div class="right-side">

      <div class="box orders">
      <?php
         $select_orders = $conn->prepare("SELECT * FROM `orders`");
         $select_orders->execute();
         $number_of_orders = $select_orders->rowCount();
      ?>
      <h3><?= $number_of_orders; ?></h3>
      <p>orders placed</p>
      <a href="admin_orders.php" class="btn">see orders</a>
      </div>

      <div class="box products">
      <?php
         $select_products = $conn->prepare("SELECT * FROM `products`");
         $select_products->execute();
         $number_of_products = $select_products->rowCount();
      ?>
      <h3><?= $number_of_products; ?></h3>
      <p>products added</p>
      <a href="admin_products.php" class="btn">see products</a>
      </div>

      <div class="box users">
      <?php
         $select_users = $conn->prepare("SELECT * FROM `users` WHERE user_type = ?");
         $select_users->execute(['user']);
         $number_of_users = $select_users->rowCount();
      ?>
      <h3><?= $number_of_users; ?></h3>
      <p>total users</p>
      <a href="admin_users.php" class="btn">see accounts</a>
      </div>



      <div class="box messages">
      <?php
         $select_messages = $conn->prepare("SELECT * FROM `message`");
         $select_messages->execute();
         $number_of_messages = $select_messages->rowCount();
      ?>
      <h3><?= $number_of_messages; ?></h3>
      <p>total messages</p>
      <a href="admin_contacts.php" class="btn">see messages</a>
      </div>
      </div>

   </div>










</section>


<section style="flex: 1; border: 2px solid #00bcd4; border-radius: 12px; padding: 20px; background: #1e1e2f; max-height: 400px; min-height:400px; overflow-y: auto;">
        <h3 style="color:#00bcd4; margin-bottom: 10px;">Daily Income Summary</h3>
        <?php
        // Fetch completed orders for summary
        $incomeResult = $conn->query("SELECT placed_on, total_price FROM orders WHERE payment_status='completed'");
        $dailyIncome = [];

        while ($row = $incomeResult->fetch(PDO::FETCH_ASSOC)) {
            $day = substr($row['placed_on'], 0, 11);
            if (!isset($dailyIncome[$day])) $dailyIncome[$day] = 0;
            $dailyIncome[$day] += $row['total_price'];
        }

        // Sort by date
        ksort($dailyIncome);

        foreach ($dailyIncome as $date => $amount) {
            echo "<p><strong>$date:</strong> $$amount/-</p>";
        }
        ?>
        
    </section>





</div>

<!-- Sentiment Pie Chart -->
 <section class="pie">
<div class="pie-left">
    <canvas id="sentimentChart"></canvas>
</div>
    <div class="pie-right" id="pieMessages">
        <!-- This will show messages when clicked later -->
        <p style="color:#ccc; padding:10px;">Click on pie chart segments to show messages here.</p>
    </div>
</section>









<script>
const sentimentData = {
    positive: <?= $sentimentData['positive']; ?>,
    neutral: <?= $sentimentData['neutral']; ?>,
    negative: <?= $sentimentData['negative']; ?>
};

// Collect messages from PHP
const messages = [
    <?php
    $allMessages = [];
    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
        $row_json = json_encode([
            'name' => $row['name'],
            'message' => $row['message'],
            'sentiment' => $row['sentiment'],
            'score' => round($row['sentiment_score']*100,2)
        ]);
        $allMessages[] = $row_json;
    }
    echo implode(',', $allMessages);
    ?>
];

const ctx = document.getElementById('sentimentChart').getContext('2d');
const pieMessagesDiv = document.getElementById('pieMessages');

const sentimentChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Good Feedback', 'Neutral Feedback', 'Complaints'],
        datasets: [{
            data: [sentimentData.positive, sentimentData.neutral, sentimentData.negative],
            backgroundColor: ['#4caf50', '#9e9e9e', '#f44336']
        }]
    },
    options: {
        onClick: (evt, item) => {
            if (item.length) {
                const index = item[0].index;
                const sentimentKeys = ['positive','neutral','negative'];
                const selectedSentiment = sentimentKeys[index];

                // Filter messages by sentiment
                const filtered = messages.filter(m => m.sentiment === selectedSentiment);

                // Clear right div
                pieMessagesDiv.innerHTML = '';

                if(filtered.length === 0) {
                    pieMessagesDiv.innerHTML = '<p style="color:#ccc; padding:10px;">No messages found.</p>';
                } else {
                    filtered.forEach(m => {
                        const div = document.createElement('div');
                        div.classList.add('message-box');
                        div.innerHTML = `<p><strong>${m.name}</strong>: ${m.message}</p>
                                         <p><span class="${selectedSentiment === 'positive' ? 'good' : selectedSentiment === 'negative' ? 'bad' : 'neutral'}">
                                         ${selectedSentiment === 'positive' ? 'Good Feedback' : selectedSentiment === 'negative' ? 'Complaint' : 'Neutral Feedback'}</span>
                                         (${selectedSentiment} - ${m.score}%)</p>`;
                        pieMessagesDiv.appendChild(div);
                    });
                }
            }
        }
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>










<!-- User Messages -->








<script src="js/script.js"></script>






</body>
</html>