<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deforestation Awareness - Save Our Forests</title>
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
                    <li><a href="files.php">My Files</a></li>
                    <li><a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h1>Stop Deforestation. Save Our Planet.</h1>
            <p>Deforestation is the permanent removal of trees to make room for something besides forest. This can include clearing the land for agriculture or grazing, or using the timber for fuel, construction or manufacturing.</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">18M+</div>
                    <div>Acres of forest lost annually</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">15%</div>
                    <div>Of global CO2 emissions from deforestation</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">80%</div>
                    <div>Of terrestrial biodiversity in forests</div>
                </div>
            </div>

            <h2>Why It Matters</h2>
            <p>Forests are crucial for life on Earth. They provide oxygen, store carbon, regulate climate, and house 80% of the world's terrestrial biodiversity. When forests are cut down, we lose these benefits and contribute to climate change.</p>
            
            <h2>What You Can Do</h2>
            <ul>
                <li>Plant trees in your community</li>
                <li>Reduce, reuse, and recycle paper products</li>
                <li>Support sustainable companies</li>
                <li>Educate others about deforestation</li>
                <li>Use digital documents instead of paper</li>
            </ul>
        </div>
    </div>
</body>
</html>