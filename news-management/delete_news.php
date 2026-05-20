<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$news_id = $_GET['id'];

// تغيير حالة الخبر إلى محذوف بدلاً من حذفه نهائياً
$query = "UPDATE news SET is_deleted = TRUE WHERE id = '$news_id'";

if (mysqli_query($conn, $query)) {
    header("Location: view_news.php?msg=تم حذف الخبر بنجاح");
} else {
    header("Location: view_news.php?error=فشل حذف الخبر");
}
exit();
?>