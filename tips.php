<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: index.php"); exit; }
$tips = [
    ["title" => "استخدام الحقائب الذكية", "content" => "تساعدك في العثور على أمتعتك سريعاً في حال فقدانها."],
    ["title" => "التشبيك مع الوكلاء", "content" => "استخدم ميزة الدردشة المباشرة لسؤال الوكيل عن الرسوم المخفية."],
    ["title" => "مزامنة الرحلة", "content" => "اربط موعد حجز السيارة بموعد إقلاع طائرتك لضمان التوقيت الدقيق."]
];
$warnings = [
    ["title" => "أمن البيانات المالية", "content" => "تأكد من وجود بروتوكول HTTPS قبل إدخال بيانات بطاقتك الائتمانية."],
    ["title" => "الأداء والاتصال", "content" => "قم بتحميل الخرائط مسبقاً (Offline) لضمان تتبع السائق في حال ضعف الشبكة."],
    ["title" => "صلاحية الجواز", "content" => "تأكد من صلاحية الجواز لمدة لا تقل عن 6 أشهر قبل السفر."]
];
$videos = [
    [
        "title" => "🎒 طريقة طي الملابس وتوفير المساحة في الحقيبة",
        "file"  => "packing1.mp4"
    ],
    [
        "title" => "🧳 تقنيات التعبئة الذكية لزيادة سعة الحقيبة",
        "file"  => "packing2.mp4"
    ],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نصائح السفر - رفيق السفر</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #fdfdfd; padding: 20px; }
        .container { max-width: 800px; margin: auto; }
        .section-title { display: flex; align-items: center; gap: 10px; font-size: 22px; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 40px; }
        .info-card { background: white; border-right: 5px solid; margin: 15px 0; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); transition: 0.3s; }
        .tip-card { border-right-color: #27ae60; }
        .warning-card { border-right-color: #e74c3c; }
        .video-card { border-right-color: #4e54c8; }
        .info-card:hover { transform: scale(1.01); }
        .back-link { display: block; text-align: center; margin-top: 40px; color: #4e54c8; text-decoration: none; }
        .video-card video {
            width: 35%;
            display: block;
            margin: 12px auto 0 auto;
            border-radius: 8px;
            background: #000;
        }
        .video-card h3 { margin-bottom: 5px; color: #4e54c8; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header" style="text-align: center;"><h1>💡 مركز معلومات السفر</h1></div>

        <div class="section-title" style="color: #27ae60;"><span>✅</span> نصائح احترافية</div>
        <?php foreach ($tips as $t): ?>
        <div class="info-card tip-card"><h3><?php echo $t['title']; ?></h3><p><?php echo $t['content']; ?></p></div>
        <?php endforeach; ?>

        <div class="section-title" style="color: #4e54c8;"><span>🎬</span> فيديوهات تعليمية - كيف ترتّب حقيبة سفرك</div>
        <?php foreach ($videos as $v): ?>
        <div class="info-card video-card">
            <h3><?php echo $v['title']; ?></h3>
            <video controls muted>
                <source src="assets/vi/<?php echo urlencode($v['file']); ?>" type="video/mp4">
                متصفحك لا يدعم تشغيل الفيديو.
            </video>
        </div>
        <?php endforeach; ?>

        <div class="section-title" style="color: #e74c3c;"><span>⚠️</span> محاذير أمنية</div>
        <?php foreach ($warnings as $w): ?>
        <div class="info-card warning-card"><h3><?php echo $w['title']; ?></h3><p><?php echo $w['content']; ?></p></div>
        <?php endforeach; ?>

        <a href="dashboard.php" class="back-link">← العودة للرئيسية</a>
    </div>
</body>
</html>