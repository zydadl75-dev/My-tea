<?php
// تفعيل عرض الأخطاء مؤقتاً لتتبع حالة الاتصال البرمجي مع الاستضافة
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// البيانات المستخرجة بدقة من لوحة تحكم استضافتك الحالية (phpMyAdmin)
define('DB_HOST', 'sql304.infinityfree.com'); 
define('DB_USER', 'if0_41776326');      
define('DB_PASS', 'gnvrst3gfL'); // ضع هنا كلمة مرور الاستضافة الخاصة بك
define('DB_NAME', 'if0_41776326_My'); 

// 🔑 تم دمج مفتاح الـ API الخاص بك بنجاح هنا
define('OPENAI_API_KEY', 'Sk-proj-9VM4fD4N0ZHFOcQ7Xe7vc94CucxBHVZl1BBzbSynGQzY-6A0saF59WSQxMu_9zdHIaZIM8NfgoT3BlbkFJboC4hObM3J8VPNN2PdsEIsQwXO-ezxEOkYilNg-jyrFLqwNgjvI9wSKQBZ5kxVaMvcoc4fSd4A');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PHP_SESSION_NONE);
} catch (PDOException $e) {
    die("<div style='direction:rtl; text-align:center; padding:20px; color:red; font-family:sans-serif;'>فشل الاتصال بقاعدة بيانات الاستضافة. يرجى التحقق من كلمة مرور السيرفر في ملف config.php</div>");
}
?>