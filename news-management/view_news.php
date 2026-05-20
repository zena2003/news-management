<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT news.*, categories.name as category_name 
          FROM news 
          JOIN categories ON news.category_id = categories.id 
          WHERE news.is_deleted = FALSE 
          ORDER BY news.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>عرض جميع الأخبار</title>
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
            <h2>جميع الأخبار</h2>
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>العنوان</th>
                        <th>الفئة</th>
                        <th>التفاصيل</th>
                        <th>الصورة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['title']; ?></td>
                            <td><?php echo $row['category_name']; ?></td>
                            <td><?php echo mb_substr($row['details'], 0, 50); ?>...</td>
                            <td>
                                <?php if ($row['image']): ?>
                                    <img src="uploads/<?php echo $row['image']; ?>" width="50" height="50">
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit_news.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">تعديل</a>
                                <a href="delete_news.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('هل أنت متأكد من حذف هذا الخبر؟')">حذف</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>