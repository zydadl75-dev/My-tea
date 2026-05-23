<?php
include 'config.php';

$error = '';
$success = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'register';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['register'])) {
        $fullname = trim($_POST['fullname']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "عذراً، البريد الإلكتروني الذي أدخلته مسجل بالفعل بالنظام.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (fullname, phone, email, password) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$fullname, $phone, $email, $password])) {
                $user_id = $pdo->lastInsertId();
                $stmt_profile = $pdo->prepare("INSERT INTO student_profiles (user_id) VALUES (?)");
                $stmt_profile->execute([$user_id]);

                $success = "تم إنشاء حسابك الأكاديمي بنجاح! يمكنك الآن تسجيل الدخول مباشرة.";
                $action = 'login';
            } else {
                $error = "فشل تنفيذ العملية؛ مشكلة تقنية بالسيرفر الداخلي للجامعة.";
            }
        }
    } elseif (isset($_POST['login'])) {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "بيانات الاعتماد غير مطابقة لسجلاتنا الذكية. تأكد من كلمة المرور.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAA - بوابة النظام الموحد</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; background: radial-gradient(circle at center, #111827 0%, #030712 100%); }</style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="bg-gray-900/60 backdrop-blur-xl w-full max-w-md rounded-2xl shadow-2xl p-8 border border-gray-800">
        <div class="text-center mb-6">
            <span class="bg-gradient-to-tr from-blue-600 to-purple-600 text-white px-4 py-1.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-500/10">SAA SYSTEM</span>
            <h2 class="text-lg font-bold mt-4 text-white">
                <?php echo $action == 'register' ? 'بناء حساب أكاديمي جديد' : 'بوابة تسجيل الولوج الآمن'; ?>
            </h2>
            <p class="text-[11px] text-gray-400 mt-1">الرجاء إدخال البيانات بدقة تامة لتفادي أخطاء التحقق الفوري</p>
        </div>

        <?php if($error): ?>
            <div class="bg-red-500/10 text-red-400 p-3 rounded-xl text-xs text-center mb-4 border border-red-500/20"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="bg-emerald-500/10 text-emerald-400 p-3 rounded-xl text-xs text-center mb-4 border border-emerald-500/20"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="space-y-4">
            <?php if ($action == 'register'): ?>
                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1">الاسم رباعي (باللغة العربية)</label>
                    <input type="text" name="fullname" required placeholder="مثال: محمد عبدالله أحمد" class="w-full bg-gray-950/50 border border-gray-800 rounded-xl p-3 text-xs focus:outline-none focus:border-blue-500 text-white text-right placeholder-gray-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1">رقم هاتف الطالب الفعال</label>
                    <input type="text" name="phone" required placeholder="05xxxxxxxx" class="w-full bg-gray-950/50 border border-gray-800 rounded-xl p-3 text-xs focus:outline-none focus:border-blue-500 text-white text-left placeholder-gray-600" dir="ltr">
                </div>
            <?php endif; ?>

            <div>
                <label class="block text-xs font-semibold text-gray-400 mb-1">عنوان البريد الإلكتروني الرسمي</label>
                <input type="email" name="email" required placeholder="name@domain.com" class="w-full bg-gray-950/50 border border-gray-800 rounded-xl p-3 text-xs focus:outline-none focus:border-blue-500 text-white text-left placeholder-gray-600" dir="ltr">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-400 mb-1">كلمة المرور المشفرة</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full bg-gray-950/50 border border-gray-800 rounded-xl p-3 text-xs focus:outline-none focus:border-blue-500 text-white text-right placeholder-gray-600">
            </div>

            <?php if ($action == 'register'): ?>
                <button type="submit" name="register" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:opacity-90 text-white font-bold py-3 rounded-xl text-xs shadow-lg transition mt-2">إنشاء وحفظ الحساب الذكي</button>
                <p class="text-[11px] text-center text-gray-400 mt-4">مسجل مسبقاً بقاعدة البيانات؟ <a href="register.php?action=login" class="text-blue-400 font-bold hover:underline">سجل دخولك من هنا</a></p>
            <?php else: ?>
                <button type="submit" name="login" class="w-full bg-gradient-to-r from-purple-600 to-blue-600 hover:opacity-90 text-white font-bold py-3 rounded-xl text-xs shadow-lg transition mt-2">تسجيل الدخول والنفاذ</button>
                <p class="text-[11px] text-center text-gray-400 mt-4">مستخدم جديد؟ <a href="register.php?action=register" class="text-blue-400 font-bold hover:underline">اضغط هنا لإنشاء ملفك الدراسي</a></p>
            <?php endif; ?>
        </form>
    </div>

</body>
</html>