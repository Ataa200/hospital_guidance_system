<?php
session_start();
include('includes/db.php');

// حماية الصفحة للمسؤول فقط
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// ---------------- [ أولاً: معالجة كود الإضافة (Insert FAQ) ] ----------------
if (isset($_POST['add_faq'])) {
    $question = trim($_POST['question']);
    $question_ar = trim($_POST['question_ar']);
    $answer = trim($_POST['answer']);
    $answer_ar = trim($_POST['answer_ar']);
    $department_id = intval($_POST['department_id']); // جلب رقم القسم المربوط

    if (!empty($question) && !empty($question_ar) && !empty($answer) && !empty($answer_ar) && $department_id > 0) {
        // الاستعلام يتضمن عمود القسم department_id لربطه بشكل صحيح
        $insert_sql = "INSERT INTO faq (question, question_ar, answer, answer_ar, department_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $question, $question_ar, $answer, $answer_ar, $department_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('تم إضافة السؤال الشائع بنجاح وربطه بالقسم!'); window.location='manage_faq.php';</script>";
            exit();
        } else {
            echo "<script>alert('حدث خطأ أثناء الإضافة: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('يرجى ملء جميع الحقول واختيار القسم المناسب.');</script>";
    }
}

// ---------------- [ ثانياً: معالجة كود التعديل (Update FAQ) ] ----------------
if (isset($_POST['update_faq'])) {
    $faq_id = intval($_POST['faq_id']);
    $question = trim($_POST['question']); 
    $question_ar = trim($_POST['question_ar']); 
    $answer = trim($_POST['answer']); 
    $answer_ar = trim($_POST['answer_ar']); 
    $department_id = intval($_POST['department_id']); // جلب رقم القسم المربوط

    if (!empty($question) && !empty($question_ar) && !empty($answer) && !empty($answer_ar) && $department_id > 0) {
        $update_sql = "UPDATE faq SET question = ?, question_ar = ?, answer = ?, answer_ar = ?, department_id = ? WHERE faq_id = ?";
        $stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt, "ssssii", $question, $question_ar, $answer, $answer_ar, $department_id, $faq_id);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('تم تحديث السؤال بنجاح!'); window.location='manage_faq.php';</script>";
            exit();
        } else {
            echo "<script>alert('حدث خطأ أثناء التحديث: " . mysqli_error($conn) . "');</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('يرجى ملء جميع الحقول المطلوبة باللغتين واختيار القسم.');</script>";
    }
}

// جلب قائمة الأقسام لعرضها في القائمة المنسدلة (Dropdown)
$depts_result = mysqli_query($conn, "SELECT department_id, name, name_ar FROM department");
$departments = [];
if ($depts_result) {
    while ($dept = mysqli_fetch_assoc($depts_result)) {
        $departments[] = $dept;
    }
}

