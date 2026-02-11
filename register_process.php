<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = $_POST['fullName'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $medicalNumber = $_POST['medicalNumber'] ?? '';
    
    try {
        // ملاحظة: هذا الكود يقوم بإضافة البيانات لجدول بيانات_المريض للمحاكاة
        // في النظام الحقيقي يجب تشفير كلمة المرور واستخدام جدول مستخدمين منفصل
        $stmt = $pdo->prepare("INSERT INTO بيانات_المريض (A, B, E, I, J, K) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $fullName, 
            $medicalNumber ?: rand(1000000, 9999999), // استخدام الرقم الطبي أو رقم عشوائي
            $phone,
            'جديد', // المرض
            date('Y'), // تاريخ التشخيص
            'لا يوجد' // الأدوية
        ]);

        $_SESSION['user_id'] = $medicalNumber;
        $_SESSION['user_name'] = $fullName;
        $_SESSION['user_type'] = 'patient';

        echo "<script>alert('تم إنشاء الحساب بنجاح!'); window.location.href='patient.php';</script>";
    } catch (PDOException $e) {
        die("خطأ في إنشاء الحساب: " . $e->getMessage());
    }
} else {
    header("Location: login.php");
    exit;
}

