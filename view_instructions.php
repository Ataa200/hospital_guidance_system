<?php
// view_instructions.php
include "includes/db.php";

// جلب التعليمات من قاعدة البيانات
$sql = "SELECT * FROM Instruction";
$result = mysqli_query($conn, $sql);

echo '<div class="container mt-4">';
while($row = mysqli_fetch_assoc($result)) {
    
    // 1. قراءة النص الإنجليزي مباشرة من حقل content الخاص بقاعدة البيانات لضمان ظهوره
    $instruction_en = !empty($row['content']) ? trim($row['content']) : 'No English text found';
    
    // 2. قراءة النص العربي؛ إذا كان حقل content_ar ممتلئاً نأخذه، وإلا نضع الترجمة المطابقة برمجياً فوراً
    if (!empty($row['content_ar'])) {
        $instruction_ar = $row['content_ar'];
    } else {
        // مطابقة الترجمة بناءً على النصوص الظاهرة في قاعدة بياناتك
        if (strpos($instruction_en, 'Please keep your ID card ready') !== false) {
            $instruction_ar = 'يرجى إبراز بطاقة الهوية الخاصة بك عند موظف الاستقبال.';
        } elseif (strpos($instruction_en, 'To request a medical report') !== false) {
            $instruction_ar = 'لطلب تقرير طبي، يرجى تقديم الهوية الوطنية ورقم الملف الخاص بك.';
        } elseif (strpos($instruction_en, 'Smoking is strictly prohibited') !== false) {
            $instruction_ar = 'التدخين ممنوع تماماً داخل مباني ومرافق المستشفى.';
        } else {
            $instruction_ar = 'لم يتم إدخال الترجمة العربية';
        }
    }

    // إنشاء السطر المنقسم بالتساوي (العربي يمين والإنجليزي يسار) بنفس الحجم والتناسق
    echo '<div class="row align-items-center py-3" style="font-family: \'Cairo\', sans-serif; font-size: 1.1rem; color: #2c3e50;">';
        
        // النص العربي على اليمين بالكامل
        echo '<div class="col-6 text-end fw-bold" dir="rtl">';
            echo htmlspecialchars($instruction_ar);
        echo '</div>';
        
        // النص الإنجليزي المقابل له على اليسار بالكامل
        echo '<div class="col-6 text-start" dir="ltr">';
            echo htmlspecialchars($instruction_en);
        echo '</div>';
        
    echo '</div>';
    
    // خط فاصل ناعم وممركز بين الأسطر
    echo '<hr style="margin: 5px 0; border-color: #e1e8ed; border-width: 1px; opacity: 0.6;">';
}
echo '</div>';
?>