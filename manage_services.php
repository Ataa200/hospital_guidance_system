<?php
session_start();
include('includes/db.php');

// حماية الصفحة للمسؤول فقط
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// أولاً: معالجة كود الإضافة (Insert) عند إرسال نموذج الخدمة الجديدة
if (isset($_POST['add_service'])) {
    $name = trim($_POST['name']); // الإنجليزي
    $service_name_ar = trim($_POST['service_name_ar']); // العربي
    $description = trim($_POST['description']); // الإنجليزي
    $description_ar = trim($_POST['description_ar']); // العربي

    if (!empty($name) && !empty($service_name_ar)) {
        // إدخال الخدمة الجديدة مع تعيين الحذف الناعم افتراضياً بـ 0
        $insert_sql = "INSERT INTO service (name, service_name_ar, description, description_ar, is_deleted) VALUES (?, ?, ?, ?, 0)";
        $stmt = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $service_name_ar, $description, $description_ar);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('تم إضافة الخدمة الطبية الجديدة بنجاح!'); window.location='manage_services.php';</script>";
            exit();
        } else {
            echo "<script>alert('حدث خطأ أثناء إضافة الخدمة: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('يرجى ملء أسماء الخدمات باللغتين العربية والإنجليزية.');</script>";
    }
}

// ثانياً: معالجة كود التعديل (Update) عند إرسال النموذج من النافذة المنبثقة
if (isset($_POST['update_service'])) {
    $service_id = intval($_POST['service_id']);
    $name = trim($_POST['name']); // الإنجليزي
    $service_name_ar = trim($_POST['service_name_ar']); // العربي
    $description = trim($_POST['description']); // الإنجليزي
    $description_ar = trim($_POST['description_ar']); // العربي

    if (!empty($name) && !empty($service_name_ar)) {
        $update_sql = "UPDATE service SET name = ?, service_name_ar = ?, description = ?, description_ar = ? WHERE service_id = ?";
        $stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $name, $service_name_ar, $description, $description_ar, $service_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('تم تحديث الخدمة بنجاح!'); window.location='manage_services.php';</script>";
            exit();
        } else {
            echo "<script>alert('حدث خطأ أثناء التحديث: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('يرجى ملء الحقول المطلوبة باللغتين.');</script>";
    }
}

