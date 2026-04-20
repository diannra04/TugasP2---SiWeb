// 162023028 - Dian Nur Anggraeni
//Tugas_CRUD_Php_Native_Html_Css_Js
 
<?php
require 'config.php';

$message = '';
$msg_class = '';

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    // 1.3 Validasi data tidak boleh kosong 
    if (empty($name) || empty($email)) {
        $message = "Please fill out all fields.";
        $msg_class = "error";
    } 
    // 1.2 Validasi format email 
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";
        $msg_class = "error";
    } else {
        // 1.1 Cek apakah email atau username sudah terdaftar 
        $check_query = "SELECT * FROM users WHERE email = '$email' OR name = '$name'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "This email or name is already registered. Please try another.";
            $msg_class = "error";
        } else {
            // Insert Data
            $insert_query = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
            if (mysqli_query($conn, $insert_query)) {
                $message = "User has been successfully inserted.";
                $msg_class = "success";
            } else {
                $message = "Gagal menginput data.";
                $msg_class = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Create Data</h2>
    
    <form action="" method="POST">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" placeholder="Your name" value="<?php echo isset($name) ? $name : ''; ?>">
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="text" name="email" id="email" placeholder="Your email" value="<?php echo isset($email) ? $email : ''; ?>">
        </div>

        <?php if ($message != ''): ?>
            <div class="alert <?php echo $msg_class; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <button type="submit" name="submit" class="btn-submit">Insert</button>
    </form>

    <div class="nav-buttons">
        <a href="index.php" class="nav-btn active">CREATE</a>
        <a href="read.php" class="nav-btn">READ</a>
    </div>
</div>

</body>
</html>