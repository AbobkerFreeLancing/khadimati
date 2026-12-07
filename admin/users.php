<?php
$pageTitle = 'إدارة المشرفين والمستخدمين';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// حماية الصفحة: متاحة فقط لمدير النظام الشامل والمشرف العام
checkRole(['super_admin', 'admin']);

$error = '';
$success = '';

// إضافة مستخدم جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_user') {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'support';
    $status   = $_POST['status'] ?? 'active';

    if (empty($fullName) || empty($username) || empty($password)) {
        $error = 'يرجى ملء جميع الحقول المطلوبة (الاسم الكامل، اسم المستخدم، وكلمة المرور).';
    } else {
        try {
            // فحص التكرار
            $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE username = ? OR (email != '' AND email = ?)");
            $checkStmt->execute([$username, $email]);
            if ($checkStmt->fetchColumn() > 0) {
                $error = 'اسم المستخدم أو البريد الإلكتروني مستخدم بالفعل!';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO admins (username, password, full_name, email, role, status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$username, $hashedPassword, $fullName, $email, $role, $status]);
                $success = 'تم إضافة المستخدم بنجاح وتخصيص الدور والصلاحيات المطلوبة.';
            }
        } catch (PDOException $e) {
            $error = 'خطأ في قاعدة البيانات: ' . $e->getMessage();
        }
    }
}

// تعديل بيانات مستخدم
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_user') {
    $userId   = (int)($_POST['user_id'] ?? 0);
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $role     = $_POST['role'] ?? 'support';
    $status   = $_POST['status'] ?? 'active';
    $newPass  = $_POST['new_password'] ?? '';

    if ($userId <= 0 || empty($fullName)) {
        $error = 'بيانات غير مكتملة لتعديل المستخدم.';
    } else {
        try {
            if (!empty($newPass)) {
                $hashedPassword = password_hash($newPass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admins SET full_name = ?, email = ?, role = ?, status = ?, password = ? WHERE id = ?");
                $stmt->execute([$fullName, $email, $role, $status, $hashedPassword, $userId]);
            } else {
                $stmt = $pdo->prepare("UPDATE admins SET full_name = ?, email = ?, role = ?, status = ? WHERE id = ?");
                $stmt->execute([$fullName, $email, $role, $status, $userId]);
            }
            $success = 'تم تحديث بيانات المشرف بنجاح.';
        } catch (PDOException $e) {
            $error = 'فشل التحديث: ' . $e->getMessage();
        }
    }
}

// تغيير حالة الحساب (تفعيل / تجميد)
if (isset($_GET['toggle_status'])) {
    $targetId = (int)$_GET['toggle_status'];
    if ($targetId === (int)$_SESSION['admin_id']) {
        $error = 'لا يمكنك تجميد حسابك الشخصي المسجل به حالياً!';
    } else {
        try {
            $currStmt = $pdo->prepare("SELECT status FROM admins WHERE id = ?");
            $currStmt->execute([$targetId]);
            $currStatus = $currStmt->fetchColumn();
            $newStatus = ($currStatus === 'suspended') ? 'active' : 'suspended';

            $stmt = $pdo->prepare("UPDATE admins SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $targetId]);
            $success = ($newStatus === 'active') ? 'تم تفعيل الحساب بنجاح.' : 'تم تجميد الحساب بنجاح.';
        } catch (PDOException $e) {
            $error = 'تعذر تغيير حالة الحساب: ' . $e->getMessage();
        }
    }
}

// حذف مستخدم
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    if ($deleteId === (int)$_SESSION['admin_id']) {
        $error = 'لا يمكنك حذف حسابك الشخصي المسجل به حالياً!';
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
            $stmt->execute([$deleteId]);
            $success = 'تم حذف المشرف بنجاح.';
        } catch (PDOException $e) {
            $error = 'تعذر الحذف: ' . $e->getMessage();
        }
    }
}

