<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لإضافة أو تحديث معلومات الجمعية
 * 
 * @param array $data بيانات الجمعية
 * @return array النتيجة مع الرسالة
 */
function saveAssocInfo($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحقق من صحة التاريخ وتحويله إلى الصيغة المناسبة
        $lastGeneralAssembly = !empty($data['last_general_assembly']) ? $data['last_general_assembly'] : null;
        $approvalDate = !empty($data['approval_date']) ? $data['approval_date'] : null;
        
        // التحقق ما إذا كانت المعلومات موجودة بالفعل
        $checkSql = "SELECT id FROM associnformation WHERE association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute(['association_id' => $associationId]);
        $existingInfo = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingInfo) {
            // تحديث المعلومات الموجودة
            $sql = "UPDATE associnformation SET 
                    association_type = :association_type,
                    public_benefit = :public_benefit,
                    national_camping = :national_camping,
                    last_general_assembly = :last_general_assembly,
                    office_validity = :office_validity,
                    bank_account = :bank_account,
                    cnss_number = :cnss_number,
                    tax_id = :tax_id,
                    approval_number = :approval_number,
                    approval_date = :approval_date,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE association_id = :association_id";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                'association_type' => $data['association_type'],
                'public_benefit' => $data['public_benefit'],
                'national_camping' => $data['national_camping'],
                'last_general_assembly' => $lastGeneralAssembly,
                'office_validity' => $data['office_validity'],
                'bank_account' => $data['bank_account'],
                'cnss_number' => $data['cnss_number'],
                'tax_id' => $data['tax_id'],
                'approval_number' => $data['approval_number'],
                'approval_date' => $approvalDate,
                'association_id' => $associationId
            ]);
            
            if ($result) {
                return [
                    'status' => 'success',
                    'message' => 'تم تحديث معلومات الجمعية بنجاح'
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'حدث خطأ أثناء تحديث معلومات الجمعية'
                ];
            }
        } else {
            // إضافة معلومات جديدة
            $sql = "INSERT INTO associnformation (
                    association_id, association_type, public_benefit, national_camping,
                    last_general_assembly, office_validity, bank_account, cnss_number,
                    tax_id, approval_number, approval_date
                ) VALUES (
                    :association_id, :association_type, :public_benefit, :national_camping,
                    :last_general_assembly, :office_validity, :bank_account, :cnss_number,
                    :tax_id, :approval_number, :approval_date
                )";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                'association_id' => $associationId,
                'association_type' => $data['association_type'],
                'public_benefit' => $data['public_benefit'],
                'national_camping' => $data['national_camping'],
                'last_general_assembly' => $lastGeneralAssembly,
                'office_validity' => $data['office_validity'],
                'bank_account' => $data['bank_account'],
                'cnss_number' => $data['cnss_number'],
                'tax_id' => $data['tax_id'],
                'approval_number' => $data['approval_number'],
                'approval_date' => $approvalDate
            ]);
            
            if ($result) {
                return [
                    'status' => 'success',
                    'message' => 'تم إضافة معلومات الجمعية بنجاح',
                    'id' => $pdo->lastInsertId()
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'حدث خطأ أثناء إضافة معلومات الجمعية'
                ];
            }
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على معلومات الجمعية
 * 
 * @return array معلومات الجمعية
 */
function getAssocInfo() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT id, association_id, association_type, public_benefit, national_camping,
                last_general_assembly, office_validity, bank_account, cnss_number,
                tax_id, approval_number, approval_date, created_at, updated_at
                FROM associnformation
                WHERE association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $assocInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($assocInfo) {
            return [
                'status' => 'success',
                'data' => $assocInfo
            ];
        } else {
            // إذا لم تكن هناك معلومات، قم بإرجاع قيم افتراضية
            return [
                'status' => 'not_found',
                'data' => [
                    'association_type' => 'جمعية تنموية',
                    'public_benefit' => 'لا',
                    'national_camping' => 'لا',
                    'last_general_assembly' => '',
                    'office_validity' => '',
                    'bank_account' => '',
                    'cnss_number' => '',
                    'tax_id' => '',
                    'approval_number' => '',
                    'approval_date' => ''
                ]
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
 * دالة لحذف معلومات الجمعية
 * 
 * @param int $id معرف السجل
 * @return array نتيجة الحذف
 */
function deleteAssocInfo($id) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من أن السجل ينتمي للجمعية الحالية
        $checkSql = "SELECT id FROM associnformation WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'غير مسموح بحذف هذا السجل'
            ];
        }
        
        // حذف السجل
        $sql = "DELETE FROM associnformation WHERE id = :id AND association_id = :association_id";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        if ($result) {
            return [
                'status' => 'success',
                'message' => 'تم حذف المعلومات بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حذف المعلومات'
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
 * دالة لتنزيل معلومات الجمعية كملف PDF
 * 
 * @return array حالة إنشاء ملف PDF
 */
function generateAssocInfoPDF() {
    // هذه الدالة ستحتاج إلى مكتبة FPDF أو TCPDF لإنشاء ملفات PDF
    // سيتم تنفيذها في تحديث لاحق
    
    return [
        'status' => 'info',
        'message' => 'وظيفة تنزيل PDF قيد التطوير'
    ];
}
?> 