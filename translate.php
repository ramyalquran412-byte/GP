<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ترجمة السفر - رفيقي</title>
    <style>
        :root {
            --primary: #4e54c8;
            --primary-light: #8f94fb;
            --success: #27ae60;
            --danger: #e74c3c;
        }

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

        .container { max-width: 750px; margin: auto; }

        h1 { text-align: center; color: white; margin-bottom: 30px; font-size: 28px; text-shadow: 0 2px 15px rgba(0,0,0,0.5); }

        /* بطاقة الترجمة */
        .translate-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 25px;
        }

        .lang-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .lang-select {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 12px;
            font-size: 15px;
            background: rgba(255,255,255,0.15);
            color: white;
            cursor: pointer;
            outline: none;
            transition: 0.3s;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .lang-select option { background: #2a2a4a; color: white; }
        .lang-select:focus { border-color: rgba(255,255,255,0.5); }

        .swap-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(78,84,200,0.3);
            flex-shrink: 0;
        }

        .swap-btn:hover { transform: rotate(180deg); }

        .text-areas {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .text-box { position: relative; }

        .text-box label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.8);
            margin-bottom: 6px;
        }

        .text-box textarea {
            width: 100%;
            height: 150px;
            padding: 14px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 14px;
            font-size: 15px;
            resize: none;
            outline: none;
            transition: 0.3s;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            line-height: 1.6;
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .text-box textarea::placeholder { color: rgba(255,255,255,0.5); }
        .text-box textarea:focus { border-color: rgba(255,255,255,0.5); background: rgba(255,255,255,0.15); }

        .text-box textarea[readonly] {
            background: rgba(78,84,200,0.2);
            color: #c5c8ff;
            cursor: default;
        }

        .copy-btn {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: var(--primary);
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
            transition: 0.2s;
            display: none;
        }

        .copy-btn:hover { background: var(--primary-light); }

        .translate-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 6px 20px rgba(78,84,200,0.3);
        }

        .translate-btn:hover { transform: translateY(-2px); }
        .translate-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        /* عبارات جاهزة */
        .phrases-section {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .phrases-section h3 { color: white; margin-bottom: 20px; font-size: 18px; }

        .categories { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }

        .cat-btn {
            padding: 7px 16px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 20px;
            background: rgba(255,255,255,0.1);
            cursor: pointer;
            font-size: 13px;
            transition: 0.2s;
            color: white;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .cat-btn.active, .cat-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .phrases-list { display: grid; gap: 10px; }

        .phrase-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 18px;
            background: rgba(255,255,255,0.08);
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.15);
            transition: 0.2s;
        }

        .phrase-item:hover { background: rgba(255,255,255,0.15); transform: translateX(-3px); }

        .phrase-ar { font-weight: 600; color: white; font-size: 14px; }
        .phrase-use { font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 2px; }

        .use-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
            white-space: nowrap;
            transition: 0.2s;
            flex-shrink: 0;
        }

        .use-btn:hover { background: var(--primary-light); }

        .error-msg { color: #ffb3b3; font-size: 13px; margin-top: 8px; display: none; }

        .spinner {
            display: inline-block;
            width: 18px; height: 18px;
            border: 3px solid rgba(255,255,255,0.4);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            vertical-align: middle;
            margin-left: 8px;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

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
            .text-areas { grid-template-columns: 1fr; }
            .lang-row { flex-wrap: wrap; }
        }
    </style>
</head>
<body>

    <div class="video-bg">
        <video autoplay muted loop playsinline>
            <source src="assets/vi/translate_bg.mp4" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <div class="page-content">
        <div class="top-bar">
            <h2 style="margin:0;">Rafeqee - رفيقي</h2>
            <div>👤 <?php echo $_SESSION['username']; ?> | <a href="logout.php">خروج</a></div>
        </div>

        <div class="container">
            <h1>🌐 مترجم السفر</h1>

            <div class="translate-card">
                <div class="lang-row">
                    <select class="lang-select" id="fromLang">
                        <option value="ar">🇸🇦 العربية</option>
                        <option value="en">🇺🇸 الإنجليزية</option>
                        <option value="fr">🇫🇷 الفرنسية</option>
                        <option value="tr">🇹🇷 التركية</option>
                        <option value="de">🇩🇪 الألمانية</option>
                        <option value="es">🇪🇸 الإسبانية</option>
                        <option value="it">🇮🇹 الإيطالية</option>
                        <option value="ja">🇯🇵 اليابانية</option>
                        <option value="zh">🇨🇳 الصينية</option>
                        <option value="ko">🇰🇷 الكورية</option>
                        <option value="th">🇹🇭 التايلاندية</option>
                        <option value="ms">🇲🇾 الماليزية</option>
                        <option value="id">🇮🇩 الإندونيسية</option>
                        <option value="ru">🇷🇺 الروسية</option>
                        <option value="pt">🇵🇹 البرتغالية</option>
                        <option value="nl">🇳🇱 الهولندية</option>
                        <option value="pl">🇵🇱 البولندية</option>
                        <option value="fa">🇮🇷 الفارسية</option>
                        <option value="ur">🇵🇰 الأردية</option>
                        <option value="hi">🇮🇳 الهندية</option>
                    </select>

                    <button class="swap-btn" onclick="swapLangs()" title="تبديل اللغتين">⇄</button>

                    <select class="lang-select" id="toLang">
                        <option value="ar">🇸🇦 العربية</option>
                        <option value="en" selected>🇺🇸 الإنجليزية</option>
                        <option value="fr">🇫🇷 الفرنسية</option>
                        <option value="tr">🇹🇷 التركية</option>
                        <option value="de">🇩🇪 الألمانية</option>
                        <option value="es">🇪🇸 الإسبانية</option>
                        <option value="it">🇮🇹 الإيطالية</option>
                        <option value="ja">🇯🇵 اليابانية</option>
                        <option value="zh">🇨🇳 الصينية</option>
                        <option value="ko">🇰🇷 الكورية</option>
                        <option value="th">🇹🇭 التايلاندية</option>
                        <option value="ms">🇲🇾 الماليزية</option>
                        <option value="id">🇮🇩 الإندونيسية</option>
                        <option value="ru">🇷🇺 الروسية</option>
                        <option value="pt">🇵🇹 البرتغالية</option>
                        <option value="nl">🇳🇱 الهولندية</option>
                        <option value="pl">🇵🇱 البولندية</option>
                        <option value="fa">🇮🇷 الفارسية</option>
                        <option value="ur">🇵🇰 الأردية</option>
                        <option value="hi">🇮🇳 الهندية</option>
                    </select>
                </div>

                <div class="text-areas">
                    <div class="text-box">
                        <label>✏️ النص المراد ترجمته</label>
                        <textarea id="inputText" placeholder="اكتب هنا..."></textarea>
                    </div>
                    <div class="text-box">
                        <label>🌐 الترجمة</label>
                        <textarea id="outputText" readonly placeholder="ستظهر الترجمة هنا..."></textarea>
                        <button class="copy-btn" id="copyBtn" onclick="copyText()">📋 نسخ</button>
                    </div>
                </div>

                <div class="error-msg" id="errorMsg"></div>

                <button class="translate-btn" id="translateBtn" onclick="translateText()">
                    🌐 ترجم الآن
                </button>
            </div>

            <div class="phrases-section">
                <h3>📌 عبارات السفر الشائعة</h3>
                <div class="categories">
                    <button class="cat-btn active" onclick="showCategory('emergency', this)">🆘 طوارئ</button>
                    <button class="cat-btn" onclick="showCategory('hotel', this)">🏨 فندق</button>
                    <button class="cat-btn" onclick="showCategory('transport', this)">🚕 مواصلات</button>
                    <button class="cat-btn" onclick="showCategory('food', this)">🍽️ طعام</button>
                    <button class="cat-btn" onclick="showCategory('shopping', this)">🛍️ تسوق</button>
                    <button class="cat-btn" onclick="showCategory('general', this)">💬 عام</button>
                </div>
                <div class="phrases-list" id="phrasesList"></div>
            </div>

            <a href="dashboard.php" class="back-link">← العودة للرئيسية</a>
        </div>
    </div>

    <script>
        const phrases = {
            emergency: [
                { ar: "اتصل بالإسعاف من فضلك!", en: "Call an ambulance please!" },
                { ar: "أنا بحاجة لطبيب", en: "I need a doctor" },
                { ar: "أين أقرب مستشفى؟", en: "Where is the nearest hospital?" },
                { ar: "فقدت جواز سفري", en: "I lost my passport" },
                { ar: "اتصل بالشرطة", en: "Call the police" },
                { ar: "أنا في خطر", en: "I am in danger" },
            ],
            hotel: [
                { ar: "هل لديكم غرف شاغرة؟", en: "Do you have any available rooms?" },
                { ar: "كم سعر الليلة؟", en: "What is the price per night?" },
                { ar: "أريد أن أسجل الدخول", en: "I want to check in" },
                { ar: "أريد أن أسجل الخروج", en: "I want to check out" },
                { ar: "الغرفة غير نظيفة", en: "The room is not clean" },
                { ar: "أريد غرفة هادئة", en: "I want a quiet room" },
            ],
            transport: [
                { ar: "أريد الذهاب إلى المطار", en: "I want to go to the airport" },
                { ar: "كم تكلفة التاكسي؟", en: "How much does the taxi cost?" },
                { ar: "أوقف هنا من فضلك", en: "Stop here please" },
                { ar: "أين محطة المترو؟", en: "Where is the metro station?" },
                { ar: "هل هذا الباص يذهب إلى وسط المدينة؟", en: "Does this bus go to the city center?" },
                { ar: "أنا ضائع", en: "I am lost" },
            ],
            food: [
                { ar: "أريد طاولة لشخصين", en: "I want a table for two" },
                { ar: "هل لديكم قائمة طعام بالعربية؟", en: "Do you have a menu in Arabic?" },
                { ar: "أنا نباتي", en: "I am vegetarian" },
                { ar: "لا أكل الخنزير", en: "I don't eat pork" },
                { ar: "الحساب من فضلك", en: "The bill please" },
                { ar: "هذا الطعام لذيذ جداً", en: "This food is very delicious" },
            ],
            shopping: [
                { ar: "كم سعر هذا؟", en: "How much does this cost?" },
                { ar: "هل يمكنني التفاوض على السعر؟", en: "Can I negotiate the price?" },
                { ar: "أريد مقاساً أكبر", en: "I want a bigger size" },
                { ar: "هل لديكم هذا باللون الأسود؟", en: "Do you have this in black?" },
                { ar: "هل تقبلون البطاقة الائتمانية؟", en: "Do you accept credit cards?" },
                { ar: "أريد استرداد المبلغ", en: "I want a refund" },
            ],
            general: [
                { ar: "هل تتكلم العربية؟", en: "Do you speak Arabic?" },
                { ar: "لا أفهم", en: "I don't understand" },
                { ar: "أعد من فضلك", en: "Please repeat" },
                { ar: "شكراً جزيلاً", en: "Thank you very much" },
                { ar: "من أين أجد واي فاي مجاني؟", en: "Where can I find free WiFi?" },
                { ar: "أريد الذهاب إلى...", en: "I want to go to..." },
            ]
        };

        function showCategory(cat, btn) {
            document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const list = document.getElementById('phrasesList');
            list.innerHTML = '';
            phrases[cat].forEach(p => {
                const item = document.createElement('div');
                item.className = 'phrase-item';
                item.innerHTML = `
                    <div>
                        <div class="phrase-ar">${p.ar}</div>
                        <div class="phrase-use">${p.en}</div>
                    </div>
                    <button class="use-btn" onclick="usePhrase('${p.ar.replace(/'/g, "\\'")}')">استخدم ↗</button>
                `;
                list.appendChild(item);
            });
        }

        function usePhrase(text) {
            document.getElementById('inputText').value = text;
            document.getElementById('outputText').value = '';
            document.getElementById('copyBtn').style.display = 'none';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            translateText();
        }

        async function translateText() {
            const text = document.getElementById('inputText').value.trim();
            const from = document.getElementById('fromLang').value;
            const to = document.getElementById('toLang').value;
            if (!text) { showError("الرجاء كتابة نص للترجمة"); return; }
            if (from === to) { showError("الرجاء اختيار لغتين مختلفتين"); return; }
            const btn = document.getElementById('translateBtn');
            btn.innerHTML = 'جاري الترجمة... <span class="spinner"></span>';
            btn.disabled = true;
            document.getElementById('errorMsg').style.display = 'none';
            try {
                const url = `https://api.mymemory.translated.net/get?q=${encodeURIComponent(text)}&langpair=${from}|${to}`;
                const res = await fetch(url);
                const data = await res.json();
                if (data.responseStatus === 200) {
                    document.getElementById('outputText').value = data.responseData.translatedText;
                    document.getElementById('copyBtn').style.display = 'block';
                } else { showError("فشلت الترجمة، حاول مجدداً"); }
            } catch (err) { showError("تعذّر الاتصال، تحقق من اتصالك بالإنترنت"); }
            btn.innerHTML = '🌐 ترجم الآن';
            btn.disabled = false;
        }

        function swapLangs() {
            const from = document.getElementById('fromLang');
            const to = document.getElementById('toLang');
            const inputText = document.getElementById('inputText');
            const outputText = document.getElementById('outputText');
            const tempLang = from.value; from.value = to.value; to.value = tempLang;
            const tempText = inputText.value; inputText.value = outputText.value; outputText.value = tempText;
            document.getElementById('copyBtn').style.display = outputText.value ? 'block' : 'none';
        }

        function copyText() {
            const text = document.getElementById('outputText').value;
            navigator.clipboard.writeText(text).then(() => {
                const btn = document.getElementById('copyBtn');
                btn.textContent = '✅ تم النسخ';
                setTimeout(() => btn.textContent = '📋 نسخ', 2000);
            });
        }

        function showError(msg) {
            const err = document.getElementById('errorMsg');
            err.textContent = '⚠️ ' + msg;
            err.style.display = 'block';
        }

        showCategory('emergency', document.querySelector('.cat-btn'));

        document.getElementById('inputText').addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'Enter') translateText();
        });
    </script>
</body>
</html>