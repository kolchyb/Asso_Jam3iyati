<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// التحقق من الجلسة إذا كان ذلك مطلوبًا
// session_start();
// if (!isset($_SESSION['user_id'])) {
//     http_response_code(401);
//     echo json_encode(['error' => 'غير مصرح']);
//     exit;
// }

// تعيين رأس الاستجابة كـ JSON
header('Content-Type: application/json');

try {
    // استعلام للحصول على جميع الفترات الانتدابية
    $query = "SELECT id, period_display FROM election_periods ORDER BY id DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    // جلب النتائج كمصفوفة
    $electionPeriods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // إرجاع البيانات كـ JSON
    echo json_encode($electionPeriods);
    
} catch (PDOException $e) {
    // إرجاع رسالة خطأ في حالة حدوث استثناء
    http_response_code(500);
    echo json_encode(['error' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
}
?> 