// ثالثاً: جلب الأسئلة الشائعة الحالية مع استثناء المحذوفات ناعماً مع جلب اسم القسم المربوط
$sql = "SELECT f.*, d.name_ar AS dept_name_ar, d.name AS dept_name_en 
        FROM faq f 
        LEFT JOIN department d ON f.department_id = d.department_id 
        WHERE f.is_deleted = 0";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الأسئلة الشائعة</title>
    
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

        .back-dashboard-btn {
            background-color: #5a6268;
            color: white !important;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
        }

        .back-dashboard-btn:hover {
            background-color: #4e555b;
        }

        .add-faq-btn {
            background-color: #28a745;
            color: white !important;
            padding: 10px 20px;
            border-radius: 20px;
            border: none;
            font-size: 16px;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
            cursor: pointer;
        }

        .add-faq-btn:hover {
            background-color: #218838;
        }

        .table-container {
            width: 90%;
            margin: 20px auto 50px auto;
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
            width: 35px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <h1 class="main-title">إدارة الأسئلة الشائعة</h1>
    <div class="sub-title">Manage FAQ</div>

    <div class="d-flex justify-content-between align-items-center px-5 mb-3">
        <a href="dashboard.php" class="back-dashboard-btn">
            <i class="fas fa-arrow-right"></i> العودة للوحة التحكم | Back to Dashboard
        </a>
        <!-- زر فتح نافذة إضافة سؤال جديد -->
        <button type="button" class="add-faq-btn" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> إضافة سؤال جديد | Add New FAQ
        </button>
    </div>

    <div class="table-container">
        <table class="styled-table">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="15%">القسم المربوط</th>
                    <th width="30%">السؤال (عربي / EN)</th>
                    <th width="35%">الإجابة (عربي / EN)</th>
                    <th width="15%">الإجراءات / Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && mysqli_num_rows($result) > 0) { ?>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td style="font-weight: bold;"><?php echo $row['faq_id']; ?></td>
                        
                        <!-- عرض القسم المربوط بالسؤال -->
                        <td>
                            <span class="badge bg-success p-2">
                                <?php echo htmlspecialchars($row['dept_name_ar'] ?? 'عام / General'); ?>
                            </span>
                        </td>
                        
                        <td class="text-start" style="padding-right: 20px;">
                            <div dir="rtl" class="text-end fw-bold text-dark"><span class="badge bg-info lang-badge">عربي</span> <?php echo htmlspecialchars($row['question_ar'] ?? ''); ?></div>
                            <div dir="ltr" class="text-start text-muted mt-1"><span class="badge bg-secondary lang-badge">EN</span> <?php echo htmlspecialchars($row['question'] ?? ''); ?></div>
                        </td>
                        
                        <td class="text-start" style="padding-right: 20px;">
                            <div dir="rtl" class="text-end text-dark"><span class="badge bg-info lang-badge">عربي</span> <?php echo nl2br(htmlspecialchars($row['answer_ar'] ?? '')); ?></div>
                            <div dir="ltr" class="text-start text-muted mt-1"><span class="badge bg-secondary lang-badge">EN</span> <?php echo nl2br(htmlspecialchars($row['answer'] ?? '')); ?></div>
                        </td>
                        
                        <td>
                            <button type="button" 
                                    class="action-edit-btn edit-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editModal"
                                    data-id="<?php echo $row['faq_id']; ?>"
                                    data-question="<?php echo htmlspecialchars($row['question'] ?? ''); ?>"
                                    data-question-ar="<?php echo htmlspecialchars($row['question_ar'] ?? ''); ?>"
                                    data-answer="<?php echo htmlspecialchars($row['answer'] ?? ''); ?>"
                                    data-answer-ar="<?php echo htmlspecialchars($row['answer_ar'] ?? ''); ?>"
                                    data-dept-id="<?php echo $row['department_id']; ?>">
                                تعديل | Edit
                            </button>
                            
                            <a href="delete_faq.php?id=<?php echo $row['faq_id']; ?>" 
                               class="action-delete-btn" 
                               onclick="return confirm('هل أنت متأكد من نقل هذا السؤال لسلة المحذوفات؟')">
                                حذف | Delete
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #6c757d; padding: 30px;">لا توجد أسئلة شائعة مضافة حالياً.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ==================== [ 1. نافذة إضافة سؤال جديد (Add Modal) ] ==================== -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 12px; border: none;">
      <div class="modal-header bg-success text-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
        <h5 class="modal-title" id="addModalLabel" style="font-family: 'Cairo', sans-serif; font-weight: bold;">
            <i class="fas fa-plus-circle"></i> إضافة سؤال شائع جديد
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="manage_faq.php">
          <div class="modal-body" style="padding: 20px; font-family: 'Cairo', sans-serif;">
              
              <!-- اختيار القسم المربوط -->
              <div class="row text-end mb-3">
                  <div class="col-md-12" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">ربط السؤال بالقسم / Department Link:</label>
                      <select class="form-select" name="department_id" required>
                          <option value="">-- اختر القسم المربوط بهذا السؤال --</option>
                          <?php foreach ($departments as $dept) { ?>
                              <option value="<?php echo $dept['department_id']; ?>">
                                  <?php echo htmlspecialchars($dept['name_ar']) . ' | ' . htmlspecialchars($dept['name']); ?>
                              </option>
                          <?php } ?>
                      </select>
                  </div>
              </div>

              <div class="row text-end">
                  <div class="col-md-6 mb-3" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">نص السؤال (عربي):</label>
                      <input type="text" class="form-control" name="question_ar" required placeholder="مثال: أين تقع الصيدلية؟">
                  </div>
                  <div class="col-md-6 mb-3 text-start" dir="ltr">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">Question Text (EN):</label>
                      <input type="text" class="form-control" name="question" required placeholder="e.g., Where is the pharmacy?">
                  </div>
              </div>

              <div class="row text-end">
                  <div class="col-md-6 mb-3" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">نص الإجابة (عربي):</label>
                      <textarea class="form-control" name="answer_ar" rows="4" required placeholder="اكتب الإجابة باللغة العربية هنا..."></textarea>
                  </div>
                  <div class="col-md-6 mb-3 text-start" dir="ltr">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">Answer Detail (EN):</label>
                      <textarea class="form-control" name="answer" rows="4" required placeholder="Write the English answer here..."></textarea>
                  </div>
              </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #dee2e6;">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="font-family: 'Cairo'; font-size: 14px;">إلغاء</button>
            <button type="submit" name="add_faq" class="btn btn-success" style="font-family: 'Cairo'; font-size: 14px;">
                <i class="fas fa-save"></i> حفظ وإضافة السؤال
            </button>
          </div>
      </form>
    </div>
  </div>
</div>


<!-- ==================== [ 2. نافذة تعديل سؤال الحالي (Edit Modal) ] ==================== -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 12px; border: none;">
      <div class="modal-header bg-dark text-white" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
        <h5 class="modal-title" id="editModalLabel" style="font-family: 'Cairo', sans-serif; font-weight: bold;">
            <i class="fas fa-edit"></i> تعديل بيانات السؤال الشائع
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="manage_faq.php">
          <div class="modal-body" style="padding: 20px; font-family: 'Cairo', sans-serif;">
              <input type="hidden" name="faq_id" id="modal_faq_id">
              
              <!-- اختيار وتعديل القسم المربوط -->
              <div class="row text-end mb-3">
                  <div class="col-md-12" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">تعديل ربط القسم / Department Link:</label>
                      <select class="form-select" name="department_id" id="modal_department_id" required>
                          <option value="">-- اختر القسم المربوط بهذا السؤال --</option>
                          <?php foreach ($departments as $dept) { ?>
                              <option value="<?php echo $dept['department_id']; ?>">
                                  <?php echo htmlspecialchars($dept['name_ar']) . ' | ' . htmlspecialchars($dept['name']); ?>
                              </option>
                          <?php } ?>
                      </select>
                  </div>
              </div>

              <div class="row text-end">
                  <div class="col-md-6 mb-3" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">نص السؤال (عربي):</label>
                      <input type="text" class="form-control" name="question_ar" id="modal_question_ar" required>
                  </div>
                  <div class="col-md-6 mb-3 text-start" dir="ltr">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">Question Text (EN):</label>
                      <input type="text" class="form-control" name="question" id="modal_question_en" required>
                  </div>
              </div>

              <div class="row text-end">
                  <div class="col-md-6 mb-3" dir="rtl">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">نص الإجابة (عربي):</label>
                      <textarea class="form-control" name="answer_ar" id="modal_answer_ar" rows="4" required></textarea>
                  </div>
                  <div class="col-md-6 mb-3 text-start" dir="ltr">
                      <label class="form-label" style="font-weight: bold; color: #2c3e50;">Answer Detail (EN):</label>
                      <textarea class="form-control" name="answer" id="modal_answer_en" rows="4" required></textarea>
                  </div>
              </div>
          </div>
          <div class="modal-footer" style="border-top: 1px solid #dee2e6;">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="font-family: 'Cairo'; font-size: 14px;">إلغاء</button>
            <button type="submit" name="update_faq" class="btn btn-success" style="font-family: 'Cairo'; font-size: 14px;">
                <i class="fas fa-save"></i> حفظ التعديلات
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
            document.getElementById('modal_faq_id').value = this.getAttribute('data-id');
            document.getElementById('modal_question_en').value = this.getAttribute('data-question');
            document.getElementById('modal_question_ar').value = this.getAttribute('data-question-ar');
            document.getElementById('modal_answer_en').value = this.getAttribute('data-answer');
            document.getElementById('modal_answer_ar').value = this.getAttribute('data-answer-ar');
            
            // تمرير القسم المربوط تلقائياً لقائمة التعديل المنسدلة
            const deptId = this.getAttribute('data-dept-id');
            document.getElementById('modal_department_id').value = deptId ? deptId : "";
        });
    });
</script>

</body>
</html>