<?php
// ====== تفعيل عرض الأخطاء (للتشخيص) ======
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: index.php"); exit; }

// تأمين متغير اسم المستخدم
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'مستخدم';

// ====== مكاتب السفر الحقيقية من خرائط جوجل ======
$agencies = [
    // ===== عمّان =====
    [
        "name" => "Sun Tours",
        "city" => "عمّان",
        "address" => "شارع عرعر 242، عمّان",
        "phone" => "+962 6 566 2422",
        "rating" => 4.9,
        "reviews" => 1056,
        "hours" => "السبت - الخميس: 8:00 ص - 8:00 م",
        "lat" => 31.9617941,
        "lng" => 35.8910369,
        "place_id" => "ChIJ008nyV2gHBURFsZGSE3KGF0"
    ],
    [
        "name" => "Montana Travel Agency",
        "city" => "عمّان",
        "address" => "شارع وصفي التل، عمّان",
        "phone" => "+962 6 551 0198",
        "rating" => 4.3,
        "reviews" => 4636,
        "hours" => "يومياً: 9:00 ص - 10:00 م",
        "lat" => 31.9831403,
        "lng" => 35.8918375,
        "place_id" => "ChIJkdxfuEmhHBURiwJpqrznGZY"
    ],
    [
        "name" => "Alliance Travel and Tourism",
        "city" => "عمّان",
        "address" => "حرام بن قتبة، عمّان",
        "phone" => "+962 7 9920 7994",
        "rating" => 4.9,
        "reviews" => 462,
        "hours" => "السبت - الخميس: 10:00 ص - 8:30 م",
        "lat" => 31.945642,
        "lng" => 35.8575205,
        "place_id" => "ChIJm7Qz6sOhHBUR1lEnV31KSPc"
    ],
    [
        "name" => "Yes Jordan Tours",
        "city" => "عمّان",
        "address" => "شارع كابول، عمّان",
        "phone" => "+962 7 9046 1610",
        "rating" => 5.0,
        "reviews" => 214,
        "hours" => "السبت - الخميس: 8:00 ص - 9:00 م",
        "lat" => 31.9726087,
        "lng" => 35.8824367,
        "place_id" => "ChIJWzZL8VehHBURiiBHVPKqi1A"
    ],
    [
        "name" => "Jordan Tours - Sherazade Travel",
        "city" => "عمّان",
        "address" => "يوسف بن تاشفين 88، عمّان",
        "phone" => "+962 7 9501 5600",
        "rating" => 4.9,
        "reviews" => 247,
        "hours" => "السبت - الخميس: 9:00 ص - 6:00 م",
        "lat" => 31.977576,
        "lng" => 35.8970683,
        "place_id" => "ChIJvRWj1RWgHBURNH8BucANmxY"
    ],
    [
        "name" => "Marshal Travel",
        "city" => "عمّان",
        "address" => "شارع وصفي التل، عمّان",
        "phone" => "+962 7 9199 4084",
        "rating" => 4.7,
        "reviews" => 302,
        "hours" => "يومياً: 9:00 ص - 10:00 م",
        "lat" => 31.9866943,
        "lng" => 35.8787436,
        "place_id" => "ChIJO7-VDTGgHBURr8gXz4FUMtM"
    ],
    [
        "name" => "Holiday Travel & Tourism",
        "city" => "عمّان",
        "address" => "شارع المدينة المنورة، عمّان",
        "phone" => "+962 6 400 0554",
        "rating" => 4.2,
        "reviews" => 552,
        "hours" => "السبت - الخميس: 10:00 ص - 8:00 م",
        "lat" => 31.9884737,
        "lng" => 35.8666204,
        "place_id" => "ChIJSxd960uhHBUR8hLisMIro0c"
    ],
    [
        "name" => "Dallas Travel & Tourism",
        "city" => "عمّان",
        "address" => "شارع الملك حسين - العبدلي، عمّان",
        "phone" => "+962 6 562 2222",
        "rating" => 4.3,
        "reviews" => 5891,
        "hours" => "السبت - الخميس: 9:30 ص - 7:30 م",
        "lat" => 31.9635017,
        "lng" => 35.9138037,
        "place_id" => "ChIJoYtH5fRfGxURAU1lvBatc4E"
    ],
    [
        "name" => "Hawazen Travel & Tours",
        "city" => "عمّان",
        "address" => "عبد الرحيم الحاج محمد، عمّان",
        "phone" => "+962 7 9770 7704",
        "rating" => 4.0,
        "reviews" => 340,
        "hours" => "مفتوح 24 ساعة",
        "lat" => 31.9586527,
        "lng" => 35.8615346,
        "place_id" => "ChIJI47hs7mhHBURP4bFmt8HJ8s"
    ],
    [
        "name" => "الابتسامة للسياحة والسفر",
        "city" => "عمّان",
        "address" => "دوار الشرق الأوسط، عمّان",
        "phone" => "+962 7 8888 5020",
        "rating" => 4.0,
        "reviews" => 176,
        "hours" => "يومياً: 9:00 ص - 10:00 م",
        "lat" => 31.9214903,
        "lng" => 35.9380707,
        "place_id" => "ChIJnw18bsFfGxURy4gG2eCfRNA"
    ],
    [
        "name" => "Al Sabeel Travel - السبيل",
        "city" => "عمّان",
        "address" => "شارع بئر السبع، عمّان",
        "phone" => "+962 7 9250 4000",
        "rating" => 4.4,
        "reviews" => 2177,
        "hours" => "يومياً: 9:00 ص - 8:30 م",
        "lat" => 31.9686933,
        "lng" => 35.9145603,
        "place_id" => "ChIJBZK6hUShHBURMzOh3i15YdE"
    ],
    [
        "name" => "Montana - الدوار السابع",
        "city" => "عمّان",
        "address" => "خلف الملكية الأردنية، الدوار السابع",
        "phone" => "+962 6 585 5545",
        "rating" => 3.9,
        "reviews" => 544,
        "hours" => "يومياً: 9:00 ص - 10:00 م",
        "lat" => 31.9564166,
        "lng" => 35.85592,
        "place_id" => "ChIJW2IJNWihHBURlr7diFvBRpQ"
    ],
    [
        "name" => "مرمرة للسياحة والسفر",
        "city" => "عمّان",
        "address" => "شارع خالد بن الوليد، عمّان",
        "phone" => "+962 6 569 2520",
        "rating" => 3.4,
        "reviews" => 165,
        "hours" => "مفتوح 24 ساعة",
        "lat" => 31.969432,
        "lng" => 35.9152478,
        "place_id" => "ChIJ2bGrkAqgHBURZ5pKKnS92Mc"
    ],

    // ===== إربد =====
    [
        "name" => "الروسان للسياحة والسفر",
        "city" => "إربد",
        "address" => "شارع الملك عبدالله الثاني، إربد",
        "phone" => "+962 2 727 4041",
        "rating" => 4.7,
        "reviews" => 156,
        "hours" => "السبت - الخميس: 9:00 ص - 10:00 م",
        "lat" => 32.5367024,
        "lng" => 35.8630172,
        "place_id" => "ChIJCf22OeZ3HBUR9siPcuowr2c"
    ],
    [
        "name" => "نيروخ والعلاونة للسياحة والسفر",
        "city" => "إربد",
        "address" => "إربد",
        "phone" => "+962 7 9877 2521",
        "rating" => 4.6,
        "reviews" => 296,
        "hours" => "مفتوح 24 ساعة",
        "lat" => 32.5544479,
        "lng" => 35.8486804,
        "place_id" => "ChIJqVdX87N3HBURlMwFnP8zqZU"
    ],
    [
        "name" => "لوريت للسياحة والسفر",
        "city" => "إربد",
        "address" => "إربد",
        "phone" => "+962 2 724 4112",
        "rating" => 4.5,
        "reviews" => 169,
        "hours" => "السبت - الخميس: 9:00 ص - 8:30 م",
        "lat" => 32.553205,
        "lng" => 35.8511325,
        "place_id" => "ChIJH7TyZ5h2HBURMtRNRPmyK2Q"
    ],
    [
        "name" => "Cozmo Travel - فرع إربد",
        "city" => "إربد",
        "address" => "شارع الجامعة، مقابل البوابة الشمالية، إربد",
        "phone" => "غير متوفر",
        "rating" => 5.0,
        "reviews" => 78,
        "hours" => "السبت - الخميس: 9:00 ص - 6:00 م",
        "lat" => 32.5419412,
        "lng" => 35.8539764,
        "place_id" => "ChIJNwPou_l3HBUR9CYPBK-m-ng"
    ],

    // ===== الزرقاء =====
    [
        "name" => "آل البيت للسياحة والسفر",
        "city" => "الزرقاء",
        "address" => "النزهة، بجانب مسجد الأردن، الزرقاء",
        "phone" => "+962 7 7733 2003",
        "rating" => 3.9,
        "reviews" => 215,
        "hours" => "السبت - الخميس: 9:00 ص - 7:00 م",
        "lat" => 32.0628938,
        "lng" => 36.0786608,
        "place_id" => "ChIJxTu6VWVlGxURFgfiv-dtBIQ"
    ],

    // ===== العقبة =====
    [
        "name" => "Sun Tours Aqaba",
        "city" => "العقبة",
        "address" => "النهضة 19، العقبة",
        "phone" => "+962 7 9857 7887",
        "rating" => 5.0,
        "reviews" => 283,
        "hours" => "يومياً: 8:00 ص - 10:00 م",
        "lat" => 29.5302539,
        "lng" => 35.0037497,
        "place_id" => "ChIJL0zpi6pxABUR5ClAMPOTv2g"
    ],
    [
        "name" => "Jordan Horizons Tours - Aqaba",
        "city" => "العقبة",
        "address" => "مدينة العقبة، العقبة",
        "phone" => "+962 7 9932 6632",
        "rating" => 4.7,
        "reviews" => 62,
        "hours" => "يومياً: 10:00 ص - 10:00 م",
        "lat" => 29.5289204,
        "lng" => 35.0070236,
        "place_id" => "ChIJXyFLF19xABURiDl4yba40GU"
    ],
];

