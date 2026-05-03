<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: index.php"); exit; }
$API_KEY = "832181ce4cecb55d7c6f667b";
$api_configured = ($API_KEY !== "YOUR_API_KEY_HERE");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تحويل العملات - رفيقي</title>
    <style>
        :root {
            --primary: #4e54c8;
            --primary-light: #8f94fb;
            --success: #27ae60;
            --gold: #f1c40f;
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

        .container { max-width: 700px; margin: auto; }

        h1 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-size: 28px;
            text-shadow: 0 2px 15px rgba(0,0,0,0.5);
        }

        /* بطاقة المحوّل */
        .converter-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .input-group { margin-bottom: 20px; }

        .input-group label {
            display: block;
            font-weight: 600;
            color: rgba(255,255,255,0.9);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .input-row { display: flex; gap: 12px; }

        .input-row input[type="number"] {
            flex: 1;
            padding: 14px 18px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 12px;
            font-size: 20px;
            font-weight: bold;
            color: white;
            background: rgba(255,255,255,0.15);
            transition: 0.3s;
            outline: none;
        }

        .input-row input[type="number"]:focus {
            border-color: rgba(255,255,255,0.5);
            background: rgba(255,255,255,0.2);
        }

        .currency-select {
            padding: 14px 16px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 12px;
            font-size: 15px;
            background: rgba(255,255,255,0.15);
            color: white;
            cursor: pointer;
            transition: 0.3s;
            outline: none;
            min-width: 140px;
        }

        .currency-select option { background: #2a2a4a; color: white; }
        .currency-select:focus { border-color: rgba(255,255,255,0.5); }

        .swap-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 15px 0;
        }

        .swap-btn button {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(78,84,200,0.3);
        }

        .swap-btn button:hover { transform: rotate(180deg) scale(1.1); }

        .convert-btn {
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
            margin-top: 10px;
            box-shadow: 0 6px 20px rgba(78,84,200,0.3);
        }

        .convert-btn:hover { transform: translateY(-2px); }
        .convert-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        /* نتيجة التحويل */
        .result-box {
            margin-top: 25px;
            padding: 25px;
            background: rgba(78,84,200,0.3);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.25);
            display: none;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .result-amount { font-size: 42px; font-weight: bold; color: white; margin-bottom: 5px; }
        .result-label { color: rgba(255,255,255,0.8); font-size: 14px; }
        .rate-info {
            margin-top: 12px;
            padding: 10px 15px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            font-size: 13px;
            color: rgba(255,255,255,0.8);
            display: inline-block;
        }

        .error-box {
            margin-top: 20px;
            padding: 15px 20px;
            background: rgba(231,76,60,0.2);
            border: 1px solid rgba(231,76,60,0.5);
            border-radius: 12px;
            color: #ffb3b3;
            text-align: center;
            display: none;
        }

        .quick-currencies { margin-top: 25px; }

        .quick-currencies h3 {
            font-size: 14px;
            color: rgba(255,255,255,0.8);
            margin-bottom: 12px;
            font-weight: 600;
        }

        .quick-btns { display: flex; flex-wrap: wrap; gap: 8px; }

        .quick-btn {
            padding: 8px 16px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 20px;
            background: rgba(255,255,255,0.1);
            cursor: pointer;
            font-size: 13px;
            transition: 0.2s;
            color: white;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .quick-btn:hover { background: rgba(255,255,255,0.25); border-color: rgba(255,255,255,0.5); }

        .update-time { text-align: center; color: rgba(255,255,255,0.6); font-size: 12px; margin-top: 15px; }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover { color: white; }

        .spinner {
            display: inline-block;
            width: 20px; height: 20px;
            border: 3px solid rgba(255,255,255,0.4);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            vertical-align: middle;
            margin-left: 8px;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .api-notice {
            background: rgba(255,248,225,0.15);
            border: 1px solid rgba(255,224,130,0.4);
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #ffe082;
        }

        .api-notice code {
            background: rgba(255,255,255,0.15);
            padding: 2px 6px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <div class="video-bg">
        <video autoplay muted loop playsinline>
            <source src="assets/vi/currency_bg.mp4" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <div class="page-content">
        <div class="top-bar">
            <h2 style="margin:0;">Rafeqee - رفيقي</h2>
            <div>👤 <?php echo $_SESSION['username']; ?> | <a href="logout.php">خروج</a></div>
        </div>

        <div class="container">
            <h1>💱 تحويل العملات</h1>

            <?php if (!$api_configured): ?>
            <div class="api-notice">
                <strong>⚙️ خطوة مطلوبة:</strong> لتفعيل التحويل بأسعار حقيقية:<br><br>
                1. سجّل مجاناً على <strong>exchangerate-api.com</strong><br>
                2. انسخ الـ API Key وضعه في الملف بدلاً من <code>YOUR_API_KEY_HERE</code>
            </div>
            <?php endif; ?>

            <div class="converter-card">
                <div class="input-group">
                    <label>💰 المبلغ والعملة</label>
                    <div class="input-row">
                        <input type="number" id="amount" value="100" min="0" step="any" placeholder="أدخل المبلغ">
                        <select class="currency-select" id="fromCurrency">
                            <option value="JOD">🇯🇴 دينار أردني (JOD)</option>
                            <option value="USD" selected>🇺🇸 دولار أمريكي (USD)</option>
                            <option value="EUR">🇪🇺 يورو (EUR)</option>
                            <option value="GBP">🇬🇧 جنيه إسترليني (GBP)</option>
                            <option value="SAR">🇸🇦 ريال سعودي (SAR)</option>
                            <option value="AED">🇦🇪 درهم إماراتي (AED)</option>
                            <option value="TRY">🇹🇷 ليرة تركية (TRY)</option>
                            <option value="EGP">🇪🇬 جنيه مصري (EGP)</option>
                            <option value="JPY">🇯🇵 ين ياباني (JPY)</option>
                            <option value="CAD">🇨🇦 دولار كندي (CAD)</option>
                            <option value="AUD">🇦🇺 دولار أسترالي (AUD)</option>
                            <option value="CHF">🇨🇭 فرنك سويسري (CHF)</option>
                            <option value="CNY">🇨🇳 يوان صيني (CNY)</option>
                            <option value="INR">🇮🇳 روبية هندية (INR)</option>
                            <option value="MYR">🇲🇾 رينغيت ماليزي (MYR)</option>
                            <option value="THB">🇹🇭 بات تايلاندي (THB)</option>
                            <option value="KWD">🇰🇼 دينار كويتي (KWD)</option>
                            <option value="QAR">🇶🇦 ريال قطري (QAR)</option>
                            <option value="BHD">🇧🇭 دينار بحريني (BHD)</option>
                            <option value="OMR">🇴🇲 ريال عُماني (OMR)</option>
                            <option value="MAD">🇲🇦 درهم مغربي (MAD)</option>
                            <option value="TND">🇹🇳 دينار تونسي (TND)</option>
                        </select>
                    </div>
                </div>

                <div class="swap-btn">
                    <button onclick="swapCurrencies()" title="تبديل العملتين">⇅</button>
                </div>

                <div class="input-group">
                    <label>🌍 العملة المستهدفة (بلد السفر)</label>
                    <div class="input-row">
                        <select class="currency-select" id="toCurrency" style="flex:1">
                            <option value="JOD">🇯🇴 دينار أردني (JOD)</option>
                            <option value="USD">🇺🇸 دولار أمريكي (USD)</option>
                            <option value="EUR" selected>🇪🇺 يورو (EUR)</option>
                            <option value="GBP">🇬🇧 جنيه إسترليني (GBP)</option>
                            <option value="SAR">🇸🇦 ريال سعودي (SAR)</option>
                            <option value="AED">🇦🇪 درهم إماراتي (AED)</option>
                            <option value="TRY">🇹🇷 ليرة تركية (TRY)</option>
                            <option value="EGP">🇪🇬 جنيه مصري (EGP)</option>
                            <option value="JPY">🇯🇵 ين ياباني (JPY)</option>
                            <option value="CAD">🇨🇦 دولار كندي (CAD)</option>
                            <option value="AUD">🇦🇺 دولار أسترالي (AUD)</option>
                            <option value="CHF">🇨🇭 فرنك سويسري (CHF)</option>
                            <option value="CNY">🇨🇳 يوان صيني (CNY)</option>
                            <option value="INR">🇮🇳 روبية هندية (INR)</option>
                            <option value="MYR">🇲🇾 رينغيت ماليزي (MYR)</option>
                            <option value="THB">🇹🇭 بات تايلاندي (THB)</option>
                            <option value="KWD">🇰🇼 دينار كويتي (KWD)</option>
                            <option value="QAR">🇶🇦 ريال قطري (QAR)</option>
                            <option value="BHD">🇧🇭 دينار بحريني (BHD)</option>
                            <option value="OMR">🇴🇲 ريال عُماني (OMR)</option>
                            <option value="MAD">🇲🇦 درهم مغربي (MAD)</option>
                            <option value="TND">🇹🇳 دينار تونسي (TND)</option>
                        </select>
                    </div>
                </div>

                <button class="convert-btn" id="convertBtn" onclick="convertCurrency()" <?php if(!$api_configured) echo 'disabled'; ?>>
                    <?php echo $api_configured ? '🔄 تحويل الآن' : '⚙️ أضف API Key أولاً'; ?>
                </button>

                <div class="result-box" id="resultBox">
                    <div class="result-amount" id="resultAmount">0.00</div>
                    <div class="result-label" id="resultLabel"></div>
                    <div class="rate-info" id="rateInfo"></div>
                </div>

                <div class="error-box" id="errorBox"></div>
                <div class="update-time" id="updateTime"></div>

                <div class="quick-currencies">
                    <h3>وجهات شائعة — اختر عملة سريعة:</h3>
                    <div class="quick-btns">
                        <button class="quick-btn" onclick="setToCurrency('USD')">🇺🇸 USD</button>
                        <button class="quick-btn" onclick="setToCurrency('EUR')">🇪🇺 EUR</button>
                        <button class="quick-btn" onclick="setToCurrency('GBP')">🇬🇧 GBP</button>
                        <button class="quick-btn" onclick="setToCurrency('TRY')">🇹🇷 TRY</button>
                        <button class="quick-btn" onclick="setToCurrency('EGP')">🇪🇬 EGP</button>
                        <button class="quick-btn" onclick="setToCurrency('SAR')">🇸🇦 SAR</button>
                        <button class="quick-btn" onclick="setToCurrency('AED')">🇦🇪 AED</button>
                        <button class="quick-btn" onclick="setToCurrency('JPY')">🇯🇵 JPY</button>
                        <button class="quick-btn" onclick="setToCurrency('THB')">🇹🇭 THB</button>
                        <button class="quick-btn" onclick="setToCurrency('MAD')">🇲🇦 MAD</button>
                    </div>
                </div>
            </div>

            <a href="dashboard.php" class="back-link">← العودة للرئيسية</a>
        </div>
    </div>

    <script>
        const API_KEY = "<?php echo $API_KEY; ?>";

        async function convertCurrency() {
            const amount = parseFloat(document.getElementById('amount').value);
            const from = document.getElementById('fromCurrency').value;
            const to = document.getElementById('toCurrency').value;
            if (!amount || amount <= 0) { showError("الرجاء إدخال مبلغ صحيح أكبر من صفر"); return; }
            if (from === to) { showError("الرجاء اختيار عملتين مختلفتين"); return; }
            const btn = document.getElementById('convertBtn');
            btn.innerHTML = 'جاري التحويل... <span class="spinner"></span>';
            btn.disabled = true;
            hideAll();
            try {
                const res = await fetch(`https://v6.exchangerate-api.com/v6/${API_KEY}/pair/${from}/${to}/${amount}`);
                const data = await res.json();
                if (data.result === "success") {
                    const converted = data.conversion_result.toFixed(2);
                    const rate = data.conversion_rate.toFixed(6);
                    const updateDate = new Date(data.time_last_update_utc).toLocaleDateString('ar-EG', { year: 'numeric', month: 'long', day: 'numeric' });
                    document.getElementById('resultAmount').textContent = `${converted} ${to}`;
                    document.getElementById('resultLabel').textContent = `${amount} ${from} تساوي`;
                    document.getElementById('rateInfo').textContent = `سعر الصرف: 1 ${from} = ${rate} ${to}`;
                    document.getElementById('updateTime').textContent = `آخر تحديث: ${updateDate}`;
                    document.getElementById('resultBox').style.display = 'block';
                } else { showError("حدث خطأ في جلب البيانات."); }
            } catch (err) { showError("تعذّر الاتصال بالخادم."); }
            btn.innerHTML = '🔄 تحويل الآن';
            btn.disabled = false;
        }

        function swapCurrencies() {
            const from = document.getElementById('fromCurrency');
            const to = document.getElementById('toCurrency');
            const temp = from.value; from.value = to.value; to.value = temp;
            hideAll();
        }

        function setToCurrency(code) { document.getElementById('toCurrency').value = code; hideAll(); }

        function showError(msg) {
            const box = document.getElementById('errorBox');
            box.textContent = "⚠️ " + msg;
            box.style.display = 'block';
        }

        function hideAll() {
            document.getElementById('resultBox').style.display = 'none';
            document.getElementById('errorBox').style.display = 'none';
            document.getElementById('updateTime').textContent = '';
        }

        document.getElementById('amount').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') convertCurrency();
        });
    </script>
</body>
</html>