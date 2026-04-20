<?php
require 'config.php';

$query = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Read Data</h2>
    
    <div class="data-list">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="data-item">
                <div class="user-info">
                    <strong><?php echo $row['name']; ?></strong><br>
                    <span><?php echo $row['email']; ?></span>
                </div>
                <div class="action-buttons">
                    <a href="update.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="nav-buttons">
        <a href="index.php" class="nav-btn">CREATE</a>
        <a href="read.php" class="nav-btn active">READ</a>
    </div>
</div>

</body>
</html>