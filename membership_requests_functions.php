<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لحفظ طلب انخراط جديد
 * 
 * @param array $data بيانات طلب الانخراط
 * @return array النتيجة مع الرسالة
 */
function saveMembershipRequest($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // استخراج معرف الفترة الانتدابية
        $electionPeriodId = $data['electionPeriodId'];
        
        // تحضير استعلام إضافة طلب انخراط جديد
        $sql = "INSERT INTO membership_requests (
                association_id, applicant_name, submission_date,
                membership_type, occupation, education_level,
                phone, birth_date, request_status, 
                election_period_id, additional_notes
            ) VALUES (
                :association_id, :applicant_name, :submission_date,
                :membership_type, :occupation, :education_level,
                :phone, :birth_date, :request_status, 
                :election_period_id, :additional_notes
            )";
        
        $stmt = $pdo->prepare($sql);
        
        $result = $stmt->execute([
            'association_id' => $associationId,
            'applicant_name' => $data['applicantName'],
            'submission_date' => $data['submissionDate'],
            'membership_type' => $data['membershipType'],
            'occupation' => $data['occupation'],
            'education_level' => $data['educationLevel'],
            'phone' => $data['phone'],
            'birth_date' => $data['birthDate'],
            'request_status' => $data['requestStatus'],
            'election_period_id' => $electionPeriodId,
            'additional_notes' => $data['additionalNotes']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة طلب الانخراط بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة طلب الانخراط'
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
 * دالة للحصول على قائمة طلبات الانخراط
 * 
 * @param int|null $electionPeriodId معرّف الفترة الانتدابية (اختياري)
 * @return array قائمة طلبات الانخراط
 */
function getMembershipRequests($electionPeriodId = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT mr.id, mr.applicant_name, mr.submission_date, 
                mr.membership_type, mr.occupation, mr.education_level, 
                mr.phone, mr.birth_date, mr.request_status, 
                e.period_display, mr.additional_notes, mr.created_at, mr.updated_at
                FROM membership_requests mr
                LEFT JOIN election_periods e ON mr.election_period_id = e.id
                WHERE mr.association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للفترة الانتدابية إذا تم تمريرها
        if ($electionPeriodId) {
            $sql .= " AND mr.election_period_id = :election_period_id";
            $params['election_period_id'] = $electionPeriodId;
        }
        
        // ترتيب النتائج حسب تاريخ الإنشاء تنازلياً
        $sql .= " ORDER BY mr.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $membershipRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => $membershipRequests
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على بيانات طلب انخراط محدد
 * 
 * @param int $requestId معرف طلب الانخراط
 * @return array بيانات طلب الانخراط
 */
function getMembershipRequestById($requestId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT mr.id, mr.applicant_name, mr.submission_date, 
                mr.membership_type, mr.occupation, mr.education_level, 
                mr.phone, mr.birth_date, mr.request_status, 
                mr.election_period_id, e.period_display, mr.additional_notes, 
                mr.created_at, mr.updated_at
                FROM membership_requests mr
                LEFT JOIN election_periods e ON mr.election_period_id = e.id
                WHERE mr.id = :request_id AND mr.association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'request_id' => $requestId,
            'association_id' => $associationId
        ]);
        
        $membershipRequest = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($membershipRequest) {
            return [
                'status' => 'success',
                'data' => $membershipRequest
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على طلب الانخراط'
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
 * دالة لتحديث بيانات طلب انخراط
 * 
 * @param int $requestId معرف طلب الانخراط
 * @param array $data بيانات طلب الانخراط المحدثة
 * @return array نتيجة التحديث
 */
function updateMembershipRequest($requestId, $data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود طلب الانخراط
        $checkSql = "SELECT id FROM membership_requests 
                    WHERE id = :request_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'request_id' => $requestId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على طلب الانخراط'
            ];
        }
        
        // تحضير استعلام تحديث البيانات
        $sql = "UPDATE membership_requests SET 
                applicant_name = :applicant_name,
                submission_date = :submission_date,
                membership_type = :membership_type,
                occupation = :occupation,
                education_level = :education_level,
                phone = :phone,
                birth_date = :birth_date,
                request_status = :request_status,
                election_period_id = :election_period_id,
                additional_notes = :additional_notes
                WHERE id = :request_id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'applicant_name' => $data['applicantName'],
            'submission_date' => $data['submissionDate'],
            'membership_type' => $data['membershipType'],
            'occupation' => $data['occupation'],
            'education_level' => $data['educationLevel'],
            'phone' => $data['phone'],
            'birth_date' => $data['birthDate'],
            'request_status' => $data['requestStatus'],
            'election_period_id' => $data['electionPeriodId'],
            'additional_notes' => $data['additionalNotes'],
            'request_id' => $requestId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث طلب الانخراط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث طلب الانخراط'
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
 * دالة لحذف طلب انخراط
 * 
 * @param int $requestId معرف طلب الانخراط
 * @return array نتيجة الحذف
 */
function deleteMembershipRequest($requestId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام حذف طلب الانخراط
        $sql = "DELETE FROM membership_requests 
                WHERE id = :request_id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'request_id' => $requestId,
            'association_id' => $associationId
        ]);
        
        if($result && $stmt->rowCount() > 0) {
            return [
                'status' => 'success',
                'message' => 'تم حذف طلب الانخراط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على طلب الانخراط أو حدث خطأ أثناء الحذف'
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
 * دالة للحصول على الفترات الانتدابية
 * 
 * @return array قائمة الفترات الانتدابية
 */
function getElectionPeriodsForMembershipRequests() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT id, period_display, first_year, second_year 
                FROM election_periods 
                WHERE association_id = :association_id 
                ORDER BY first_year DESC";
        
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
 * دالة لإحصاء عدد طلبات الانخراط حسب الفترة الانتدابية والحالة
 * 
 * @param int|null $electionPeriodId معرف الفترة الانتدابية (اختياري)
 * @return array إحصائيات طلبات الانخراط
 */
function getMembershipRequestsStatistics($electionPeriodId = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // عدد طلبات الانخراط
        $countSql = "SELECT COUNT(*) as total FROM membership_requests WHERE association_id = :association_id";
        $countParams = ['association_id' => $associationId];
        
        if ($electionPeriodId) {
            $countSql .= " AND election_period_id = :election_period_id";
            $countParams['election_period_id'] = $electionPeriodId;
        }
        
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($countParams);
        $totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // إحصائيات حسب الحالة
        $statusSql = "SELECT request_status, COUNT(*) as count
                     FROM membership_requests
                     WHERE association_id = :association_id";
        $statusParams = ['association_id' => $associationId];
        
        if ($electionPeriodId) {
            $statusSql .= " AND election_period_id = :election_period_id";
            $statusParams['election_period_id'] = $electionPeriodId;
        }
        
        $statusSql .= " GROUP BY request_status";
        
        $statusStmt = $pdo->prepare($statusSql);
        $statusStmt->execute($statusParams);
        $statusStats = $statusStmt->fetchAll(PDO::FETCH_ASSOC);
        
        // إحصائيات حسب الفترة الانتدابية
        $periodSql = "SELECT e.period_display, COUNT(*) as count
                     FROM membership_requests mr
                     JOIN election_periods e ON mr.election_period_id = e.id
                     WHERE mr.association_id = :association_id
                     GROUP BY e.period_display
                     ORDER BY e.first_year DESC";
        
        $periodStmt = $pdo->prepare($periodSql);
        $periodStmt->execute([
            'association_id' => $associationId
        ]);
        $periodStats = $periodStmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => [
                'total' => $totalCount,
                'by_status' => $statusStats,
                'by_period' => $periodStats
            ]
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}
?> 