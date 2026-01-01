<?php
session_start();

if (isset($_SESSION['user'])) {
    header("Location: dash.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>محفظتي - الصفحة الرئيسية</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1>محفظتي</h1>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-section">
            <div class="welcome-card">
                <h2>مرحبا بك في محفظتي</h2>
                <p>تطبيق إدارة المحفظة الرقمية الآمن والموثوق</p>
                <p class="description">قم بإدارة أموالك بسهولة وتتبع جميع معاملاتك في مكان واحد</p>
                <a href="Login.php" class="btn-login-large">تسجيل الدخول</a>
            </div>

            <div class="features">
                <div class="feature">
                    <h3>✓ آمن</h3>
                    <p>حماية عالية لبيانات محفظتك</p>
                </div>
                <div class="feature">
                    <h3>✓ سهل الاستخدام</h3>
                    <p>واجهة بسيطة وسهلة التعامل</p>
                </div>
                <div class="feature">
                    <h3>✓ تقارير فورية</h3>
                    <p>تابع معاملاتك بشكل فوري</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 محفظتي - جميع الحقوق محفوظة</p>
    </footer>
</body>
</html>