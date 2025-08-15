<?php
// Set timezone
date_default_timezone_set('Asia/Kolkata');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP & MySQL Environment Setup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: white;
            padding: 20px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: #2c3e50;
        }
        p {
            color: #555;
        }
        .time {
            margin-top: 10px;
            color: #27ae60;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>PHP & MySQL Environment Ready 🚀</h1>
        <p>Your local server is working correctly!</p>
        <p class="time">Current Server Time: <?php echo date("l, d M Y - h:i:s A"); ?></p>
    </div>
</body>
</html>
