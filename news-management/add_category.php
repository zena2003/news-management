<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    
    $query = "INSERT INTO categories (name) VALUES ('$name')";
    
    if (mysqli_query($conn, $query)) {
        $success = "تم إضافة الفئة بنجاح";
    } else {
        $error = "خطأ: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة فئة جديدة</title>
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
        <div class="form-container">
            <h2>إضافة فئة جديدة</h2>
            <?php if (isset($success)) echo "<div class='success'>$success</div>"; ?>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>اسم الفئة:</label>
                    <input type="text" name="name" required placeholder="مثال: أخبار تقنية">
                </div>
                
                <button type="submit" name="add_category" class="btn btn-primary">إضافة فئة</button>
            </form>
        </div>
    </div>
</body>
</html>