// ثالثاً: جلب الخدمات الحالية لعرضها في الجدول
$sql = "SELECT * FROM service WHERE is_deleted = 0";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الخدمات الطبية</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8f9fa;
        }

        .main-title {
            text-align: center;
            color: #2c3e50;
            margin-top: 30px;
            font-weight: bold;
            font-size: 32px;
        }

        .sub-title {
            text-align: center;
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 30px;
        }

        /* حاوية مرنة لتنسيق الأزرار العلوية ومنع انزياحها */
        .top-buttons-container {
            width: 80%;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: flex-start;
            gap: 15px;
        }

        .back-dashboard-btn {
            background-color: #5a6268;
            color: white !important;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-dashboard-btn:hover {
            background-color: #4e555b;
        }

        .add-new-service-btn {
            background-color: #28a745;
            color: white !important;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
        }

        .add-new-service-btn:hover {
            background-color: #218838;
        }

        .table-container {
            width: 80%;
            margin: 0 auto 50px auto;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .styled-table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            font-size: 16px;
        }

        .styled-table th {
            background-color: #212529;
            color: white;
            padding: 15px;
            font-weight: bold;
        }

        .styled-table td {
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }

        .styled-table tr:nth-of-type(even) {
            background-color: #f8f9fa;
        }

        .action-edit-btn {
            background-color: #17a2b8;
            color: white !important;
            border: none;
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            display: inline-block;
            text-decoration: none;
            margin-left: 5px;
        }

        .action-edit-btn:hover {
            background-color: #138496;
        }

        .action-delete-btn {
            background-color: #dc3545;
            color: white !important;
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 15px;
            text-decoration: none;
            display: inline-block;
        }

        .action-delete-btn:hover {
            background-color: #bd2130;
        }

        .lang-badge {
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 5px;
            margin-left: 5px;
            font-weight: bold;
            display: inline-block;
            width: 38px;
            text-align: center;
        }

        .modal * {
            box-shadow: none !important;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <h1 class="main-title">إدارة الخدمات الطبية</h1>
    <div class="sub-title">Manage Services</div>

    <!-- حاوية الأزرار العلوية المنسقة -->
    <div class="top-buttons-container">
        <a href="dashboard.php" class="back-dashboard-btn">
            <i class="fas fa-arrow-right"></i> العودة للوحة التحكم | Back to Dashboard
        </a>
        <button type="button" class="add-new-service-btn" data-bs-toggle="modal" data-bs-target="#addServiceModal">
            <i class="fas fa-plus-circle"></i> إضافة خدمة جديدة | Add New Service
        </button>
    </div>

    <div class="table-container">
        <table class="styled-table">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="35%">اسم الخدمة (عربي / EN)</th>
                    <th width="45%">الوصف والتفاصيل (عربي / EN)</th>
                    <th width="15%">الإجراءات / Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && mysqli_num_rows($result) > 0) { ?>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td style="font-weight: bold;"><?php echo $row['service_id']; ?></td>
                        
                        <td class="text-start" style="padding-right: 20px;">
                            <div dir="rtl" class="text-end fw-bold text-dark"><span class="badge bg-info lang-badge">عربي</span> <?php echo htmlspecialchars($row['service_name_ar'] ?? ''); ?></div>
                            <div dir="ltr" class="text-start text-muted mt-1"><span class="badge bg-secondary lang-badge">EN</span> <?php echo htmlspecialchars($row['name'] ?? ''); ?></div>
                        </td>
                        
                        <td class="text-start" style="padding-right: 20px;">
                            <div dir="rtl" class="text-end text-dark"><span class="badge bg-info lang-badge">عربي</span> <?php echo nl2br(htmlspecialchars($row['description_ar'] ?? '')); ?></div>
                            <div dir="ltr" class="text-start text-muted mt-1"><span class="badge bg-secondary lang-badge">EN</span> <?php echo nl2br(htmlspecialchars($row['description'] ?? '')); ?></div>
                        </td>
                        
                        <td>
                            <button type="button" 
                                    class="action-edit-btn edit-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editModal"
                                    data-id="<?php echo $row['service_id']; ?>"
                                    data-name="<?php echo htmlspecialchars($row['name'] ?? ''); ?>"
                                    data-name-ar="<?php echo htmlspecialchars($row['service_name_ar'] ?? ''); ?>"
                                    data-desc="<?php echo htmlspecialchars($row['description'] ?? ''); ?>"
                                    data-desc-ar="<?php echo htmlspecialchars($row['description_ar'] ?? ''); ?>">
                                تعديل | Edit
                            </button>
                            
                            <a href="delete_service.php?id=<?php echo $row['service_id']; ?>" 
                               class="action-delete-btn" 
                               onclick="return confirm('هل أنت متأكد من نقل هذه الخدمة لسلة المحذوفات؟')">
                                حذف | Delete
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #6c757d; padding: 30px;">لا توجد خدمات مضافة حالياً.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ================== نافذة إضافة خدمة جديدة (Modal) ================== -->
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 12px; border: none;">
      <div class="modal-header bg-success text-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
        <h5 class="modal-title" id="addServiceModalLabel" style="font-family: 'Cairo', sans-serif; font-weight: bold;">
            <i class="fas fa-plus-circle"></i> إضافة خدمة طبية جديدة
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="manage_services.php">
          <div class="modal-body" style="padding: 20px; font-family: 'Cairo', sans-serif;">
              
              <div class="row">
                  <div class="col-md-6 mb-3 text-end" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">اسم الخدمة الجديدة (عربي):</label>
                      <input type="text" class="form-control" name="service_name_ar" placeholder="مثال: الفحص الشامل" required>
                  </div>
                  <div class="col-md-6 mb-3 text-start" dir="ltr">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">Service Name (English):</label>
                      <input type="text" class="form-control" name="name" placeholder="e.g. General Checkup" required>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-6 mb-3 text-end" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">الوصف الكامل للخدمة (عربي):</label>
                      <textarea class="form-control" name="description_ar" rows="4" placeholder="اكتب تفاصيل الخدمة والمواعيد هنا..."></textarea>
                  </div>
                  <div class="col-md-6 mb-3 text-start" dir="ltr">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">Description (English):</label>
                      <textarea class="form-control" name="description" rows="4" placeholder="Write service details and hours here..."></textarea>
                  </div>
              </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #dee2e6;">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="font-family: 'Cairo'; font-size: 14px;">إلغاء</button>
            <button type="submit" name="add_service" class="btn btn-success" style="font-family: 'Cairo'; font-size: 14px;">
                <i class="fas fa-plus"></i> إنشاء الخدمة الجديدة
            </button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- ================== نافذة تعديل خدمة حالية (Modal) ================== -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 12px; border: none;">
      <div class="modal-header bg-dark text-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
        <h5 class="modal-title" id="editModalLabel" style="font-family: 'Cairo', sans-serif; font-weight: bold;">
            <i class="fas fa-edit"></i> تعديل بيانات الخدمة الطبية
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="manage_services.php">
          <div class="modal-body" style="padding: 20px; font-family: 'Cairo', sans-serif;">
              <input type="hidden" name="service_id" id="modal_service_id">
              
              <div class="row">
                  <div class="col-md-6 mb-3 text-end" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">اسم الخدمة (عربي):</label>
                      <input type="text" class="form-control" name="service_name_ar" id="modal_name_ar" required>
                  </div>
                  <div class="col-md-6 mb-3 text-start" dir="ltr">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">Service Name (EN):</label>
                      <input type="text" class="form-control" name="name" id="modal_name_en" required>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-6 mb-3 text-end" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">الوصف الكامل للخدمة (عربي):</label>
                      <textarea class="form-control" name="description_ar" id="modal_desc_ar" rows="4"></textarea>
                  </div>
                  <div class="col-md-6 mb-3 text-start" dir="ltr">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">Description (EN):</label>
                      <textarea class="form-control" name="description" id="modal_desc_en" rows="4"></textarea>
                  </div>
              </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #dee2e6;">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="font-family: 'Cairo'; font-size: 14px;">إلغاء</button>
            <button type="submit" name="update_service" class="btn btn-success" style="font-family: 'Cairo'; font-size: 14px;">
                <i class="fas fa-save"></i> حفظ التعديلات
            </button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // توزيع البيانات على حقول الـ Modal بشكل صحيح عند الضغط على زر تعديل
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('modal_service_id').value = this.getAttribute('data-id');
            document.getElementById('modal_name_en').value = this.getAttribute('data-name');
            document.getElementById('modal_name_ar').value = this.getAttribute('data-name-ar');
            document.getElementById('modal_desc_en').value = this.getAttribute('data-desc');
            document.getElementById('modal_desc_ar').value = this.getAttribute('data-desc-ar');
        });
    });
</script>

</body>
</html>