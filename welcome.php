<?php
// 1. تحديد اللغة الافتراضية "العربية" أولاً عند فتح الصفحة
$lang = 'ar'; 

// إذا قام المستخدم بالضغط على زر التحويل لـ English
if (isset($_GET['lang']) && $_GET['lang'] == 'en') {
    $lang = 'en';
}

// 2. نصوص الصفحة باللغتين
if ($lang == 'en') {
    $dir = 'ltr';
    $btn_text = 'العربية';
    $btn_lang = 'ar';
    $title = 'Smart Guidance System | Sheraf Hospital';
    $hospital = 'Sheraf General Hospital';
    $welcome = 'Welcome to the Smart Guidance and Scheduling System, please select user type to continue';
    $visitor_title = 'Visitors & Patients Portal';
    $visitor_desc = 'Direct access to browse clinics, available medical services, and FAQs instantly without needing to create an account.';
    $admin_title = 'System Administration & Scheduling';
    $admin_desc = 'Exclusively for system administrators and staff to securely log in, manage doctors, 24-hour shifts, and update department info.';
    $footer = '© 2026 Medical Smart Guidance System - College of Computer Science and Engineering - University of Hail';
} else {
    $dir = 'rtl';
    $btn_text = 'English';
    $btn_lang = 'en';
    $title = 'بوابة نظام الإرشاد الذكي | مستشفى شراف';
    $hospital = 'مستشفى شراف العام';
    $welcome = 'مرحباً بك في نظام الإرشاد والجدولة الذكي، يرجى اختيار نوع المستخدم للمتابعة';
    $visitor_title = 'بوابة المراجعين والزوار';
    $visitor_desc = 'الدخول المباشر لتصفح العيادات، الخدمات الطبية المتاحة، والأسئلة الشائعة فوراً وبدون الحاجة لإنشاء حساب.';
    $admin_title = 'إدارة النظام والجدولة';
    $admin_desc = 'خاص بمدير النظام والمسؤولين؛ لتسجيل الدخول الآمن وإدارة الأطباء، شفتات الـ 24 ساعة، وتحديث معلومات الأقسام.';
    $footer = '© 2026 نظام الإرشاد الذكي الطبي - كلية علوم وهندسة الحاسب - جامعة حائل';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f4f7f6;
            margin: 0;
            overflow-x: hidden;
            position: relative;
            
            /* خلفية المستشفى الأصلية الخاصة بك */
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512' fill='%23005088' opacity='0.08'%3E%3Cpath d='M256 0c17.7 0 32 14.3 32 32V48h48c17.7 0 32 14.3 32 32v48h48c17.7 0 32 14.3 32 32v320c0 17.7-14.3 32-32 32H64c-17.7 0-32-14.3-32-32V192c0-17.7 14.3-32 32-32h48V112c0-17.7 14.3-32 32-32h48V32c0-17.7 14.3-32 32-32h64zM240 256h-32v32c0 8.8-7.2 16-16 16s-16-7.2-16-16v-32h-32c-8.8 0-16-7.2-16-16s7.2-16 16-16h32v-32c0-8.8 7.2-16 16-16s16 7.2 16 16v32h32c8.8 0 16 7.2 16 16s-7.2 16-16 16zm128 64c0 8.8-7.2 16-16 16H208c-8.8 0-16-7.2-16-16s7.2-16 16-16h144c8.8 0 16 7.2 16 16zm0-80c0 8.8-7.2 16-16 16H208c-8.8 0-16-7.2-16-16s7.2-16 16-16h144c8.8 0 16 7.2 16 16z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 30px bottom 30px;
            background-size: 160px;
            background-attachment: fixed;
        }

        /* زر بسيط لتبديل اللغة يظهر أعلى الزاوية بشكل أنيق */
        .lang-toggle {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #005088;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: bold;
            z-index: 10;
        }
        .lang-toggle:hover {
            background: #27ae60;
        }

        #ecgCanvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
            opacity: 0.5;
        }

        .welcome-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            box-sizing: border-box;
            position: relative;
            z-index: 2;
        }

        .portal-header {
            text-align: center;
            margin-bottom: 40px;
            background: rgba(244, 247, 246, 0.88);
            padding: 25px;
            border-radius: 20px;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }

        .portal-header h1 {
            color: #005088;
            font-size: 2.6rem;
            margin: 0 0 10px 0;
        }

        .portal-header p {
            color: #7f8c8d;
            font-size: 1.2rem;
            margin: 0;
            font-weight: 500;
        }

        ..portal-grid {
    display: grid;
    /* إجبار الشبكة على عرض عمودين دائماً بجانب بعضهما */
    grid-template-columns: 1fr 1fr; 
    gap: 15px; /* تقليل الفجوة بين الكرتين لتناسب الشاشات الصغيرة */
    width: 100%;
    max-width: 800px;
}

       .portal-card {
    background: rgba(255, 255, 255, 0.94);
    border: 2px solid #e1e8ed;
    border-radius: 20px;
    /* تقليل الحشو الداخلي (Padding) ليناسب العرض الضيق للجوال */
    padding: 20px 15px; 
    text-align: center;
    text-decoration: none;
    color: #2c3e50;
    box-shadow: 0 10px 25px rgba(0,0,0,0.03);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    backdrop-filter: blur(10px);
}

        .portal-card:hover {
            transform: translateY(-8px);
            border-color: #005088;
            box-shadow: 0 15px 35px rgba(0, 80, 136, 0.15);
            background: #ffffff;
        }

        .portal-card i {
            font-size: 4.5rem;
            color: #005088;
            margin-bottom: 25px;
        }

        .portal-card h2 {
            margin: 0 0 15px 0;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .portal-card p {
            margin: 0;
            color: #7f8c8d;
            font-size: 1.05rem;
            line-height: 1.6;
        }

        .patient-card i {
            color: #27ae60;
        }
        .patient-card:hover {
            border-color: #27ae60;
            box-shadow: 0 15px 35px rgba(39, 174, 96, 0.15);
        }

        .portal-footer {
            margin-top: 50px;
            text-align: center;
            color: #95a5a6;
            font-size: 0.9rem;
            background: rgba(244, 247, 246, 0.85);
            padding: 6px 20px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
        }

/* تنسيقات ذكية مخصصة لشاشات الجوال */
@media (max-width: 600px) {
    .portal-card i {
        font-size: 2.8rem; /* تصغير حجم الأيقونة */
        margin-bottom: 15px;
    }
    .portal-card h2 {
        font-size: 1.1rem; /* تصغير حجم العنوان داخل الكرت */
        margin: 0 0 10px 0;
    }
    .portal-card p {
        font-size: 0.85rem; /* تصغير حجم الوصف ليتناسب مع المساحة */
        line-height: 1.4;
    }
    .portal-header h1 {
        font-size: 1.8rem; /* تصغير عنوان المستشفى الرئيسي */
    }
    .portal-header p {
        font-size: 0.95rem; /* تصغير نص الترحيب */
    }
}



    </style>
</head>
<body>

    <!-- زر التبديل السريع للغة -->
    <a href="?lang=<?php echo $btn_lang; ?>" class="lang-toggle">
        <i class="fas fa-globe"></i> <?php echo $btn_text; ?>
    </a>

    <canvas id="ecgCanvas"></canvas>

    <div class="welcome-wrapper">
        
        <div class="portal-header">
            <i class="fas fa-hospital-symbol" style="font-size: 4.2rem; color: #005088; margin-bottom: 15px;"></i>
            <h1><?php echo $hospital; ?></h1>
            <p><?php echo $welcome; ?></p>
        </div>

        <div class="portal-grid">
            
            <a href="index.php" class="portal-card patient-card">
                <i class="fas fa-user-injured"></i>
                <h2><?php echo $visitor_title; ?></h2>
                <p><?php echo $visitor_desc; ?></p>
            </a>

            <a href="login.php" class="portal-card">
                <i class="fas fa-user-md-toggle"></i>
                <h2><?php echo $admin_title; ?></h2>
                <p><?php echo $admin_desc; ?></p>
            </a>

        </div>

        <div class="portal-footer">
            <p><?php echo $footer; ?></p>
        </div>

    </div>

    <script>
        // تأثير النبض الأصلي كما هو تماماً
        const canvas = document.getElementById('ecgCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        let x = 0;
        const points = [];
        const speed = 2.5; 

        const particles = [];
        for (let i = 0; i < 20; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                radius: Math.random() * 2.5 + 1,
                speedX: (Math.random() - 0.5) * 0.3,
                speedY: (Math.random() - 0.5) * 0.3,
                alpha: Math.random() * 0.25 + 0.1
            });
        }

        function getEcgY(currentX) {
            const centerY = canvas.height * 0.75; 
            const cycle = (currentX % 350); 
            
            if (cycle > 50 && cycle < 58) {
                return centerY - 12; 
            } else if (cycle >= 58 && cycle < 62) {
                return centerY;
            } else if (cycle >= 62 && cycle < 66) {
                return centerY + 20; 
            } else if (cycle >= 66 && cycle < 74) {
                return centerY - 80; 
            } else if (cycle >= 74 && cycle < 82) {
                return centerY + 40; 
            } else if (cycle >= 82 && cycle < 90) {
                return centerY;
            } else if (cycle >= 110 && cycle < 125) {
                return centerY - 20; 
            }
            return centerY;
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            particles.forEach(p => {
                p.x += p.speedX;
                p.y += p.speedY;

                if (p.x < 0 || p.x > canvas.width) p.speedX *= -1;
                if (p.y < 0 || p.y > canvas.height) p.speedY *= -1;

                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(0, 80, 136, ${p.alpha})`;
                ctx.fill();
            });

            x += speed;
            if (x > canvas.width) {
                x = 0;
                points.length = 0;
            }

            points.push({ x: x, y: getEcgY(x) });

            ctx.beginPath();
            ctx.strokeStyle = 'rgba(0, 80, 136, 0.15)'; 
            ctx.lineWidth = 2.5;
            ctx.lineJoin = 'round';
            ctx.lineCap = 'round';

            for (let i = 0; i < points.length; i++) {
                if (i === 0) {
                    ctx.moveTo(points[i].x, points[i].y);
                } else {
                    ctx.lineTo(points[i].x, points[i].y);
                }
            }
            ctx.stroke();

            if (points.length > 0) {
                const currentPoint = points[points.length - 1];
                ctx.beginPath();
                ctx.arc(currentPoint.x, currentPoint.y, 3, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(0, 80, 136, 0.3)';
                ctx.fill();
            }

            requestAnimationFrame(animate);
        }

        animate();
    </script>

</body>
</html>