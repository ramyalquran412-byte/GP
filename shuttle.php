<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: index.php"); exit; }

$drivers = [
    [
        "id" => 1,
        "name" => "أحمد محمود",
        "car_model" => "تويوتا كامري 2023",
        "status" => "available",
        "rating" => "4.8",
        "img" => "driver1.jpg",
        "car_img" => "car1.jpg"
    ],
    [
        "id" => 2,
        "name" => "سامر علي",
        "car_model" => "هيونداي سوناتا 2022",
        "status" => "busy",
        "rating" => "4.5",
        "img" => "driver2.jpg",
        "car_img" => "car2.jpg"
    ],
    [
        "id" => 3,
        "name" => "خالد حسن",
        "car_model" => "مرسيدس E-Class",
        "status" => "available",
        "rating" => "5.0",
        "img" => "driver3.jpg",
        "car_img" => "car3.jpg"
    ]
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>توصيل للمطار - رفيقي</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            padding: 20px;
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
            object-position: center;
        }

        .video-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 1;
            background: rgba(5, 15, 50, 0.55);
        }

        .page-content { position: relative; z-index: 2; }

        /* شريط علوي */
        .top-bar {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin: -20px -20px 30px -20px;
        }

        .top-bar h2 { color: white; text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
        .top-bar div { color: white; }
        .top-bar a { color: #ffb3b3 !important; text-decoration: none; }

        .container { max-width: 900px; margin: auto; }

        .header { text-align: center; margin-bottom: 40px; }
        .header h1 { color: white; font-size: 30px; text-shadow: 0 2px 15px rgba(0,0,0,0.5); }
        .header p { color: rgba(255,255,255,0.8); margin-top: 8px; font-size: 16px; }

        /* بطاقة السائق */
        .driver-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 20px;
            display: flex;
            margin-bottom: 25px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .driver-card:hover { transform: scale(1.02); box-shadow: 0 20px 40px rgba(0,0,0,0.3); }

        /* صور السيارة والسائق */
        .visuals { width: 300px; position: relative; flex-shrink: 0; }
        .car-img { width: 100%; height: 100%; object-fit: cover; }
        .driver-thumb {
            position: absolute; bottom: 10px; right: 10px;
            width: 70px; height: 70px; border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }

        /* تفاصيل السائق */
        .details {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .details h2 { margin: 0; color: white; font-size: 22px; text-shadow: 0 1px 4px rgba(0,0,0,0.3); }
        .car-info { color: rgba(255,255,255,0.8); margin: 10px 0; }
        .car-info strong { color: white; }

        .rating { color: rgba(255,255,255,0.8); margin-bottom: 15px; }

        /* حالة التوفر */
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .available { background: rgba(39,174,96,0.25); color: #90EE90; border: 1px solid rgba(39,174,96,0.4); }
        .busy { background: rgba(231,76,60,0.25); color: #ffb3b3; border: 1px solid rgba(231,76,60,0.4); }

        .btn-book {
            align-self: flex-start;
            padding: 10px 25px;
            background: linear-gradient(135deg, #4e54c8, #8f94fb);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(78,84,200,0.3);
            font-weight: bold;
        }

        .btn-book.disabled {
            background: rgba(255,255,255,0.15);
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-book:not(.disabled):hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(78,84,200,0.4);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover { color: white; }

        @media (max-width: 600px) {
            .driver-card { flex-direction: column; }
            .visuals { width: 100%; height: 200px; }
        }
    </style>
</head>
<body>

    <div class="video-bg">
        <video autoplay muted loop playsinline>
            <source src="assets/vi/shuttle_bg.mp4" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <div class="page-content">
        <div class="top-bar">
            <h2 style="margin:0;">Rafeqee - رفيقي</h2>
            <div>👤 <?php echo $_SESSION['username']; ?> | <a href="logout.php">خروج</a></div>
        </div>

        <div class="container">
            <div class="header">
                <h1>🚗 خدمة التوصيل للمطار</h1>
                <p>اختر سائقك المفضل لرحلة آمنة ومريحة</p>
            </div>

            <?php foreach ($drivers as $d): ?>
            <div class="driver-card">
                <div class="visuals">
                    <img src="assets/images/<?php echo $d['car_img']; ?>" class="car-img" alt="Car">
                    <img src="assets/images/<?php echo $d['img']; ?>" class="driver-thumb" alt="Driver">
                </div>

                <div class="details">
                    <span class="status-badge <?php echo $d['status']; ?>">
                        <?php echo ($d['status'] == 'available') ? '● متاح الآن' : '● مشغول حالياً'; ?>
                    </span>

                    <h2><?php echo $d['name']; ?></h2>
                    <p class="car-info">نوع المركبة: <strong><?php echo $d['car_model']; ?></strong></p>
                    <p class="rating">التقييم: ⭐ <?php echo $d['rating']; ?></p>

                    <?php if($d['status'] == 'available'): ?>
                        <a href="booking.php?id=<?php echo $d['id']; ?>" class="btn-book">احجز رحلتك</a>
                    <?php else: ?>
                        <a href="#" class="btn-book disabled">غير متاح حالياً</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <a href="dashboard.php" class="back-link">← العودة للرئيسية</a>
        </div>
    </div>

</body>
</html>