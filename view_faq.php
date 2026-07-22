<?php include('includes/db.php'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الأسئلة الشائعة | نظام الإرشاد الذكي</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="style.css">
    
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f0f4f8; margin: 0; font-size: 20px; }
        .container { max-width: 900px; margin: auto; padding: 20px; }
        
        /* الهيدر البنفسجي المطابق لـ image_818742.png */
        .header-page { background: #9b59b6; color: white; padding: 40px; text-align: center; border-radius: 0 0 30px 30px; }
        .header-page h1 { margin: 0; font-size: 2rem; font-weight: bold; }
        
        .back-btn { display: inline-block; margin: 20px; color: #9b59b6; text-decoration: none; font-weight: bold; }
        
        /* تنسيق القوائم المنسدلة (Accordion) المماثل لتصميمك */
        .faq-list { margin-top: 20px; }
        
        .faq-item { 
            background: white; 
            margin-bottom: 15px; 
            border-radius: 12px; 
            box-shadow: 0 3px 10px rgba(0,0,0,0.05); 
            overflow: hidden;
        }
        
        /* السطر الخاص بالسؤال قابل للضغط */
        .faq-toggle {
            width: 100%;
            background: white;
            border: none;
            outline: none;
            padding: 20px;
            text-align: right;
            font-family: 'Cairo', sans-serif;
            font-size: 1.15rem;
            font-weight: bold;
            color: #2c3e50;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s ease;
        }
        
        .faq-toggle:hover {
            background-color: #fafdff;
        }

        /* سهم القائمة المنسدلة الأيسر المماثل لـ image_818742.png */
        .faq-icon {
            color: #2c3e50;
            font-size: 1rem;
            transition: transform 0.3s ease;
        }
        
        /* حاوية الإجابة وتكون مخفية افتراضياً */
        .faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
            background-color: #fafbfc;
        }
        
        .faq-body {
            padding: 20px 25px;
            border-top: 1px solid #edf2f7;
            font-size: 1.05rem;
            line-height: 1.6;
            color: #2c3e50;
        }

        /* كلاس لإدارة تدوير السهم وفتح القائمة عبر الـ JS */
        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }
        .faq-item.active .faq-content {
            max-height: 300px; /* يعطي مساحة مرنة لظهور النص بالكامل */
        }
    </style>
</head>
<body>

<div class="header-page">
    <h1><i class="fas fa-question-circle"></i> كيف يمكننا مساعدتك؟</h1>
<h1><i class="fas fa-question-circle"></i> how we can help you? </h1>

</div>

<div class="container">
    <a href="index.php" class="back-btn"><i class="fas fa-arrow-right"></i> العودة للرئيسية</a>

    <div class="faq-list">
        <?php
        $sql = "SELECT * FROM faq";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)) {
            // معالجة النصوص البرمجية لضمان قراءة الحقول العربية بمرونة
            $q_arabic = !empty($row['question_ar']) ? $row['question_ar'] : 'لم يتم إدخال السؤال بالعربية';
            $a_arabic = !empty($row['answer_ar']) ? $row['answer_ar'] : 'لم يتم إدخال الإجابة بالعربية';
        ?>
        <div class="faq-item">
            <button class="faq-toggle">
                <div style="padding-left: 15px;">
                    <span class="arabic-text"><?php echo htmlspecialchars($q_arabic); ?></span>
                    <small style="display: block; color: #7f8c8d; font-size: 13px; font-weight: normal; margin-top: 4px; direction: ltr; text-align: right;">
                        <?php echo htmlspecialchars($row['question'] ?? ''); ?>
                    </small>
                </div>
                <i class="fas fa-chevron-down faq-icon"></i>
            </button>
            
            <div class="faq-content">
                <div class="faq-body">
                    <div style="margin-bottom: 8px;">
                        <strong>ج: </strong> <?php echo htmlspecialchars($a_arabic); ?>
                    </div>
                    <div style="color: #7f8c8d; font-size: 14px; direction: ltr; text-align: right;">
                        <strong>Ans: </strong> <?php echo htmlspecialchars($row['answer'] ?? ''); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script>
document.querySelectorAll('.faq-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const faqItem = button.parentElement;
        
        // إغلاق أي قائمة أخرى مفتوحة لجعل التصفح مريحاً ونظيفاً
        document.querySelectorAll('.faq-item').forEach(item => {
            if (item !== faqItem) item.classList.remove('active');
        });
        
        // تبديل حالة القائمة الحالية (فتح / إغلاق)
        faqItem.classList.toggle('active');
    });
});
</script>

</body>
</html>