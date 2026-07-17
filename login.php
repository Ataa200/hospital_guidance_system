<?php
// 1. بدء الجلسة (Session) لتخزين بيانات تسجيل الدخول
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. تضمين ملف الاتصال بقاعدة البيانات
include('includes/db.php'); 

// متغيرات لعرض رسائل الأخطاء في الواجهة
$error_message = "";

// 3. التحقق مما إذا كان المستخدم قد ضغط على زر الدخول (Login)
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // التحقق من أن الحقول ليست فارغة
    if (!empty($username) && !empty($password)) {
        
        // تجهيز الاستعلام الآمن (الـ ? تمنع ثغرات الـ SQL Injection)
        $sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
        
        if ($stmt = mysqli_prepare($conn, $sql)) {
            
            // ربط المدخلات (ss تعني نصين: String, String)
            mysqli_stmt_bind_param($stmt, "ss", $username, $password);
            
            // تنفيذ الاستعلام
            mysqli_stmt_execute($stmt);
            
            // جلب النتيجة
            $result = mysqli_stmt_get_result($stmt);

            // التحقق من وجود حساب مطابق
            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                
                // تخزين اسم المستخدم في الجلسة لحماية لوحة التحكم لاحقاً
                $_SESSION['admin'] = $row['username'];
                
                // التوجيه التلقائي إلى لوحة التحكم
                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Wrong Username Or Password";
            }
            
            // إغلاق الاستعلام المجهز
            mysqli_stmt_close($stmt);
        } else {
            $error_message = "خطأ في تجهيز الاستعلام: " . mysqli_error($conn);
        }
    } else {
        $error_message = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول المسؤول | نظام الإرشاد الذكي</title>
    
    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* كود بسيط مخصص فقط لتوسيط صندوق تسجيل الدخول في منتصف الشاشة */
        .login-wrapper {
            min-height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 2px solid #e1e8ed;
            width: 100%;
            max-width: 450px;
        }
        .form-control-group {
            margin-bottom: 20px;
        }
        .form-control-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c3e50;
        }
        .error-text {
            color: #e74c3c;
            font-weight: bold;
            background: #fdf2f2;
            padding: 12px;
            border-radius: 8px;
            border-right: 4px solid #e74c3c;
            margin-top: 20px;
            font-size: 0.95rem;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container login-wrapper">
        <div class="login-card">
            
            <div style="text-align: center; margin-bottom: 30px;">
                <i class="fas fa-lock" style="font-size: 3rem; color: #2c3e50; margin-bottom: 15px;"></i>
                <h2 style="margin: 0; font-size: 1.8rem;">تسجيل دخول المسؤول</h2>
                <p style="color: #7f8c8d; font-size: 0.95rem; margin-top: 5px;">يرجى إدخال البيانات للوصول للوحة التحكم</p>
            </div>

            <form action="login.php" method="POST">
                
                <div class="form-control-group">
                    <label for="username">اسم المستخدم (Username)</label>
                    <input type="text" id="username" name="username" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; box-sizing: border-box;" required>
                </div>
                
                <div class="form-control-group">
                    <label for="password">كلمة المرور (Password)</label>
                    <input type="password" id="password" name="password" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ccc; box-sizing: border-box;" required>
                </div>
                
                <button type="submit" name="login" class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 1.1rem; margin-top: 10px;">
                    <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                </button>
                
                <a href="welcome.php" style="display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; font-size: 0.95rem;">
                    <i class="fas fa-arrow-left"></i> العودة للبوابة الرئيسية
                </a>
            </form>

            <?php if (!empty($error_message)): ?>
                <div class="error-text">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>