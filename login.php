<?php
require_once 'config.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $userType = $_POST['userType'];

        // ملاحظة: قاعدة البيانات الحالية لا تحتوي على جدول مستخدمين (users) تقليدي
        // سنقوم بمحاكاة تسجيل الدخول أو البحث في جدول بيانات_المريض إذا كان النوع مريض
        
        if ($userType == 'patient') {
            // البحث عن المريض بالبريد الإلكتروني (بافتراض وجود حقل بريد أو استخدام الرقم الوطني كمحاكاة)
            // بما أن الجدول الحالي 'بيانات_المريض' لا يحتوي على كلمة مرور، سنسمح بالدخول لأي مستخدم موجود للمحاكاة
            $stmt = $pdo->prepare("SELECT * FROM بيانات_المريض WHERE E = ?");
            $stmt->execute([$email]); // هنا نستخدم الهاتف كمحاكاة للمعرف
            $user = $stmt->fetch();

            if ($user) {
                $_SESSION['user_id'] = $user['B']; // الرقم الوطني
                $_SESSION['user_name'] = $user['A']; // الاسم
                $_SESSION['user_type'] = 'patient';
                header("Location: patient.php");
                exit;
            } else {
                $error = "بيانات الدخول غير صحيحة أو المستخدم غير موجود.";
            }
        } else if ($userType == 'pharmacist') {
            // توجيه للصيدلي
            $_SESSION['user_type'] = 'pharmacist';
            header("Location: pharmacist.php");
            exit;
        } else {
            $error = "نوع الحساب هذا غير مدعوم حالياً في العرض التجريبي.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شفاء-إس | تسجيل الدخول</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="info-section">
            <h1>شفاء-إس</h1>
            <p>المنصة الوطنية الموحدة للسجلات الصحية الإلكترونية في السودان، تربط المرضى بالمستشفيات والجهات المانحة لضمان استمرارية الرعاية الصحية في جميع الظروف.</p>
            
            <ul class="features-list">
                <li><i class="fas fa-check-circle"></i> سجل طبي إلكتروني موحد لكل مواطن</li>
                <li><i class="fas fa-check-circle"></i> توجيه ذكي لأقرب نقطة رعاية صحية</li>
                <li><i class="fas fa-check-circle"></i> نظام فرز طبي آلي لحالات الطوارئ</li>
                <li><i class="fas fa-check-circle"></i> تتبع الأدوية من المصنع إلى المريض</li>
                <li><i class="fas fa-check-circle"></i> شفافية كاملة في توزيع المساعدات الطبية</li>
            </ul>
        </div>
        
        <div class="form-section">
            <div class="logo">
                <img src="assets/shifaa-logo.png" alt="شفاء-إس" class="site-logo">
            </div>
            
            <div class="form-toggle">
                <div class="toggle-option active" data-form="login">تسجيل الدخول</div>
                <div class="toggle-option" data-form="register">إنشاء حساب</div>
            </div>
            
            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #dc2626; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <!-- نموذج تسجيل الدخول (الافتراضي) -->
            <div class="form-container">
                <div class="form-content active" id="loginForm">
                    <h2 class="form-title">تسجيل الدخول إلى حسابك</h2>
                    <p class="form-subtitle">أدخل بيانات الدخول الخاصة بك للوصول إلى خدمات المنصة</p>
                    
                    <form id="loginFormSubmit" method="POST" action="login.php">
                        <input type="hidden" name="login" value="1">
                        <div class="form-group">
                            <label for="loginEmail">البريد الإلكتروني / الهاتف</label>
                            <input type="text" name="email" id="loginEmail" placeholder="example@example.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="loginPassword">كلمة المرور</label>
                            <input type="password" name="password" id="loginPassword" placeholder="أدخل كلمة المرور" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="userTypeLogin">نوع الحساب</label>
                            <select name="userType" id="userTypeLogin" required>
                                <option value="">اختر نوع الحساب</option>
                                <option value="patient">مريض</option>
                                <option value="pharmacist">صيدلي</option>
                                <option value="donor">متبرع</option>
                                <option value="provider">مزود خدمة</option>
                            </select>
                        </div>
                        
                        <div class="forgot-password">
                            <a href="#" id="forgotPassword">نسيت كلمة المرور؟</a>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
                    </form>
                </div>
                
                <!-- نموذج إنشاء حساب -->
                <div class="form-content" id="registerForm">
                    <h2 class="form-title">إنشاء حساب جديد</h2>
                    <p class="form-subtitle">انضم إلى منصة شفاء-إس وكن جزءًا من النظام الصحي الرقمي</p>
                    
                    <div class="user-type-selector">
                        <div class="user-type active" data-type="patient">
                            <i class="fas fa-user-injured"></i>
                            <span>مريض</span>
                        </div>
                        <div class="user-type" data-type="pharmacist">
                            <i class="fas fa-prescription-bottle-alt"></i>
                            <span>صيدلي</span>
                        </div>
                        <div class="user-type" data-type="donor">
                            <i class="fas fa-hand-holding-heart"></i>
                            <span>متبرع</span>
                        </div>
                        <div class="user-type" data-type="provider">
                            <i class="fas fa-hospital"></i>
                            <span>مزود خدمة</span>
                        </div>
                    </div>
                    
                    <form id="registerFormSubmit" method="POST" action="register_process.php">
                        <div class="form-group">
                            <label for="fullName">الاسم الكامل</label>
                            <input type="text" name="fullName" id="fullName" placeholder="أدخل اسمك الكامل" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">البريد الإلكتروني</label>
                            <input type="email" name="email" id="email" placeholder="example@example.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">رقم الهاتف</label>
                            <input type="tel" name="phone" id="phone" placeholder="09XXXXXXXX" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">كلمة المرور</label>
                            <input type="password" name="password" id="password" placeholder="أدخل كلمة مرور قوية" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmPassword">تأكيد كلمة المرور</label>
                            <input type="password" id="confirmPassword" placeholder="أعد إدخال كلمة المرور" required>
                        </div>
                        
                        <div class="form-group" id="medicalNumberField" style="display: none;">
                            <label for="medicalNumber">الرقم الطبي</label>
                            <input type="text" name="medicalNumber" id="medicalNumber" placeholder="أدخل الرقم الطبي الخاص بك">
                        </div>
                        
                        <div class="form-group" id="pharmacyField" style="display: none;">
                            <label for="pharmacyName">اسم الصيدلية</label>
                            <input type="text" name="pharmacyName" id="pharmacyName" placeholder="أدخل اسم الصيدلية">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">إنشاء حساب</button>
                    </form>
                </div>
            </div>
            
            <div class="login-link" id="loginLink">
                ليس لديك حساب؟ <a href="#" id="toggleToRegister">إنشاء حساب جديد</a>
            </div>
            <div class="login-link" id="registerLink" style="display: none;">
                لديك حساب بالفعل؟ <a href="#" id="toggleToLogin">تسجيل الدخول</a>
            </div>
        </div>
    </div>

    <script src="js/login.js" defer></script>
</body>
</html>
