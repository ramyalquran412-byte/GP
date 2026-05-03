<?php
session_start();
if (!isset($_SESSION['loggedin'])) { 
    header("Location: index.php"); 
    exit; 
}
$items = ["جواز السفر","شاحن متنقل", "تذكرة الطيران", "البطاقة الائتمانية", "الهوية الشخصية","رخصة القيادة", "ادوات العناية الشخصية","التأكد من موقع الفندق","مبلغ نقدي بعملة البلد المسافر اليه", "التأكد من وزن الحقيبة"];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة التحقق - Rafeqee</title>
    <style>
        :root { --primary: #4e54c8; --success: #27ae60; --danger: #e74c3c; }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* خلفية الفيديو */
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
            object-position: center top;
        }

        /* طبقة شفافة */
        .video-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 1;
            background: rgba(5, 15, 50, 0.55);
        }

        /* البطاقة الرئيسية */
        .container { 
            position: relative;
            z-index: 2;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            padding: 35px;
            border-radius: 24px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%; 
            max-width: 480px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.25);
        }

        h2 {
            color: white;
            font-size: 22px;
            margin-bottom: 5px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        #pText {
            font-size: 1.2em;
            font-weight: bold;
            color: #90EE90;
            margin-bottom: 20px;
            margin-top: 10px;
            text-shadow: 0 1px 5px rgba(0,0,0,0.3);
        }

        /* شريط التقدم */
        .progress-bar-wrap {
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            height: 10px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #27ae60, #2ecc71);
            border-radius: 20px;
            transition: width 0.4s ease;
            width: 0%;
        }

        /* عناصر القائمة */
        .item { 
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px; 
            border: 1px solid rgba(255,255,255,0.15);
            margin-bottom: 10px;
            border-radius: 12px; 
            cursor: pointer;
            transition: 0.3s;
            background: rgba(255,255,255,0.08);
            color: white;
            text-align: right;
        }

        .item:hover { background: rgba(255,255,255,0.18); border-color: rgba(255,255,255,0.35); }

        .item.active { 
            background: rgba(39,174,96,0.25);
            border-color: var(--success);
            color: #90EE90;
        }

        input[type="checkbox"] { 
            transform: scale(1.3);
            accent-color: var(--success);
            flex-shrink: 0;
        }

        /* أزرار التحكم */
        .actions { display: flex; flex-direction: column; gap: 10px; margin-top: 20px; }

        .btn-back { 
            text-decoration: none;
            color: white;
            font-weight: bold; 
            padding: 12px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 12px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(5px);
            transition: 0.3s;
            display: block;
        }
        .btn-back:hover { background: rgba(255,255,255,0.2); }

        .btn-reset { 
            background: rgba(51,51,51,0.6);
            backdrop-filter: blur(5px);
            color: white;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 12px; 
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            font-family: 'Segoe UI', sans-serif;
            font-size: 14px;
        }
        .btn-reset:hover { background: rgba(231,76,60,0.7); }
    </style>
</head>
<body>

    <!-- خلفية الفيديو -->
    <div class="video-bg">
        <video autoplay muted loop playsinline>
            <source src="assets/vi/ready_bg.mp4" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <!-- البطاقة -->
    <div class="container">
        <h2>تفقد مستلزماتك 📋</h2>
        <div id="pText">التقدم: 0%</div>

        <!-- شريط التقدم -->
        <div class="progress-bar-wrap">
            <div class="progress-bar-fill" id="progressBar"></div>
        </div>
        
        <div id="checklist">
            <?php foreach ($items as $i => $name): ?>
                <label class="item" id="l-<?php echo $i; ?>">
                    <input type="checkbox" class="chk" id="c-<?php echo $i; ?>" onclick="saveStatus()">
                    <?php echo $name; ?>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="actions">
            <button class="btn-reset" onclick="moreOne()">🔄 More One (إعادة تعيين)</button>
            <a href="dashboard.php" class="btn-back">← العودة للوحة التحكم</a>
        </div>
    </div>

    <script>
        window.onload = function() {
            const saved = JSON.parse(localStorage.getItem('checkedList') || '[]');
            saved.forEach(id => {
                const el = document.getElementById(id);
                if(el) { 
                    el.checked = true; 
                    el.parentElement.classList.add('active'); 
                }
            });
            updatePercent();
        }

        function saveStatus() {
            const chks = document.querySelectorAll('.chk');
            let ids = [];
            chks.forEach(c => {
                if(c.checked) { 
                    ids.push(c.id); 
                    c.parentElement.classList.add('active'); 
                } else { 
                    c.parentElement.classList.remove('active'); 
                }
            });
            localStorage.setItem('hasStartedCheck', 'true');
            localStorage.setItem('checkedList', JSON.stringify(ids));
            localStorage.setItem('travelProgress', Math.round((ids.length / chks.length) * 100));
            updatePercent();
        }

        function updatePercent() {
            const progress = localStorage.getItem('travelProgress') || 0;
            document.getElementById('pText').innerText = "التقدم: " + progress + "%";
            document.getElementById('progressBar').style.width = progress + "%";
        }

        function moreOne() {
            if(confirm("هل أنت متأكد من تصفير كافة الخيارات والبدء من جديد؟")) {
                localStorage.clear();
                alert("تم تصفير البيانات بنجاح ✅");
                window.location.href = "dashboard.php";
            }
        }
    </script>
</body>
</html>