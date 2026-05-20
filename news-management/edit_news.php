<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$news_id = $_GET['id'];

// جلب بيانات الخبر
$query = "SELECT * FROM news WHERE id = '$news_id'";
$result = mysqli_query($conn, $query);
$news = mysqli_fetch_assoc($result);

// جلب الفئات
$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($conn, $categories_query);

if (isset($_POST['edit_news'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    
    $image_name = $news['image'];
    
    // رفع صورة جديدة إذا تم اختيارها
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        $upload_path = 'uploads/' . $image_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
        
        // حذف الصورة القديمة
        if ($news['image'] && file_exists('uploads/' . $news['image'])) {
            unlink('uploads/' . $news['image']);
        }
    }
    
    $update_query = "UPDATE news SET 
                     title = '$title',
                     category_id = '$category_id',
                     details = '$details',
                     image = '$image_name'
                     WHERE id = '$news_id'";
    
    if (mysqli_query($conn, $update_query)) {
        header("Location: view_news.php?msg=تم تعديل الخبر بنجاح");
        exit();
    } else {
        $error = "خطأ: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل الخبر</title>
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
            <h2>تعديل الخبر</h2>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>عنوان الخبر:</label>
                    <input type="text" name="title" value="<?php echo $news['title']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>الفئة:</label>
                    <select name="category_id" required>
                        <option value="">اختر الفئة</option>
                        <?php while ($cat = mysqli_fetch_assoc($categories_result)): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $news['category_id']) ? 'selected' : ''; ?>>
                                <?php echo $cat['name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>تفاصيل الخبر:</label>
                    <textarea name="details" rows="10" required><?php echo $news['details']; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>الصورة الحالية:</label>
                    <?php if ($news['image']): ?>
                        <img src="uploads/<?php echo $news['image']; ?>" width="100">
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*">
                </div>
                
                <button type="submit" name="edit_news" class="btn btn-primary">تحديث الخبر</button>
            </form>
        </div>
    </div>
</body>
</html>