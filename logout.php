<?php
session_start();

// مسح كل بيانات الجلسة
$_SESSION = array();

// حذف ملف تعريف الارتباط الخاص بالجلسة
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// إنهاء الجلسة
session_destroy();

// إعادة التوجيه إلى صفحة تسجيل الدخول
header("Location: index.php");
exit;
?>