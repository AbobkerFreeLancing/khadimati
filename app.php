<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تحميل تطبيق جامعة العلوم الصحية (UOHS) | برمجيات خدماتي</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0A3366',
                        secondary: '#00A9DA',
                        dark: '#0f172a',
                        light: '#f8fafc',
                        uohs: '#1e3a8a'
                    },
                    fontFamily: {
                        sans: ['Cairo', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8fafc; }
        .text-gradient { background: linear-gradient(90deg, #0A3366, #00A9DA); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-bg { background-color: #f8fafc; background-image: radial-gradient(#00A9DA 1px, transparent 1px), radial-gradient(#00A9DA 1px, transparent 1px); background-size: 40px 40px; background-position: 0 0, 20px 20px; opacity: 0.95; }
        .card-shadow { box-shadow: 0 20px 40px -15px rgba(10, 51, 102, 0.12); }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
        .floating { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="bg-light text-gray-800 antialiased min-h-screen flex flex-col justify-between hero-bg">

    <!-- Top Navigation Header -->
    <header class="bg-white/90 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center">
            <!-- Khadamati Developer Branding -->
            <a href="index.php" class="flex items-center gap-3">
                <img src="1000443927.png" alt="شعار خدماتي" class="h-12 w-auto object-contain drop-shadow-md" onerror="this.src='https://placehold.co/150x60/0A3366/FFF?text=Khadamati'">
                <div>
                    <h1 class="text-lg font-extrabold text-primary leading-tight">خدماتي</h1>
                    <p class="text-[10px] text-secondary font-bold">للحـلـول الإلكتـرونـيـة</p>
                </div>
            </a>

            <!-- University App Title Tag -->
            <div class="flex items-center gap-2 bg-blue-50 border border-blue-200 px-3.5 py-1.5 rounded-full">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs font-bold text-primary">تطبيق جامعة العلوم الصحية (UOHS)</span>
            </div>
        </div>
    </header>

    <!-- Main App Download Hero Card Section -->
    <main class="flex-1 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
        <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            
            <!-- Left Info & Branding Banner -->
            <div class="md:col-span-5 space-y-6 text-center md:text-right">
                <div class="inline-flex items-center gap-2 bg-gradient-to-r from-primary to-secondary text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-md">
                    <i class="fas fa-graduation-cap"></i> بوابة الطلاب والأكاديميين
                </div>

                <h1 class="text-3xl sm:text-4xl font-extrabold text-primary leading-tight">
                    تطبيق جامعة <span class="text-gradient block mt-1">العلوم الصحية UOHS</span>
                </h1>

                <p class="text-gray-600 text-sm leading-relaxed">
                    منصة الهاتف المحمول الموحدة لجامعة العلوم الصحية، مصممة بأعلى معايير البرمجة لتسهيل متابعة الدرجات، الجدول الدراسي، والإشعارات الأكاديمية المباشرة.
                </p>

                <!-- Developed by Khadamati Badge -->
                <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-xl font-bold shadow-md">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="text-right">
                        <span class="text-[11px] text-gray-500 block font-semibold">المطور والشركة المنفذة</span>
                        <h4 class="font-extrabold text-primary text-sm">شركة خدماتي للحلول الإلكترونية</h4>
                        <span class="text-[10px] text-secondary font-bold">Khadamati Electronic Solutions</span>
                    </div>
                </div>

                <!-- Features list -->
                <div class="space-y-2 text-xs font-semibold text-gray-700">
                    <div class="flex items-center gap-2 justify-center md:justify-start">
                        <i class="fas fa-check-circle text-emerald-500 text-sm"></i>
                        <span>متابعة النتائج والدرجات الأكاديمية فور إعلانها</span>
                    </div>
                    <div class="flex items-center gap-2 justify-center md:justify-start">
                        <i class="fas fa-check-circle text-emerald-500 text-sm"></i>
                        <span>الجدول الدراسي والإنذارات الأكاديمية</span>
                    </div>
                    <div class="flex items-center gap-2 justify-center md:justify-start">
                        <i class="fas fa-check-circle text-emerald-500 text-sm"></i>
                        <span>إشعارات فورية وتواصل مباشر مع الكلية</span>
                    </div>
                </div>
            </div>

            <!-- Right Download Box -->
            <div class="md:col-span-7">
                <div class="bg-white rounded-3xl p-8 border border-gray-100 card-shadow text-center space-y-6 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-secondary/10 rounded-full blur-2xl -z-0"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-primary/10 rounded-full blur-2xl -z-0"></div>

                    <div class="relative z-10">
                        <!-- App Icon Preview -->
                        <div class="w-24 h-24 bg-gradient-to-tr from-primary via-blue-900 to-secondary rounded-3xl mx-auto flex items-center justify-center text-white shadow-xl floating border-4 border-white mb-4">
                            <i class="fas fa-university text-4xl"></i>
                        </div>

                        <h2 class="text-2xl font-bold text-gray-900">تحميل تطبيق UOHS للاندرويد</h2>
                        <p class="text-xs text-gray-500 mt-1">الإصدار الرسمي المعتمد للهواتف الذكية (Android APK)</p>

                        <!-- Download Button -->
                        <div class="my-6">
                            <a href="https://abobekr.sfo3.cdn.digitaloceanspaces.com/aap/uohs.apk" class="inline-flex items-center justify-center gap-3 bg-gradient-to-r from-primary to-secondary hover:from-secondary hover:to-primary text-white text-lg font-extrabold px-8 py-4 rounded-2xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all w-full sm:w-auto">
                                <i class="fas fa-download text-xl animate-bounce"></i>
                                <span>تحميل التطبيق الآن (APK)</span>
                            </a>
                            <span class="text-[11px] text-gray-400 block mt-2 font-mono">حجم الملف: 15.4 MB | التحديث الأخير: 2026</span>
                        </div>

                        <!-- Installation Instructions -->
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 text-right space-y-3">
                            <h3 class="text-xs font-bold text-primary flex items-center gap-1.5">
                                <i class="fas fa-info-circle text-secondary"></i> تعليمات تثبيت التطبيق على أجهزة أندرويد:
                            </h3>
                            <ul class="space-y-2 text-xs text-gray-600 list-disc list-inside leading-relaxed">
                                <li>عند ظهور تنبيه "قد يكون الملف ضاراً"، اضغط بثقة على <strong>"التنزيل على أي حال"</strong>.</li>
                                <li>بعد اكتمل التحميل، افتح الملف من شريط الإشعارات أو مجلد Downloads.</li>
                                <li>إذا تطلب الإذن، اختر <strong>"الإعدادات"</strong> ثم فعّل <strong>"السماح من هذا المصدر"</strong>.</li>
                                <li>عد للخلف واضغط على زر <strong>"تثبيت" (Install)</strong> وافتح التطبيق.</li>
                            </ul>
                        </div>

                        <!-- Support Contact -->
                        <div class="pt-4 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                            <span class="text-gray-500 font-medium">هل واجهتك مشكلة أثناء التحميل والتثبيت؟</span>
                            <a href="https://wa.me/249912345678?text=مرحباً%20خدماتي،%20أحتاج%20مساعدة%20في%20تثبيت%20تطبيق%20جامعة%20العلوم%20الصحية" target="_blank" class="bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 px-4 py-2 rounded-xl font-bold transition flex items-center gap-1.5">
                                <i class="fab fa-whatsapp text-emerald-600 text-sm"></i> التواصل مع الدعم الفني لخدماتي
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer Branding -->
    <footer class="bg-dark text-white py-6 border-t border-gray-800 text-center">
        <div class="max-w-7xl mx-auto px-4 space-y-2">
            <p class="text-xs text-gray-300">
                جميع الحقوق محفوظة لجامعة العلوم الصحية (UOHS) © 2026
            </p>
            <p class="text-[11px] text-gray-400 flex items-center justify-center gap-1">
                <span>تطوير وتصميم وتطوير بواسطة</span>
                <a href="index.php" class="text-secondary font-bold hover:underline">شركة خدماتي للحلول الإلكترونية</a>
            </p>
        </div>
    </footer>

</body>
</html>