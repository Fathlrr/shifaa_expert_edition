<?php
require_once 'config.php';
session_start();

// التحقق من تسجيل الدخول (للمحاكاة سنأخذ أول مريض إذا لم يوجد جلسة)
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'patient') {
    $stmt = $pdo->query("SELECT * FROM بيانات_المريض LIMIT 1");
    $patient = $stmt->fetch();
    if ($patient) {
        $_SESSION['user_id'] = $patient['B'];
        $_SESSION['user_name'] = $patient['A'];
        $_SESSION['user_type'] = 'patient';
    } else {
        header("Location: login.php");
        exit;
    }
} else {
    $stmt = $pdo->prepare("SELECT * FROM بيانات_المريض WHERE B = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $patient = $stmt->fetch();
}

$stmt_extra = $pdo->prepare("SELECT * FROM بيانات_المريض_جديد WHERE A = ? OR A = 'SH-001' LIMIT 1");
$stmt_extra->execute([$_SESSION['user_id']]);
$extra_info = $stmt_extra->fetch();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة المريض | <?php echo htmlspecialchars($patient['A']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #eff6ff;
            --secondary: #64748b;
            --accent: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --bg: #f1f5f9;
            --white: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --sidebar-width: 280px;
            --radius: 16px;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Tajawal', sans-serif; background: var(--bg); color: var(--text-main); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--white);
            border-left: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-header { padding: 2rem; text-align: center; border-bottom: 1px solid #f1f5f9; }
        .sidebar-header img { height: 45px; }

        .user-info { padding: 2rem; text-align: center; }
        .user-avatar { width: 80px; height: 80px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1rem; border: 3px solid var(--white); box-shadow: var(--shadow); }
        .user-name { font-weight: 700; font-size: 1.1rem; margin-bottom: 0.2rem; }
        .user-id { font-size: 0.85rem; color: var(--text-muted); }

        .nav-menu { flex: 1; padding: 1rem; }
        .nav-item { display: flex; align-items: center; gap: 1rem; padding: 0.8rem 1.2rem; text-decoration: none; color: var(--text-muted); border-radius: var(--radius); transition: all 0.3s; margin-bottom: 0.5rem; font-weight: 500; }
        .nav-item:hover, .nav-item.active { background: var(--primary-light); color: var(--primary); }
        .nav-item i { font-size: 1.2rem; width: 24px; text-align: center; }

        .logout-btn { margin-top: auto; padding: 1rem; border-top: 1px solid #f1f5f9; }

        /* Main Content */
        .main-content { flex: 1; margin-right: var(--sidebar-width); padding: 2rem; }

        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-title h1 { font-size: 1.8rem; font-weight: 800; }
        .page-title p { color: var(--text-muted); font-size: 0.9rem; }

        .top-actions { display: flex; gap: 1rem; align-items: center; }
        .search-box { background: var(--white); padding: 0.6rem 1.2rem; border-radius: 12px; display: flex; align-items: center; gap: 0.8rem; box-shadow: var(--shadow); width: 300px; }
        .search-box input { border: none; outline: none; width: 100%; font-family: inherit; }

        /* Dashboard Grid */
        .dashboard-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: var(--white); padding: 1.5rem; border-radius: var(--radius); box-shadow: var(--shadow); display: flex; align-items: center; gap: 1.2rem; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        .icon-blue { background: #dbeafe; color: #2563eb; }
        .icon-green { background: #d1fae5; color: #10b981; }
        .icon-orange { background: #ffedd5; color: #f59e0b; }
        .icon-red { background: #fee2e2; color: #ef4444; }
        .stat-info h3 { font-size: 1.5rem; font-weight: 800; }
        .stat-info p { font-size: 0.85rem; color: var(--text-muted); }

        /* Content Sections */
        .content-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
        .card { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.5rem; margin-bottom: 1.5rem; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9; }
        .card-title { font-weight: 700; font-size: 1.1rem; display: flex; align-items: center; gap: 0.8rem; }

        /* Medicine List */
        .med-list { list-style: none; }
        .med-item { display: flex; align-items: center; justify-content: space-between; padding: 1rem; border-radius: 12px; background: #f8fafc; margin-bottom: 0.8rem; border: 1px solid #f1f5f9; }
        .med-info { display: flex; align-items: center; gap: 1rem; }
        .med-icon { width: 40px; height: 40px; background: var(--white); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary); box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .med-name { font-weight: 600; }
        .med-dosage { font-size: 0.8rem; color: var(--text-muted); }
        .med-status { font-size: 0.75rem; padding: 0.3rem 0.8rem; border-radius: 20px; background: #d1fae5; color: #065f46; font-weight: 600; }

        /* AI Assistant Chat */
        .chat-container { height: 350px; display: flex; flex-direction: column; }
        .chat-messages { flex: 1; overflow-y: auto; padding: 1rem; display: flex; flex-direction: column; gap: 1rem; }
        .msg { max-width: 80%; padding: 0.8rem 1.2rem; border-radius: 15px; font-size: 0.9rem; line-height: 1.5; }
        .msg-ai { background: var(--primary-light); color: var(--primary); align-self: flex-start; border-bottom-right-radius: 2px; }
        .msg-user { background: var(--primary); color: var(--white); align-self: flex-end; border-bottom-left-radius: 2px; }
        .chat-input { display: flex; gap: 0.5rem; padding-top: 1rem; border-top: 1px solid #f1f5f9; }
        .chat-input input { flex: 1; border: 1px solid #e2e8f0; padding: 0.8rem 1.2rem; border-radius: 10px; outline: none; font-family: inherit; }
        .chat-input button { background: var(--primary); color: var(--white); border: none; width: 45px; border-radius: 10px; cursor: pointer; transition: 0.3s; }
        .chat-input button:hover { background: var(--primary-dark); }

        @media (max-width: 1024px) {
            .dashboard-grid { grid-template-columns: repeat(2, 1fr); }
            .content-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <img src="assets/shifaa-logo.png" alt="شفاء-إس">
        </div>
        <div class="user-info">
            <div class="user-avatar"><i class="fas fa-user"></i></div>
            <div class="user-name"><?php echo htmlspecialchars($patient['A']); ?></div>
            <div class="user-id">رقم الملف: <?php echo htmlspecialchars($patient['B']); ?></div>
        </div>
        <nav class="nav-menu">
            <a href="#" class="nav-item active"><i class="fas fa-th-large"></i> الرئيسية</a>
            <a href="#" class="nav-item"><i class="fas fa-file-medical"></i> ملفي الصحي</a>
            <a href="#" class="nav-item"><i class="fas fa-pills"></i> أدويتي</a>
            <a href="#" class="nav-item"><i class="fas fa-calendar-alt"></i> المواعيد</a>
            <a href="#" class="nav-item"><i class="fas fa-bell"></i> التنبيهات</a>
            <a href="#" class="nav-item"><i class="fas fa-cog"></i> الإعدادات</a>
        </nav>
        <div class="logout-btn">
            <a href="logout.php" class="nav-item" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <div class="page-title">
                <h1>لوحة التحكم</h1>
                <p>مرحباً بك مجدداً، نتمنى لك يوماً صحياً سعيداً.</p>
            </div>
            <div class="top-actions">
                <div class="search-box">
                    <i class="fas fa-search" style="color: var(--text-muted);"></i>
                    <input type="text" placeholder="ابحث عن دواء أو طبيب...">
                </div>
                <button style="background: var(--white); border: none; width: 45px; height: 45px; border-radius: 12px; box-shadow: var(--shadow); cursor: pointer; position: relative;">
                    <i class="fas fa-bell" style="color: var(--text-muted);"></i>
                    <span style="position: absolute; top: 10px; right: 10px; width: 8px; height: 8px; background: var(--danger); border-radius: 50%; border: 2px solid var(--white);"></span>
                </button>
            </div>
        </header>

        <section class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fas fa-pills"></i></div>
                <div class="stat-info">
                    <h3><?php echo count(explode(',', $patient['K'])); ?></h3>
                    <p>أدوية نشطة</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fas fa-heartbeat"></i></div>
                <div class="stat-info">
                    <h3><?php echo isset($extra_info['J']) ? str_replace('?', '', $extra_info['J']) : 'مستقر'; ?></h3>
                    <p>الحالة الصحية</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-orange"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-info">
                    <h3>2</h3>
                    <p>مواعيد قادمة</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-red"><i class="fas fa-hospital"></i></div>
                <div class="stat-info">
                    <h3>12 كم</h3>
                    <p>أقرب طوارئ</p>
                </div>
            </div>
        </section>

        <div class="content-grid">
            <div class="left-column">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><i class="fas fa-prescription-bottle-alt" style="color: var(--primary);"></i> الأدوية الحالية</div>
                        <a href="#" style="font-size: 0.85rem; color: var(--primary); text-decoration: none; font-weight: 600;">عرض الكل</a>
                    </div>
                    <ul class="med-list">
                        <?php 
                        $meds = explode(',', $patient['K']);
                        foreach($meds as $med): 
                        ?>
                        <li class="med-item">
                            <div class="med-info">
                                <div class="med-icon"><i class="fas fa-capsules"></i></div>
                                <div>
                                    <div class="med-name"><?php echo htmlspecialchars(trim($med)); ?></div>
                                    <div class="med-dosage">حسب الوصفة الطبية المعتمدة</div>
                                </div>
                            </div>
                            <span class="med-status">نشط</span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><i class="fas fa-chart-line" style="color: var(--accent);"></i> آخر القياسات الحيوية</div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div style="background: #f0fdf4; padding: 1.5rem; border-radius: 12px; text-align: center;">
                            <p style="color: #166534; font-size: 0.85rem; margin-bottom: 0.5rem;">ضغط الدم</p>
                            <h2 style="color: #166534;"><?php echo isset($extra_info['G']) ? htmlspecialchars($extra_info['G']) : '--/--'; ?></h2>
                        </div>
                        <div style="background: #eff6ff; padding: 1.5rem; border-radius: 12px; text-align: center;">
                            <p style="color: #1e40af; font-size: 0.85rem; margin-bottom: 0.5rem;">مستوى السكر</p>
                            <h2 style="color: #1e40af;"><?php echo isset($extra_info['F']) ? htmlspecialchars($extra_info['F']) : '--'; ?> <small style="font-size: 0.8rem;">mg/dL</small></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="right-column">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title"><i class="fas fa-robot" style="color: var(--primary);"></i> المساعد الذكي</div>
                    </div>
                    <div class="chat-container">
                        <div class="chat-messages">
                            <div class="msg msg-ai">مرحباً <?php echo htmlspecialchars($patient['A']); ?>، أنا مساعدك الصحي الذكي. كيف يمكنني مساعدتك اليوم؟</div>
                            <div class="msg msg-user">أشعر بصداع خفيف منذ الصباح.</div>
                            <div class="msg msg-ai">هل الصداع مصحوب بزغللة في العين أو دوار؟ يرجى شرب كمية كافية من الماء وقياس ضغط الدم إذا استمر الألم.</div>
                        </div>
                        <div class="chat-input">
                            <input type="text" placeholder="اكتب استفسارك هنا...">
                            <button><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </div>
                </div>

                <div class="card" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: var(--white);">
                    <h3 style="margin-bottom: 1rem;">نصيحة اليوم</h3>
                    <p style="font-size: 0.9rem; opacity: 0.9; line-height: 1.6;">شرب 8 أكواب من الماء يومياً يساعد في تحسين وظائف الكلى والحفاظ على نضارة البشرة ونشاط الجسم.</p>
                    <button style="margin-top: 1.5rem; background: rgba(255,255,255,0.2); border: none; color: var(--white); padding: 0.6rem 1rem; border-radius: 8px; cursor: pointer; font-family: inherit; font-weight: 600;">المزيد من النصائح</button>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
