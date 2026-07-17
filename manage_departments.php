<?php
session_start();
include('includes/db.php');

// حماية الصفحة للمسؤول فقط
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// أولاً: معالجة كود الإضافة (Insert) عند إرسال نموذج الإضافة من الـ Modal
if (isset($_POST['add_department'])) {
    $name_ar = trim($_POST['name_ar']);
    $name_en = trim($_POST['name_en']);
    $location_ar = trim($_POST['location_ar']);
    $location_en = trim($_POST['location_en']);
    $description_ar = trim($_POST['description_ar']);
    $description_en = trim($_POST['description_en']);

    if (!empty($name_ar) && !empty($name_en)) {
        // إدخال القسم الجديد لقاعدة البيانات مع تعيين الحذف الناعم افتراضياً بـ 0
        $insert_sql = "INSERT INTO department (name_ar, name, location_ar, location, description_ar, description, is_deleted) VALUES (?, ?, ?, ?, ?, ?, 0)";
        $stmt = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($stmt, "ssssss", $name_ar, $name_en, $location_ar, $location_en, $description_ar, $description_en);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('تم إضافة القسم الجديد بنجاح!'); window.location='manage_departments.php';</script>";
            exit();
        } else {
            echo "<script>alert('حدث خطأ أثناء الإضافة: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('يرجى ملء أسماء الأقسام باللغتين العربية والإنجليزية لإنشاء القسم.');</script>";
    }
}

// ثانياً: معالجة كود التعديل (Update) لجميع الحقول اللغوية عند إرسال النموذج من الـ Modal
if (isset($_POST['update_department'])) {
    $department_id = intval($_POST['department_id']);
    $name_ar = trim($_POST['name_ar']);
    $name_en = trim($_POST['name_en']);
    $location_ar = trim($_POST['location_ar']);
    $location_en = trim($_POST['location_en']);
    $description_ar = trim($_POST['description_ar']);
    $description_en = trim($_POST['description_en']);

    if (!empty($name_ar) && !empty($name_en)) {
        $update_sql = "UPDATE department SET name_ar = ?, name = ?, location_ar = ?, location = ?, description_ar = ?, description = ? WHERE department_id = ?";
        $stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt, "ssssssi", $name_ar, $name_en, $location_ar, $location_en, $description_ar, $description_en, $department_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('تم تحديث بيانات القسم بنجاح!'); window.location='manage_departments.php';</script>";
            exit();
        } else {
            echo "<script>alert('حدث خطأ أثناء التحديث: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('يرجى ملء أسماء الأقسام باللغتين العربية والإنجليزية.');</script>";
    }
}

