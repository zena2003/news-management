<?php
require_once 'config.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>تسجيل الدخول</h2>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>البريد الإلكتروني:</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>كلمة المرور:</label>
                    <input type="password" name="password" required>
                </div>
                
                <button type="submit" name="login" class="btn btn-primary">تسجيل الدخول</button>
                <p>ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a></p>
            </form>
        </div>
    </div>
</body>
</html>