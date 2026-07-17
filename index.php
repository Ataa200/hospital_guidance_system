<?php
// تضمين ملف الاتصال بقاعدة البيانات
include('includes/db.php'); 
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام الإرشاد الذكي |  حائل</title>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* التنسيق الأساسي يعتمد على حجم نسبي مرن */
        html {
            font-size: 18px; /* حجم الخط الأساسي للنظام بالكامل */
            transition: font-size 0.2s ease; /* حركة سلسة عند التكبير والتصغير */
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: #f4f7fa;
            margin: 0;
            font-size: 1rem; /* يرتبط مباشرة بحجم خط الـ html */
        }

        .accessibility-bar {
            background: #ffffff;
            padding: 10px 40px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 15px;
            border-bottom: 2px solid #e1e8ed;
        }

        .acc-btn {
            background: #005088;
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
            border-radius: 8px;
            font-weight: bold;
            font-size: 0.9rem; /* مرن */
            transition: 0.2s;
        }

        .acc-btn:hover {
            opacity: 0.9;
        }

        .hero {
            background: linear-gradient(135deg, #005088, #2c3e50);
            color: white;
            padding: 60px 20px;
            text-align: center;
            border-radius: 0 0 30px 30px;
        }

        /* تحويل الأحجام لتعتمد على rem لكي تستجيب للتكبير */
        .hero h1 { margin: 0; font-size: 2.2rem; }
        .hero p { opacity: 0.9; margin-top: 10px; font-size: 1.1rem; }
        .hero i { font-size: 4rem; }

        .search-container {
            margin-top: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .search-input {
            width: 100%;
            padding: 15px 25px;
            border-radius: 30px;
            border: 2px solid transparent;
            font-size: 1.1rem; /* مرن */
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            outline: none;
            text-align: center;
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: #27ae60;
        }

        .main-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding: 50px 5%;
        }

        .card {
            background: white;
            padding: 40px 20px;
            border-radius: 20px;
            text-align: center;
            text-decoration: none;
            color: #2c3e50;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, border-color 0.3s ease;
            border: 2px solid #e1e8ed;
        }

        .card:hover {
            transform: translateY(-10px);
            border-color: #005088;
        }

        /* تحويل حجم الأيقونة في الكارد إلى rem ليتغير مع التكبير */
        .card i {
            font-size: 3.5rem; 
            color: #005088;
            margin-bottom: 20px;
        }

        .card h2 { margin: 0 0 10px 0; font-size: 1.5rem; line-height: 1.4; }
        .card h2 small { color: #7f8c8d; font-size: 0.85rem !important; font-weight: normal; display: block; margin-top: 5px; }
        .card p { margin: 0; color: #7f8c8d; font-size: 0.95rem; }

        .footer {
            text-align: center;
            padding: 40px;
            background: #ffffff;
            color: #7f8c8d;
            border-top: 1px solid #e1e8ed;
            margin-top: 50px;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

    <div class="accessibility-bar">
        <span style="font-weight: bold; color: #2c3e50; font-size: 1rem;">أدوات القراءة المريحة: </span>
        <button class="acc-btn" onclick="changeFontSize(2)" title="تكبير الخط"><i class="fas fa-plus"></i> تكبير الخط</button>
        <button class="acc-btn" onclick="changeFontSize(-2)" title="تصغير الخط"><i class="fas fa-minus"></i> تصغير الخط</button>
        <button class="acc-btn" onclick="resetFontSize()" title="إعادة الحجم الافتراضي">الحجم الافتراضي</button>
    </div>

    <section class="hero">
        <div class="container" style="box-shadow: none; background: transparent; margin: 0 auto; padding: 0;">
            <i class="fas fa-hospital-user" style="margin-bottom: 20px;"></i>
            <h1>مرحباً بك في مستشفى شراف </h1>
            <p>نظام الإرشاد الذكي لتسهيل وصولك للخدمات والأقسام الطبية بكل سهولة</p>
            
            <div class="search-container">
                <form action="" method="GET">
                    <input type="text" name="query" class="search-input" 
                           value="<?php echo isset($_GET['query']) ? htmlspecialchars($_GET['query']) : ''; ?>" 
                           placeholder="ابحث عن عيادة، قسم... / Search for a clinic, department...">
                </form>
                
                <?php include 'visitor.php'; ?>
            </div>
        </div>
    </section>

    <main class="main-grid">
        <a href="department_details.php" class="card">
            <i class="fas fa-map-marked-alt"></i>
            <h2>
                تصفح الأقسام
                <br>
                <small>Browse Departments</small>
            </h2>
            <p>تعرّف على مواقع العيادات والأقسام الطبية داخل المستشفى</p>
        </a>

        <a href="view_services.php" class="card">
            <i class="fas fa-stethoscope"></i>
            <h2>
                الخدمات الطبية
                <br>
                <small>Medical Services</small>
            </h2>
            <p>اطلع على الخدمات المتاحة، الإجراءات، والمتطلبات</p>
        </a>

        <a href="view_faq.php" class="card">
            <i class="fas fa-question-circle"></i>
            <h2>
                الأسئلة الشائعة
                <br>
                <small>FAQ</small>
            </h2>
            <p>إجابات فورية وسريعة لجميع استفساراتك المتكررة</p>
        </a>
    </main>

    <?php include 'view_instructions.php'; ?>

    <footer class="footer">
        <p style="margin: 0 0 15px 0;">&copy; 2026 نظام الإرشاد الذكي - كلية علوم وهندسة الحاسب - جامعة حائل</p>
        <a href="login.php" style="color: #bdc3c7; text-decoration: none; font-size: 0.9rem; transition: 0.2s;" onmouseover="this.style.color='#005088'" onmouseout="this.style.color='#bdc3c7'">
            <i class="fas fa-lock"></i> تسجيل دخول المسؤول
        </a>
    </footer>

    <script>
        // دالة لتغيير حجم خط الصفحة بالكامل بسلاسة وحفظ الاختيار
        function changeFontSize(step) {
            let htmlElement = document.documentElement;
            let currentSize = parseFloat(window.getComputedStyle(htmlElement).fontSize);
            let newSize = currentSize + step;

            // تحديد حدود آمنة للتكبير والتصغير (بين 14px إلى 30px)
            if (newSize >= 14 && newSize <= 30) {
                htmlElement.style.fontSize = newSize + 'px';
                // حفظ الاختيار المفضل للزائر في ذاكرة المتصفح
                localStorage.setItem('userFontSize', newSize + 'px');
            }
        }

        // إرجاع حجم الخط الافتراضي (18px)
        function resetFontSize() {
            document.documentElement.style.fontSize = '18px';
            localStorage.setItem('userFontSize', '18px');
        }

        // عند تحميل الصفحة، يتم تفعيل الحجم المفضل الذي اختاره المستخدم سابقاً تلقائياً
        window.addEventListener('DOMContentLoaded', () => {
            const savedSize = localStorage.getItem('userFontSize');
            if (savedSize) {
                document.documentElement.style.fontSize = savedSize;
            }
        });
    </script>
</body>
</html>