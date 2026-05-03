<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Rafeqee - رفيقي</title>
    <style>
        :root { 
            --primary: #4e54c8; 
            --success: #27ae60; 
            --danger: #e74c3c; 
            --gold: #f1c40f; 
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        .video-bg {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .video-bg video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .video-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 1;
            background: rgba(10, 25, 70, 0.45);
        }

        .page-content { position: relative; z-index: 3; }

        .top-bar { 
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 15px 40px;
            display: flex; 
            justify-content: space-between;
            align-items: center; 
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .top-bar h2 { color: white; text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
        .top-bar div { color: white; }
        .top-bar a { color: #ffb3b3 !important; text-decoration: none; }

        .weather-info { 
            position: absolute; top: 80px; left: 20px; 
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(12px);
            padding: 10px 15px; border-radius: 12px; 
            font-size: 14px; color: white;
            border: 1px solid rgba(255,255,255,0.25);
            z-index: 10;
        }

        h1 { 
            text-align: center; color: white;
            margin-top: 40px;
            text-shadow: 0 2px 15px rgba(0,0,0,0.5);
            font-size: 34px; letter-spacing: 1px;
        }

        /* صفان متساويان 4+4 */
        .grid-container { 
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            padding: 40px 50px;
            max-width: 1200px;
            margin: auto;
        }

        .nav-card { 
            position: relative;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            padding: 35px 20px;
            border-radius: 22px; 
            text-align: center;
            text-decoration: none;
            color: white;
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,0.25);
            text-shadow: 0 1px 4px rgba(0,0,0,0.3);
            min-height: 160px;
        }

        .nav-card:hover { 
            transform: translateY(-8px);
            background: rgba(78,84,200,0.7);
            border-color: rgba(255,255,255,0.5);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        .nav-card h3 { color: white; font-size: 15px; margin-top: 5px; }
        .status-badge { position: absolute; top: 12px; right: 15px; font-size: 20px; }
        .card-initial  { border-color: rgba(255,255,255,0.25); }
        .card-ready    { background: rgba(241,196,15,0.75) !important; color: #333 !important; border-color: var(--success) !important; }
        .card-ready h3 { color: #333 !important; text-shadow: none !important; }
        .card-not-ready { border-color: var(--danger) !important; }

        .reset-btn {
            position: fixed; bottom: 20px; right: 20px;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(10px);
            color: white; border: 1px solid rgba(255,255,255,0.2);
            padding: 12px 25px; border-radius: 50px; cursor: pointer;
            font-weight: bold; box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            transition: 0.3s; z-index: 1000;
        }
        .reset-btn:hover { background: rgba(231,76,60,0.8); transform: scale(1.05); }

        /* Responsive */
        @media (max-width: 900px) {
            .grid-container { grid-template-columns: repeat(2, 1fr); padding: 30px 20px; }
        }
        @media (max-width: 500px) {
            .grid-container { grid-template-columns: repeat(2, 1fr); gap: 12px; padding: 20px 15px; }
        }
    </style>
</head>
<body onload="updateUI()">

    <div class="video-bg">
        <video autoplay muted loop playsinline>
            <source src="assets/vi/sky.mp4" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <div class="page-content">
        <div class="top-bar">
            <h2 style="margin:0;">Rafeqee - رفيقي</h2>
            <div>👤 <?php echo $_SESSION['username']; ?> | <a href="logout.php">خروج</a></div>
        </div>

        <div class="weather-info">☀️ عمان: 24°C</div>
        <h1>لوحة التحكم</h1>

        <!-- الصف الأول -->
        <div class="grid-container">
            <a href="ready.php" id="readyCard" class="nav-card card-initial">
                <div id="badgeIcon" class="status-badge"></div>
                <div id="centerIcon" style="font-size: 45px; margin-bottom: 8px;">📋</div>
                <h3 id="readyText">جاهز؟</h3>
            </a>

            <a href="store.php" class="nav-card">
                <div style="font-size: 45px; margin-bottom: 8px;">🛒</div>
                <h3>متجر المستلزمات</h3>
            </a>

            <a href="shuttle.php" class="nav-card">
                <div style="font-size: 45px; margin-bottom: 8px;">🚗</div>
                <h3>توصيل للمطار</h3>
            </a>

            <a href="agencies.php" class="nav-card">
                <div style="font-size: 45px; margin-bottom: 8px;">🤝</div>
                <h3>مكاتب السفر</h3>
            </a>

            <a href="tips.php" class="nav-card">
                <div style="font-size: 45px; margin-bottom: 8px;">💡</div>
                <h3>نصائح السفر</h3>
            </a>

            <a href="weather.php" class="nav-card">
                <div style="font-size: 45px; margin-bottom: 8px;">🌤️</div>
                <h3>طقس بلد السفر</h3>
            </a>

            <a href="translate.php" class="nav-card">
                <div style="font-size: 45px; margin-bottom: 8px;">🌐</div>
                <h3>مترجم السفر</h3>
            </a>

            <a href="currency.php" class="nav-card">
                <div style="font-size: 45px; margin-bottom: 8px;">💱</div>
                <h3>تحويل العملات</h3>
            </a>
        </div>

        <button class="reset-btn" onclick="resetAll()">🔄 More One</button>
    </div>

    <script>
        function updateUI() {
            const hasStarted = localStorage.getItem('hasStartedCheck');
            const progress = localStorage.getItem('travelProgress') || 0;
            const card = document.getElementById('readyCard');
            const text = document.getElementById('readyText');
            const badge = document.getElementById('badgeIcon');
            const centerIcon = document.getElementById('centerIcon');

            if (!hasStarted) {
                card.className = "nav-card card-initial";
                text.innerText = "جاهز؟";
                badge.innerHTML = "";
                centerIcon.innerHTML = "📋";
                return;
            }

            if (progress == 100) {
                card.className = "nav-card card-ready";
                text.innerText = "جاهز";
                badge.innerHTML = "⭐";
                centerIcon.innerHTML = "😎";
            } else {
                card.className = "nav-card card-not-ready";
                text.innerText = "مش جاهز (" + progress + "%)";
                badge.innerHTML = "⚠️";
                centerIcon.innerHTML = "⏳";
            }
        }

        function resetAll() {
            if(confirm("تصفير كافة البيانات والبدء من جديد؟")) {
                localStorage.clear();
                window.location.reload();
            }
        }
    </script>
</body>
</html>