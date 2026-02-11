<?php
require_once "db.php";   // الاتصال

$stmt = $pdo->query("SELECT * FROM `بيانات_المخزون_والصلاحية_(medic`");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table border="1">
    <tr>
        <th>اسم الدواء</th>
        <th>رقم التشغيلة</th>
        <th>تاريخ التصنيع</th>
        <th>تاريخ الصلاحية</th>
        <th>ظروف التخزين</th>
        <th>الكمية</th>
    </tr>

    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= $row['A'] ?></td>
        <td><?= $row['B'] ?></td>
        <td><?= $row['C'] ?></td>
        <td><?= $row['D'] ?></td>
        <td><?= $row['E'] ?></td>
        <td><?= $row['F'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الصيدلي | شفاء-إس</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0891b2;
            --primary-dark: #164e63;
            --primary-light: #ecfeff;
            --secondary: #64748b;
            --accent: #10b981;
            --danger: #ef4444;
            --bg: #f8fafc;
            --white: #ffffff;
            --text-main: #1e293b;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --radius: 16px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Tajawal', sans-serif; background: var(--bg); color: var(--text-main); }

        .container { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 280px; background: var(--white); border-left: 1px solid #e2e8f0; display: flex; flex-direction: column; position: fixed; height: 100vh; }
        .sidebar-header { padding: 2rem; text-align: center; border-bottom: 1px solid #f1f5f9; }
        .sidebar-header img { height: 45px; }
        .nav-menu { padding: 1.5rem; flex: 1; }
        .nav-item { display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1.2rem; text-decoration: none; color: var(--secondary); border-radius: var(--radius); transition: 0.3s; margin-bottom: 0.5rem; font-weight: 500; }
        .nav-item:hover, .nav-item.active { background: var(--primary-light); color: var(--primary); }

        /* Main Content */
        .main-content { flex: 1; margin-right: 280px; padding: 2rem; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; background: var(--white); padding: 1rem 2rem; border-radius: var(--radius); box-shadow: var(--shadow); }
        .pharmacy-info { display: flex; align-items: center; gap: 1rem; }
        .pharmacy-logo { width: 45px; height: 45px; background: var(--primary); color: var(--white); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }

        /* Dashboard Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: var(--white); padding: 1.5rem; border-radius: var(--radius); box-shadow: var(--shadow); border-right: 4px solid var(--primary); }
        .stat-card h3 { font-size: 1.8rem; font-weight: 800; margin-bottom: 0.2rem; }
        .stat-card p { color: var(--secondary); font-size: 0.9rem; }

        /* Tables */
        .card { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.5rem; margin-bottom: 2rem; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .card-title { font-weight: 700; font-size: 1.2rem; display: flex; align-items: center; gap: 0.8rem; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: right; padding: 1rem; background: #f8fafc; color: var(--secondary); font-weight: 600; font-size: 0.9rem; }
        td { padding: 1rem; border-bottom: 1px solid #f1f5f9; font-size: 0.95rem; }
        tr:hover { background: #fcfdfe; }

        .badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #991b1b; }

        .btn { padding: 0.6rem 1.2rem; border-radius: 10px; border: none; cursor: pointer; font-family: inherit; font-weight: 600; transition: 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-primary { background: var(--primary); color: var(--white); }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { border: 1px solid #e2e8f0; background: var(--white); color: var(--secondary); }
        .btn-outline:hover { background: #f8fafc; }

        @media (max-width: 1024px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-header"><img src="assets/shifaa-logo.png" alt="شفاء-إس"></div>
            <nav class="nav-menu">
                <a href="#" class="nav-item active"><i class="fas fa-th-large"></i> لوحة التحكم</a>
                <a href="#" class="nav-item"><i class="fas fa-boxes"></i> المخزون</a>
                <a href="#" class="nav-item"><i class="fas fa-file-invoice"></i> الوصفات</a>
                <a href="#" class="nav-item"><i class="fas fa-chart-bar"></i> التقارير</a>
                <a href="#" class="nav-item"><i class="fas fa-cog"></i> الإعدادات</a>
            </nav>
            <div style="padding: 1.5rem; border-top: 1px solid #f1f5f9;">
                <a href="logout.php" class="nav-item" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <div class="pharmacy-info">
                    <div class="pharmacy-logo"><i class="fas fa-hospital"></i></div>
                    <div>
                        <h2 style="font-size: 1.1rem;">صيدلية الأمل المركزية</h2>
                        <p style="font-size: 0.8rem; color: var(--secondary);">مفتوح الآن • الخرطوم، السودان</p>
                    </div>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button class="btn btn-outline"><i class="fas fa-bell"></i></button>
                    <button class="btn btn-primary"><i class="fas fa-plus"></i> إضافة دواء</button>
                </div>
            </header>

            <section class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo count($inventory); ?></h3>
                    <p>إجمالي الأدوية</p>
                </div>
                <div class="stat-card" style="border-color: var(--danger);">
                    <h3><?php echo count($expired); ?></h3>
                    <p>أدوية منتهية/قريبة</p>
                </div>
                <div class="stat-card" style="border-color: var(--accent);">
                    <h3>124</h3>
                    <p>وصفات اليوم</p>
                </div>
                <div class="stat-card" style="border-color: var(--secondary);">
                    <h3>85%</h3>
                    <p>معدل التوفر</p>
                </div>
            </section>

            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fas fa-clipboard-list" style="color: var(--primary);"></i> مراجعة المخزون والأسعار</div>
                    <button class="btn btn-outline btn-sm">تصدير PDF</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>اسم الدواء</th>
                            <th>الفئة</th>
                            <th>التركيز</th>
                            <th>السعر الرسمي</th>
                            <th>الكمية</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($prices as $index => $price): 
                            $stock_item = $inventory[$index] ?? ['F' => '0'];
                        ?>
                        <tr>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($price['A']); ?></td>
                            <td><?php echo htmlspecialchars($price['B']); ?></td>
                            <td><?php echo htmlspecialchars($price['C']); ?></td>
                            <td style="color: var(--primary); font-weight: 700;"><?php echo htmlspecialchars($price['D']); ?> SDG</td>
                            <td><?php echo htmlspecialchars($stock_item['F']); ?></td>
                            <td><span class="badge badge-success">متوفر</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
