<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $delete_query = "DELETE FROM users WHERE id = $id";
    if (mysqli_query($conn, $delete_query)) {
        header("Location: read.php");
    } else {
        echo "Gagal menghapus data";
    }
}
?>