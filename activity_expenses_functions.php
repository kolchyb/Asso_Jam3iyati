<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لحفظ مصروف نشاط جديد
 * 
 * @param array $data بيانات المصروف
 * @return array النتيجة مع الرسالة
 */
function saveActivityExpense($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام إضافة مصروف النشاط
        $sql = "INSERT INTO activity_expenses (
                association_id, activity_id, expense_type,
                quantity, unit_price, election_period_id
            ) VALUES (
                :association_id, :activity_id, :expense_type,
                :quantity, :unit_price, :election_period_id
            )";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'activity_id' => $data['activity_id'],
            'expense_type' => $data['expense_type'],
            'quantity' => $data['quantity'],
            'unit_price' => $data['unit_price'],
            'election_period_id' => $data['election_period_id']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة مصروف النشاط بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة مصروف النشاط'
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
 * دالة للحصول على قائمة مصاريف الأنشطة
 * 
 * @param int|null $activity_id معرّف النشاط (اختياري)
 * @param int|null $period_id معرّف الفترة الانتدابية (اختياري)
 * @return array قائمة مصاريف الأنشطة
 */
function getAllActivityExpenses($activity_id = null, $period_id = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT ae.expense_id AS id, ae.association_id, ae.activity_id, 
                al.activity_name AS activity_name, ae.expense_type, ae.quantity, ae.unit_price, 
                ae.total_price, ep.period_display AS election_period, 
                ae.created_at, ae.updated_at
                FROM activity_expenses ae
                JOIN activities_list al ON ae.activity_id = al.activity_id
                JOIN election_periods ep ON ae.election_period_id = ep.id
                WHERE ae.association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للنشاط إذا تم تمريره
        if ($activity_id) {
            $sql .= " AND ae.activity_id = :activity_id";
            $params['activity_id'] = $activity_id;
        }
        
        // إضافة فلتر للفترة الانتدابية إذا تم تمريرها
        if ($period_id) {
            $sql .= " AND ae.election_period_id = :period_id";
            $params['period_id'] = $period_id;
        }
        
        // ترتيب النتائج حسب تاريخ الإنشاء تنازلياً
        $sql .= " ORDER BY ae.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $expenses;
    } catch (PDOException $e) {
        // تسجيل الخطأ
        error_log('Error fetching activity expenses: ' . $e->getMessage());
        return [];
    }
}

/**
 * دالة لحساب إجمالي مصاريف الأنشطة
 * 
 * @param int|null $activity_id معرّف النشاط (اختياري)
 * @param int|null $period_id معرّف الفترة الانتدابية (اختياري)
 * @return float إجمالي المصاريف
 */
function getTotalActivityExpenses($activity_id = null, $period_id = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام حساب المجموع
        $sql = "SELECT SUM(ae.total_price) AS total
                FROM activity_expenses ae
                WHERE ae.association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للنشاط إذا تم تمريره
        if ($activity_id) {
            $sql .= " AND ae.activity_id = :activity_id";
            $params['activity_id'] = $activity_id;
        }
        
        // إضافة فلتر للفترة الانتدابية إذا تم تمريرها
        if ($period_id) {
            $sql .= " AND ae.election_period_id = :period_id";
            $params['period_id'] = $period_id;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?: 0;
    } catch (PDOException $e) {
        // تسجيل الخطأ
        error_log('Error calculating total activity expenses: ' . $e->getMessage());
        return 0;
    }
}

/**
 * دالة للحصول على مصروف نشاط محدد
 * 
 * @param int $expenseId معرف المصروف
 * @return array بيانات المصروف
 */
function getActivityExpenseById($expenseId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT ae.expense_id AS id, ae.association_id, ae.activity_id, 
                al.activity_name AS activity_name, ae.expense_type, ae.quantity, ae.unit_price, 
                ae.total_price, ep.period_display AS election_period, ae.election_period_id,
                ae.created_at, ae.updated_at
                FROM activity_expenses ae
                JOIN activities_list al ON ae.activity_id = al.activity_id
                JOIN election_periods ep ON ae.election_period_id = ep.id
                WHERE ae.expense_id = :expense_id AND ae.association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'expense_id' => $expenseId,
            'association_id' => $associationId
        ]);
        
        $expense = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($expense) {
            return [
                'status' => 'success',
                'data' => $expense
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على مصروف النشاط'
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
 * دالة لتحديث مصروف نشاط
 * 
 * @param int $expenseId معرف المصروف
 * @param array $data بيانات المصروف المحدثة
 * @return array نتيجة التحديث
 */
function updateActivityExpense($expenseId, $data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود المصروف وأنه ينتمي للجمعية الحالية
        $checkSql = "SELECT expense_id FROM activity_expenses 
                     WHERE expense_id = :expense_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'expense_id' => $expenseId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على مصروف النشاط'
            ];
        }
        
        // تحضير استعلام تحديث البيانات
        $sql = "UPDATE activity_expenses SET 
                activity_id = :activity_id,
                expense_type = :expense_type,
                quantity = :quantity,
                unit_price = :unit_price,
                election_period_id = :election_period_id
                WHERE expense_id = :expense_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'activity_id' => $data['activity_id'],
            'expense_type' => $data['expense_type'],
            'quantity' => $data['quantity'],
            'unit_price' => $data['unit_price'],
            'election_period_id' => $data['election_period_id'],
            'expense_id' => $expenseId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث مصروف النشاط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث مصروف النشاط'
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
 * دالة لحذف مصروف نشاط
 * 
 * @param int $expenseId معرف المصروف
 * @return array نتيجة الحذف
 */
function deleteActivityExpense($expenseId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود المصروف وأنه ينتمي للجمعية الحالية
        $checkSql = "SELECT expense_id FROM activity_expenses 
                     WHERE expense_id = :expense_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'expense_id' => $expenseId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على مصروف النشاط'
            ];
        }
        
        // تحضير استعلام حذف المصروف
        $sql = "DELETE FROM activity_expenses WHERE expense_id = :expense_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'expense_id' => $expenseId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم حذف مصروف النشاط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حذف مصروف النشاط'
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
        $sql = "SELECT activity_id AS id, activity_name AS name
                FROM activities_list
                WHERE association_id = :association_id
                ORDER BY activity_date DESC";
        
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

/**
 * دالة للحصول على قائمة الفترات الانتدابية للاختيار منها
 * 
 * @return array قائمة الفترات الانتدابية
 */
function getElectionPeriodsForSelection() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استعلام للحصول على الفترات الانتدابية
        $sql = "SELECT id, period_display
                FROM election_periods
                WHERE association_id = :association_id
                ORDER BY second_year DESC, first_year DESC";
        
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