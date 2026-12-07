<?php
// includes/footer.php
?>
    <!-- Footer Section -->
    <footer class="bg-dark text-white pt-16 pb-8 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                <!-- Company Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-secondary rounded-xl flex items-center justify-center text-white font-black text-xl shadow-lg shadow-secondary/20">K</div>
                        <div>
                            <h3 class="text-xl font-black text-white">خدماتي</h3>
                            <p class="text-xs text-secondary font-bold">للحـلـول الإلكتـرونـيـة</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        منصتكم الموثوقة لشحن الاشتراكات الرقمية، الذكاء الاصطناعي، الألعاب، العملات المشفرة، وتطوير الأنظمة والتطبيقات البرمجية.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="https://wa.me/249900000000" target="_blank" class="w-9 h-9 bg-emerald-600/20 text-emerald-400 hover:bg-emerald-600 hover:text-white rounded-xl flex items-center justify-center transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="w-9 h-9 bg-blue-600/20 text-blue-400 hover:bg-blue-600 hover:text-white rounded-xl flex items-center justify-center transition">
                            <i class="fab fa-telegram-plane"></i>
                        </a>
                        <a href="#" class="w-9 h-9 bg-secondary/20 text-secondary hover:bg-secondary hover:text-white rounded-xl flex items-center justify-center transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-base font-bold text-white mb-4 border-r-4 border-secondary pr-3">روابط السريعة</h4>
                    <ul class="space-y-2.5 text-sm text-gray-400">
                        <li><a href="index.php" class="hover:text-secondary transition flex items-center gap-2"><i class="fas fa-chevron-left text-[10px]"></i> الرئيسية</a></li>
                        <li><a href="store.php" class="hover:text-secondary transition flex items-center gap-2"><i class="fas fa-chevron-left text-[10px]"></i> متجر الخدمات والاشتراكات</a></li>
                        <li><a href="index.php#crypto" class="hover:text-secondary transition flex items-center gap-2"><i class="fas fa-chevron-left text-[10px]"></i> أسعار العملات المشفرة</a></li>
                        <li><a href="app.php" class="hover:text-secondary transition flex items-center gap-2"><i class="fas fa-chevron-left text-[10px]"></i> تطبيق UOHS للجامعة</a></li>
                        <li><a href="index.php#projects" class="hover:text-secondary transition flex items-center gap-2"><i class="fas fa-chevron-left text-[10px]"></i> معرض مشاريعنا</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div>
                    <h4 class="text-base font-bold text-white mb-4 border-r-4 border-secondary pr-3">أقسام المتجر</h4>
                    <ul class="space-y-2.5 text-sm text-gray-400">
                        <li><a href="store.php?category=ai" class="hover:text-secondary transition flex items-center gap-2"><i class="fas fa-robot text-xs text-secondary"></i> الذكاء الاصطناعي</a></li>
                        <li><a href="store.php?category=gaming" class="hover:text-secondary transition flex items-center gap-2"><i class="fas fa-gamepad text-xs text-secondary"></i> شحن الألعاب والبطاقات</a></li>
                        <li><a href="store.php?category=hosting" class="hover:text-secondary transition flex items-center gap-2"><i class="fas fa-server text-xs text-secondary"></i> الاستضافات والسيرفرات</a></li>
                        <li><a href="store.php?category=digital-cards" class="hover:text-secondary transition flex items-center gap-2"><i class="fas fa-id-card text-xs text-secondary"></i> الحسابات الرقمية</a></li>
                    </ul>
                </div>

                <!-- Contact & Support -->
                <div>
                    <h4 class="text-base font-bold text-white mb-4 border-r-4 border-secondary pr-3">الدعم والتتبع</h4>
                    <p class="text-gray-400 text-xs mb-4">هل لديك طلب سابق؟ يمكنك تتبع حالته فوراً برقم الطلب.</p>
                    <button onclick="openTrackingModal()" class="w-full py-2.5 px-4 bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 rounded-xl font-bold text-xs transition border border-amber-500/30 flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i> تتبع حالة طلبك برقم الطلب
                    </button>
                    <div class="mt-4 pt-4 border-t border-gray-800 text-xs text-gray-400 space-y-1">
                        <p><i class="fas fa-envelope text-secondary ml-1"></i> support@khadamati.com</p>
                        <p><i class="fas fa-clock text-secondary ml-1"></i> خدمة العملاء: 24/7 متواصلة</p>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="pt-8 border-t border-gray-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
                <p>© <?php echo date('Y'); ?> جميع الحقوق محفوظة لشركة <span class="text-gray-300 font-bold">خدماتي للحلول الإلكترونية</span>.</p>
                <div class="flex items-center gap-4">
                    <a href="admin/login.php" class="text-gray-400 hover:text-white transition flex items-center gap-1">
                        <i class="fas fa-lock text-[10px]"></i> دخول الإدارة
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Order Tracking Modal -->
    <div id="tracking-modal" class="fixed inset-0 z-50 bg-slate-900/70 backdrop-blur-md flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative border border-gray-100 animate-fadeIn">
            <button onclick="closeTrackingModal()" class="absolute top-5 left-5 text-gray-400 hover:text-gray-700 p-2 rounded-full hover:bg-gray-100 transition">
                <i class="fas fa-times text-lg"></i>
            </button>

            <div class="text-center mb-6">
                <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 text-2xl mx-auto mb-3 border border-amber-200">
                    <i class="fas fa-search-dollar"></i>
                </div>
                <h3 class="text-xl font-extrabold text-primary">تتبع حالة طلبك</h3>
                <p class="text-xs text-gray-500 mt-1">أدخل رقم الطلب الخاص بك (مثلاً: #KH-84920)</p>
            </div>

            <form onsubmit="handleTrackOrder(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">رقم الطلب</label>
                    <input type="text" id="track-order-id" placeholder="مثال: KH-84920 أو 15" required 
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-secondary focus:border-secondary outline-none text-center font-bold dir-ltr">
                </div>
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-primary to-secondary text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition">
                    استعلام عن الحالة <i class="fas fa-arrow-left mr-1"></i>
                </button>
            </form>

            <div id="tracking-result" class="mt-6 hidden"></div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        function showToast(message, isSuccess = true) {
            const toast = document.getElementById('toast');
            if (!toast) return;
            toast.innerText = message;
            toast.className = `toast show ${isSuccess ? 'bg-emerald-600' : 'bg-rose-600'}`;
            setTimeout(() => {
                toast.classList.remove('show');
            }, 4000);
        }

        function openTrackingModal() {
            document.getElementById('tracking-modal').classList.remove('hidden');
        }
        function closeTrackingModal() {
            document.getElementById('tracking-modal').classList.add('hidden');
            document.getElementById('tracking-result').classList.add('hidden');
        }

        async function handleTrackOrder(e) {
            e.preventDefault();
            const orderId = document.getElementById('track-order-id').value.trim();
            const resultDiv = document.getElementById('tracking-result');
            
            resultDiv.classList.remove('hidden');
            resultDiv.innerHTML = '<div class="text-center py-4 text-gray-500"><i class="fas fa-spinner fa-spin text-2xl text-secondary"></i><p class="text-xs mt-2">جاري البحث عن الطلب...</p></div>';

            try {
                const response = await fetch(`api/track_order.php?order_id=${encodeURIComponent(orderId)}`);
                const data = await response.json();

                if (data.success) {
                    const statusBadge = {
                        'pending': '<span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-bold">قيد الانتظار والمعالجة</span>',
                        'on_hold_2fa': '<span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">بانتظار رمز التفعيل (2FA)</span>',
                        'completed': '<span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold">تم اكتمال الطلب بنجاح ✅</span>',
                        'rejected': '<span class="bg-rose-100 text-rose-700 px-3 py-1 rounded-full text-xs font-bold">طلب مرفوض</span>',
                        'cancelled': '<span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">ملغى</span>'
                    }[data.order.status] || data.order.status;

                    resultDiv.innerHTML = `
                        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200 text-right space-y-2 text-xs">
                            <div class="flex justify-between items-center pb-2 border-b border-gray-200">
                                <span class="font-bold text-gray-900">رقم الطلب: ${data.order.order_number || ('#' + data.order.id)}</span>
                                ${statusBadge}
                            </div>
                            <p><strong>العنصر المطلوب:</strong> ${data.order.item_name}</p>
                            <p><strong>اسم العميل:</strong> ${data.order.customer_name}</p>
                            <p><strong>المبلغ:</strong> ${parseFloat(data.order.amount_sdg).toLocaleString()} ج.س</p>
                            <p><strong>التاريخ:</strong> ${data.order.created_at}</p>
                            ${data.order.rejection_reason ? `<div class="mt-2 p-2 bg-rose-50 border border-rose-200 text-rose-800 rounded-lg"><strong>سبب الرفض:</strong> ${data.order.rejection_reason}</div>` : ''}
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = `<div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs text-center font-bold">${data.message || 'لم يتم العثور على طلب بهذا الرقم'}</div>`;
                }
            } catch (err) {
                resultDiv.innerHTML = `<div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-xs text-center font-bold">حدث خطأ في الإتصال بالسيرفر</div>`;
            }
        }
    </script>
</body>
</html>
