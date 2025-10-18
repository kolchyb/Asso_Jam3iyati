<?php
// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

/**
 * دالة لحفظ ممتلكات جديدة للجمعية
 * 
 * @param array $data بيانات الممتلكات
 * @return array النتيجة مع الرسالة
 */
function saveProperty($data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام إضافة الممتلكات
        $sql = "INSERT INTO association_properties (
                association_id, property_type, quantity,
                unit_price, total_price, comment,
                election_period
            ) VALUES (
                :association_id, :property_type, :quantity,
                :unit_price, :total_price, :comment,
                :election_period
            )";
        
        $stmt = $pdo->prepare($sql);
            
        $result = $stmt->execute([
            'association_id' => $associationId,
            'property_type' => $data['propertyType'],
            'quantity' => $data['propertyQuantity'],
            'unit_price' => $data['unitPrice'],
            'total_price' => $data['totalPrice'],
            'comment' => $data['propertyComment'],
            'election_period' => $data['electionPeriod']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة الممتلكات بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة الممتلكات'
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
 * دالة للحصول على قائمة ممتلكات الجمعية
 * 
 * @param string|null $electionPeriod الفترة الانتدابية (اختياري)
 * @return array قائمة الممتلكات
 */
function getProperties($electionPeriod = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT id, property_type, quantity, unit_price, 
                total_price, comment, election_period, 
                created_at, updated_at
                FROM association_properties
                WHERE association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للفترة الانتدابية إذا تم تمريرها
        if ($electionPeriod) {
            $sql .= " AND election_period = :election_period";
            $params['election_period'] = $electionPeriod;
        }
        
        // ترتيب النتائج حسب تاريخ الإنشاء تنازلياً
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // إضافة رقم تسلسلي للممتلكات
        $indexedProperties = [];
        $counter = 1;
        
        foreach ($properties as $property) {
            $property['row_number'] = $counter++;
            $indexedProperties[] = $property;
        }
        
        return [
            'status' => 'success',
            'data' => $indexedProperties
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * دالة للحصول على بيانات ممتلكات محددة
 * 
 * @param int $propertyId معرف الممتلكات
 * @return array بيانات الممتلكات
 */
function getPropertyById($propertyId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام جلب البيانات
        $sql = "SELECT id, property_type, quantity, unit_price, 
                total_price, comment, election_period, 
                created_at, updated_at
                FROM association_properties
                WHERE id = :property_id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'property_id' => $propertyId,
            'association_id' => $associationId
        ]);
        
        $property = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($property) {
            return [
                'status' => 'success',
                'data' => $property
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على الممتلكات'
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
 * دالة لتحديث بيانات ممتلكات
 * 
 * @param int $propertyId معرف الممتلكات
 * @param array $data بيانات الممتلكات المحدثة
 * @return array نتيجة التحديث
 */
function updateProperty($propertyId, $data) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود الممتلكات
        $checkSql = "SELECT id FROM association_properties 
                    WHERE id = :property_id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'property_id' => $propertyId,
            'association_id' => $associationId
        ]);
        
        if (!$checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على الممتلكات'
            ];
        }
        
        // تحضير استعلام تحديث البيانات
        $sql = "UPDATE association_properties SET 
                property_type = :property_type,
                quantity = :quantity,
                unit_price = :unit_price,
                total_price = :total_price,
                comment = :comment,
                election_period = :election_period
                WHERE id = :property_id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'property_type' => $data['propertyType'],
            'quantity' => $data['propertyQuantity'],
            'unit_price' => $data['unitPrice'],
            'total_price' => $data['totalPrice'],
            'comment' => $data['propertyComment'],
            'election_period' => $data['electionPeriod'],
            'property_id' => $propertyId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث الممتلكات بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث الممتلكات'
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
 * دالة لحذف ممتلكات
 * 
 * @param int $propertyId معرف الممتلكات
 * @return array نتيجة الحذف
 */
function deleteProperty($propertyId) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // تحضير استعلام حذف الممتلكات
        $sql = "DELETE FROM association_properties 
                WHERE id = :property_id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'property_id' => $propertyId,
            'association_id' => $associationId
        ]);
        
        if($result && $stmt->rowCount() > 0) {
            return [
                'status' => 'success',
                'message' => 'تم حذف الممتلكات بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على الممتلكات أو حدث خطأ أثناء الحذف'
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
function getElectionPeriods() {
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
 * دالة لإحصاء إجمالي قيمة الممتلكات حسب الفترة الانتدابية
 * 
 * @param string|null $electionPeriod الفترة الانتدابية (اختياري)
 * @return array إحصائيات الممتلكات
 */
function getPropertiesStatistics($electionPeriod = null) {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // إجمالي قيمة الممتلكات
        $totalSql = "SELECT SUM(total_price) as total_value FROM association_properties 
                    WHERE association_id = :association_id";
        $params = ['association_id' => $associationId];
        
        // إضافة فلتر للفترة الانتدابية إذا تم تمريرها
        if ($electionPeriod) {
            $totalSql .= " AND election_period = :election_period";
            $params['election_period'] = $electionPeriod;
        }
        
        $totalStmt = $pdo->prepare($totalSql);
        $totalStmt->execute($params);
        $totalValue = $totalStmt->fetch(PDO::FETCH_ASSOC)['total_value'] ?: 0;
        
        // عدد الممتلكات لكل نوع
        $typeSql = "SELECT property_type, COUNT(*) as count, SUM(total_price) as type_value 
                   FROM association_properties 
                   WHERE association_id = :association_id";
        
        if ($electionPeriod) {
            $typeSql .= " AND election_period = :election_period";
        }
        
        $typeSql .= " GROUP BY property_type ORDER BY type_value DESC";
        
        $typeStmt = $pdo->prepare($typeSql);
        $typeStmt->execute($params);
        
        // عدد الممتلكات حسب الفترة الانتدابية
        $periodSql = "SELECT election_period, COUNT(*) as count, SUM(total_price) as period_value 
                     FROM association_properties 
                     WHERE association_id = :association_id 
                     GROUP BY election_period 
                     ORDER BY period_value DESC";
        
        $periodStmt = $pdo->prepare($periodSql);
        $periodStmt->execute(['association_id' => $associationId]);
        
        return [
            'status' => 'success',
            'data' => [
                'total_value' => $totalValue,
                'by_type' => $typeStmt->fetchAll(PDO::FETCH_ASSOC),
                'by_period' => $periodStmt->fetchAll(PDO::FETCH_ASSOC)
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