<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $code = $_POST['code'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $price = $_POST['price'] ?? '';
    $expiry = $_POST['expiry'] ?? '';
    $category = $_POST['category'] ?? '';

    try {
        // إضافة الدواء لجدول المخزون
        $stmt = $pdo->prepare("INSERT INTO بيانات_المخزون_والصلاحية_ (A, B, D, F) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $code, $expiry, $quantity . " عبوة"]);

        // إضافة السعر لجدول الأسعار
        $stmt2 = $pdo->prepare("INSERT INTO الأدوية_والأسعار (A, B, D) VALUES (?, ?, ?)");
        $stmt2->execute([$name, $category, $price]);

        echo "<script>alert('تم إضافة الدواء بنجاح!'); window.location.href='pharmacist.php';</script>";
    } catch (PDOException $e) {
        die("خطأ في إضافة الدواء: " . $e->getMessage());
    }
} else {
    header("Location: pharmacist.php");
    exit;
}
?>
