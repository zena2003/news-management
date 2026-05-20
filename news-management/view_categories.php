<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM categories ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>عرض الفئات</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h3>القائمة الرئيسية</h3>
        <ul>
            <li><a href="dashboard.php">الرئيسية</a></li>
            <li><a href="add_category.php">إضافة فئة</a></li>
            <li><a href="view_categories.php">عرض الفئات</a></li>
            <li><a href="view_news.php">عرض جميع الأخبار</a></li>
            <li><a href="add_news.php">إضافة خبر</a></li>
            <li><a href="deleted_news.php">الأخبار المحذوفة</a></li>
            <li><a href="logout.php">تسجيل خروج</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="data-table">
            <h2>قائمة الفئات</h2>
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الفئة</th>
                        <th>تاريخ الإضافة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['name']; ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>