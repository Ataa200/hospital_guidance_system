<?php include('includes/db.php'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الخدمات الطبية | نظام الإرشاد الذكي</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="style.css">
    
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f0f4f8; margin: 0; font-size: 20px; }
        .container { max-width: 900px; margin: auto; padding: 20px; }
        .header-page { background: #27ae60; color: white; padding: 30px; text-align: center; border-radius: 0 0 30px 30px; }
        .back-btn { display: inline-block; margin: 20px; color: #27ae60; text-decoration: none; font-weight: bold; }
        
        .service-list { margin-top: 20px; }
        .service-item { background: white; margin-bottom: 15px; padding: 25px; border-radius: 12px; border-right: 8px solid #27ae60; box-shadow: 0 3px 10px rgba(0,0,0,0.05); }
        .service-item h3 { margin: 0; color: #2c3e50; font-size: 1.5rem; font-weight: bold; }
        .service-item p { margin: 10px 0 0; color: #2c3e50; font-size: 1.05rem; line-height: 1.6; }
    </style>
</head>
<body>

<div class="header-page">
    <h1><i class="fas fa-stethoscope"></i> الخدمات الطبية المتاحة</h1>
      <h1><i class="fas fa-stethoscope"></i> Available Medical Services</h1>
</div>

<div class="container">
    <a href="index.php" class="back-btn"><i class="fas fa-arrow-right"></i> العودة للرئيسية</a>

    <div class="service-list">
        <?php
        $sql = "SELECT * FROM service WHERE is_deleted = 0";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)) {
            // التحقق من اسم العمود العربي المستخدم في قاعدة البيانات لتفادي أي لبط
            $name_arabic = isset($row['service_name_ar']) ? $row['service_name_ar'] : (isset($row['name_ar']) ? $row['name_ar'] : 'لم يتم إدخال الاسم بالعربية');
            $desc_arabic = isset($row['description_ar']) ? $row['description_ar'] : (isset($row['desc_ar']) ? $row['desc_ar'] : 'لم يتم إدخال الوصف بالعربية');
        ?>
        <div class="service-item">
            <h3>
                <?php echo htmlspecialchars($name_arabic); ?>
                <br>
                <small style="color: #7f8c8d; font-size: 14px; font-weight: normal; display: block; margin-top: 5px;">
                    <?php echo htmlspecialchars($row['name'] ?? ''); ?>
                </small>
            </h3>
            
            <p>
                <?php echo htmlspecialchars($desc_arabic); ?>
            </p>
            <small style="display: block; color: #7f8c8d; font-size: 13px; margin-top: 5px; line-height: 1.4; font-weight: normal;">
                <?php echo htmlspecialchars($row['description'] ?? ''); ?>
            </small>
        </div>
        <?php } ?>
    </div>
</div>

</body>
</html>