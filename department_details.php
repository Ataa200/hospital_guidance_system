<?php 
// 1. تضمين ملف الاتصال بقاعدة البيانات
include('includes/db.php'); 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دليل الأقسام ومواعيد الدوام | نظام الإرشاد الذكي</title>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            font-size: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 20px;
        }

        .header-page {
            background: linear-gradient(135deg, #005088, #2c3e50);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 0 0 30px 30px;
        }

        .back-btn {
            display: inline-block;
            margin: 20px 0;
            color: #005088;
            text-decoration: none;
            font-weight: bold;
        }

        /* تنسيق هيكل الأكورديون التفاعلي للأقسام */
        .dept-accordion {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .dept-btn {
            width: 100%;
            background-color: white;
            border: none;
            outline: none;
            text-align: right;
            padding: 20px 25px;
            font-size: 1.2rem;
            font-weight: bold;
            color: #2c3e50;
            cursor: pointer;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.3s ease;
        }

        .dept-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.06);
        }

        .dept-btn.active {
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
            background: #e1f5fe;
        }

        .dept-title-area {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .dept-icon-main {
            background: #e1f5fe;
            color: #005088;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.3rem;
        }
        
        .dept-btn.active .dept-icon-main {
            background: white;
        }

        .chevron-icon {
            transition: transform 0.3s ease;
            color: #7f8c8d;
        }

        .dept-btn.active .chevron-icon {
            transform: rotate(180deg);
            color: #005088;
        }

        /* حاوية التفاصيل المنسدلة */
        .dept-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background-color: white;
            border-radius: 0 0 15px 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            padding: 25px;
            border-top: 1px solid #f0f4f8;
        }

        .meta-card {
            background: #fdfdfd;
            border: 1px solid #eaf2f8;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .meta-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .location-icon {
            background: #e1f5fe;
            color: #005088;
        }

        .time-icon {
            background: #e8f5e9;
            color: #27ae60;
        }

        .meta-info h3 {
            margin: 0 0 5px;
            color: #7f8c8d;
            font-size: 1rem;
        }

        .meta-info p {
            margin: 0;
            font-size: 1.1rem;
            font-weight: bold;
            color: #2c3e50;
        }

        .meta-info small {
            display: block;
            margin-top: 3px;
            color: #95a5a6;
            font-weight: normal;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="header-page">
    <h1>
        <i class="fas fa-hospital-alt"></i>
        دليل الأقسام ومواعيد الدوام
        <br>
        <span style="font-size:0.7em; font-weight:normal;">
            Department Guide & Working Hours
        </span>
    </h1>

    <p style="margin:10px 0 0 0; color:#eaf2f8; font-size:1.1rem;">
        اضغط على اسم القسم لعرض مواعيده وموقعه الجغرافي فوراً
        <br>
        <span style="font-size:0.9em;">
            Click on the department name to view its location and working hours instantly.
        </span>
    </p>
</div>
<div class="container">

    <a href="index.php" class="back-btn">
        <i class="fas fa-arrow-right"></i> العودة للرئيسية
    </a>

    <div class="dept-accordion">

        <?php
        // جلب الأقسام من الجدول المعتمد بالأحرف الصغيرة
        $sql = "SELECT * FROM department";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                
                // إسناد النصوص اللغوية والاحتياطية المعتمدة لديكِ
                $arabic_name = $row['name_ar'] ?? '';
                $arabic_location = $row['location_ar'] ?? '';
                $arabic_hours = $row['description_ar'] ?? '';
        ?>

        <button class="dept-btn" onclick="toggleDepartment(this)">
            <div class="dept-title-area">
                <div class="dept-icon-main">
                    <i class="fas fa-clinic-medical"></i>
                </div>
                <div>
                    <span style="display: block;"><?php echo htmlspecialchars($arabic_name); ?></span>
                    <small style="color: #95a5a6; font-size: 0.85rem; font-weight: normal;">
                        <?php echo htmlspecialchars($row['name']); ?>
                    </small>
                </div>
            </div>
            <i class="fas fa-chevron-down chevron-icon"></i>
        </button>

        <div class="dept-content">
            <div class="meta-grid">

                <div class="meta-card">
                    <div class="meta-icon location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="meta-info">
                        <h3>موقع القسم (Location)</h3>
                        <p>
                            <?php echo htmlspecialchars($arabic_location); ?>
                            <small><?php echo htmlspecialchars($row['location']); ?></small>
                        </p>
                    </div>
                </div>

                <div class="meta-card">
                    <div class="meta-icon time-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="meta-info">
                        <h3>أوقات الدوام (Working Hours)</h3>
                        <p style="color:#27ae60;">
                            <?php echo !empty($arabic_hours) ? htmlspecialchars($arabic_hours) : "يعمل على مدار الساعة (الطوارئ والاستقبال)"; ?>
                            <small><?php echo htmlspecialchars($row['description']); ?></small>
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <?php 
            }
        } else {
            echo "<p style='text-align:center; color:#7f8c8d; padding:20px;'>لا توجد أقسام مضافة حالياً في قاعدة البيانات.</p>";
        }
        ?>

    </div>

</div>

<script>
    function toggleDepartment(btn) {
        // إغلاق أي قسم آخر مفتوح حالياً ليكون المظهر متناسق واحترافي
        let allButtons = document.querySelectorAll('.dept-btn');
        let allContents = document.querySelectorAll('.dept-content');
        
        allButtons.forEach(button => {
            if (button !== btn) {
                button.classList.remove('active');
            }
        });
        
        allContents.forEach(content => {
            if (content !== btn.nextElementSibling) {
                content.style.maxHeight = null;
            }
        });

        // تبديل حالة القسم الحالي المكبوس عليه
        btn.classList.toggle('active');
        let content = btn.nextElementSibling;

        if (content.style.maxHeight) {
            content.style.maxHeight = null;
        } else {
            content.style.maxHeight = content.scrollHeight + "px";
        }
    }
</script>

</body>
</html>