// جلب قائمة المشرفين
$adminsList = $pdo->query("SELECT * FROM admins ORDER BY id DESC")->fetchAll();

// حساب الإحصائيات
$totalAdmins = count($adminsList);
$superAdminsCount = 0;
$supportFinanceCount = 0;
$activeCount = 0;

foreach ($adminsList as $usr) {
    if (($usr['role'] ?? '') === 'super_admin') $superAdminsCount++;
    if (in_array($usr['role'] ?? '', ['support', 'financial'])) $supportFinanceCount++;
    if (($usr['status'] ?? 'active') === 'active') $activeCount++;
}
?>

<!-- Main Page Outer Wrapper (Strict Vertical Stack) -->
<div class="flex flex-col space-y-4 w-full min-w-0">

    <!-- 1. Sleek Compact Section Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 bg-white p-4 sm:p-5 rounded-xl border border-gray-200/80 shadow-2xs w-full">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center text-lg shadow-sm shrink-0">
                <i class="fas fa-users-cog"></i>
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-extrabold text-gray-900 leading-tight">إدارة المشرفين وتوزيع الأدوار</h1>
                <p class="text-xs text-gray-500 mt-0.5">تعيين صلاحيات اللوحة وحالة حسابات طاقم العمل</p>
            </div>
        </div>
        <button onclick="openCreateModal()" class="w-full sm:w-auto px-4 py-2 bg-primary hover:bg-secondary text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs hover:shadow-md transition flex items-center justify-center gap-2 shrink-0">
            <i class="fas fa-user-plus text-xs"></i>
            <span>إضافة مستخدم جديد</span>
        </button>
    </div>

    <!-- 2. Alert Notifications -->
    <?php if ($error): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-3.5 py-2.5 rounded-lg text-xs font-bold flex items-center justify-between shadow-2xs w-full">
            <div class="flex items-center gap-2 min-w-0">
                <i class="fas fa-exclamation-circle text-rose-600 shrink-0"></i> 
                <span class="truncate"><?php echo clean($error); ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-600 text-sm font-bold ml-2">&times;</button>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-3.5 py-2.5 rounded-lg text-xs font-bold flex items-center justify-between shadow-2xs w-full">
            <div class="flex items-center gap-2 min-w-0">
                <i class="fas fa-check-circle text-emerald-600 shrink-0"></i> 
                <span class="truncate"><?php echo clean($success); ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-600 text-sm font-bold ml-2">&times;</button>
        </div>
    <?php endif; ?>

    <!-- 3. Compact Quick Stats Summary Grid (4 Cards Horizontal on Desktop, 2x2 on Mobile) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 w-full">
        <div class="bg-white rounded-xl p-3 border border-gray-200/80 shadow-2xs flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-sm shrink-0">
                <i class="fas fa-users"></i>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[11px] text-gray-500 font-medium truncate">إجمالي الحسابات</div>
                <div class="text-base font-black text-gray-900 leading-none mt-1"><?php echo $totalAdmins; ?></div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-3 border border-gray-200/80 shadow-2xs flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-sm shrink-0">
                <i class="fas fa-crown"></i>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[11px] text-gray-500 font-medium truncate">مدراء النظام</div>
                <div class="text-base font-black text-purple-700 leading-none mt-1"><?php echo $superAdminsCount; ?></div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-3 border border-gray-200/80 shadow-2xs flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm shrink-0">
                <i class="fas fa-headset"></i>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[11px] text-gray-500 font-medium truncate">الدعم والمالية</div>
                <div class="text-base font-black text-sky-700 leading-none mt-1"><?php echo $supportFinanceCount; ?></div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-3 border border-gray-200/80 shadow-2xs flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm shrink-0">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[11px] text-gray-500 font-medium truncate">الحسابات النشطة</div>
                <div class="text-base font-black text-emerald-700 leading-none mt-1"><?php echo $activeCount; ?></div>
            </div>
        </div>
    </div>

    <!-- 4. Main Users Management Section -->
    <div class="bg-white rounded-xl shadow-2xs border border-gray-200 overflow-hidden w-full">
        
        <!-- Search Bar & Role Filter Toolbar -->
        <div class="p-3 bg-slate-50/80 border-b border-gray-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
            <!-- Search Input -->
            <div class="relative flex-1 max-w-md">
                <i class="fas fa-search absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" id="searchInput" oninput="filterUsers()" placeholder="ابحث بالاسم، اسم المستخدم، أو البريد..." 
                       class="w-full pr-8 pl-7 py-1.5 text-xs sm:text-sm bg-white border border-gray-200 rounded-lg outline-none focus:border-secondary focus:ring-1 focus:ring-secondary transition">
                <button type="button" onclick="clearSearch()" id="clearSearchBtn" class="hidden absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>

            <!-- Role Selector Filter Buttons -->
            <div class="flex items-center gap-1 overflow-x-auto text-xs shrink-0 scrollbar-none">
                <button type="button" onclick="setRoleFilter('all')" data-role="all" class="role-chip active-chip px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-white transition whitespace-nowrap">
                    الكل (<span id="visibleCountBadge"><?php echo count($adminsList); ?></span>)
                </button>
                <button type="button" onclick="setRoleFilter('super_admin')" data-role="super_admin" class="role-chip px-2.5 py-1 rounded-md text-[11px] font-bold bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 transition whitespace-nowrap">
                    👑 مدراء النظام
                </button>
                <button type="button" onclick="setRoleFilter('support')" data-role="support" class="role-chip px-2.5 py-1 rounded-md text-[11px] font-bold bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 transition whitespace-nowrap">
                    🎧 الدعم
                </button>
                <button type="button" onclick="setRoleFilter('financial')" data-role="financial" class="role-chip px-2.5 py-1 rounded-md text-[11px] font-bold bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 transition whitespace-nowrap">
                    💳 المالية
                </button>
                <button type="button" onclick="setRoleFilter('executor')" data-role="executor" class="role-chip px-2.5 py-1 rounded-md text-[11px] font-bold bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 transition whitespace-nowrap">
                    ⚡ التنفيذ
                </button>
            </div>
        </div>

        <!-- Mobile Cards View Layout (md:hidden) -->
        <div class="grid grid-cols-1 gap-2.5 p-3 bg-slate-50/50 md:hidden w-full" id="mobileCardsContainer">
            <?php foreach ($adminsList as $usr): 
                $usrStatus = $usr['status'] ?? 'active';
                $usrRole   = $usr['role'] ?? 'support';
            ?>
                <div class="user-item-card bg-white rounded-xl p-3 border border-gray-200/90 shadow-2xs space-y-2.5" 
                     data-search="<?php echo clean(mb_strtolower($usr['full_name'] . ' ' . $usr['username'] . ' ' . ($usr['email'] ?? ''))); ?>"
                     data-role="<?php echo clean($usrRole); ?>"
                     data-status="<?php echo clean($usrStatus); ?>">
                    
                    <!-- Card Header -->
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                            <div class="w-8 h-8 rounded-full bg-primary/10 text-primary font-bold text-xs flex items-center justify-center shrink-0 border border-primary/20">
                                <?php echo mb_substr($usr['full_name'], 0, 1, 'UTF-8'); ?>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="font-bold text-gray-900 text-xs truncate leading-tight"><?php echo clean($usr['full_name']); ?></div>
                                <div class="text-[11px] text-gray-400 font-mono truncate">@<?php echo clean($usr['username']); ?></div>
                            </div>
                        </div>
                        <div class="shrink-0 flex items-center gap-1">
                            <?php echo getRoleBadge($usrRole); ?>
                            <?php echo getAdminStatusBadge($usrStatus); ?>
                        </div>
                    </div>

                    <!-- Email & Date Details -->
                    <div class="text-[11px] text-gray-500 space-y-1 pt-1.5 border-t border-gray-100">
                        <div class="flex items-center gap-1.5 truncate">
                            <i class="fas fa-envelope text-gray-400 w-3.5 text-center shrink-0"></i> 
                            <span class="font-mono text-[10.5px] truncate"><?php echo clean($usr['email'] ?: 'بدون بريد'); ?></span>
                        </div>
                        <div class="flex items-center gap-1.5 text-gray-400">
                            <i class="fas fa-calendar-alt text-gray-400 w-3.5 text-center shrink-0"></i> 
                            <span>أنشئ: <?php echo date('Y-m-d', strtotime($usr['created_at'])); ?></span>
                        </div>
                    </div>

                    <!-- Action Buttons Row -->
                    <div class="grid grid-cols-3 gap-1.5 pt-2 border-t border-gray-100 text-xs">
                        <button onclick='openEditModal(<?php echo json_encode($usr); ?>)' 
                                class="py-1.5 px-2 bg-blue-50 hover:bg-blue-100 text-secondary rounded-lg font-bold text-[11px] transition flex items-center justify-center gap-1">
                            <i class="fas fa-edit text-[10px]"></i> تعديل
                        </button>

                        <?php if ($usr['id'] != $_SESSION['admin_id']): ?>
                            <a href="users.php?toggle_status=<?php echo $usr['id']; ?>" 
                               class="py-1.5 px-2 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg font-bold text-[11px] transition flex items-center justify-center gap-1"
                               title="<?php echo ($usrStatus === 'suspended') ? 'تفعيل الحساب' : 'تجميد الحساب'; ?>">
                                <i class="fas <?php echo ($usrStatus === 'suspended') ? 'fa-check-circle text-emerald-600' : 'fa-ban text-amber-600'; ?> text-[10px]"></i>
                                <span><?php echo ($usrStatus === 'suspended') ? 'تفعيل' : 'تجميد'; ?></span>
                            </a>

                            <button onclick="confirmDelete(<?php echo $usr['id']; ?>, '<?php echo clean($usr['full_name']); ?>')" 
                                    class="py-1.5 px-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg font-bold text-[11px] transition flex items-center justify-center gap-1">
                                <i class="fas fa-trash text-[10px]"></i> حذف
                            </button>
                        <?php else: ?>
                            <span class="col-span-2 text-center text-[10px] text-gray-400 italic py-1.5">حسابك الحالي</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Desktop Table View Layout (hidden md:block) -->
        <div class="hidden md:block overflow-x-auto w-full">
            <table class="w-full text-right border-collapse text-xs sm:text-sm" id="desktopTable">
                <thead>
                    <tr class="bg-slate-50 text-gray-600 font-bold text-[11px] uppercase border-b border-gray-200 whitespace-nowrap">
                        <th class="py-3 px-4">المستخدم</th>
                        <th class="py-3 px-4">البريد الإلكتروني</th>
                        <th class="py-3 px-4">الدور والصلاحية</th>
                        <th class="py-3 px-4">حالة الحساب</th>
                        <th class="py-3 px-4">تاريخ الإنشاء</th>
                        <th class="py-3 px-4 text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs sm:text-sm">
                    <?php foreach ($adminsList as $usr): 
                        $usrStatus = $usr['status'] ?? 'active';
                        $usrRole   = $usr['role'] ?? 'support';
                    ?>
                        <tr class="user-item-row hover:bg-slate-50/80 transition-colors" 
                            data-search="<?php echo clean(mb_strtolower($usr['full_name'] . ' ' . $usr['username'] . ' ' . ($usr['email'] ?? ''))); ?>"
                            data-role="<?php echo clean($usrRole); ?>"
                            data-status="<?php echo clean($usrStatus); ?>">
                            
                            <td class="py-3 px-4 font-bold text-gray-900 align-middle">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-primary/10 text-primary font-bold text-xs flex items-center justify-center shrink-0 border border-primary/20">
                                        <?php echo mb_substr($usr['full_name'], 0, 1, 'UTF-8'); ?>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-gray-900 text-xs sm:text-sm truncate inline-block"><?php echo clean($usr['full_name']); ?></div>
                                        <span class="text-[11px] text-gray-400 font-mono inline-block mr-1.5">@<?php echo clean($usr['username']); ?></span>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="py-3 px-4 text-gray-600 font-mono text-xs whitespace-nowrap align-middle">
                                <?php echo clean($usr['email'] ?: '--'); ?>
                            </td>
                            
                            <td class="py-3 px-4 whitespace-nowrap align-middle">
                                <?php echo getRoleBadge($usrRole); ?>
                            </td>
                            
                            <td class="py-3 px-4 whitespace-nowrap align-middle">
                                <?php echo getAdminStatusBadge($usrStatus); ?>
                            </td>
                            
                            <td class="py-3 px-4 text-xs text-gray-500 whitespace-nowrap align-middle">
                                <?php echo date('Y-m-d H:i', strtotime($usr['created_at'])); ?>
                            </td>
                            
                            <td class="py-3 px-4 text-center whitespace-nowrap align-middle">
                                <div class="flex items-center justify-center gap-1">
                                    <button onclick='openEditModal(<?php echo json_encode($usr); ?>)' 
                                            class="p-1.5 text-gray-500 hover:text-secondary hover:bg-gray-100 rounded-lg transition" title="تعديل البيانات">
                                        <i class="fas fa-edit text-xs"></i>
                                    </button>

                                    <?php if ($usr['id'] != $_SESSION['admin_id']): ?>
                                        <a href="users.php?toggle_status=<?php echo $usr['id']; ?>" 
                                           class="p-1.5 text-gray-500 hover:text-amber-600 hover:bg-gray-100 rounded-lg transition" 
                                           title="<?php echo ($usrStatus === 'suspended') ? 'تفعيل الحساب' : 'تجميد الحساب'; ?>">
                                            <i class="fas <?php echo ($usrStatus === 'suspended') ? 'fa-check-circle text-emerald-600' : 'fa-ban text-amber-600'; ?> text-xs"></i>
                                        </a>

                                        <button onclick="confirmDelete(<?php echo $usr['id']; ?>, '<?php echo clean($usr['full_name']); ?>')" 
                                                class="p-1.5 text-gray-500 hover:text-rose-600 hover:bg-gray-100 rounded-lg transition" title="حذف">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Empty Search State -->
        <div id="noResultsState" class="hidden p-8 text-center space-y-2">
            <div class="w-12 h-12 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto text-xl">
                <i class="fas fa-user-slash"></i>
            </div>
            <h3 class="font-bold text-gray-800 text-sm">لم يتم العثور على أي حساب يطابق البحث</h3>
            <p class="text-xs text-gray-400">جرب البحث بكلمة أخرى أو إعادة ضبط التصفية</p>
            <button onclick="clearSearch()" class="px-3.5 py-1.5 bg-primary/10 text-primary font-bold rounded-lg text-xs hover:bg-primary/20 transition inline-block">
                إعادة ضبط البحث
            </button>
        </div>
    </div>

