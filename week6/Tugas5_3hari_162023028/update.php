<?php
require 'config.php';

$message = '';
$msg_class = '';

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (empty($name) || empty($email)) {
        $message = "Please fill out all fields.";
        $msg_class = "error";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";
        $msg_class = "error";
    } else {
        // Update data
        $update_query = "UPDATE users SET name='$name', email='$email' WHERE id=$id";
        if (mysqli_query($conn, $update_query)) {
            header("Location: read.php"); // Redirect ke read.php jika sukses
            exit();
        } else {
            $message = "Gagal mengupdate data.";
            $msg_class = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Update User</h2>
    
    <form action="" method="POST">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="<?php echo $user['name']; ?>">
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="text" name="email" id="email" value="<?php echo $user['email']; ?>">
        </div>

        <?php if ($message != ''): ?>
            <div class="alert <?php echo $msg_class; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <button type="submit" name="update" class="btn-submit">Update</button>
    </form>

    <div class="nav-buttons">
        <a href="index.php" class="nav-btn">CREATE</a>
        <a href="read.php" class="nav-btn">READ</a>
    </div>
</div>

</body>
</html>