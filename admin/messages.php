<?php
require_once '../config.php';

checkRole(['super_admin', 'admin', 'support']);

$alert = '';

// تعريفات عامة للألوان والتسميات
$typeLabels = ['request' => 'طلب خدمة', 'suggestion' => 'مقترح', 'complaint' => 'شكوى', 'general' => 'استفسار'];
$typeColors = ['request' => 'bg-blue-100 text-blue-700', 'suggestion' => 'bg-green-100 text-green-700', 'complaint' => 'bg-red-100 text-red-700', 'general' => 'bg-gray-100 text-gray-700'];
$statusLabels = ['new' => 'جديد', 'read' => 'مقروء', 'replied' => 'تم الرد', 'closed' => 'مغلق'];
$statusColors = ['new' => 'bg-red-100 text-red-700', 'read' => 'bg-yellow-100 text-yellow-700', 'replied' => 'bg-green-100 text-green-700', 'closed' => 'bg-gray-100 text-gray-700'];

if (isset($_POST['reply_id']) && isset($_POST['reply'])) {
    try {
        $stmt = $pdo->prepare("UPDATE contacts SET admin_reply = ?, status = 'replied', replied_at = NOW() WHERE id = ?");
        $stmt->execute([clean($_POST['reply']), $_POST['reply_id']]);
        $alert = showAlert('تم إرسال الرد بنجاح', 'success');
    } catch (PDOException $e) {
        $alert = showAlert('حدث خطأ', 'error');
    }
}

if (isset($_GET['read'])) {
    try { $stmt = $pdo->prepare("UPDATE contacts SET status = 'read' WHERE id = ?"); $stmt->execute([$_GET['read']]); redirect('messages.php'); } catch (PDOException $e) {}
}