</div>

<!-- ================= Modal Create User ================= -->
<div id="createModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-xl max-w-md w-full max-h-[85vh] flex flex-col shadow-xl border border-gray-200 my-auto overflow-hidden animate-fade-in">
        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-200 bg-slate-50 flex justify-between items-center shrink-0">
            <h2 class="text-sm sm:text-base font-bold text-gray-900 flex items-center gap-2">
                <i class="fas fa-user-plus text-secondary"></i>
                <span>إضافة مستخدم وتعيين الصلاحية</span>
            </h2>
            <button type="button" onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
        </div>

        <!-- Form Body -->
        <form method="POST" class="flex flex-col flex-1 overflow-hidden">
            <input type="hidden" name="action" value="create_user">
            
            <div class="p-4 overflow-y-auto space-y-3 flex-1 text-xs sm:text-sm">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">الاسم الكامل *</label>
                    <input type="text" name="full_name" required placeholder="أحمد محمد السوداني"
                           class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">اسم المستخدم *</label>
                        <input type="text" name="username" required placeholder="ahmed_admin"
                               class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none font-mono">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">كلمة المرور *</label>
                        <div class="relative flex items-center">
                            <input type="password" name="password" id="createPassInput" required placeholder="••••••••"
                                   class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none pr-3 pl-8">
                            <button type="button" onclick="togglePasswordVisibility('createPassInput', 'createPassIcon')" 
                                    class="absolute left-2.5 text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye text-xs" id="createPassIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" placeholder="user@domain.com"
                           class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none font-mono">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">الدور والصلاحية *</label>
                        <select name="role" required class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none bg-white">
                            <option value="support">🎧 الدعم الفني</option>
                            <option value="financial">💳 المسؤول المالي</option>
                            <option value="executor">⚡ مستخدم التنفيذ</option>
                            <option value="super_admin">👑 مدير النظام</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">حالة الحساب *</label>
                        <select name="status" required class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none bg-white">
                            <option value="active">🟢 نشط</option>
                            <option value="suspended">🔴 موقوف</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-4 py-3 border-t border-gray-200 bg-slate-50 flex justify-end gap-2 shrink-0">
                <button type="button" onclick="closeCreateModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold text-xs transition">إلغاء</button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-secondary text-white rounded-lg font-bold text-xs transition shadow-xs flex items-center gap-1.5">
                    <i class="fas fa-save"></i> حفظ
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= Modal Edit User ================= -->
<div id="editModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-xl max-w-md w-full max-h-[85vh] flex flex-col shadow-xl border border-gray-200 my-auto overflow-hidden animate-fade-in">
        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-200 bg-slate-50 flex justify-between items-center shrink-0">
            <h2 class="text-sm sm:text-base font-bold text-gray-900 flex items-center gap-2">
                <i class="fas fa-edit text-secondary"></i>
                <span>تعديل بيانات المشرف</span>
            </h2>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 text-lg font-bold">&times;</button>
        </div>

        <!-- Form Body -->
        <form method="POST" class="flex flex-col flex-1 overflow-hidden">
            <input type="hidden" name="action" value="edit_user">
            <input type="hidden" name="user_id" id="editUserId">
            
            <div class="p-4 overflow-y-auto space-y-3 flex-1 text-xs sm:text-sm">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">الاسم الكامل *</label>
                    <input type="text" name="full_name" id="editFullName" required 
                           class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">البريد الإلكتروني</label>
                    <input type="email" name="email" id="editEmail" 
                           class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none font-mono">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">كلمة مرور جديدة (اتركها فارغة للتخطي)</label>
                    <div class="relative flex items-center">
                        <input type="password" name="new_password" id="editPassInput" placeholder="••••••••"
                               class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none pr-3 pl-8">
                        <button type="button" onclick="togglePasswordVisibility('editPassInput', 'editPassIcon')" 
                                class="absolute left-2.5 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye text-xs" id="editPassIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">الدور والصلاحية *</label>
                        <select name="role" id="editRole" required class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none bg-white">
                            <option value="support">🎧 الدعم الفني</option>
                            <option value="financial">💳 المسؤول المالي</option>
                            <option value="executor">⚡ مستخدم التنفيذ</option>
                            <option value="super_admin">👑 مدير النظام</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-gray-700 mb-1">حالة الحساب *</label>
                        <select name="status" id="editStatus" required class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-gray-300 focus:border-secondary outline-none bg-white">
                            <option value="active">🟢 نشط</option>
                            <option value="suspended">🔴 موقوف</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-4 py-3 border-t border-gray-200 bg-slate-50 flex justify-end gap-2 shrink-0">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-bold text-xs transition">إلغاء</button>
                <button type="submit" class="px-5 py-2 bg-primary hover:bg-secondary text-white rounded-lg font-bold text-xs transition shadow-xs flex items-center gap-1.5">
                    <i class="fas fa-check"></i> تحديث
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Custom Delete Modal -->
<div id="deleteConfirmModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-xl max-w-xs w-full p-4 text-center space-y-3 shadow-xl border border-gray-200">
        <div class="w-12 h-12 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto text-xl">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
            <h3 class="font-bold text-gray-900 text-sm">تأكيد حذف المشرف</h3>
            <p class="text-xs text-gray-500 mt-1">حذف حساب <span id="deleteUserName" class="font-bold text-rose-600"></span>؟ لا يمكن التراجع.</p>
        </div>
        <div class="flex justify-center gap-2 pt-1">
            <button onclick="closeDeleteModal()" class="flex-1 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-lg text-xs transition">إلغاء</button>
            <a id="deleteConfirmBtn" href="#" class="flex-1 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg text-xs transition shadow-xs flex items-center justify-center gap-1">تأكيد الحذف</a>
        </div>
    </div>
