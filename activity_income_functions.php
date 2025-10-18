<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لحفظ مدخول نشاط جديد
 * 
 * @param array $data بيانات المدخول
 * @return array النتيجة مع الرسالة
 */
function saveActivityIncome($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام إضافة المدخول
        $sql = "INSERT INTO activity_income (
                association_id, activity_id, income_type,
                quantity, unit_price
            ) VALUES (
                :association_id, :activity_id, :income_type,
                :quantity, :unit_price
            )";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'activity_id' => $data['activity_id'],
            'income_type' => $data['income_type'],
            'quantity' => $data['quantity'],
            'unit_price' => $data['unit_price']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة مدخول النشاط بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة مدخول النشاط'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على قائمة مداخيل الأنشطة
 * 
 * @return array قائمة المداخيل
 */
function getAllActivityIncome() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT ai.id, ai.activity_id, al.activity_name, ai.income_type, 
                ai.quantity, ai.unit_price, ai.total_price, 
                ep.period_display as election_period, ai.created_at, ai.updated_at
                FROM activity_income ai
                JOIN activities_list al ON ai.activity_id = al.activity_id
                JOIN election_periods ep ON al.election_period_id = ep.id
                WHERE ai.association_id = :association_id
                ORDER BY ai.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return [
            'status' => 'success',
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على مدخول نشاط محدد
 * 
 * @param int $incomeId معرف المدخول
 * @return array بيانات المدخول
 */
function getActivityIncomeById($incomeId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT ai.id, ai.activity_id, al.activity_name, ai.income_type, 
                ai.quantity, ai.unit_price, ai.total_price, 
                ep.id AS election_period_id,
                ep.period_display as election_period, ai.created_at, ai.updated_at
                FROM activity_income ai
                JOIN activities_list al ON ai.activity_id = al.activity_id
                JOIN election_periods ep ON al.election_period_id = ep.id
                WHERE ai.id = :income_id AND ai.association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'income_id' => $incomeId,
            'association_id' => $associationId
        ]);
        
        $income = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($income) {
            return [
                'status' => 'success',
                'data' => $income
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على مدخول النشاط'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة لتحديث مدخول نشاط
 * 
 * @param int $incomeId معرف المدخول
 * @param array $data بيانات المدخول المحدثة
 * @return array نتيجة التحديث
 */
function updateActivityIncome($incomeId, $data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود المدخول وأنه ينتمي للجمعية الحالية
        $checkSql = "SELECT id FROM activity_income 
                     WHERE id = :income_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'income_id' => $incomeId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على مدخول النشاط'
            ];
        }
        
        // التحقق من وجود الفترة الانتدابية ولو تم إرسالها
        if (isset($data['election_period_id']) && !empty($data['election_period_id'])) {
            // التحقق من أن النشاط ينتمي للفترة الانتدابية المحددة
            $checkActivitySql = "SELECT al.activity_id 
                                FROM activities_list al 
                                WHERE al.activity_id = :activity_id 
                                AND al.election_period_id = :election_period_id
                                AND al.association_id = :association_id";
            $checkActivityStmt = $pdo->prepare($checkActivitySql);
            $checkActivityStmt->execute([
                'activity_id' => $data['activity_id'],
                'election_period_id' => $data['election_period_id'],
                'association_id' => $associationId
            ]);
            
            if (!$checkActivityStmt->fetch()) {
                // إذا كان النشاط لا ينتمي للفترة الانتدابية المحددة، ابحث عن نشاط مشابه في نفس الفترة
                $searchSimilarSql = "SELECT al.activity_id 
                                    FROM activities_list al 
                                    WHERE al.activity_name = (SELECT activity_name FROM activities_list WHERE activity_id = :activity_id) 
                                    AND al.election_period_id = :election_period_id
                                    AND al.association_id = :association_id
                                    LIMIT 1";
                $searchSimilarStmt = $pdo->prepare($searchSimilarSql);
                $searchSimilarStmt->execute([
                    'activity_id' => $data['activity_id'],
                    'election_period_id' => $data['election_period_id'],
                    'association_id' => $associationId
                ]);
                
                $similarActivity = $searchSimilarStmt->fetch(PDO::FETCH_ASSOC);
                if ($similarActivity) {
                    // استخدام النشاط المشابه من الفترة الانتدابية المحددة
                    $data['activity_id'] = $similarActivity['activity_id'];
                } else {
                    // إذا لم يتم العثور على نشاط مشابه، قم بإنشاء نسخة جديدة من النشاط في الفترة الانتدابية الجديدة
                    $getActivityNameSql = "SELECT activity_name FROM activities_list WHERE activity_id = :activity_id";
                    $getActivityNameStmt = $pdo->prepare($getActivityNameSql);
                    $getActivityNameStmt->execute(['activity_id' => $data['activity_id']]);
                    $activityName = $getActivityNameStmt->fetch(PDO::FETCH_ASSOC)['activity_name'];
                    
                    // إنشاء نشاط جديد في الفترة الانتدابية المحددة
                    $createActivitySql = "INSERT INTO activities_list (activity_name, election_period_id, association_id, activity_date) 
                                        VALUES (:activity_name, :election_period_id, :association_id, CURRENT_DATE)";
                    $createActivityStmt = $pdo->prepare($createActivitySql);
                    $createActivityStmt->execute([
                        'activity_name' => $activityName,
                        'election_period_id' => $data['election_period_id'],
                        'association_id' => $associationId
                    ]);
                    
                    // استخدام معرف النشاط الجديد
                    $data['activity_id'] = $pdo->lastInsertId();
                }
            }
        }
        
        // تحضير استعلام تحديث البيانات
        $sql = "UPDATE activity_income SET 
                activity_id = :activity_id,
                income_type = :income_type,
                quantity = :quantity,
                unit_price = :unit_price
                WHERE id = :income_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'activity_id' => $data['activity_id'],
            'income_type' => $data['income_type'],
            'quantity' => $data['quantity'],
            'unit_price' => $data['unit_price'],
            'income_id' => $incomeId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث مدخول النشاط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث مدخول النشاط'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة لحذف مدخول نشاط
 * 
 * @param int $incomeId معرف المدخول
 * @return array نتيجة الحذف
 */
function deleteActivityIncome($incomeId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود المدخول وأنه ينتمي للجمعية الحالية
        $checkSql = "SELECT id FROM activity_income 
                     WHERE id = :income_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'income_id' => $incomeId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على مدخول النشاط'
            ];
        }
        
        // تحضير استعلام حذف المدخول
        $sql = "DELETE FROM activity_income WHERE id = :income_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'income_id' => $incomeId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم حذف مدخول النشاط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حذف مدخول النشاط'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على قائمة الأنشطة للاختيار منها
 * 
 * @return array قائمة الأنشطة
 */
function getActivitiesForSelection() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استعلام للحصول على الأنشطة
        $sql = "SELECT activity_id as id, activity_name as name
                FROM activities_list al
                WHERE al.association_id = :association_id
                ORDER BY al.activity_date DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'association_id' => $associationId
        ]);
        
        return [
            'status' => 'success',
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}
?> 