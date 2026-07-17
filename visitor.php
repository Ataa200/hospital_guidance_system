<?php
// visitor.php

$search_word = isset($_GET['query']) ? trim($_GET['query']) : '';

if (!empty($search_word)) {
    
    $search_word_clean = mysqli_real_escape_string($conn, $search_word);
    
    // 1. البحث في جدول الزوار عن السؤال والإجابة المناسبة
    $sql_visitor = "SELECT * FROM visitor 
                    WHERE search_query LIKE '%$search_word_clean%' 
                       OR query_ar LIKE '%$search_word_clean%' 
                    LIMIT 1";
            
    $result_visitor = mysqli_query($conn, $sql_visitor);

    if ($result_visitor && mysqli_num_rows($result_visitor) > 0) {
        $row_visitor = mysqli_fetch_assoc($result_visitor);
        
        $query_en  = $row_visitor['search_query'];
        $query_ar  = $row_visitor['query_ar'];
        $answer_en = $row_visitor['answer_en'];
        $answer_ar = $row_visitor['answer_ar'];

        // متغيرات افتراضية لبيانات القسم
        $dept_ar = $dept_en = $loc_ar = $loc_en = $time_ar = $time_en = '';
        $found_dept = false;

        // 2. البحث الذكي عن القسم المرتبط من خلال مطابقة نصوص السؤال مع أسماء الأقسام
        $sql_depts = "SELECT * FROM department";
        $result_depts = mysqli_query($conn, $sql_depts);

        if ($result_depts) {
            while ($dept = mysqli_fetch_assoc($result_depts)) {
                $d_name_ar = $dept['name_ar'];
                $d_name_en = $dept['name'];

                if (
                    (!empty($d_name_ar) && mb_stripos($query_ar, $d_name_ar) !== false) ||
                    (!empty($d_name_en) && stripos($query_en, $d_name_en) !== false) ||
                    (!empty($d_name_ar) && mb_stripos($search_word, $d_name_ar) !== false) ||
                    (!empty($d_name_en) && stripos($search_word, $d_name_en) !== false)
                ) {
                    $dept_ar  = $dept['name_ar'];
                    $dept_en  = $dept['name'];
                    $loc_ar   = $dept['location_ar'];
                    $loc_en   = $dept['location'];
                    $time_ar  = $dept['description_ar'];
                    $time_en  = $dept['description'];
                    $found_dept = true;
                    break;
                }
            }
        }

        // عرض صندوق النتيجة المتناسق
        echo '<div class="visitor-result mt-4 p-3 text-start rounded shadow-sm" style="max-width: 600px; margin: 15px auto 0 auto; background-color: rgba(255, 255, 255, 0.95); font-family: \'Cairo\', sans-serif;">';
            
            // عرض الموقع والدوام الخاص بالقسم إذا تم العثور عليه
            if ($found_dept) {
                echo '<div class="p-3 mb-2 text-end rounded" style="background-color: #f4f7fa; border-right: 4px solid #27ae60; dir: rtl;">';
                    echo '<h4 class="mb-2" style="color: #005088; font-size: 1.1rem; font-weight: bold; margin: 0;">';
                        echo '<i class="fas fa-hospital-user"></i> ' . htmlspecialchars($dept_ar);
                        if (!empty($dept_en)) { echo ' <span style="color:#7f8c8d; font-size:0.9rem; font-weight:normal;">| ' . htmlspecialchars($dept_en) . '</span>'; }
                    echo '</h4>';
                    
                    echo '<div class="row mt-2" style="font-size: 0.85rem; line-height: 1.5;">';
                        // سطر الموقع
                        echo '<div class="col-12" style="color: #27ae60; font-weight: bold;">';
                            echo '<i class="fas fa-map-marker-alt" style="width:15px;"></i> الموقع: ' . htmlspecialchars($loc_ar);
                            if (!empty($loc_en)) { echo ' <span style="color:#7f8c8d; font-weight:normal;"> | Location: ' . htmlspecialchars($loc_en) . '</span>'; }
                        echo '</div>';
                        
                        // سطر الدوام
                        echo '<div class="col-12 mt-1" style="color: #e67e22; font-weight: bold;">';
                            echo '<i class="fas fa-clock" style="width:15px;"></i> أوقات الدوام: ' . htmlspecialchars($time_ar);
                            if (!empty($time_en)) { echo ' <span style="color:#7f8c8d; font-weight:normal;"> | Hours: ' . htmlspecialchars($time_en) . '</span>'; }
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            }

            // سطر الأسئلة (تم هنا إصلاح اللون الأبيض للخط الإنجليزي وتغييره لرمادي داكن واضح)
            echo '<div class="alert alert-info py-2 mb-2" style="font-size: 0.95rem; border-radius: 10px;">';
                echo '<div class="row align-items-center">';
                    echo '<div class="col-6 text-end fw-bold" dir="rtl" style="color:#005088">❓ السؤال: ' . htmlspecialchars($query_ar) . '</div>';
                    echo '<div class="col-6 text-start" dir="ltr" style="color: #555555; font-weight: normal;">' . htmlspecialchars($query_en) . ' :Question ❓</div>';
                echo '</div>';
            echo '</div>';

            // سطر الإجابات
            echo '<div class="p-2 border rounded bg-light" style="font-size: 0.95rem; color: #2c3e50; border-radius: 10px;">';
                echo '<div class="row">';
                    echo '<div class="col-6 text-end border-start" dir="rtl"><span class="text-success fw-bold">💡 الإجابة:</span> ' . htmlspecialchars($answer_ar) . '</div>';
                    echo '<div class="col-6 text-start" dir="ltr"><span class="text-success fw-bold">Answer:</span> ' . htmlspecialchars($answer_en) . '</div>';
                echo '</div>';
            echo '</div>';
            
            echo '<div class="text-center mt-2"><a href="index.php" class="text-muted small text-decoration-none" style="font-size:0.8rem;">✖ إغلاق النتيجة / Close</a></div>';
        echo '</div>';
        
    } else {
        echo '<div class="alert alert-warning text-center p-2 mt-3" style="max-width: 600px; margin: 10px auto 0 auto; font-size: 0.9rem; color:#856404; background-color:#fff3cd; border-radius:10px;" dir="rtl">';
            echo 'لم يتم العثور على نتائج تطابق بحثك. يرجى تجربة كلمات مثل: (صيدلية / pharmacy) أو (مختبر / Laboratory)';
        echo '</div>';
    }
}
?>