// ترتيب المدن للفلترة
$cities = ["الكل", "عمّان", "إربد", "الزرقاء", "العقبة"];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مكاتب السفر - Rafeqee</title>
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
            background: rgba(10, 25, 70, 0.55);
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

        .page-title {
            text-align: center;
            color: white;
            margin-top: 30px;
            margin-bottom: 10px;
            text-shadow: 0 2px 15px rgba(0,0,0,0.5);
            font-size: 32px;
            letter-spacing: 1px;
        }

        .page-subtitle {
            text-align: center;
            color: rgba(255,255,255,0.85);
            font-size: 15px;
            margin-bottom: 25px;
        }

        /* أزرار الفلترة */
        .filter-bar {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 0 20px 20px;
        }
        .filter-btn {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 10px 22px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.3s;
            font-family: inherit;
        }
        .filter-btn:hover { background: rgba(78,84,200,0.7); transform: translateY(-2px); }
        .filter-btn.active { 
            background: var(--gold); 
            color: #333; 
            border-color: var(--gold);
        }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 22px;
            padding: 20px 50px 60px;
            max-width: 1400px;
            margin: auto;
        }

        .agency-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            padding: 22px;
            border-radius: 20px;
            color: white;
            box-shadow: 0 8px 30px rgba(0,0,0,0.2);
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.25);
            text-shadow: 0 1px 4px rgba(0,0,0,0.3);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .agency-card:hover {
            transform: translateY(-6px);
            background: rgba(78,84,200,0.55);
            box-shadow: 0 20px 40px rgba(0,0,0,0.35);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            padding-bottom: 10px;
        }

        .agency-name {
            font-size: 17px;
            font-weight: bold;
            line-height: 1.4;
            flex: 1;
        }

        .city-badge {
            background: rgba(241,196,15,0.85);
            color: #333;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
            text-shadow: none;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 13px;
            line-height: 1.5;
        }

        .info-icon {
            font-size: 16px;
            min-width: 20px;
        }

        .rating-row {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,0,0,0.2);
            padding: 8px 12px;
            border-radius: 10px;
        }

        .stars { color: var(--gold); font-size: 16px; }
        .rating-value { font-weight: bold; font-size: 14px; }
        .reviews-count { font-size: 12px; opacity: 0.8; }

        .actions {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }

        .action-btn {
            flex: 1;
            padding: 10px;
            border-radius: 12px;
            text-decoration: none;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-call { background: rgba(39,174,96,0.7); }
        .btn-call:hover { background: var(--success); }
        .btn-map { background: rgba(78,84,200,0.7); }
        .btn-map:hover { background: var(--primary); }
        .btn-disabled { 
            background: rgba(150,150,150,0.4); 
            cursor: not-allowed; 
            opacity: 0.6;
        }

        .back-link {
            display: inline-block;
            margin: 0 50px 30px;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(10px);
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            border: 1px solid rgba(255,255,255,0.2);
            transition: 0.3s;
        }
        .back-link:hover { background: rgba(78,84,200,0.7); transform: scale(1.03); }

        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            color: white;
            padding: 50px;
            font-size: 18px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            border: 1px dashed rgba(255,255,255,0.3);
        }

        @media (max-width: 600px) {
            .grid-container { padding: 20px 15px 40px; gap: 15px; }
            .top-bar { padding: 12px 20px; }
            .page-title { font-size: 24px; }
            .back-link { margin: 0 15px 20px; }
        }
    </style>
