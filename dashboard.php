<?php
include 'config.php';

// التأكد من أن المستخدم مسجل دخول في النظام
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php?action=login");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = '';
$error_msg = '';

// جلب رسائل النجاح أو الفشل المخزنة مؤقتاً في الجلسة (إن وجدت)
if (isset($_SESSION['success_msg'])) {
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
if (isset($_SESSION['error_msg'])) {
    $error_msg = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}

// جلب بيانات ملف الطالب الحالية من قاعدة البيانات
$stmt = $pdo->prepare("SELECT * FROM student_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

// جلب الاسم الكامل للطالب من جدول الحسابات الأساسي للعرض
$user_stmt = $pdo->prepare("SELECT fullname FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user_data = $user_stmt->fetch(PDO::FETCH_ASSOC);
$student_fullname = $user_data['fullname'] ?? 'مستخدم النظام';

// مصفوفة التخصصات الرسمية وشروطها التفصيلية بالكامل لعمليات العرض والمطابقة المنطقية
$departments = [
    'ai' => [
        'name' => 'هندسة الذكاء الاصطناعي', 
        'min_gpa' => 88, 
        'stream' => 'علمي',
        'desc' => 'يركز هذا التخصص على الشبكات العصبية، تعلم الآلة، الروبوتات، وتحليل البيانات الضخمة لتطوير أنظمة برمجية ذكية تحاكي العقل البشري.',
        'duration' => '4 سنوات دراسية (8 فصول معتمدة)'
    ],
    'swe' => [
        'name' => 'هندسة البرمجيات المتطورة', 
        'min_gpa' => 85, 
        'stream' => 'علمي',
        'desc' => 'يعنى بدراسة بناء وإدارة النظم البرمجية العملاقة، هندسة المتطلبات، واختبار جودة البرمجيات وتطبيقات الهواتف والويب السحابية.',
        'duration' => '4 سنوات دراسية (8 فصول معتمدة)'
    ],
    'cs' => [
        'name' => 'علوم الحاسوب ونظم التشغيل', 
        'min_gpa' => 80, 
        'stream' => 'علمي',
        'desc' => 'يركز على الخوارزميات، هياكل البيانات، بناء المترجمات، أمن الشبكات، وتطوير البنية التحتية للحوسبة والأنظمة الذكية.',
        'duration' => '4 سنوات دراسية (8 فصول معتمدة)'
    ],
    'mis' => [
        'name' => 'نظم المعلومات الإدارية (MIS)', 
        'min_gpa' => 78, 
        'stream' => 'الكل',
        'desc' => 'يربط بين تكنولوجيا المعلومات وإدارة الأعمال، حيث يتعلم الطالب كيفية تحليل البيانات الإدارية واستخدام التكنولوجيا في دعم اتخاذ القرار المؤسسي.',
        'duration' => '4 سنوات دراسية (8 فصول معتمدة)'
    ],
    'bus' => [
        'name' => 'إدارة الأعمال الرقمية', 
        'min_gpa' => 75, 
        'stream' => 'الكل',
        'desc' => 'يؤهل الطلاب لإدارة المنشآت الحديثة، التسويق الرقمي، التجارة الإلكترونية، وإدارة سلاسل الإمداد باستخدام أحدث الاستراتيجيات التكنولوجية.',
        'duration' => '4 سنوات دراسية (8 فصول معتمدة)'
    ],
    'eng' => [
        'name' => 'الآداب واللغة الإنجليزية', 
        'min_gpa' => 70, 
        'stream' => 'الكل',
        'desc' => 'يهدف التخصص إلى تمكين الطلاب من مهارات اللغة الإنجليزية والترجمة الفورية، والأدب المقارن، وتأهيلهم لقطاعات العلاقات العامة والتدريس.',
        'duration' => '4 سنوات دراسية (8 فصول معتمدة)'
    ]
];

// 1️⃣ معالجة ضغط زر تشغيل خوارزمية الاستنتاج وحفظ النسبة والمسار
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['analyze'])) {
    $gpa = floatval($_POST['gpa']);
    $stream = $_POST['stream'];

    // بناء نص التقرير الاستدلالي الموجه والمطابق تماماً لمتطلبات العرض الأكاديمي
    $ai_result = "🤖 مرحباً بك في نظام الاستدلال الذكي الموحد للقبول الجامعي (SAA).\n\n";
    $ai_result .= "بناءً على معايير اللوائح الأكاديمية ومطابقة معدلك التراكمي ({$gpa}%) مع مسار الثانوية الخاص بك ({$stream})، إليك تقرير الأهلية الفوري:\n\n";

    if ($stream == 'علمي') {
        $ai_result .= "📊 [مسار الكليات الهندسية والعلمية]:\n";
        foreach ($departments as $key => $dept) {
            if ($dept['stream'] == 'علمي') {
                $status = ($gpa >= $dept['min_gpa']) ? "✅ مؤهل للقبول الفوري" : "❌ غير مؤهل (الحد الأدنى المطلوب {$dept['min_gpa']}% )";
                $ai_result .= "• {$status}: {$dept['name']}.\n";
            }
        }
    } else {
        $ai_result .= "📊 [مسار الكليات الإنسانية والأدبية]:\n• الكليات الهندسية والتقنية تتطلب مساراً علمياً بشكل صارم.\n";
    }

    $ai_result .= "\n💼 [مسار العلوم الإدارية والكليات المشتركة]:\n";
    foreach ($departments as $key => $dept) {
        if ($dept['stream'] == 'الكل') {
            $status = ($gpa >= $dept['min_gpa']) ? "✅ مؤهل للقبول الفوري" : "❌ غير مؤهل (الحد الأدنى المطلوب {$dept['min_gpa']}% )";
            $ai_result .= "• {$status}: {$dept['name']}.\n";
        }
    }

    // تحديث السجل في قاعدة البيانات للرجوع إليه حياً
    $update_stmt = $pdo->prepare("UPDATE student_profiles SET gpa_percentage = ?, stream_type = ?, ai_recommendations = ? WHERE user_id = ?");
    $update_stmt->execute([$gpa, $stream, $ai_result, $user_id]);
    
    // مزامنة المتغيرات الحالية للعرض الفوري والمباشر في الصفحة
    $profile['gpa_percentage'] = $gpa;
    $profile['stream_type'] = $stream;
    $profile['ai_recommendations'] = $ai_result;
}

// 2️⃣ معالجة صندوق المحادثة الذكي التفاعلي المحلي (محاكاة ChatGPT)
$chat_response = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $user_msg = trim($_POST['user_message']);
    if (!empty($user_msg)) {
        if (preg_match('/(طب|صيدلة|مختبرات|تمريض|أسنان|صحي|كلية طبية)/u', $user_msg)) {
            $chat_response = "🤖 المساعد الذكي (SAA): لا، المعذرة منك هذا التخصص غير متاح حالياً في كلياتنا. التخصصات الحالية المتاحة تركز على تكنولوجيا الحاسبات المتطورة والبرمجيات والعلوم الإدارية الرقمية فقط.";
        } elseif (preg_match('/(ذكاء|برمجيات|حاسوب|إدارة|تخصصات|عندكم شنو)/u', $user_msg)) {
            $chat_response = "🤖 المساعد الذكي (SAA): نعم متاح ومميز جداً! لدينا حالياً بالكلية المجمع الرقمي:\n1. هندسة الذكاء الاصطناعي (88%)\n2. هندسة البرمجيات المتطورة (85%)\n3. علوم الحاسوب (80%)\n4. نظم المعلومات MIS (78%)\nيمكنك التحقق من شروط قبولك فوراً عبر لوحة التحكم.";
        } else {
            $chat_response = "🤖 المساعد الذكي (SAA): أهلاً بك في مستشار القبول الافتراضي. يمكنك سؤالي عن توفر أي تخصص (مثل: هل عندكم طب؟) وسأجيبك فوراً بالنفي أو التأكيد وفق اللوائح الكلية المعتمدة.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAA - لوحة التحكم ومنصة الإرشاد المتكاملة</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #090d16; }
        .dashboard-glass { background: rgba(17, 24, 39, 0.7); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="text-gray-100 min-h-screen flex flex-col justify-between">

    <div>
        <nav class="dashboard-glass sticky top-0 z-50 px-6 py-4 flex justify-between items-center max-w-7xl mx-auto mt-4 rounded-xl mx-4">
            <div class="flex items-center gap-2">
                <span class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white text-xs font-bold px-3 py-1 rounded-lg">SAA DASHBOARD</span>
            </div>
            <div class="flex items-center gap-4">
                <?php if (!empty($profile['registered_department'])): ?>
                    <span class="bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 px-3 py-1 rounded-lg text-xs font-bold animate-pulse">🏫 تم قبولك في: <?php echo $profile['registered_department']; ?></span>
                <?php endif; ?>
                <span class="text-xs text-gray-400 font-semibold hidden sm:inline">👤 الطالب: <?php echo htmlspecialchars($student_fullname); ?></span>
                <a href="logout.php" class="bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 text-red-400 px-4 py-1.5 rounded-lg text-xs font-bold transition">خروج آمن</a>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto px-4 mt-4">
            <?php if (!empty($success_msg)): ?>
                <div class="bg-emerald-500/10 border border-emerald-500/30 p-4 rounded-xl text-xs text-emerald-400 font-bold"><?php echo $success_msg; ?></div>
            <?php endif; ?>
            <?php if (!empty($error_msg)): ?>
                <div class="bg-red-500/10 border border-red-500/20 p-4 rounded-xl text-xs text-red-400 font-bold"><?php echo $error_msg; ?></div>
            <?php endif; ?>
        </div>

        <main class="max-w-7xl mx-auto py-6 px-4 grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="space-y-6">
                
                <div class="dashboard-glass p-6 rounded-2xl space-y-4">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">⚙️ مدخلات الأهلية الفورية</h3>
                    <form method="POST" action="" class="space-y-4">
                        <div>
                            <label class="block text-[11px] text-gray-400 mb-1">المسار الدراسي بالثانوية</label>
                            <select name="stream" required class="w-full bg-gray-950 border border-gray-800 rounded-xl p-2.5 text-xs text-white focus:outline-none focus:border-blue-500">
                                <option value="علمي" <?php echo (isset($profile['stream_type']) && $profile['stream_type'] == 'علمي') ? 'selected' : ''; ?>>المسار العلمي التكنولوجي</option>
                                <option value="أدبي" <?php echo (isset($profile['stream_type']) && $profile['stream_type'] == 'أدبي') ? 'selected' : ''; ?>>المسار الأدبي الإنساني</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] text-gray-400 mb-1">المعدل التراكمي المئوي (%)</label>
                            <input type="number" step="0.01" min="0" max="100" name="gpa" required 
                                   value="<?php echo isset($profile['gpa_percentage']) ? htmlspecialchars($profile['gpa_percentage']) : ''; ?>" 
                                   class="w-full bg-gray-950 border border-gray-800 rounded-xl p-2.5 text-xs text-white text-left font-bold" dir="ltr">
                        </div>
                        <button type="submit" name="analyze" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:opacity-90 text-white font-bold py-2.5 rounded-xl text-xs transition">
                            ✨ تشغيل خوارزمية الاستنتاج
                        </button>
                    </form>
                </div>

                <div class="dashboard-glass p-6 rounded-2xl space-y-3">
                    <h3 class="text-sm font-bold text-indigo-400 flex items-center gap-2">💬 مستشار القبول الافتراضي</h3>
                    <div class="bg-gray-950/90 rounded-xl p-3 min-h-[100px] max-h-[140px] overflow-y-auto space-y-2 text-xs border border-gray-900">
                        <?php if (isset($_POST['user_message']) && !empty($_POST['user_message'])): ?>
                            <div class="text-left"><span class="bg-gray-800 text-gray-300 p-2 rounded-lg inline-block">👤 <?php echo htmlspecialchars($_POST['user_message']); ?></span></div>
                            <div class="text-right"><span class="bg-indigo-600/20 text-indigo-300 p-2 rounded-lg inline-block border border-indigo-500/10 whitespace-pre-line"><?php echo htmlspecialchars($chat_response); ?></span></div>
                        <?php else: ?>
                            <div class="text-center text-gray-600 py-4">اسألني هنا: "هل عندكم طب؟" أو "ما هي التخصصات المتاحة"؟</div>
                        <?php endif; ?>
                    </div>
                    <form method="POST" action="" class="flex gap-2">
                        <input type="text" name="user_message" required placeholder="اسأل الروبوت هنا..." class="flex-1 bg-gray-950 border border-gray-800 rounded-xl p-2 text-xs text-white focus:outline-none">
                        <button type="submit" name="send_message" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 rounded-xl text-xs">إرسال</button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                
                <div class="dashboard-glass p-6 rounded-2xl">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2 border-b border-gray-800 pb-2 mb-3">
                        📊 مخرجات نظام الاستدلال الذكي (SAA Output)
                    </h3>
                    <div class="text-xs leading-relaxed">
                        <?php if (!empty($profile['ai_recommendations'])): ?>
                            <div class="bg-blue-600/5 p-4 rounded-xl border border-blue-500/10 whitespace-pre-line font-medium text-gray-200">
                                <?php echo htmlspecialchars($profile['ai_recommendations']); ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-gray-500 py-6">بانتظار إدخال البيانات المئوية والضغط على زر الاستنتاج باليمين لتحديث التقرير التوجيهي الشامل.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="dashboard-glass p-6 rounded-2xl min-h-[180px]">
                    <h3 class="text-sm font-bold text-blue-400 flex items-center gap-2 mb-3">
                        🎓 التخصصات المتوافقة مع نسبتك (اضغط لاستعراض الشروط والتسجيل الفوري)
                    </h3>

                    <?php 
                    $student_gpa = floatval($profile['gpa_percentage'] ?? 0);
                    $student_stream = $profile['stream_type'] ?? '';
                    
                    if ($student_gpa > 0): 
                        echo "<div class='grid grid-cols-1 sm:grid-cols-2 gap-4'>";
                        $found = false;
                        foreach ($departments as $key => $dept) {
                            $stream_match = ($dept['stream'] === 'الكل' || $dept['stream'] === $student_stream);
                            $gpa_match = ($student_gpa >= $dept['min_gpa']);
                            
                            if ($stream_match && $gpa_match) {
                                $found = true;
                                ?>
                                <div class="bg-gradient-to-br from-blue-950/20 to-gray-900 border border-blue-500/10 p-4 rounded-xl flex flex-col justify-between items-start hover:border-blue-500/40 transition">
                                    <div class="mb-3">
                                        <span class="bg-emerald-500/10 text-emerald-400 text-[10px] font-bold px-2 py-0.5 rounded">مؤهل للدخول والتقديم ✅</span>
                                        <h4 class="font-bold text-xs text-white mt-1.5"><?php echo $dept['name']; ?></h4>
                                        <p class="text-[10px] text-gray-500 mt-1">الحد الأدنى الأكاديمي المطلوب: <?php echo $dept['min_gpa']; ?>%</p>
                                    </div>
                                    <button onclick="openModal('<?php echo $key; ?>', '<?php echo $dept['name']; ?>', '<?php echo $dept['min_gpa']; ?>', '<?php echo $dept['stream']; ?>', '<?php echo $dept['desc']; ?>', '<?php echo $dept['duration']; ?>')" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold py-1.5 rounded-lg transition text-center shadow-md">
                                        دخول واستعراض الشروط 📂
                                    </button>
                                </div>
                                <?php
                            }
                        }
                        if (!$found) { 
                            echo "<p class='text-xs text-yellow-500 text-center py-4 col-span-2'>المعذرة، لا توجد تخصصات رسمية تطابق معدلك التراكمي ومسارك الحالي في الوقت الراهن.</p>"; 
                        }
                        echo "</div>";
                    else:
                        echo "<div class='text-center text-gray-600 text-xs py-8'>الرجاء إدخال النسبة المئوية في الخانة المخصصة وتشغيل محرك الاستنتاج لتفعيل بوابة الكروت التفاعلية هنا.</div>";
                    endif;
                    ?>
                </div>

            </div>
        </main>
    </div>

    <div id="deptModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 hidden flex justify-center items-center p-4">
        <div class="dashboard-glass max-w-md w-full rounded-2xl p-6 space-y-4 border border-gray-800 shadow-2xl">
            <div class="flex justify-between items-center border-b border-gray-800 pb-3">
                <h3 id="modalTitle" class="text-sm font-bold text-white">اسم التخصص الدراسي</h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-white font-bold text-sm">✕</button>
            </div>
            <div class="space-y-3 text-xs leading-relaxed text-gray-300">
                <p id="modalDesc" class="text-gray-400 bg-gray-950 p-3 rounded-xl border border-gray-900">وصف اللائحة الداخلية للمنهج...</p>
                <div class="grid grid-cols-2 gap-2 text-[11px]">
                    <div class="bg-gray-950 p-2 rounded-lg border border-gray-900">💻 المسار المطلوب: <span id="modalStream" class="text-blue-400 font-bold"></span></div>
                    <div class="bg-gray-950 p-2 rounded-lg border border-gray-900">📈 الحد الأدنى: <span id="modalGpa" class="text-emerald-400 font-bold"></span></div>
                </div>
                <div class="bg-gray-950 p-2.5 rounded-lg border border-gray-900 text-[11px]">⏳ مدة الدورة الأكاديمية: <span id="modalDuration" class="text-indigo-400 font-bold"></span></div>
            </div>
            
            <form method="POST" action="confirm_seat.php">
                <input type="hidden" id="modalKey" name="dept_key" value="">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs transition shadow-lg shadow-emerald-600/20 flex justify-center items-center gap-1">
                    🔒 تأكيد حجز المقعد والتسجيل الفوري
                </button>
            </form>
        </div>
    </div>

    <footer class="dashboard-glass border-t border-gray-800/60 mt-12 w-full py-6 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            
            <div class="space-y-1.5 text-center md:text-right">
                <h4 class="text-xs font-bold text-indigo-400 flex items-center justify-center md:justify-start gap-1">📞 صفحة تواصل معنا (عمادة القبول والتسجيل بـ SAA)</h4>
                <div class="text-[11px] text-gray-400 space-y-0.5">
                    <p>أرقام الدعم الفني والمتابعة: <span class="text-gray-200 font-bold tracking-wider" dir="ltr">0902103267</span> — <span class="text-gray-200 font-bold tracking-wider" dir="ltr">0100285422</span></p>
                    <p>البريد الإلكتروني الرسمي لعمادة القبول: <span class="text-blue-400 underline font-medium">Zydadl75@gmail.com</span></p>
                </div>
            </div>

            <div class="text-center md:text-left space-y-1">
                <h4 class="text-xs font-bold text-indigo-400 flex items-center justify-center md:justify-end gap-1">📍 موقعنا الجغرافي الرئيسي</h4>
                <p class="text-[11px] text-gray-400">الخرطوم، منطقة <span class="text-gray-200 font-bold">الجريف غرب</span> — المجمع الأكاديمي الذكي للهندسة وعلوم الحاسب</p>
                <p class="text-[9px] text-gray-500 font-medium">جميع الحقوق محفوظة لنظام الاستدلال الموحد والقبول الفوري (SAA) © 2026</p>
            </div>

        </div>
    </footer>

    <script>
        function openModal(key, name, minGpa, stream, desc, duration) {
            document.getElementById('modalKey').value = key;
            document.getElementById('modalTitle').innerText = name;
            document.getElementById('modalGpa').innerText = minGpa + '%';
            document.getElementById('modalStream').innerText = stream == 'الكل' ? 'علمي / أدبي' : 'علمي فقط';
            document.getElementById('modalDesc').innerText = desc;
            document.getElementById('modalDuration').innerText = duration;
            
            document.getElementById('deptModal').classList.remove('hidden');
        }
        function closeModal() {
            document.getElementById('deptModal').classList.add('hidden');
        }
    </script>

</body>
</html>