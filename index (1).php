<?php
include 'config.php';

// التحقق من حالة تسجيل الدخول
$is_logged_in = isset($_SESSION['user_id']) ? true : false;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المساعد الذكي للقبول الجامعي المباشر</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Cairo', sans-serif; 
            /* الخلفية المتدرجة الزرقاء الملكية الفخمة نفس الصورة تماماً */
            background: radial-gradient(circle at top, #0c2054 0%, #050b1e 70%);
        }
        .nav-blur {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="text-gray-200 min-h-screen flex flex-col justify-between overflow-x-hidden">

    <nav class="nav-blur sticky top-0 z-50 px-4 py-3 flex justify-between items-center max-w-7xl mx-auto mt-4 rounded-2xl w-[92%]">
        <div>
            <a href="register.php?action=signup" class="bg-gradient-to-r from-blue-600 to-fuchsia-600 hover:opacity-90 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-lg shadow-blue-500/10">ابدأ مجاناً</a>
        </div>
        
        <div class="flex items-center gap-4">
            <?php if ($is_logged_in): ?>
                <a href="dashboard.php" class="text-xs font-bold text-gray-300 hover:text-white transition">لوحة التحكم 🏠</a>
                <a href="logout.php" class="text-xs font-bold text-red-400 hover:text-red-300 transition">خروج</a>
            <?php else: ?>
                <a href="register.php?action=login" class="text-xs font-bold text-gray-300 hover:text-white transition">تسجيل الدخول</a>
            <?php endif; ?>
        </div>

        <div class="flex items-center gap-2">
            <span class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-xs font-black px-3 py-1.5 rounded-xl shadow-md tracking-wider flex items-center gap-1">
                🎓 SAA
            </span>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto text-center px-6 pt-12 pb-6 flex-grow flex flex-col justify-center items-center space-y-6">
        
        <div class="inline-block bg-blue-950/40 border border-blue-800/40 text-blue-400 text-[11px] font-bold px-4 py-1.5 rounded-full shadow-inner">
            توجيه أكاديمي مدعوم بنماذج LLMS
        </div>

        <h1 class="text-3xl sm:text-5xl font-black text-white leading-tight tracking-wide">
            المساعد الذكي <br>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 via-indigo-300 to-purple-400">للقبول الجامعي المباشر</span>
        </h1>

        <p class="text-xs sm:text-sm text-gray-400 max-w-xl mx-auto leading-relaxed font-medium">
            اكتشف التخصص المناسب لقدراتك الفردية، تحقق من أهليتك الفورية بناءً على معايير اللوائح الأكاديمية، وتلقى إرشادات مخصصة يمنع تشتتك.
        </p>

        <div class="w-full max-w-md pt-4">
            <button onclick="handleStartClick()" class="w-full bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 hover:opacity-95 text-white font-bold text-sm py-3.5 px-6 rounded-xl transition duration-300 shadow-xl shadow-indigo-600/20 tracking-wide flex items-center justify-center gap-2">
                ابدأ رحلتك الأكاديمية الآن ←
            </button>
        </div>

        <div class="grid grid-cols-3 gap-4 w-full max-w-lg pt-12 text-center">
            <div class="space-y-1">
                <div class="text-xl sm:text-2xl font-black text-white tracking-tight">+8</div>
                <div class="text-[10px] text-gray-500 font-bold">تخصصات كلية معتمدة</div>
            </div>
            <div class="space-y-1 border-x border-gray-900/40">
                <div class="text-xl sm:text-2xl font-black bg-clip-text text-transparent bg-gradient-to-r from-pink-400 to-purple-400 tracking-tight">LLM</div>
                <div class="text-[10px] text-gray-500 font-bold">محرك معالجة فوري</div>
            </div>
            <div class="space-y-1">
                <div class="text-xl sm:text-2xl font-black text-emerald-400 tracking-tight">100%</div>
                <div class="text-[10px] text-gray-500 font-bold">أتمتة وحفظ ذكي</div>
            </div>
        </div>

    </main>

    <script>
        const isLoggedIn = <?php echo $is_logged_in ? 'true' : 'false'; ?>;

        function handleStartClick() {
            if (isLoggedIn) {
                // يدخل طوالي لقسم المساعد الحواري داخل لوحة التحكم
                window.location.href = 'dashboard.php#chat-section';
            } else {
                // إذا مو مسجل، يوديه لصفحة تسجيل الدخول عشان يدخل طوالي بعدها
                window.location.href = 'register.php?action=login';
            }
        }
    </script>

    <footer class="nav-blur border-t border-white/5 w-full py-5 px-6 mt-6">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-right">
            
            <div class="text-[11px] text-gray-500 space-y-0.5">
                <p class="font-bold text-gray-400">📍 المقر الرئيسي: الخرطوم، منطقة الجريف غرب — المجمع الأكاديمي للذكاء الاصطناعي</p>
                <p>جميع الحقوق محفوظة لنظام الاستدلال الموحد والقبول الفوري (SAA) © 2026</p>
            </div>

            <div class="text-[11px] text-gray-500 flex flex-col gap-0.5 items-center md:items-end">
                <div>
                    الهاتف: <span class="text-gray-300 font-bold select-all" dir="ltr">0902103267</span> <span class="text-gray-800 mx-1">|</span> <span class="text-gray-300 font-bold select-all" dir="ltr">0100285422</span>
                </div>
                <div>
                    البريد الإلكتروني: <a href="mailto:Zydadl75@gmail.com" class="text-blue-400/80 font-bold hover:underline select-all" dir="ltr">Zydadl75@gmail.com</a>
                </div>
            </div>

        </div>
    </footer>

</body>
</html>