</head>
<body>

    <div class="video-bg">
        <video autoplay muted loop playsinline>
            <source src="assets/vi/sky.mp4" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <div class="page-content">
        <div class="top-bar">
            <h2 style="margin:0;">Rafeqee - رفيقي</h2>
            <div>👤 <?php echo $username; ?> | <a href="logout.php">خروج</a></div>
        </div>

        <h1 class="page-title">🤝 مكاتب السفر</h1>
        <p class="page-subtitle">أفضل <?php echo count($agencies); ?> مكتب سفر في الأردن مأخوذة من خرائط جوجل</p>

        <!-- أزرار الفلترة حسب المدينة -->
        <div class="filter-bar">
            <?php foreach ($cities as $city): ?>
                <button 
                    class="filter-btn <?php echo $city === 'الكل' ? 'active' : ''; ?>" 
                    data-city="<?php echo $city; ?>"
                    onclick="filterByCity('<?php echo $city; ?>', this)">
                    <?php echo $city; ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="grid-container" id="agenciesGrid">
            <?php foreach ($agencies as $a): ?>
                <div class="agency-card" data-city="<?php echo $a['city']; ?>">
                    <div class="card-header">
                        <div class="agency-name"><?php echo $a['name']; ?></div>
                        <div class="city-badge">📍 <?php echo $a['city']; ?></div>
                    </div>

                    <div class="info-row">
                        <span class="info-icon">🏢</span>
                        <span><?php echo $a['address']; ?></span>
                    </div>

                    <div class="info-row">
                        <span class="info-icon">📞</span>
                        <span><?php echo $a['phone']; ?></span>
                    </div>

                    <div class="info-row">
                        <span class="info-icon">🕐</span>
                        <span><?php echo $a['hours']; ?></span>
                    </div>

                    <div class="rating-row">
                        <span class="stars">
                            <?php
                                $r = round($a['rating']);
                                echo str_repeat("★", $r) . str_repeat("☆", 5 - $r);
                            ?>
                        </span>
                        <span class="rating-value"><?php echo $a['rating']; ?></span>
                        <span class="reviews-count">(<?php echo number_format($a['reviews']); ?> تقييم)</span>
                    </div>

                    <div class="actions">
                        <?php if ($a['phone'] !== 'غير متوفر'): ?>
                            <a href="tel:<?php echo str_replace(' ', '', $a['phone']); ?>" class="action-btn btn-call">
                                📞 اتصل
                            </a>
                        <?php else: ?>
                            <span class="action-btn btn-disabled">📞 لا يوجد رقم</span>
                        <?php endif; ?>
                        <a href="https://www.google.com/maps/search/?api=1&query=<?php echo $a['lat']; ?>,<?php echo $a['lng']; ?>&query_place_id=<?php echo $a['place_id']; ?>" 
                           target="_blank" class="action-btn btn-map">
                            🗺️ الموقع
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="dashboard.php" class="back-link">← العودة للرئيسية</a>
    </div>

    <script>
        function filterByCity(city, btn) {
            // تحديث زر الفلترة النشط
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // فلترة البطاقات
            const cards = document.querySelectorAll('.agency-card');
            let visibleCount = 0;
            cards.forEach(card => {
                if (city === 'الكل' || card.dataset.city === city) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // إظهار رسالة إذا لم توجد نتائج
            const grid = document.getElementById('agenciesGrid');
            const noResults = document.getElementById('noResults');
            if (visibleCount === 0) {
                if (!noResults) {
                    const msg = document.createElement('div');
                    msg.id = 'noResults';
                    msg.className = 'no-results';
                    msg.innerHTML = '😔 لا توجد مكاتب في هذه المدينة';
                    grid.appendChild(msg);
                }
            } else if (noResults) {
                noResults.remove();
            }
        }
    </script>
</body>
</html>
