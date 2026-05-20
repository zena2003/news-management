<?php
session_start();

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'news_db';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>