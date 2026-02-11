<?php
// إعدادات الاتصال بقاعدة البيانات
$host = 'localhost';
$db   = 'shifaas_project_data';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // في بيئة الإنتاج، يفضل عدم عرض الخطأ بالتفصيل
     // throw new \PDOException($e->getMessage(), (int)$e->getCode());
     die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>
