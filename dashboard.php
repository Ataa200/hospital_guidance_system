<?php
session_start();

// حماية الصفحة: إذا لم يسجل المسؤول دخوله، يتم تحويله تلقائياً لصفحة الدخول
if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Cairo', sans-serif;
        }
        .dashboard-container {
            max-width: 900px;
            margin-top: 60px;
            background: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .welcome-text {
            color: #6c757d;
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        .btn-custom {
            padding: 15px 10px;
            font-weight: bold;
            font-size: 1rem;
            border-radius: 8px;
            transition: transform 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
        }
        .btn-custom:hover {
            transform: translateY(-3px);
        }
        .btn-en-text {
            font-size: 0.85rem;
            font-weight: normal;
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="container dashboard-container text-center">

    <h1 class="display-6 fw-bold text-dark mb-1">لوحة تحكم المسؤول</h1>
    <h2 class="fs-4 text-secondary mb-3">Admin Dashboard</h2>
    
    <p class="welcome-text">
        مرحباً بك، <span class="badge bg-secondary fs-6"><?php echo htmlspecialchars($_SESSION['admin']); ?></span>
        <br>
        <small class="text-muted fs-6">Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?></small>
    </p>

    <hr class="my-4">

    <div class="row g-3 justify-content-center">
        
        <div class="col-sm-6 col-md-3">
            <a href="add_department.php" class="btn btn-primary w-100 btn-custom">
                <span>إضافة قسم</span>
                <span class="btn-en-text">Add Department</span>
            </a>
        </div>

        <div class="col-sm-6 col-md-3">
            <a href="manage_departments.php" class="btn btn-success w-100 btn-custom">
                <span>إدارة الأقسام</span>
                <span class="btn-en-text">Manage Departments</span>
            </a>
        </div>

        <div class="col-sm-6 col-md-3">
            <a href="manage_services.php" class="btn btn-warning w-100 btn-custom text-dark">
                <span>إدارة الخدمات</span>
                <span class="btn-en-text">Manage Services</span>
            </a>
        </div>

        <div class="col-sm-6 col-md-3">
            <a href="manage_faq.php" class="btn btn-danger w-100 btn-custom">
                <span>الأسئلة الشائعة</span>
                <span class="btn-en-text">Manage FAQ</span>
            </a>
        </div>

    </div>

    <div class="mt-5">
        <a href="logout.php" class="btn btn-outline-dark px-4">
            تسجيل الخروج | Logout
        </a>
    </div>

</div>

</body>
</html>