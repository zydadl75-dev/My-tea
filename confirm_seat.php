<?php
include 'config.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php?action=login");
    exit;
}

$user_id = $_SESSION['user_id'];
$error_msg = '';
$registration_success = false;
$registered_dept_name = '';

// مصفوفة التخصصات المعتمدة لمطابقة الاختيار برمجياً
$departments = [
    'ai'  => ['name' => 'هندسة الذكاء الاصطناعي', 'min_gpa' => 88, 'stream' => 'علمي'],
    'swe' => ['name' => 'هندسة البرمجيات المتطورة', 'min_gpa' => 85, 'stream' => 'علمي'],
    'cs'  => ['name' => 'علوم الحاسوب ونظم التشغيل', 'min_gpa' => 80, 'stream' => 'علمي'],
    'mis' => ['name' => 'نظم المعلومات الإدارية (MIS)', 'min_gpa' => 78, 'stream' => 'الكل'],
    'bus' => ['name' => 'إدارة الأعمال الرقمية', 'min_gpa' => 75, 'stream' => 'الكل'],
    'eng' => ['name' => 'الآداب واللغة الإنجليزية', 'min_gpa' => 70, 'stream' => 'الكل']
];

// جلب بيانات الطالب الأساسية
$stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

// جلب اسم الطالب الكامل من جدول الحسابات الأساسي (users) إذا وجد
$user_stmt = $pdo->prepare("SELECT fullname FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user_data = $user_stmt->fetch(PDO::FETCH_ASSOC);
$student_name = $user_data['fullname'] ?? 'الطالب الكريم';

// معالجة الضغط الفوري على زر التقديم من المودال
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['dept_key'])) {
    $selected_key = $_POST['dept_key'];

    if (isset($departments[$selected_key]) && $profile) {
        $target = $departments[$selected_key];
        $student_gpa = floatval($profile['gpa_percentage'] ?? 0);
        $student_stream = $profile['stream_type'] ?? '';

        // الفحص الصارم للأهلية واللوائح
        if ($target['stream'] !== 'الكل' && $target['stream'] !== $student_stream) {
            $error_msg = "فشل نظام القبول: التخصص يتطلب مساراً ({$target['stream']}) ومسارك الحالي هو ({$student_stream}).";
        } elseif ($student_gpa < $target['min_gpa']) {
            $error_msg = "فشل نظام القبول: معدلك الحالي ({$student_gpa}%) دون الحد الأدنى التنافسي المسموح وهو ({$target['min_gpa']}%).";
        } else {
            // تحديث قاعدة البيانات فوراً وحجز المقعد رسميًا
            $update_stmt = $pdo->prepare("UPDATE student_profiles SET registered_department = ? WHERE user_id = ?");
            $update_stmt->execute([$target['name'], $user_id]);
            
            $registration_success = true;
            $registered_dept_name = $target['name'];
        }
    } else {
        $error_msg = "حدث خطأ غير متوقع، التخصص المختار غير مدرج بالمنظومة الأكاديمية.";
    }
} else {
    // إذا دخل الصفحة مباشرة بدون إرسال فورم، نتحقق هل هو مسجل مسبقاً؟
    if (!empty($profile['registered_department'])) {
        $registration_success = true;
        $registered_dept_name = $profile['registered_department'];
    } else {
        // إذا لم يكن مسجلاً نرجعه للوحة التحكم
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAA - تأكيد حجز المقعد الفوري</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #050811; }
        .receipt-card { background: rgba(13, 20, 38, 0.8); backdrop-filter: blur(20px); border: 1px solid rgba(16, 185, 129, 0.2); }
        @media print { .no-print { display: none; } body { background: white; color: black; } }
    </style>
</head>
<body class="text-gray-200 min-h-screen flex flex-col justify-between p-4">

    <div class="max-w-xl w-full mx-auto my-auto">
        <?php if (!$registration_success): ?>
            <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-6 text-center space-y-4">
                <div class="text-4xl text-red-500">❌</div>
                <h2 class="text-lg font-bold text-white">لم يتم إتمام الحجز الفوري</h2>
                <p class="text-xs text-gray-400 leading-relaxed"><?php echo $error_msg; ?></p>
                <a href="dashboard.php" class="inline-block bg-gray-850 hover:bg-gray-800 text-white text-xs font-bold px-6 py-2.5 rounded-xl border border-gray-700 transition">العودة للوحة التحكم وتعديل البيانات</a>
            </div>
        <?php else: ?>
            <div class="receipt-card rounded-3xl p-6 space-y-6 shadow-2xl relative overflow-hidden shadow-emerald-950/20">
                
                <div class="absolute top-0 inset-x-0 h-2 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                
                <div class="text-center space-y-1.5">
                    <div class="w-14 h-14 bg-emerald-500/20 text-emerald-400 rounded-full flex items-center justify-center mx-auto text-2xl border border-emerald-500/30 animate-bounce">✓</div>
                    <h2 class="text-md font-black text-white tracking-wide">تم تأكيد حجز المقعد الفوري بنجاح!</h2>
                    <p class="text-[10px] text-gray-400">تم توقيع وثيقة التسجيل الأكاديمية وإرسالها للسيرفر المركزي</p>
                </div>

                <div class="bg-gray-950/80 border border-gray-900 rounded-2xl p-4 space-y-3.5 text-xs">
                    <div class="border-b border-gray-900 pb-2 flex justify-between items-center">
                        <span class="text-gray-400 font-bold">🏫 الكلية المخصصة:</span>
                        <span class="text-emerald-400 font-black text-xs"><?php echo htmlspecialchars($registered_dept_name); ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">👤 اسم الطالب الثلاثي:</span>
                        <span class="text-white font-bold"><?php echo htmlspecialchars($student_name); ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">📈 النسبة المئوية المعتمدة:</span>
                        <span class="text-white font-bold" dir="ltr"><?php echo htmlspecialchars($profile['gpa_percentage'] ?? '0'); ?> %</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">💻 مسار الشهادة الثانوية:</span>
                        <span class="text-white font-bold"><?php echo htmlspecialchars($profile['stream_type'] ?? 'غير محدد'); ?></span>
                    </div>
                    <div class="flex justify-between items-center border-t border-gray-900 pt-2 text-[11px]">
                        <span class="text-indigo-400 font-bold">📍 موقع المجمع الأكاديمي:</span>
                        <span class="text-gray-300 font-medium">الخرطوم - الجريف غرب</span>
                    </div>
                </div>

                <div class="no-print flex gap-3 text-xs">
                    <button onclick="window.print()" class="flex-1 bg-gradient-to-r from-emerald-600 to-teal-600 hover:opacity-90 text-white font-bold py-2.5 rounded-xl transition shadow-lg shadow-emerald-700/20 text-center">
                        🖨️ طباعة بطاقة الترشيح
                    </button>
                    <a href="dashboard.php" class="bg-gray-900 hover:bg-gray-850 text-gray-300 font-bold px-5 py-2.5 rounded-xl border border-gray-800 transition text-center">
                        العودة للوحة التحكم 🏠
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer class="no-print text-center text-[10px] text-gray-600 mt-6">
        نظام الاستدلال الذكي الموحد للقبول الجامعي (SAA) • عمادة القبول والتسجيل بالجريف غرب © 2026
    </footer>

</body>
</html>