</div>

<script>
    let currentRoleFilter = 'all';

    function openCreateModal() { document.getElementById('createModal').classList.remove('hidden'); }
    function closeCreateModal() { document.getElementById('createModal').classList.add('hidden'); }

    function openEditModal(usr) {
        document.getElementById('editUserId').value = usr.id;
        document.getElementById('editFullName').value = usr.full_name;
        document.getElementById('editEmail').value = usr.email || '';
        document.getElementById('editRole').value = usr.role || 'support';
        document.getElementById('editStatus').value = usr.status || 'active';
        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEditModal() { document.getElementById('editModal').classList.add('hidden'); }

    function confirmDelete(userId, userName) {
        document.getElementById('deleteUserName').textContent = userName;
        document.getElementById('deleteConfirmBtn').href = 'users.php?delete=' + userId;
        document.getElementById('deleteConfirmModal').classList.remove('hidden');
    }
    function closeDeleteModal() { document.getElementById('deleteConfirmModal').classList.add('hidden'); }

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash text-xs text-secondary';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye text-xs text-gray-400';
        }
    }

    function setRoleFilter(role) {
        currentRoleFilter = role;
        document.querySelectorAll('.role-chip').forEach(chip => {
            if (chip.getAttribute('data-role') === role) {
                chip.className = 'role-chip active-chip px-2.5 py-1 rounded-md text-[11px] font-bold bg-primary text-white transition whitespace-nowrap';
            } else {
                chip.className = 'role-chip px-2.5 py-1 rounded-md text-[11px] font-bold bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 transition whitespace-nowrap';
            }
        });
        filterUsers();
    }

    function filterUsers() {
        const query = document.getElementById('searchInput').value.trim().toLowerCase();
        const clearBtn = document.getElementById('clearSearchBtn');
        if (query.length > 0) {
            clearBtn.classList.remove('hidden');
        } else {
            clearBtn.classList.add('hidden');
        }

        const cards = document.querySelectorAll('.user-item-card');
        const rows = document.querySelectorAll('.user-item-row');
        let visibleCount = 0;

        function matchItem(el) {
            const textData = el.getAttribute('data-search') || '';
            const roleData = el.getAttribute('data-role') || '';
            
            const matchSearch = (query === '' || textData.includes(query));
            const matchRole = (currentRoleFilter === 'all' || roleData === currentRoleFilter);
            return matchSearch && matchRole;
        }

        cards.forEach(card => {
            if (matchItem(card)) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        rows.forEach(row => {
            if (matchItem(row)) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });

        document.getElementById('visibleCountBadge').textContent = visibleCount;
        const noResults = document.getElementById('noResultsState');
        if (visibleCount === 0) {
            noResults.classList.remove('hidden');
        } else {
            noResults.classList.add('hidden');
        }
    }

    function clearSearch() {
        document.getElementById('searchInput').value = '';
        setRoleFilter('all');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
            closeDeleteModal();
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>
