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
    // استعلام للحصول على أنواع المداخيل الفريدة
    $query = "SELECT DISTINCT income_type FROM incomes ORDER BY income_type";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    // جلب النتائج كمصفوفة
    $incomeTypes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // إرجاع البيانات كـ JSON
    echo json_encode($incomeTypes);
    
} catch (PDOException $e) {
    // إرجاع رسالة خطأ في حالة حدوث استثناء
    http_response_code(500);
    echo json_encode(['error' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
}
?> 