// ثالثاً: جلب الأقسام الحالية المتاحة فقط
$sql = "SELECT * FROM department WHERE is_deleted = 0";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الأقسام | لوحة التحكم</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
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

        /* تنسيق أزرار التحكم العلوية بجانب بعضها */
        .top-buttons-container {
            width: 80%;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: gap;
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

        .add-new-dept-btn {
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

        .add-new-dept-btn:hover {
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
            padding: 12px 15px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
            color: #333;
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

        .lang-indicator {
            font-size: 0.75rem;
            padding: 3px 6px;
            border-radius: 4px;
            font-weight: bold;
        }

        .status-badge {
            background-color: #28a745;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: bold;
        }

        .modal * {
            box-shadow: none !important;
        }
    </style>
</head>
<body>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') { ?>
    <script>
        alert('تم نقل القسم إلى سلة المحذوفات بنجاح!');
        window.history.replaceState({}, document.title, "manage_departments.php");
    </script>
<?php } ?>

<div class="container-fluid">
    <h1 class="main-title">إدارة الأقسام الطبية</h1>
    <div class="sub-title">Manage Departments</div>

    <!-- حاوية الأزرار العلوية المتناسقة -->
    <div class="top-buttons-container">
        <a href="dashboard.php" class="back-dashboard-btn">
            <i class="fas fa-arrow-right"></i> العودة للوحة التحكم | Back to Dashboard
        </a>
        <button type="button" class="add-new-dept-btn" data-bs-toggle="modal" data-bs-target="#addDepartmentModal">
            <i class="fas fa-plus-circle"></i> إضافة قسم جديد | Add New Department
        </button>
    </div>

    <div class="table-container">
        <table class="styled-table">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="22%">اسم القسم (عربي / EN)</th>
                    <th width="20%">الموقع (عربي / EN)</th>
                    <th width="28%">المواعيد والتفاصيل (عربي / EN)</th>
                    <th width="10%">الحالة</th>
                    <th width="15%">الإجراءات / Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td style="font-weight: bold; color: #7f8c8d;"><?php echo $row['department_id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($row['name_ar'] ?? ''); ?></strong><br>
                            <span class="text-secondary small"><em><?php echo htmlspecialchars($row['name'] ?? ''); ?></em></span>
                        </td>
                        <td>
                            <span class="small"><?php echo htmlspecialchars($row['location_ar'] ?? ''); ?></span><br>
                            <span class="text-muted" style="font-size: 13px;"><?php echo htmlspecialchars($row['location'] ?? ''); ?></span>
                        </td>
                        <td>
                            <div style="font-size: 14px; line-height: 1.4; text-align: right; padding-right: 15px;">
                                <strong style="color: #27ae60;">عربي:</strong> <?php echo htmlspecialchars($row['description_ar'] ?? ''); ?><br>
                                <strong style="color: #2980b9;">EN:</strong> <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge"><i class="fas fa-check-circle"></i> نشط</span>
                        </td>
                        <td>
                            <button type="button" 
                                    class="action-edit-btn edit-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editDepartmentModal"
                                    data-id="<?php echo $row['department_id']; ?>"
                                    data-name-ar="<?php echo htmlspecialchars($row['name_ar'] ?? ''); ?>"
                                    data-name-en="<?php echo htmlspecialchars($row['name'] ?? ''); ?>"
                                    data-loc-ar="<?php echo htmlspecialchars($row['location_ar'] ?? ''); ?>"
                                    data-loc-en="<?php echo htmlspecialchars($row['location'] ?? ''); ?>"
                                    data-desc-ar="<?php echo htmlspecialchars($row['description_ar'] ?? ''); ?>"
                                    data-desc-en="<?php echo htmlspecialchars($row['description'] ?? ''); ?>">
                                تعديل | Edit
                            </button>
                            
                            <a href="delete_department.php?id=<?php echo $row['department_id']; ?>" 
                               class="action-delete-btn" 
                               onclick="return confirm('هل أنت متأكد من نقل هذا القسم لسلة المحذوفات؟')">
                                حذف | Delete
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #7f8c8d; padding: 30px;">لا توجد أقسام طبية نشطة حالياً في النظام.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ================== نافذة إضافة قسم جديد (Modal) ================== -->
<div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 12px; border: none; font-size: 16px;">
      <div class="modal-header bg-success text-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
        <h5 class="modal-title" id="addDepartmentModalLabel" style="font-family: 'Cairo', sans-serif; font-weight: bold;">
            <i class="fas fa-plus-circle"></i> إضافة قسم طبي جديد بالنظام
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="manage_departments.php">
          <div class="modal-body text-start" style="padding: 25px; font-family: 'Cairo', sans-serif;">
              
              <div class="row mb-3">
                  <div class="col-md-6" style="text-align: right;">
                      <label for="add_name_ar" class="form-label" style="font-weight: bold; color: #2c3e50;">
                          <span class="badge bg-info lang-indicator">AR</span> اسم القسم الجديد (بالعربية):
                      </label>
                      <input type="text" class="form-control" name="name_ar" id="add_name_ar" placeholder="مثال: قسم العظام" style="font-size: 15px;" required>
                  </div>
                  <div class="col-md-6" dir="ltr" style="text-align: left;">
                      <label for="add_name_en" class="form-label text-start d-block" style="font-weight: bold; color: #2c3e50;">
                          Department Name (English): <span class="badge bg-secondary lang-indicator">EN</span>
                      </label>
                      <input type="text" class="form-control" name="name_en" id="add_name_en" placeholder="e.g. Orthopedics Department" style="font-size: 15px;" required>
                  </div>
              </div>

              <div class="row mb-3">
                  <div class="col-md-6" style="text-align: right;">
                      <label for="add_loc_ar" class="form-label" style="font-weight: bold; color: #2c3e50;">
                          <span class="badge bg-info lang-indicator">AR</span> الموقع الجغرافي داخل المستشفى (عربي):
                      </label>
                      <input type="text" class="form-control" name="location_ar" id="add_loc_ar" placeholder="مثال: الطابق الثاني - جناح أ" style="font-size: 15px;">
                  </div>
                  <div class="col-md-6" dir="ltr" style="text-align: left;">
                      <label for="add_loc_en" class="form-label text-start d-block" style="font-weight: bold; color: #2c3e50;">
                          Location (English): <span class="badge bg-secondary lang-indicator">EN</span>
                      </label>
                      <input type="text" class="form-control" name="location_en" id="add_loc_en" placeholder="e.g. 2nd Floor - Wing A" style="font-size: 15px;">
                  </div>
              </div>

              <div class="row mb-2">
                  <div class="col-md-6" style="text-align: right;">
                      <label for="add_desc_ar" class="form-label" style="font-weight: bold; color: #2c3e50;">
                          <span class="badge bg-info lang-indicator">AR</span> مواعيد العمل والتفاصيل الإرشادية (عربي):
                      </label>
                      <textarea class="form-control" name="description_ar" id="add_desc_ar" rows="3" placeholder="مثال: من 8:00 صباحاً إلى 4:00 مساءً" style="font-size: 15px;"></textarea>
                  </div>
                  <div class="col-md-6" dir="ltr" style="text-align: left;">
                      <label for="add_desc_en" class="form-label text-start d-block" style="font-weight: bold; color: #2c3e50;">
                          Description / Working Hours (English): <span class="badge bg-secondary lang-indicator">EN</span>
                      </label>
                      <textarea class="form-control" name="description_en" id="add_desc_en" rows="3" placeholder="e.g. From 8:00 AM to 4:00 PM" style="font-size: 15px;"></textarea>
                  </div>
              </div>

          </div>
          <div class="modal-footer" style="border-top: 1px solid #dee2e6;">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="font-family: 'Cairo'; font-size: 14px;">إلغاء</button>
            <button type="submit" name="add_department" class="btn btn-success" style="font-family: 'Cairo'; font-size: 14px;">
                <i class="fas fa-plus"></i> إنشاء وإضافة القسم
            </button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- ================== نافذة تعديل قسم حالي (Modal) ================== -->
<div class="modal fade" id="editDepartmentModal" tabindex="-1" aria-labelledby="editDepartmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 12px; border: none; font-size: 16px;">
      <div class="modal-header bg-dark text-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
        <h5 class="modal-title" id="editDepartmentModalLabel" style="font-family: 'Cairo', sans-serif; font-weight: bold;">
            <i class="fas fa-edit"></i> تعديل بيانات القسم الطبي الثنائية
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="manage_departments.php">
          <div class="modal-body text-start" style="padding: 25px; font-family: 'Cairo', sans-serif;">
              <input type="hidden" name="department_id" id="modal_dept_id">
              
              <div class="row mb-3">
                  <div class="col-md-6" style="text-align: right;">
                      <label for="modal_name_ar" class="form-label" style="font-weight: bold; color: #2c3e50;">
                          <span class="badge bg-info lang-indicator">AR</span> اسم القسم (بالعربية):
                      </label>
                      <input type="text" class="form-control" name="name_ar" id="modal_name_ar" style="font-size: 15px;" required>
                  </div>
                  <div class="col-md-6" dir="ltr" style="text-align: left;">
                      <label for="modal_name_en" class="form-label text-start d-block" style="font-weight: bold; color: #2c3e50;">
                          Department Name (English): <span class="badge bg-secondary lang-indicator">EN</span>
                      </label>
                      <input type="text" class="form-control" name="name_en" id="modal_name_en" style="font-size: 15px;" required>
                  </div>
              </div>

              <div class="row mb-3">
                  <div class="col-md-6" style="text-align: right;">
                      <label for="modal_loc_ar" class="form-label" style="font-weight: bold; color: #2c3e50;">
                          <span class="badge bg-info lang-indicator">AR</span> الموقع الجغرافي للقسم (عربي):
                      </label>
                      <input type="text" class="form-control" name="location_ar" id="modal_loc_ar" style="font-size: 15px;">
                  </div>
                  <div class="col-md-6" dir="ltr" style="text-align: left;">
                      <label for="modal_loc_en" class="form-label text-start d-block" style="font-weight: bold; color: #2c3e50;">
                          Location (English): <span class="badge bg-secondary lang-indicator">EN</span>
                      </label>
                      <input type="text" class="form-control" name="location_en" id="modal_loc_en" style="font-size: 15px;">
                  </div>
              </div>

              <div class="row mb-2">
                  <div class="col-md-6" style="text-align: right;">
                      <label for="modal_desc_ar" class="form-label" style="font-weight: bold; color: #2c3e50;">
                          <span class="badge bg-info lang-indicator">AR</span> مواعيد العمل والتفاصيل (عربي):
                      </label>
                      <textarea class="form-control" name="description_ar" id="modal_desc_ar" rows="3" style="font-size: 15px;"></textarea>
                  </div>
                  <div class="col-md-6" dir="ltr" style="text-align: left;">
                      <label for="modal_desc_en" class="form-label text-start d-block" style="font-weight: bold; color: #2c3e50;">
                          Description / Working Hours (English): <span class="badge bg-secondary lang-indicator">EN</span>
                      </label>
                      <textarea class="form-control" name="description_en" id="modal_desc_en" rows="3" style="font-size: 15px;"></textarea>
                  </div>
              </div>

          </div>
          <div class="modal-footer" style="border-top: 1px solid #dee2e6;">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="font-family: 'Cairo'; font-size: 14px;">إلغاء</button>
            <button type="submit" name="update_department" class="btn btn-success" style="font-family: 'Cairo'; font-size: 14px;">
                <i class="fas fa-save"></i> حفظ وتحديث البيانات
            </button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nameAr = this.getAttribute('data-name-ar');
            const nameEn = this.getAttribute('data-name-en');
            const locAr = this.getAttribute('data-loc-ar');
            const locEn = this.getAttribute('data-loc-en');
            const descAr = this.getAttribute('data-desc-ar');
            const descEn = this.getAttribute('data-desc-en');
            
            document.getElementById('modal_dept_id').value = id;
            document.getElementById('modal_name_ar').value = nameAr;
            document.getElementById('modal_name_en').value = nameEn;
            document.getElementById('modal_loc_ar').value = locAr;
            document.getElementById('modal_loc_en').value = locEn;
            document.getElementById('modal_desc_ar').value = descAr;
            document.getElementById('modal_desc_en').value = descEn;
        });
    });
</script>

</body>
</html>