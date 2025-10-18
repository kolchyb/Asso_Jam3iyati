<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لإضافة أو تحديث المعلومات الأساسية للجمعية
 * 
 * @param array $data بيانات المعلومات الأساسية
 * @param array|null $logoFile ملف الشعار (اختياري)
 * @return array النتيجة مع الرسالة
 */
function saveBasicInfo($data, $logoFile = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // معالجة ملف الشعار إذا تم تحميله
        $logoPath = null;
        if ($logoFile && $logoFile['error'] === UPLOAD_ERR_OK) {
            // إنشاء اسم فريد للملف
            $extension = pathinfo($logoFile['name'], PATHINFO_EXTENSION);
            $fileName = 'logo_' . $associationId . '_' . time() . '.' . $extension;
            $uploadDir = 'images/logo/';
            
            // التأكد من وجود المجلد
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $uploadPath = $uploadDir . $fileName;
            
            // نقل الملف المؤقت إلى المجلد النهائي
            if (move_uploaded_file($logoFile['tmp_name'], $uploadPath)) {
                $logoPath = $uploadPath;
            } else {
                return [
                    'status' => 'error',
                    'message' => 'فشل في تحميل ملف الشعار'
                ];
            }
        }
        
        // التحقق ما إذا كانت المعلومات موجودة بالفعل
        $checkSql = "SELECT id, logo FROM basicinformation WHERE association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute(['association_id' => $associationId]);
        $existingInfo = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingInfo) {
            // إذا تم تحميل شعار جديد، قم بتحديث مسار الشعار
            if ($logoPath) {
                // حذف الشعار القديم إذا لم يكن الشعار الافتراضي
                $oldLogo = $existingInfo['logo'];
                if ($oldLogo && $oldLogo != 'images/logo/default.png' && file_exists($oldLogo)) {
                    unlink($oldLogo);
                }
            } else {
                // استخدام الشعار الحالي إذا لم يتم تحميل شعار جديد
                $logoPath = $existingInfo['logo'];
            }
            
            // تحديث المعلومات الموجودة
            $sql = "UPDATE basicinformation SET 
                    association_name = :association_name,
                    founding_date = :founding_date,
                    phone = :phone,
                    email = :email,
                    address = :address,
                    headquarters = :headquarters,
                    website = :website,
                    facebook = :facebook,
                    twitter = :twitter,
                    instagram = :instagram,
                    linkedin = :linkedin";
            
            // إضافة تحديث الشعار إذا تم تحميل شعار جديد
            if ($logoPath) {
                $sql .= ", logo = :logo";
            }
            
            $sql .= ", updated_at = CURRENT_TIMESTAMP WHERE association_id = :association_id";
            
            $stmt = $pdo->prepare($sql);
            
            $params = [
                'association_name' => $data['association_name'],
                'founding_date' => $data['founding_date'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'address' => $data['address'],
                'headquarters' => $data['headquarters'],
                'website' => $data['website'],
                'facebook' => $data['facebook'],
                'twitter' => $data['twitter'],
                'instagram' => $data['instagram'],
                'linkedin' => $data['linkedin'],
                'association_id' => $associationId
            ];
            
            // إضافة الشعار إلى المعلمات إذا تم تحميله
            if ($logoPath) {
                $params['logo'] = $logoPath;
            }
            
            $result = $stmt->execute($params);
            
            if ($result) {
                return [
                    'status' => 'success',
                    'message' => 'تم تحديث المعلومات الأساسية بنجاح',
                    'logo' => $logoPath
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'حدث خطأ أثناء تحديث المعلومات الأساسية'
                ];
            }
        } else {
            // إضافة معلومات جديدة
            // استخدام الشعار الافتراضي إذا لم يتم تحميل شعار
            if (!$logoPath) {
                $logoPath = 'images/logo/default.png';
            }
            
            $sql = "INSERT INTO basicinformation (
                    association_id, association_name, founding_date, phone,
                    email, address, headquarters, website, facebook,
                    twitter, instagram, linkedin, logo
                ) VALUES (
                    :association_id, :association_name, :founding_date, :phone,
                    :email, :address, :headquarters, :website, :facebook,
                    :twitter, :instagram, :linkedin, :logo
                )";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                'association_id' => $associationId,
                'association_name' => $data['association_name'],
                'founding_date' => $data['founding_date'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'address' => $data['address'],
                'headquarters' => $data['headquarters'],
                'website' => $data['website'],
                'facebook' => $data['facebook'],
                'twitter' => $data['twitter'],
                'instagram' => $data['instagram'],
                'linkedin' => $data['linkedin'],
                'logo' => $logoPath
            ]);
            
            if ($result) {
                return [
                    'status' => 'success',
                    'message' => 'تم إضافة المعلومات الأساسية بنجاح',
                    'id' => $pdo->lastInsertId(),
                    'logo' => $logoPath
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'حدث خطأ أثناء إضافة المعلومات الأساسية'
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
 * دالة للحصول على المعلومات الأساسية للجمعية
 * 
 * @return array المعلومات الأساسية
 */
function getBasicInfo() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT id, association_id, logo, association_name, founding_date, phone,
                email, address, headquarters, website, facebook, twitter,
                instagram, linkedin, created_at, updated_at
                FROM basicinformation
                WHERE association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $basicInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($basicInfo) {
            return [
                'status' => 'success',
                'data' => $basicInfo
            ];
        } else {
            // إذا لم تكن هناك معلومات، قم بإرجاع قيم افتراضية
            return [
                'status' => 'not_found',
                'data' => [
                    'logo' => 'images/logo/default.png',
                    'association_name' => '',
                    'founding_date' => '',
                    'phone' => '',
                    'email' => '',
                    'address' => '',
                    'headquarters' => '',
                    'website' => '',
                    'facebook' => '',
                    'twitter' => '',
                    'instagram' => '',
                    'linkedin' => ''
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
 * دالة لحذف المعلومات الأساسية للجمعية
 * 
 * @param int $id معرف السجل
 * @return array نتيجة الحذف
 */
function deleteBasicInfo($id) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من أن السجل ينتمي للجمعية الحالية وجلب مسار الشعار
        $checkSql = "SELECT id, logo FROM basicinformation WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        $record = $checkStmt->fetch(PDO::FETCH_ASSOC);
        if (!$record) {
            return [
                'status' => 'error',
                'message' => 'غير مسموح بحذف هذا السجل'
            ];
        }
        
        // حذف ملف الشعار إذا كان موجودًا ولم يكن الشعار الافتراضي
        $logoPath = $record['logo'];
        if ($logoPath && $logoPath != 'images/logo/default.png' && file_exists($logoPath)) {
            unlink($logoPath);
        }
        
        // حذف السجل
        $sql = "DELETE FROM basicinformation WHERE id = :id AND association_id = :association_id";
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $id,
            'association_id' => $associationId
        ]);
        
        if ($result) {
            return [
                'status' => 'success',
                'message' => 'تم حذف المعلومات الأساسية بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حذف المعلومات الأساسية'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}
?> 