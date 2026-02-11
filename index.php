<?php
require_once 'config.php';
session_start();

// معالجة إرسال نموذج التواصل
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_message'])) {
    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $subject = clean_input($_POST['subject']);
    $message = clean_input($_POST['message']);
    
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$name, $email, $subject, $message])) {
        $msg = "تم إرسال رسالتك بنجاح، سنقوم بالرد عليك قريباً.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شفاء-إس | المنصة الوطنية الموحدة</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #00695c; --secondary: #004d40; --accent: #26a69a; --bg: #f4f7f6; --white: #ffffff; }
        * { margin: 0; padding: 0; box-sizing: border-box; scroll-behavior: smooth; }
        body { font-family: 'Tajawal', sans-serif; background: var(--bg); color: #333; }
        
        /* Header */
        header { background: var(--white); padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .logo img { height: 50px; }
        .nav-links { display: flex; gap: 2rem; list-style: none; }
        .nav-links a { text-decoration: none; color: #555; font-weight: 600; transition: 0.3s; }
        .nav-links a:hover { color: var(--primary); }
        .btn-login { background: var(--primary); color: white; padding: 0.6rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 700; }

        /* Hero Section */
        .hero { padding: 6rem 5%; display: flex; align-items: center; justify-content: space-between; background: linear-gradient(135deg, #e0f2f1 0%, #ffffff 100%); }
        .hero-text h1 { font-size: 3.5rem; font-weight: 900; color: var(--secondary); margin-bottom: 1.5rem; }
        .hero-text p { font-size: 1.2rem; color: #666; margin-bottom: 2.5rem; max-width: 600px; }
        .hero-image img { width: 450px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.1)); }

        /* Portals Section */
        .section { padding: 6rem 5%; }
        .section-title { text-align: center; margin-bottom: 4rem; }
        .section-title h2 { font-size: 2.5rem; color: var(--secondary); margin-bottom: 1rem; }
        .portal-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; }
        .portal-card { background: white; padding: 3rem 2rem; border-radius: 20px; text-align: center; transition: 0.3s; text-decoration: none; color: inherit; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .portal-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .portal-card i { font-size: 3.5rem; color: var(--primary); margin-bottom: 1.5rem; }

        /* Features Section */
        .features { background: var(--white); }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; }
        .feature-item { display: flex; gap: 1.5rem; }
        .feature-icon { width: 60px; height: 60px; background: #e0f2f1; color: var(--primary); border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }

        /* Contact Section */
        .contact-container { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; }
        .contact-form { background: white; padding: 3rem; border-radius: 25px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 1.5rem; }
        .form-group input, .form-group textarea { width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 10px; font-family: inherit; }
        .btn-submit { background: var(--primary); color: white; border: none; padding: 1rem 2rem; border-radius: 10px; cursor: pointer; width: 100%; font-weight: 700; }

        footer { background: var(--secondary); color: white; padding: 4rem 5%; text-align: center; }
    </style>
</head>
<body>
    <header>
        <div class="logo"><img src="assets/shifaa-logo.png" alt="شفاء-إس"></div>
        <nav>
            <ul class="nav-links">
                <li><a href="#home">الرئيسية</a></li>
                <li><a href="#portals">البوابات</a></li>
                <li><a href="#features">الميزات</a></li>
                <li><a href="#about">عن المنصة</a></li>
                <li><a href="#contact">تواصل معنا</a></li>
            </ul>
        </nav>
        <a href="login.php" class="btn-login">دخول النظام</a>
    </header>

    <section class="hero" id="home">
        <div class="hero-text">
            <h1>رعاية صحية <span>أذكى</span> لكل مواطن</h1>
            <p>منصة شفاء-إس تربط المرضى بمزودي الخدمة والصيادلة في نظام رقمي واحد لضمان وصول الدواء والرعاية الصحية بكل شفافية وأمان.</p>
            <a href="login.php" class="btn-login" style="padding: 1.2rem 3rem; font-size: 1.1rem;">ابدأ الآن</a>
        </div>
        <div class="hero-image">
            <img src="assets/shifaa-logo.png" alt="Healthcare">
        </div>
    </section>

    <section class="section" id="portals">
        <div class="section-title">
            <h2>بوابات الوصول</h2>
            <p>اختر البوابة المناسبة لنوع حسابك</p>
        </div>
        <div class="portal-grid">
            <a href="patient.php" class="portal-card">
                <i class="fas fa-user-injured"></i>
                <h3>بوابة المريض</h3>
                <p>تابع حالتك الصحية وأدويتك ومواعيدك.</p>
            </a>
            <a href="pharmacist.php" class="portal-card">
                <i class="fas fa-pills"></i>
                <h3>بوابة الصيدلي</h3>
                <p>إدارة المخزون وصرف الوصفات الطبية.</p>
            </a>
            <a href="donor.php" class="portal-card">
                <i class="fas fa-hand-holding-heart"></i>
                <h3>بوابة المتبرع</h3>
                <p>ساهم في دعم المشاريع الصحية الوطنية.</p>
            </a>
            <a href="provider.php" class="portal-card">
                <i class="fas fa-hospital"></i>
                <h3>مزودي الخدمة</h3>
                <p>للمستشفيات والمراكز الطبية المتخصصة.</p>
            </a>
        </div>
    </section>

    <section class="section features" id="features">
        <div class="section-title">
            <h2>ميزات المنصة</h2>
            <p>ما الذي يجعل شفاء-إس متميزة؟</p>
        </div>
        <div class="feature-grid">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-file-medical"></i></div>
                <div>
                    <h3>سجل طبي موحد</h3>
                    <p>وصول سريع لتاريخك الطبي من أي مكان وفي أي وقت.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-bell"></i></div>
                <div>
                    <h3>تنبيهات ذكية</h3>
                    <p>تذكير بمواعيد الأدوية والمراجعات الطبية القادمة.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <div>
                    <h3>أمان البيانات</h3>
                    <p>تشفير كامل لكافة بياناتك الصحية والخصوصية التامة.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="about">
        <div class="contact-container">
            <div>
                <h2 style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 1.5rem;">عن منصة شفاء-إس</h2>
                <p style="font-size: 1.1rem; color: #666; line-height: 1.8;">شفاء-إس هي مبادرة وطنية تهدف إلى رقمنة القطاع الصحي في السودان. نحن نؤمن بأن التكنولوجيا هي المفتاح لتحسين جودة الحياة وتسهيل الوصول للخدمات الصحية الأساسية لكافة المواطنين.</p>
                <div style="margin-top: 2rem;">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <i class="fas fa-check-circle" style="color: var(--accent);"></i>
                        <span>ربط أكثر من 500 مستشفى ومركز صحي.</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="fas fa-check-circle" style="color: var(--accent);"></i>
                        <span>نظام تتبع الدواء لضمان عدم التلاعب.</span>
                    </div>
                </div>
            </div>
            <div id="contact">
                <div class="contact-form">
                    <h3 style="margin-bottom: 1.5rem;">تواصل معنا</h3>
                    <?php if($msg) echo "<p style='color: green; margin-bottom: 1rem;'>$msg</p>"; ?>
                    <form method="POST">
                        <div class="form-group"><input type="text" name="name" placeholder="الاسم الكامل" required></div>
                        <div class="form-group"><input type="email" name="email" placeholder="البريد الإلكتروني" required></div>
                        <div class="form-group"><input type="text" name="subject" placeholder="الموضوع" required></div>
                        <div class="form-group"><textarea name="message" rows="4" placeholder="رسالتك هنا..." required></textarea></div>
                        <button type="submit" name="send_message" class="btn-submit">إرسال الرسالة</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2026 منصة شفاء-إس. جميع الحقوق محفوظة.</p>
    </footer>
</body>
</html>