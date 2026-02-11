<?php
require_once 'config.php';
session_start();

// للمحاكاة، سنفترض أن المستخدم مزود خدمة (مستشفى)
$_SESSION['user_type'] = 'provider';
$_SESSION['provider_name'] = 'مستشفى الخرطوم التعليمي';

// جلب قائمة المرضى من قاعدة البيانات للمحاكاة
$stmt = $pdo->query("SELECT * FROM بيانات_المريض LIMIT 5");
$patients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة مزود الخدمة | شفاء-إس</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #eef2ff;
            --secondary: #64748b;
            --accent: #06b6d4;
            --bg: #f8fafc;
            --white: #ffffff;
            --text-main: #1e293b;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --radius: 12px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Tajawal', sans-serif; background: var(--bg); color: var(--text-main); display: flex; }

        .sidebar { width: 260px; background: #1e293b; color: white; height: 100vh; position: fixed; padding: 2rem 1rem; }
        .main-content { flex: 1; margin-right: 260px; padding: 2rem; }

        .nav-item { display: flex; align-items: center; gap: 1rem; padding: 1rem; text-decoration: none; color: #94a3b8; border-radius: 10px; transition: 0.3s; margin-bottom: 0.5rem; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; }

        .top-header { background: var(--white); padding: 1.5rem 2rem; border-radius: var(--radius); box-shadow: var(--shadow); margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; }

        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .card { background: var(--white); padding: 1.5rem; border-radius: var(--radius); box-shadow: var(--shadow); }
        
        .patient-table { width: 100%; border-collapse: collapse; background: var(--white); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); }
        .patient-table th { background: #f1f5f9; padding: 1rem; text-align: right; font-size: 0.9rem; color: var(--secondary); }
        .patient-table td { padding: 1rem; border-bottom: 1px solid #f1f5f9; }

        .btn { padding: 0.6rem 1.2rem; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-family: inherit; }
        .btn-primary { background: var(--primary); color: white; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <h2 style="color: white; margin-bottom: 2rem; text-align: center;">شفاء-إس</h2>
        <nav>
            <a href="#" class="nav-item active"><i class="fas fa-users"></i> إدارة المرضى</a>
            <a href="#" class="nav-item"><i class="fas fa-calendar-alt"></i> المواعيد</a>
            <a href="#" class="nav-item"><i class="fas fa-file-medical"></i> التقارير الطبية</a>
            <a href="#" class="nav-item"><i class="fas fa-hospital"></i> إحصائيات المركز</a>
            <a href="logout.php" class="nav-item" style="margin-top: 5rem; color: #f87171;"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div>
                <h1 style="font-size: 1.5rem;"><?php echo $_SESSION['provider_name']; ?></h1>
                <p style="color: var(--secondary); font-size: 0.9rem;">لوحة إدارة مزود الخدمة</p>
            </div>
            <button class="btn btn-primary"><i class="fas fa-plus"></i> إضافة مريض جديد</button>
        </header>

        <div class="grid">
            <div class="card">
                <p style="color: var(--secondary);">إجمالي المرضى</p>
                <h2 style="font-size: 2rem;">1,240</h2>
            </div>
            <div class="card">
                <p style="color: var(--secondary);">حالات الطوارئ اليوم</p>
                <h2 style="font-size: 2rem; color: #ef4444;">12</h2>
            </div>
            <div class="card">
                <p style="color: var(--secondary);">المواعيد المكتملة</p>
                <h2 style="font-size: 2rem; color: #10b981;">45</h2>
            </div>
        </div>

        <div class="card" style="padding: 0;">
            <div style="padding: 1.5rem; border-bottom: 1px solid #f1f5f9;">
                <h3 style="font-size: 1.1rem;">آخر المرضى المسجلين</h3>
            </div>
            <table class="patient-table">
                <thead>
                    <tr>
                        <th>اسم المريض</th>
                        <th>الرقم الوطني</th>
                        <th>الحالة</th>
                        <th>آخر زيارة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($patients as $p): ?>
                    <tr>
                        <td style="font-weight: 600;"><?php echo htmlspecialchars($p['A']); ?></td>
                        <td><?php echo htmlspecialchars($p['B']); ?></td>
                        <td><span style="padding: 0.3rem 0.7rem; background: #dcfce7; color: #166534; border-radius: 20px; font-size: 0.8rem;">مستقر</span></td>
                        <td><?php echo date('Y-m-d'); ?></td>
                        <td><button class="btn" style="background: #f1f5f9; font-size: 0.8rem;">عرض الملف</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