if (isset($_GET['delete'])) {
    try { $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?"); $stmt->execute([$_GET['delete']]); redirect('messages.php'); } catch (PDOException $e) {}
}

// فلترة
$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM contacts";
if ($filter === 'new') $sql .= " WHERE status = 'new'";
elseif ($filter === 'request') $sql .= " WHERE type = 'request'";
elseif ($filter === 'suggestion') $sql .= " WHERE type = 'suggestion'";
elseif ($filter === 'complaint') $sql .= " WHERE type = 'complaint'";
$sql .= " ORDER BY created_at DESC";

try { $stmt = $pdo->query($sql); $messages = $stmt->fetchAll(); } catch (PDOException $e) { $messages = []; }

$counts = [];
try {
    $counts['all'] = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $counts['new'] = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn();
    $counts['request'] = $pdo->query("SELECT COUNT(*) FROM contacts WHERE type = 'request'")->fetchColumn();
    $counts['suggestion'] = $pdo->query("SELECT COUNT(*) FROM contacts WHERE type = 'suggestion'")->fetchColumn();
    $counts['complaint'] = $pdo->query("SELECT COUNT(*) FROM contacts WHERE type = 'complaint'")->fetchColumn();
} catch (PDOException $e) { $counts = ['all'=>0,'new'=>0,'request'=>0,'suggestion'=>0,'complaint'=>0]; }

$viewMsg = null;
if (isset($_GET['view'])) {
    foreach ($messages as $m) { if ($m['id'] == $_GET['view']) { $viewMsg = $m; break; } }
    if ($viewMsg && $viewMsg['status'] == 'new') {
        try { $pdo->prepare("UPDATE contacts SET status = 'read' WHERE id = ?")->execute([$viewMsg['id']]); } catch (PDOException $e) {}
    }
}
$pageTitle = 'إدارة الرسائل والاتصالات';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>
            <div class="max-w-7xl mx-auto">
                <h2 class="text-2xl font-bold text-primary mb-6">الرسائل الواردة</h2>
                <?php echo $alert; ?>

                <!-- Filters -->
                <div class="flex flex-wrap gap-2 mb-6">
                    <a href="?filter=all" class="px-4 py-2 rounded-lg text-sm font-bold transition <?php echo $filter == 'all' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>">الكل (<?php echo $counts['all']; ?>)</a>
                    <a href="?filter=new" class="px-4 py-2 rounded-lg text-sm font-bold transition <?php echo $filter == 'new' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>">جديد (<?php echo $counts['new']; ?>)</a>
                    <a href="?filter=request" class="px-4 py-2 rounded-lg text-sm font-bold transition <?php echo $filter == 'request' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>">طلبات (<?php echo $counts['request']; ?>)</a>
                    <a href="?filter=suggestion" class="px-4 py-2 rounded-lg text-sm font-bold transition <?php echo $filter == 'suggestion' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>">مقترحات (<?php echo $counts['suggestion']; ?>)</a>
                    <a href="?filter=complaint" class="px-4 py-2 rounded-lg text-sm font-bold transition <?php echo $filter == 'complaint' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50'; ?>">شكاوى (<?php echo $counts['complaint']; ?>)</a>
                </div>

                <?php if ($viewMsg): ?>
                <!-- View Message -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-bold text-lg text-primary"><?php echo clean($viewMsg['full_name']); ?></h3>
                            <p class="text-gray-500 text-sm"><?php echo clean($viewMsg['email']); ?> | <?php echo clean($viewMsg['phone']); ?></p>
                        </div>
                        <div class="text-left">
                            <?php 
                            $t = $viewMsg['type'] ?? 'general';
                            ?>
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo $typeColors[$t]; ?>"><?php echo $typeLabels[$t]; ?></span>
                            <p class="text-gray-400 text-xs mt-2"><?php echo date('Y/m/d H:i', strtotime($viewMsg['created_at'])); ?></p>
                        </div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <p class="text-gray-700 leading-relaxed"><?php echo nl2br(clean($viewMsg['message'])); ?></p>
                    </div>
                    <p class="text-sm text-gray-500 mb-2">الخدمة: <span class="font-bold text-gray-700"><?php echo clean($viewMsg['service_type']); ?></span></p>

                    <?php if ($viewMsg['admin_reply']): ?>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-4">
                        <h4 class="font-bold text-primary text-sm mb-2"><i class="fas fa-reply"></i> رد الإدارة</h4>
                        <p class="text-gray-700 text-sm"><?php echo nl2br(clean($viewMsg['admin_reply'])); ?></p>
                        <p class="text-gray-400 text-xs mt-2"><?php echo $viewMsg['replied_at'] ? date('Y/m/d H:i', strtotime($viewMsg['replied_at'])) : ''; ?></p>
                    </div>
                    <?php else: ?>
                    <form method="POST" class="mt-4">
                        <input type="hidden" name="reply_id" value="<?php echo $viewMsg['id']; ?>">
                        <label class="block text-sm font-medium text-gray-700 mb-2">الرد على الرسالة</label>
                        <textarea name="reply" required rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-secondary outline-none resize-none mb-2" placeholder="اكتب ردك هنا..."></textarea>
                        <button type="submit" class="bg-primary hover:bg-secondary text-white px-4 py-2 rounded-lg font-bold transition">إرسال الرد</button>
                    </form>
                    <?php endif; ?>
                    <div class="mt-4 pt-4 border-t border-gray-100 flex gap-2">
                        <a href="messages.php?filter=<?php echo $filter; ?>" class="text-gray-500 hover:text-gray-700 text-sm"><i class="fas fa-arrow-right ml-1"></i> العودة للقائمة</a>
                    </div>
                </div>
                <?php else: ?>
                <!-- Messages Table -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-6 py-3 text-right font-semibold">الاسم</th>
                                <th class="px-6 py-3 text-right font-semibold">النوع</th>
                                <th class="px-6 py-3 text-right font-semibold">الخدمة</th>
                                <th class="px-6 py-3 text-right font-semibold">الحالة</th>
                                <th class="px-6 py-3 text-right font-semibold">التاريخ</th>
                                <th class="px-6 py-3 text-right font-semibold">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($messages as $msg): ?>
                            <tr class="hover:bg-gray-50 transition <?php echo $msg['status'] == 'new' ? 'bg-red-50/30' : ''; ?>">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <?php echo clean($msg['full_name']); ?>
                                    <?php if ($msg['status'] == 'new'): ?><span class="inline-block w-2 h-2 bg-red-500 rounded-full mr-2"></span><?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php $t = $msg['type'] ?? 'general'; ?>
                                    <span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $typeColors[$t]; ?>"><?php echo $typeLabels[$t]; ?></span>
                                </td>
                                <td class="px-6 py-4 text-gray-600"><?php echo clean($msg['service_type']); ?></td>
                                <td class="px-6 py-4">
                                    <?php $s = $msg['status'] ?? 'new'; ?>
                                    <span class="px-2 py-1 rounded-full text-xs font-bold <?php echo $statusColors[$s]; ?>"><?php echo $statusLabels[$s]; ?></span>
                                </td>
                                <td class="px-6 py-4 text-gray-400 text-xs"><?php echo date('Y/m/d H:i', strtotime($msg['created_at'])); ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="?view=<?php echo $msg['id']; ?>&filter=<?php echo $filter; ?>" class="text-blue-600 hover:text-blue-800 transition" title="عرض"><i class="fas fa-eye"></i></a>
                                        <a href="?delete=<?php echo $msg['id']; ?>" onclick="return confirm('هل أنت متأكد من الحذف؟');" class="text-red-600 hover:text-red-800 transition" title="حذف"><i class="fas fa-trash-alt"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($messages)): ?>
                            <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">لا توجد رسائل في هذا الفلتر</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
<?php require_once 'includes/footer.php'; ?>
