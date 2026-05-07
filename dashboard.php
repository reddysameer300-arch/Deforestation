<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user stats
$user_id = $_SESSION['user_id'];
$files_query = "SELECT COUNT(*) as total_files FROM files WHERE user_id = $user_id";
$files_result = mysqli_query($conn, $files_query);
$files_count = mysqli_fetch_assoc($files_result)['total_files'];

$messages_query = "SELECT COUNT(*) as total_messages FROM contact_messages";
$messages_result = mysqli_query($conn, $messages_query);
$total_messages = mysqli_fetch_assoc($messages_result)['total_messages'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Deforestation Awareness</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h2>🌳 Save Our Forests</h2>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="precautions.php">Precautions</a></li>
                <li><a href="files.php">My Files</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h1>Welcome, <?php echo $_SESSION['full_name'] ?: $_SESSION['username']; ?>! 👋</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $files_count; ?></div>
                    <div>Files Uploaded</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_messages; ?></div>
                    <div>Community Messages</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">5+</div>
                    <div>Precautions Available</div>
                </div>
            </div>

            <h2>Your Impact</h2>
            <p>Every action counts! By being part of this platform, you're contributing to deforestation awareness. Here's what you can do:</p>
            <ul>
                <li>Upload educational resources about deforestation</li>
                <li>Share deforestation precautions with others</li>
                <li>Contact us for more information</li>
                <li>Continue learning about forest conservation</li>
            </ul>
            
            <div style="margin-top: 20px;">
                <a href="precautions.php" class="btn btn-primary">View Precautions</a>
                <a href="files.php" class="btn btn-primary">Manage Files</a>
            </div>
        </div>
    </div>
</body>
</html>