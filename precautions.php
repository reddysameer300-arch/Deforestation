<?php
require_once 'db.php';

$query = "SELECT * FROM precautions ORDER BY id";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Precautions - Stop Deforestation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h2>🌳 Save Our Forests</h2>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="precautions.php">Precautions</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h1>🌿 Deforestation Precautions</h1>
            <p>Here are some effective ways to help prevent deforestation and protect our forests:</p>
            
            <div class="precautions-grid">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="precautions-card">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                        <small>Category: <?php echo htmlspecialchars($row['category']); ?></small>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>