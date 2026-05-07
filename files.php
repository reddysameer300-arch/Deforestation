<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    $upload_dir = 'uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $filename = time() . '_' . basename($_FILES['file']['name']);
    $target_file = $upload_dir . $filename;
    $file_size = $_FILES['file']['size'];
    $file_type = $_FILES['file']['type'];
    
    if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
        $original_name = mysqli_real_escape_string($conn, $_FILES['file']['name']);
        $query = "INSERT INTO files (user_id, filename, original_name, file_path, file_size, file_type) 
                  VALUES ($user_id, '$filename', '$original_name', '$target_file', $file_size, '$file_type')";
        
        if (mysqli_query($conn, $query)) {
            $message = "File uploaded successfully!";
        } else {
            $message = "Error saving file information.";
        }
    } else {
        $message = "Error uploading file.";
    }
}

// Handle file deletion
if (isset($_GET['delete'])) {
    $file_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $query = "SELECT * FROM files WHERE id = $file_id AND user_id = $user_id";
    $result = mysqli_query($conn, $query);
    
    if ($file = mysqli_fetch_assoc($result)) {
        if (file_exists($file['file_path'])) {
            unlink($file['file_path']);
        }
        $delete_query = "DELETE FROM files WHERE id = $file_id";
        mysqli_query($conn, $delete_query);
        $message = "File deleted successfully!";
    }
}

// Get user files
$files_query = "SELECT * FROM files WHERE user_id = $user_id ORDER BY uploaded_at DESC";
$files_result = mysqli_query($conn, $files_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Files - Deforestation Awareness</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h2>🌳 Save Our Forests</h2>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="files.php">My Files</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>📁 My Files</h2>
            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div style="margin-bottom: 30px;">
                <h3>Upload New File</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <input type="file" name="file" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload File</button>
                </form>
            </div>
            
            <h3>Your Uploaded Files</h3>
            <?php if(mysqli_num_rows($files_result) > 0): ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Size</th>
                            <th>Uploaded</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($file = mysqli_fetch_assoc($files_result)): ?>
                            <tr style="border-bottom: 1px solid #ddd;">
                                <td><?php echo htmlspecialchars($file['original_name']); ?></td>
                                <td><?php echo round($file['file_size'] / 1024, 2); ?> KB</td>
                                <td><?php echo $file['uploaded_at']; ?></td>
                                <td>
                                    <a href="<?php echo $file['file_path']; ?>" target="_blank" class="btn">View</a>
                                    <a href="?delete=<?php echo $file['id']; ?>" onclick="return confirm('Delete this file?')" class="btn btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No files uploaded yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>