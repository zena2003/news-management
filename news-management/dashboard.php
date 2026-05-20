<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT news.*, categories.name as category_name, users.name as user_name 
          FROM news 
          JOIN categories ON news.category_id = categories.id 
          JOIN users ON news.user_id = users.id 
          WHERE news.is_deleted = FALSE 
          ORDER BY news.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - نظام إدارة الأخبار</title>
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
        <div class="header">
            <h2>مرحباً <?php echo $_SESSION['user_name']; ?></h2>
            <p>آخر الأخبار</p>
        </div>
        
        <div class="news-grid">
            <?php while ($news = mysqli_fetch_assoc($result)): ?>
                <div class="news-card">
                    <?php if ($news['image']): ?>
                        <img src="uploads/<?php echo $news['image']; ?>" alt="صورة الخبر">
                    <?php endif; ?>
                    <h3><?php echo $news['title']; ?></h3>
                    <p class="category"><?php echo $news['category_name']; ?></p>
                    <p class="details"><?php echo mb_substr($news['details'], 0, 100); ?>...</p>
                    <p class="meta"><?php echo $news['user_name']; ?> | <?php echo $news['created_at']; ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>