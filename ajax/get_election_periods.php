<?php
// تضمين ملف الإعدادات
require_once '../config.php';

// التحقق من وجود جلسة المستخدم إذا كان مطلوبًا
// session_start();
// if (!isset($_SESSION['user_id'])) {
//     echo json_encode(['success' => false, 'message' => 'غير مصرح لك بالوصول']);
//     exit;
// }

header('Content-Type: application/json');

try {
    // الاتصال بقاعدة البيانات وجلب الفترات الانتدابية
    $query = "SELECT id, period_display FROM election_periods ORDER BY id DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $periods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'periods' => $periods
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ أثناء جلب الفترات الانتدابية: ' . $e->getMessage()
    ]);
} 