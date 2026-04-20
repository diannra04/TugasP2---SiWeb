// 162023028 - Dian Nur Anggraeni
//Tugas_CRUD_Php_Native_Html_Css_Js

<?php
$host = "localhost";
$user = "root"; 
$pass = "basdat2024";    
$db   = "siweb-latihanphpnative"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>