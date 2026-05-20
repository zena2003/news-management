<?php
require_once 'config.php';

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    
    $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: login.php?msg=تم إنشاء الحساب بنجاح");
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
    <title>إنشاء حساب جديد</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>إنشاء حساب جديد</h2>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
            <?php if (isset($_GET['msg'])) echo "<div class='success'>".$_GET['msg']."</div>"; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>الاسم:</label>
                    <input type="text" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>البريد الإلكتروني:</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>كلمة المرور:</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" name="register" class="btn btn-primary">إنشاء حساب</button>
                <p>لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
            </form>
        </div>
    </div>
</body>
</html>