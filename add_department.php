<?php
// 1. بدء الجلسة وتحقق الأمان لحماية الصفحة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// 2. تضمين ملف الاتصال بقاعدة البيانات
include('includes/db.php');

// 3. معالجة البيانات عند إرسال النموذج
if (isset($_POST['add_dept'])) {
    // تنظيف المدخلات لجميع الحقول بما فيها التوقيت
    $name_en = trim($_POST['dept_name_en']);
    $name_ar = trim($_POST['dept_name_ar']);
    $location_en = trim($_POST['location_en']);
    $location_ar = trim($_POST['location_ar']);
    $desc_en = trim($_POST['desc_en']); // التوقيت بالإنجليزي
    $desc_ar = trim($_POST['desc_ar']); // التوقيت بالعربي
    
    if (!empty($name_en) && !empty($name_ar)) {
        // إضافة حقول الوصف/التوقيت إلى استعلام الإدخال
        $sql = "INSERT INTO department (name, name_ar, location, location_ar, description, description_ar) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssss", $name_en, $name_ar, $location_en, $location_ar, $desc_en, $desc_ar);
        
        if (mysqli_stmt_execute($stmt)) {
            // تنبيه بنجاح الإضافة ثم توجيه تلقائي لصفحة إدارة الأقسام
            echo "<script>alert('تم إضافة القسم بنجاح!'); window.location='manage_departments.php';</script>";
            exit();
        } else {
            echo "<script>alert('حدث خطأ أثناء إضافة القسم: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('يرجى كتابة اسم القسم باللغتين العربية والإنجليزية أولاً.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة قسم جديد | نظام الإرشاد الذكي</title>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8f9fa;
        }

        /* تنسيقات كرت الإضافة وجعله ممركزاً بالكامل */
        .form-wrapper {
            max-width: 650px;
            margin: 60px auto;
            padding: 40px;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 2px solid #e1e8ed;
            text-align: center;
        }

        .form-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .form-header i {
            font-size: 3.5rem;
            color: #2c3e50; 
            margin-bottom: 15px;
        }

        .form-header h2 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
        }

        .form-header p {
            color: #7f8c8d;
            font-size: 1rem;
            margin-top: 8px;
        }

        .input-group {
            margin-bottom: 25px;
        }

        .input-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.1rem;
            text-align: center;
        }

        .input-styled {
            width: 100%;
            padding: 14px 20px;
            font-size: 1.05rem;
            border: 2px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.3s ease;
            font-family: 'Cairo', sans-serif;
            text-align: center;
        }

        .input-styled:focus {
            border-color: #3498db; 
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .action-buttons .btn {
            flex: 1;
            text-align: center;
            padding: 14px;
            font-size: 1.1rem;
            text-decoration: none;
            font-family: 'Cairo', sans-serif;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="form-wrapper">
            
            <div class="form-header">
                <i class="fas fa-building-medical"></i>
                <h2>إضافة قسم طبي جديد</h2>
                <p>الرجاء إدخال بيانات القسم بدقة باللغتين ليظهر فوراً في دليل المراجعين والزوار</p>
            </div>

            <form method="POST" action="add_department.php">
                
                <!-- اسم القسم -->
                <div class="input-group">
                    <label for="dept_name_ar">اسم القسم الطبي (بالعربية)</label>
                    <input type="text" id="dept_name_ar" name="dept_name_ar" class="input-styled" placeholder="مثال: عيادة العظام، الطوارئ، الباطنية..." required>
                </div>

                <div class="input-group">
                    <label for="dept_name_en">Department Name (English)</label>
                    <input type="text" id="dept_name_en" name="dept_name_en" class="input-styled" placeholder="Example: Orthopedics Clinic, ER, Internal Medicine..." required>
                </div>

                <!-- موقع القسم -->
                <div class="input-group">
                    <label for="location_ar">موقع القسم (بالعربية)</label>
                    <input type="text" id="location_ar" name="location_ar" class="input-styled" placeholder="مثال: الطابق الأرضي، الطابق الأول..." required>
                </div>

                <div class="input-group">
                    <label for="location_en">Department Location (English)</label>
                    <input type="text" id="location_en" name="location_en" class="input-styled" placeholder="Example: Ground floor, 1st floor..." required>
                </div>

                <!-- توقيت العمل (جديد) -->
                <div class="input-group">
                    <label for="desc_ar">أوقات العمل (بالعربية)</label>
                    <input type="text" id="desc_ar" name="desc_ar" class="input-styled" placeholder="مثال: على مدار الساعة، من 7:30 صباحاً إلى 3:30 مساءً" required>
                </div>

                <div class="input-group">
                    <label for="desc_en">Working Hours (English)</label>
                    <input type="text" id="desc_en" name="desc_en" class="input-styled" placeholder="Example: round the clock, 7:30 to 3:30" required>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" name="add_dept" class="btn btn-success" style="background-color: #2ecc71; border: none; color: white; cursor: pointer; border-radius: 8px;">
                        <i class="fas fa-plus-circle"></i> إضافة القسم | Add
                    </button>
                    
                    <a href="manage_departments.php" class="btn btn-primary" style="background-color: #7f8c8d; border: none; color: white; border-radius: 8px; line-height: 20px;">
                        <i class="fas fa-times-circle"></i> إلغاء العودة | Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</body>
</html>