<?php
session_start();

$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    
    $email = $_POST['email'];
    $password = $_POST['password'];

    $valid_email = "admin@gmail.com";
    $valid_password = "123";

    if ($email === $valid_email && $password === $valid_password) {
        
        $_SESSION['user'] = [
            'name' => 'Admin User',
            'email' => $email
        ];

        if (!isset($_SESSION['wallet'])) {
            $_SESSION['wallet'] = [
                'balance' => 2000.00,
                'transactions' => [
                    ['type' => 'إيداع', 'amount' => 2000, 'date' => date('Y-m-d H:i'), 'status' => 'مكتمل']
                ]
            ];
        }
        
        header("Location: dash.php");
        exit;
    } else {
        $error_msg = "البريد الإلكتروني أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>تسجيل الدخول</h2>
            
            <?php if ($error_msg): ?>
                <div class="error-message"><?php echo $error_msg; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="email">البريد الإلكتروني:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">كلمة المرور:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" name="login" class="btn-login">دخول</button>
            </form>
            
            <p class="demo-info">البيانات التجريبية:<br>البريد: admin@gmail.com<br>كلمة المرور: 123</p>
        </div>
    </div>
</body>
</html>