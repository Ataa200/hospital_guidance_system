<?php
session_start();
include('includes/db.php');

// التأكد من أن المستخدم مسؤول
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // استخدام الحذف الناعم نغير القيمة لـ 1 بدلاً من مسح السطر
    $sql = "UPDATE department SET is_deleted = 1 WHERE department_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_departments.php?msg=deleted");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}
?>