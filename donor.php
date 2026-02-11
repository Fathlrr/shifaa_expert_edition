<?php
require_once 'config.php';
session_start();

// للمحاكاة، سنفترض أن المستخدم متبرع
$_SESSION['user_type'] = 'donor';
$_SESSION['user_name'] = 'فاعل خير';

// جلب إحصائيات عامة للمحاكاة
$total_donations = "150,000";
$beneficiaries = "450";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة المتبرع | شفاء-إس</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #ec4899;
            --primary-dark: #be185d;
            --primary-light: #fdf2f8;
            --secondary: #64748b;
            --accent: #8b5cf6;
            --bg: #fdfaff;
            --white: #ffffff;
            --text-main: #1e293b;
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --radius: 20px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Tajawal', sans-serif; background: var(--bg); color: var(--text-main); }

        .sidebar { width: 280px; background: var(--white); border-left: 1px solid #f1f5f9; position: fixed; height: 100vh; padding: 2rem; display: flex; flex-direction: column; }
        .main-content { margin-right: 280px; padding: 3rem; }

        .nav-item { display: flex; align-items: center; gap: 1rem; padding: 1rem; text-decoration: none; color: var(--secondary); border-radius: 15px; transition: 0.3s; margin-bottom: 0.5rem; }
        .nav-item:hover, .nav-item.active { background: var(--primary-light); color: var(--primary); }

        .hero-card { background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%); color: var(--white); padding: 3rem; border-radius: var(--radius); margin-bottom: 2rem; position: relative; overflow: hidden; }
        .hero-card h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        .hero-card p { opacity: 0.9; font-size: 1.1rem; max-width: 600px; }

        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 3rem; }
        .stat-box { background: var(--white); padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow); text-align: center; }
        .stat-box i { font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem; }
        .stat-box h2 { font-size: 2rem; font-weight: 800; }

        .project-card { background: var(--white); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); transition: 0.3s; }
        .project-card:hover { transform: translateY(-10px); }
        .project-img { height: 150px; background: #eee; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #ccc; }
        .project-body { padding: 1.5rem; }
        .progress-bar { height: 10px; background: #f1f5f9; border-radius: 5px; margin: 1rem 0; overflow: hidden; }
        .progress-fill { height: 100%; background: var(--primary); border-radius: 5px; }

        .btn { background: var(--primary); color: var(--white); padding: 0.8rem 2rem; border-radius: 12px; border: none; font-weight: 700; cursor: pointer; font-family: inherit; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <img src="assets/shifaa-logo.png" alt="شفاء-إس" style="height: 50px; margin-bottom: 3rem;">
        <nav>
            <a href="#" class="nav-item active"><i class="fas fa-heart"></i> تبرعاتي</a>
            <a href="#" class="nav-item"><i class="fas fa-hand-holding-medical"></i> مشاريع صحية</a>
            <a href="#" class="nav-item"><i class="fas fa-history"></i> السجل</a>
            <a href="logout.php" class="nav-item" style="margin-top: 2rem; color: #ef4444;"><i class="fas fa-sign-out-alt"></i> خروج</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="hero-card">
            <h1>شكراً لعطائك، <?php echo $_SESSION['user_name']; ?></h1>
            <p>مساهماتك تساعد في توفير الدواء والرعاية الصحية لآلاف المحتاجين في السودان. أنت تصنع الفرق اليوم.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-box">
                <i class="fas fa-coins"></i>
                <h2><?php echo $total_donations; ?></h2>
                <p>إجمالي التبرعات (SDG)</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-users"></i>
                <h2><?php echo $beneficiaries; ?></h2>
                <p>مريض تم مساعدته</p>
            </div>
            <div class="stat-box">
                <i class="fas fa-pills"></i>
                <h2>1,200</h2>
                <p>وصفة طبية ممولة</p>
            </div>
        </div>

        <h2 style="margin-bottom: 2rem;">مشاريع تحتاج دعمك</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div class="project-card">
                <div class="project-img" style="background: #fdf2f8; color: #ec4899;"><i class="fas fa-baby"></i></div>
                <div class="project-body">
                    <h3>توفير أنسولين للأطفال</h3>
                    <p style="color: var(--secondary); font-size: 0.9rem; margin: 0.5rem 0;">توفير جرعات الأنسولين لـ 100 طفل مصاب بالسكري.</p>
                    <div class="progress-bar"><div class="progress-fill" style="width: 75%;"></div></div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem; font-weight: 600;">
                        <span>تم جمع: 75%</span>
                        <span>المتبقي: 25,000 SDG</span>
                    </div>
                    <button class="btn" style="width: 100%; margin-top: 1.5rem;">تبرع الآن</button>
                </div>
            </div>
            <div class="project-card">
                <div class="project-img" style="background: #f5f3ff; color: #8b5cf6;"><i class="fas fa-hospital-symbol"></i></div>
                <div class="project-body">
                    <h3>دعم مراكز غسيل الكلى</h3>
                    <p style="color: var(--secondary); font-size: 0.9rem; margin: 0.5rem 0;">توفير المستهلكات الطبية لمراكز الغسيل في الولايات.</p>
                    <div class="progress-bar"><div class="progress-fill" style="width: 40%;"></div></div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem; font-weight: 600;">
                        <span>تم جمع: 40%</span>
                        <span>المتبقي: 120,000 SDG</span>
                    </div>
                    <button class="btn" style="width: 100%; margin-top: 1.5rem; background: var(--accent);">تبرع الآن</button>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
