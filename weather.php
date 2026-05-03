<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>طقس بلد السفر - رفيقي</title>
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
            background: rgba(5, 15, 50, 0.5);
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

        h1 { text-align: center; color: white; margin-bottom: 30px; font-size: 28px; text-shadow: 0 2px 15px rgba(0,0,0,0.5); }

        /* بطاقة البحث */
        .search-card {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 25px;
        }

        .search-card label {
            display: block;
            font-weight: 600;
            color: white;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .search-row { display: flex; gap: 12px; }

        .search-row input {
            flex: 1;
            padding: 14px 18px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 12px;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .search-row input::placeholder { color: rgba(255,255,255,0.6); }
        .search-row input:focus { border-color: rgba(255,255,255,0.6); background: rgba(255,255,255,0.2); }

        .search-btn {
            padding: 14px 28px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            white-space: nowrap;
        }

        .search-btn:hover { transform: translateY(-2px); }
        .search-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        /* مدن سريعة */
        .quick-cities { margin-top: 20px; }
        .quick-cities p { font-size: 13px; color: rgba(255,255,255,0.8); margin-bottom: 10px; font-weight: 600; }

        .city-btns { display: flex; flex-wrap: wrap; gap: 8px; }

        .city-btn {
            padding: 7px 14px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 20px;
            background: rgba(255,255,255,0.1);
            cursor: pointer;
            font-size: 13px;
            transition: 0.2s;
            color: white;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .city-btn:hover { background: rgba(255,255,255,0.25); border-color: rgba(255,255,255,0.5); }

        /* بطاقة النتيجة */
        .weather-card {
            background: linear-gradient(135deg, rgba(78,84,200,0.7), rgba(143,148,251,0.7));
            backdrop-filter: blur(16px);
            border-radius: 24px;
            padding: 35px;
            color: white;
            text-align: center;
            display: none;
            animation: fadeIn 0.5s ease;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.2);
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        .weather-card .city-name { font-size: 26px; font-weight: bold; margin-bottom: 5px; }
        .weather-card .weather-icon { font-size: 80px; margin: 15px 0; line-height: 1; }
        .weather-card .temp { font-size: 64px; font-weight: bold; line-height: 1; }
        .weather-card .feels-like { font-size: 14px; opacity: 0.85; margin-top: 5px; }
        .weather-card .description { font-size: 18px; margin: 15px 0; opacity: 0.9; }

        .weather-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 25px;
        }

        .detail-box {
            background: rgba(255,255,255,0.15);
            border-radius: 14px;
            padding: 15px 10px;
        }

        .detail-box .detail-icon { font-size: 22px; margin-bottom: 5px; }
        .detail-box .detail-label { font-size: 11px; opacity: 0.8; margin-bottom: 3px; }
        .detail-box .detail-value { font-size: 16px; font-weight: bold; }

        .weather-tip {
            background: rgba(255,255,255,0.15);
            border-radius: 14px;
            padding: 15px 20px;
            margin-top: 20px;
            font-size: 14px;
            text-align: right;
            border-right: 4px solid rgba(255,255,255,0.5);
        }

        .error-box {
            background: rgba(231,76,60,0.2);
            border: 1px solid rgba(231,76,60,0.5);
            border-radius: 14px;
            padding: 20px;
            color: #ffb3b3;
            text-align: center;
            display: none;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
        }

        .loading-box {
            text-align: center;
            padding: 30px;
            color: white;
            display: none;
        }

        .spinner {
            display: inline-block;
            width: 40px; height: 40px;
            border: 4px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-bottom: 10px;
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
    </style>
</head>
<body>

    <div class="video-bg">
        <video autoplay muted loop playsinline>
            <source src="assets/vi/weather_bg.mp4" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <div class="page-content">
        <div class="top-bar">
            <h2 style="margin:0;">Rafeqee - رفيقي</h2>
            <div>👤 <?php echo $_SESSION['username']; ?> | <a href="logout.php">خروج</a></div>
        </div>

        <div class="container">
            <h1>🌤️ طقس بلد السفر</h1>

            <div class="search-card">
                <label>🌍 اكتب اسم المدينة أو البلد</label>
                <div class="search-row">
                    <input type="text" id="cityInput" placeholder="مثال: Dubai, London, Istanbul..." onkeypress="if(event.key==='Enter') getWeather()">
                    <button class="search-btn" id="searchBtn" onclick="getWeather()">🔍 ابحث</button>
                </div>

                <div class="quick-cities">
                    <p>وجهات شائعة:</p>
                    <div class="city-btns">
                        <button class="city-btn" onclick="quickSearch('Dubai')">🇦🇪 دبي</button>
                        <button class="city-btn" onclick="quickSearch('Istanbul')">🇹🇷 إسطنبول</button>
                        <button class="city-btn" onclick="quickSearch('London')">🇬🇧 لندن</button>
                        <button class="city-btn" onclick="quickSearch('Paris')">🇫🇷 باريس</button>
                        <button class="city-btn" onclick="quickSearch('Cairo')">🇪🇬 القاهرة</button>
                        <button class="city-btn" onclick="quickSearch('Kuala Lumpur')">🇲🇾 كوالالمبور</button>
                        <button class="city-btn" onclick="quickSearch('Bangkok')">🇹🇭 بانكوك</button>
                        <button class="city-btn" onclick="quickSearch('New York')">🇺🇸 نيويورك</button>
                        <button class="city-btn" onclick="quickSearch('Tokyo')">🇯🇵 طوكيو</button>
                        <button class="city-btn" onclick="quickSearch('Riyadh')">🇸🇦 الرياض</button>
                        <button class="city-btn" onclick="quickSearch('Amman')">🇯🇴 عمّان</button>
                        <button class="city-btn" onclick="quickSearch('Rome')">🇮🇹 روما</button>
                    </div>
                </div>
            </div>

            <div class="loading-box" id="loadingBox">
                <div class="spinner"></div>
                <p>جاري تحميل بيانات الطقس...</p>
            </div>

            <div class="error-box" id="errorBox"></div>

            <div class="weather-card" id="weatherCard">
                <div class="city-name" id="cityName"></div>
                <div class="weather-icon" id="weatherIcon"></div>
                <div class="temp" id="temp"></div>
                <div class="feels-like" id="feelsLike"></div>
                <div class="description" id="description"></div>
                <div class="weather-details">
                    <div class="detail-box">
                        <div class="detail-icon">💧</div>
                        <div class="detail-label">الرطوبة</div>
                        <div class="detail-value" id="humidity">-</div>
                    </div>
                    <div class="detail-box">
                        <div class="detail-icon">💨</div>
                        <div class="detail-label">الرياح</div>
                        <div class="detail-value" id="wind">-</div>
                    </div>
                    <div class="detail-box">
                        <div class="detail-icon">🌡️</div>
                        <div class="detail-label">أعلى / أدنى</div>
                        <div class="detail-value" id="minmax">-</div>
                    </div>
                </div>
                <div class="weather-tip" id="weatherTip"></div>
            </div>

            <a href="dashboard.php" class="back-link">← العودة للرئيسية</a>
        </div>
    </div>

    <script>
        async function getWeather() {
            const city = document.getElementById('cityInput').value.trim();
            if (!city) { showError("الرجاء إدخال اسم المدينة"); return; }
            showLoading();
            try {
                const res = await fetch(`https://wttr.in/${encodeURIComponent(city)}?format=j1`);
                if (!res.ok) throw new Error("not found");
                const data = await res.json();
                const current = data.current_condition[0];
                const area = data.nearest_area[0];
                const cityName = area.areaName[0].value + "، " + area.country[0].value;
                const tempC = current.temp_C;
                const feelsLike = current.FeelsLikeC;
                const humidity = current.humidity;
                const windKmph = current.windspeedKmph;
                const desc = current.weatherDesc[0].value;
                const maxTemp = data.weather[0].maxtempC;
                const minTemp = data.weather[0].mintempC;
                const weatherCode = parseInt(current.weatherCode);
                document.getElementById('cityName').textContent = cityName;
                document.getElementById('weatherIcon').textContent = getWeatherIcon(weatherCode);
                document.getElementById('temp').textContent = tempC + "°C";
                document.getElementById('feelsLike').textContent = "يبدو كأنه " + feelsLike + "°C";
                document.getElementById('description').textContent = translateDesc(desc);
                document.getElementById('humidity').textContent = humidity + "%";
                document.getElementById('wind').textContent = windKmph + " كم/س";
                document.getElementById('minmax').textContent = maxTemp + "° / " + minTemp + "°";
                document.getElementById('weatherTip').innerHTML = "💡 " + getTip(parseInt(tempC), desc);
                hideAll();
                document.getElementById('weatherCard').style.display = 'block';
            } catch (err) {
                showError("تعذّر العثور على بيانات هذه المدينة. تأكد من كتابة الاسم بالإنجليزي.");
            }
        }

        function quickSearch(city) {
            document.getElementById('cityInput').value = city;
            getWeather();
        }

        function getWeatherIcon(code) {
            if (code === 113) return "☀️";
            if (code === 116) return "⛅";
            if (code === 119 || code === 122) return "☁️";
            if ([143,248,260].includes(code)) return "🌫️";
            if ([176,293,296,353,356].includes(code)) return "🌧️";
            if ([179,182,185,227,230,323,326,329,332,335,338,350,368,371,374,377].includes(code)) return "❄️";
            if ([200,386,389,392,395].includes(code)) return "⛈️";
            return "🌤️";
        }

        function translateDesc(desc) {
            const t = { "Sunny":"مشمس","Clear":"صافٍ","Partly cloudy":"غائم جزئياً","Cloudy":"غائم","Overcast":"ملبّد بالغيوم","Mist":"ضبابي","Fog":"ضباب كثيف","Light rain":"أمطار خفيفة","Moderate rain":"أمطار معتدلة","Heavy rain":"أمطار غزيرة","Light snow":"ثلج خفيف","Moderate snow":"ثلج معتدل","Heavy snow":"ثلج كثيف","Thundery outbreaks possible":"عواصف رعدية محتملة","Blizzard":"عاصفة ثلجية","Patchy rain possible":"أمطار متفرقة محتملة" };
            return t[desc] || desc;
        }

        function getTip(temp, desc) {
            if (temp >= 35) return "الجو حار جداً! احرص على شرب الماء بكثرة وتجنب الشمس المباشرة.";
            if (temp >= 25) return "الجو دافئ ومناسب. ارتدِ ملابس خفيفة وضع واقي الشمس.";
            if (temp >= 15) return "الجو معتدل. ارتدِ طبقة خفيفة إضافية للمساء.";
            if (temp >= 5)  return "الجو بارد. احضر معطفاً دافئاً وملابس مناسبة.";
            return "الجو بارد جداً! احضر ملابس شتوية ثقيلة وكفوف وقبعة.";
        }

        function showLoading() {
            document.getElementById('loadingBox').style.display = 'block';
            document.getElementById('weatherCard').style.display = 'none';
            document.getElementById('errorBox').style.display = 'none';
            document.getElementById('searchBtn').disabled = true;
        }

        function showError(msg) {
            hideAll();
            const box = document.getElementById('errorBox');
            box.textContent = "⚠️ " + msg;
            box.style.display = 'block';
        }

        function hideAll() {
            document.getElementById('loadingBox').style.display = 'none';
            document.getElementById('errorBox').style.display = 'none';
            document.getElementById('searchBtn').disabled = false;
        }
    </script>
</body>
</html>