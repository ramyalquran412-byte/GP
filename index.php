<?php
session_start();
$fixed_user = "user";
$fixed_pass = "1234";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['username'] === $fixed_user && $_POST['password'] === $fixed_pass) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = "User 123";
        header("Location: dashboard.php");
        exit;
    } else { 
        $error = "بيانات الدخول غير صحيحة!"; 
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رفيقي - تسجيل الدخول</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            min-height: 100vh;
            background-image: url('assets/images/login_bg.jpg');
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(10, 25, 70, 0.45), rgba(20, 35, 90, 0.55));
            z-index: 0;
        }

        .logo-container {
            position: absolute;
            top: 30px;
            right: 40px;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 4px 20px rgba(78, 84, 200, 0.5);
        }

        .logo-text h1 {
            font-size: 28px;
            margin: 0;
            font-weight: bold;
        }

        .logo-text p {
            font-size: 13px;
            margin: 0;
            opacity: 0.85;
        }

        .login-card {
            position: relative;
            z-index: 5;
            background: rgba(20, 30, 60, 0.55);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 45px 40px;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            width: 400px;
            max-width: 90%;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.15);
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .welcome-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            box-shadow: 0 8px 25px rgba(78, 84, 200, 0.5);
        }

        .login-card h2 {
            color: white;
            font-size: 26px;
            margin-bottom: 8px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .login-card .subtitle {
            color: rgba(255, 255, 255, 0.75);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .input-group {
            position: relative;
            margin-bottom: 18px;
        }

        .input-group .icon {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.6);
            font-size: 18px;
            pointer-events: none;
        }

        input {
            width: 100%;
            padding: 14px 50px 14px 18px;
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.08);
            color: white;
            font-size: 15px;
            font-family: inherit;
            transition: 0.3s;
            outline: none;
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        input:focus {
            border-color: #8f94fb;
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 0 0 4px rgba(143, 148, 251, 0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
            transition: 0.3s;
            font-family: inherit;
            box-shadow: 0 8px 20px rgba(78, 84, 200, 0.4);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(78, 84, 200, 0.6);
        }

        button:active {
            transform: translateY(0);
        }

        .error {
            display: block;
            background: rgba(231, 76, 60, 0.2);
            color: #ff8a80;
            padding: 10px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 15px;
            border: 1px solid rgba(231, 76, 60, 0.4);
        }

        .footer-text {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
            margin-top: 25px;
            position: relative;
            z-index: 5;
        }

        .footer-text strong {
            color: #8f94fb;
        }

        @media (max-width: 500px) {
            .logo-container {
                top: 15px;
                right: 20px;
            }
            .logo-icon { width: 45px; height: 45px; font-size: 22px; }
            .logo-text h1 { font-size: 20px; }
            .logo-text p { font-size: 11px; }
            .login-card {
                padding: 35px 25px;
                width: 92%;
            }
            .welcome-icon { width: 65px; height: 65px; font-size: 30px; }
        }
    </style>
</head>
<body>

    <div class="logo-container">
        <div class="logo-text">
            <h1>رفيقي</h1>
            <p>رفيقك في كل رحلة</p>
        </div>
        <div class="logo-icon">✈️</div>
    </div>

    <div class="login-card">
        <div class="welcome-icon">👤</div>
        <h2>أهلاً بك مجدداً</h2>
        <p class="subtitle">سجّل دخولك للمتابعة إلى رحلتك القادمة</p>

        <form method="POST">
            <?php if($error): ?>
                <span class="error">⚠️ <?php echo $error; ?></span>
            <?php endif; ?>

            <div class="input-group">
                <span class="icon">👤</span>
                <input type="text" name="username" placeholder="اسم المستخدم" required>
            </div>

            <div class="input-group">
                <span class="icon">🔒</span>
                <input type="password" name="password" placeholder="كلمة المرور" required>
            </div>

            <button type="submit">تسجيل الدخول →</button>
        </form>

        <p class="footer-text">
            💙 جميع الحقوق محفوظة © 2026 - <strong>رفيقي للسفر والسياحة</strong>
        </p>
    </div>

</body>
</html>