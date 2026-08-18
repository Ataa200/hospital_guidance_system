<?php
// 1. الاتصال بقاعدة البيانات
$host = "localhost";
$user = "root";
$password = "";
$dbname = "hospital_guidance_system_db";
$port = 3307; // قم بتعديل البورت إذا كان 3306 لديك

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// ضبط الترميز للغة العربية
$conn->set_charset("utf8mb4");

$message = "";

// 2. معالجة الإضافة والتعديل والحذف
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // عملية الإضافة (Insert)
    if (isset($_POST['add_instruction'])) {
        $content = $conn->real_escape_string($_POST['content']);
        $content_ar = $conn->real_escape_string($_POST['content_ar']);
        $admin_id = 1; // معرف الأدمن الافتراضي

        $sql = "INSERT INTO instruction (content, content_ar, admin_id) VALUES ('$content', '$content_ar', '$admin_id')";
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert success'>تمت إضافة الإرشاد بنجاح!</div>";
        } else {
            $message = "<div class='alert error'>خطأ في الإضافة: " . $conn->error . "</div>";
        }
    }

    // عملية التعديل (Update)
    if (isset($_POST['edit_instruction'])) {
        $instruction_id = intval($_POST['instruction_id']);
        $content = $conn->real_escape_string($_POST['content']);
        $content_ar = $conn->real_escape_string($_POST['content_ar']);

        $sql = "UPDATE instruction SET content='$content', content_ar='$content_ar' WHERE instruction_id=$instruction_id";
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert success'>تم تعديل الإرشاد بنجاح!</div>";
        } else {
            $message = "<div class='alert error'>خطأ في التعديل: " . $conn->error . "</div>";
        }
    }

    // عملية الحذف (Delete)
    if (isset($_POST['delete_instruction'])) {
        $instruction_id = intval($_POST['instruction_id']);

        $sql = "DELETE FROM instruction WHERE instruction_id=$instruction_id";
        if ($conn->query($sql) === TRUE) {
            $message = "<div class='alert success'>تم حذف الإرشاد بنجاح!</div>";
        } else {
            $message = "<div class='alert error'>خطأ في الحذف: " . $conn->error . "</div>";
        }
    }
}

// 3. جلب بيانات إرشاد معني بالتعديل إذا تم الضغط على زر "تعديل"
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM instruction WHERE instruction_id = $edit_id");
    if ($res->num_rows > 0) {
        $edit_data = $res->fetch_assoc();
    }
}

// 4. جلب جميع الإرشادات للعرض
$instructions = $conn->query("SELECT * FROM instruction ORDER BY instruction_id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الإرشادات والتعليمات - لوحة التحكم</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; direction: rtl; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #0056b3; border-bottom: 2px solid #0056b3; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; height: 80px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button.update-btn { background-color: #0056b3; }
        button:hover { opacity: 0.9; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: right; }
        th { background-color: #0056b3; color: white; }
        .btn-action { padding: 5px 10px; border-radius: 4px; text-decoration: none; color: white; font-size: 14px; display: inline-block; }
        .btn-edit { background-color: #ffc107; color: #333; }
        .btn-delete { background-color: #dc3545; border: none; cursor: pointer; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <h2>إدارة الإرشادات والتعليمات العامة</h2>

    <?php echo $message; ?>

    <!-- نموذج الإضافة أو التعديل -->
    <form method="POST" action="manage_instructions.php">
        <?php if ($edit_data): ?>
            <input type="hidden" name="instruction_id" value="<?php echo $edit_data['instruction_id']; ?>">
            <h3>تعديل إرشاد قائم</h3>
        <?php else: ?>
            <h3>إضافة إرشاد جديد</h3>
        <?php endif; ?>

        <div class="form-group">
            <label>المحتوى باللغة العربية (Content Arabic):</label>
            <textarea name="content_ar" required><?php echo $edit_data ? htmlspecialchars($edit_data['content_ar']) : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label>المحتوى باللغة الإنجليزية (Content English):</label>
            <textarea name="content" required><?php echo $edit_data ? htmlspecialchars($edit_data['content']) : ''; ?></textarea>
        </div>

        <?php if ($edit_data): ?>
            <button type="submit" name="edit_instruction" class="update-btn">حفظ التعديلات</button>
            <a href="manage_instructions.php" style="margin-right: 10px;">إلغاء</a>
        <?php else: ?>
            <button type="submit" name="add_instruction">إضافة الإرشاد</button>
        <?php endif; ?>
    </form>

    <hr style="margin-top: 30px;">

    <!-- جدول عرض الإرشادات -->
    <h3>قائمة الإرشادات المتاحة</h3>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>الإرشاد (عربي)</th>
                <th>الإرشاد (إنجليزي)</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($instructions->num_rows > 0): ?>
                <?php while($row = $instructions->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['instruction_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['content_ar']); ?></td>
                        <td><?php echo htmlspecialchars($row['content']); ?></td>
                        <td>
                            <!-- زر التعديل -->
                            <a href="manage_instructions.php?edit=<?php echo $row['instruction_id']; ?>" class="btn-action btn-edit">تعديل</a>

                            <!-- زر الحذف -->
                            <form method="POST" action="manage_instructions.php" style="display:inline;" onsubmit="return confirm('هل أنت تأكد من حذف هذا الإرشاد؟');">
                                <input type="hidden" name="instruction_id" value="<?php echo $row['instruction_id']; ?>">
                                <button type="submit" name="delete_instruction" class="btn-action btn-delete">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">لا توجد إرشادات مضافة حالياً.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>