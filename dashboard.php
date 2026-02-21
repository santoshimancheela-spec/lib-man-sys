<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
        }
        .navbar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 {
            color: #1a73e8;
        }
        .navbar a {
            color: #1a73e8;
            text-decoration: none;
            padding: 8px 15px;
            border: 1px solid #1a73e8;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .navbar a:hover {
            background: #1a73e8;
            color: white;
        }
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .welcome {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }
        .info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            line-height: 1.8;
        }
        .info p {
            margin: 10px 0;
        }
        .info strong {
            color: #1a73e8;
            min-width: 100px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>User Dashboard</h1>
        <a href="logout.php">Logout</a>
    </div>
    
    <div class="container">
        <div class="welcome">
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋
        </div>
        
        <div class="info">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
            <p><strong>User ID:</strong> <?php echo $_SESSION['user_id']; ?></p>
        </div>
    </div>
</body>
</html>