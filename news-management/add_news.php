<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// جلب الفئات لعرضها في القائمة المنسدلة
$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($conn, $categories_query);

if (isset($_POST['add_news'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $user_id = $_SESSION['user_id'];
    
    // رفع الصورة
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        $upload_path = 'uploads/' . $image_name;
        
        // إنشاء مجلد uploads إذا لم يكن موجوداً
        if (!file_exists('uploads')) {
            mkdir('uploads', 0777, true);
        }
        
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
    }
    
    $query = "INSERT INTO news (title, category_id, details, image, user_id) 
              VALUES ('$title', '$category_id', '$details', '$image_name', '$user_id')";
    
    if (mysqli_query($conn, $query)) {
        $success = "تم إضافة الخبر بنجاح";
    } else {
        $error = "خطأ: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة خبر جديد</title>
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
            <h2>إضافة خبر جديد</h2>
            <?php if (isset($success)) echo "<div class='success'>$success</div>"; ?>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>عنوان الخبر:</label>
                    <input type="text" name="title" required>
                </div>
                
                <div class="form-group">
                    <label>الفئة:</label>
                    <select name="category_id" required>
                        <option value="">اختر الفئة</option>
                        <?php while ($cat = mysqli_fetch_assoc($categories_result)): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>تفاصيل الخبر:</label>
                    <textarea name="details" rows="10" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>صورة الخبر:</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                
                <button type="submit" name="add_news" class="btn btn-primary">إضافة خبر</button>
            </form>
        </div>
    </div>
</body>
</html>