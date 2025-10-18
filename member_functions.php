<?php
// Include database connection
require_once 'config.php';

/**
 * Function to save new member
 * 
 * @param array $data Member data
 * @param array $file Image file data
 * @return array Response with status and message
 */
function saveMember($data, $file = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Check if ID card already exists for this association
        $checkSql = "SELECT id FROM members WHERE association_id = :association_id AND id_card = :id_card";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'association_id' => $associationId,
            'id_card' => $data['idCard']
        ]);
        
        if ($checkStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'رقم بطاقة التعريف ' . $data['idCard'] . ' موجود بالفعل. الرجاء استخدام رقم بطاقة مختلف.',
                'field' => 'idCard'
            ];
        }
        
        // Check if full name already exists
        $checkNameSql = "SELECT id FROM members WHERE association_id = :association_id AND full_name = :full_name";
        $checkNameStmt = $pdo->prepare($checkNameSql);
        $checkNameStmt->execute([
            'association_id' => $associationId,
            'full_name' => $data['fullName']
        ]);
        
        if ($checkNameStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'الاسم الكامل ' . $data['fullName'] . ' موجود بالفعل. الرجاء التأكد من المعلومات المدخلة.',
                'field' => 'fullName'
            ];
        }
        
        // Check if phone number already exists
        $checkPhoneSql = "SELECT id FROM members WHERE association_id = :association_id AND phone = :phone";
        $checkPhoneStmt = $pdo->prepare($checkPhoneSql);
        $checkPhoneStmt->execute([
            'association_id' => $associationId,
            'phone' => $data['phone']
        ]);
        
        if ($checkPhoneStmt->fetch()) {
            return [
                'status' => 'error',
                'message' => 'رقم الهاتف ' . $data['phone'] . ' موجود بالفعل. الرجاء التأكد من الرقم المدخل.',
                'field' => 'phone'
            ];
        }
        
        // Check if email already exists (only if email is provided)
        if (!empty($data['email'])) {
            $checkEmailSql = "SELECT id FROM members WHERE association_id = :association_id AND email = :email";
            $checkEmailStmt = $pdo->prepare($checkEmailSql);
            $checkEmailStmt->execute([
                'association_id' => $associationId,
                'email' => $data['email']
            ]);
            
            if ($checkEmailStmt->fetch()) {
                return [
                    'status' => 'error',
                    'message' => 'البريد الإلكتروني ' . $data['email'] . ' موجود بالفعل. الرجاء استخدام بريد إلكتروني آخر.',
                    'field' => 'email'
                ];
            }
        }
        
        // Process image upload if exists
        $imagePath = null;
        if ($file && $file['size'] > 0) {
            // Create directory if it doesn't exist
            $targetDir = 'images/members/';
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            
            // Generate unique filename
            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFileName = 'member_' . time() . '_' . uniqid() . '.' . $fileExtension;
            $targetFilePath = $targetDir . $newFileName;
            
            // Check if file is an image
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array(strtolower($fileExtension), $allowedTypes)) {
                return [
                    'status' => 'error',
                    'message' => 'نوع الملف غير مدعوم. الأنواع المدعومة هي: ' . implode(', ', $allowedTypes)
                ];
            }
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                $imagePath = $targetFilePath;
            } else {
                return [
                    'status' => 'error',
                    'message' => 'فشل في تحميل الصورة'
                ];
            }
        }
        
        // Prepare SQL statement
        $sql = "INSERT INTO members (
                association_id, image, full_name, id_card, phone, email, address,
                education_level, profession, period_display, join_date, 
                membership_status, membership_fee
            ) VALUES (
                :association_id, :image, :full_name, :id_card, :phone, :email, :address,
                :education_level, :profession, :period_display, :join_date, 
                :membership_status, :membership_fee
            )";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'image' => $imagePath,
            'full_name' => $data['fullName'],
            'id_card' => $data['idCard'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'address' => $data['address'],
            'education_level' => $data['educationLevel'],
            'profession' => $data['profession'],
            'period_display' => $data['period'],
            'join_date' => $data['joinDate'],
            'membership_status' => $data['membershipStatus'],
            'membership_fee' => $data['membershipFee']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة المنخرط بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة المنخرط'
            ];
        }
    } catch (PDOException $e) {
        // Check for duplicate key error
        if ($e->getCode() == '23000' && strpos($e->getMessage(), 'unique_id_card_per_association') !== false) {
            return [
                'status' => 'error',
                'message' => 'رقم بطاقة التعريف ' . $data['idCard'] . ' موجود بالفعل. الرجاء استخدام رقم بطاقة مختلف.',
                'field' => 'idCard'
            ];
        }
        
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * Function to get members
 * 
 * @param string|null $periodDisplay Optional period display filter
 * @return array Response with status and data
 */
function getMembers($periodDisplay = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement
        $sql = "SELECT id, image, full_name, id_card, phone, email, address, 
                education_level, profession, period_display, join_date,
                membership_status, membership_fee, created_at, updated_at
                FROM members 
                WHERE association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // Add period filter if provided
        if ($periodDisplay) {
            $sql .= " AND period_display = :period_display";
            $params['period_display'] = $periodDisplay;
        }
        
        // Add order by - استخدام ترتيب تصاعدي بدلاً من تنازلي
        $sql .= " ORDER BY id ASC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // إضافة رقم تسلسلي للمنخرطين في الجدول
        $indexedMembers = [];
        $counter = 1;
        
        foreach ($members as $member) {
            $member['row_number'] = $counter++;
            $indexedMembers[] = $member;
        }
        
        return [
            'status' => 'success',
            'data' => $indexedMembers
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * Function to get a single member by ID
 * 
 * @param int $memberId Member ID
 * @return array Response with status and data
 */
function getMemberById($memberId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT id, image, full_name, id_card, phone, email, address, 
                education_level, profession, period_display, join_date,
                membership_status, membership_fee, created_at, updated_at
                FROM members 
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $memberId,
            'association_id' => $associationId
        ]);
        
        $member = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($member) {
            return [
                'status' => 'success',
                'data' => $member
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المنخرط'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * Function to update member
 * 
 * @param int $memberId Member ID
 * @param array $data Member data
 * @param array $file Image file data
 * @return array Response with status and message
 */
function updateMember($memberId, $data, $file = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // First check if member exists and belongs to this association
        $checkSql = "SELECT id, image, id_card, full_name, phone, email FROM members WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $memberId,
            'association_id' => $associationId
        ]);
        
        $member = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$member) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المنخرط'
            ];
        }
        
        // Only check for duplicate ID card if the ID card has changed
        if ($member['id_card'] !== $data['idCard']) {
            // Check if new ID card already exists for another member in this association
            $checkIdSql = "SELECT id FROM members WHERE association_id = :association_id AND id_card = :id_card AND id != :id";
            $checkIdStmt = $pdo->prepare($checkIdSql);
            $checkIdStmt->execute([
                'association_id' => $associationId,
                'id_card' => $data['idCard'],
                'id' => $memberId
            ]);
            
            if ($checkIdStmt->fetch()) {
                return [
                    'status' => 'error',
                    'message' => 'رقم بطاقة التعريف ' . $data['idCard'] . ' موجود بالفعل. الرجاء استخدام رقم بطاقة مختلف.',
                    'field' => 'idCard'
                ];
            }
        }
        
        // Check for duplicate full name if changed
        if ($member['full_name'] !== $data['fullName']) {
            $checkNameSql = "SELECT id FROM members WHERE association_id = :association_id AND full_name = :full_name AND id != :id";
            $checkNameStmt = $pdo->prepare($checkNameSql);
            $checkNameStmt->execute([
                'association_id' => $associationId,
                'full_name' => $data['fullName'],
                'id' => $memberId
            ]);
            
            if ($checkNameStmt->fetch()) {
                return [
                    'status' => 'error',
                    'message' => 'الاسم الكامل ' . $data['fullName'] . ' موجود بالفعل. الرجاء التأكد من المعلومات المدخلة.',
                    'field' => 'fullName'
                ];
            }
        }
        
        // Check for duplicate phone if changed
        if ($member['phone'] !== $data['phone']) {
            $checkPhoneSql = "SELECT id FROM members WHERE association_id = :association_id AND phone = :phone AND id != :id";
            $checkPhoneStmt = $pdo->prepare($checkPhoneSql);
            $checkPhoneStmt->execute([
                'association_id' => $associationId,
                'phone' => $data['phone'],
                'id' => $memberId
            ]);
            
            if ($checkPhoneStmt->fetch()) {
                return [
                    'status' => 'error',
                    'message' => 'رقم الهاتف ' . $data['phone'] . ' موجود بالفعل. الرجاء التأكد من الرقم المدخل.',
                    'field' => 'phone'
                ];
            }
        }
        
        // Check for duplicate email if changed and not empty
        if (!empty($data['email']) && $member['email'] !== $data['email']) {
            $checkEmailSql = "SELECT id FROM members WHERE association_id = :association_id AND email = :email AND id != :id";
            $checkEmailStmt = $pdo->prepare($checkEmailSql);
            $checkEmailStmt->execute([
                'association_id' => $associationId,
                'email' => $data['email'],
                'id' => $memberId
            ]);
            
            if ($checkEmailStmt->fetch()) {
                return [
                    'status' => 'error',
                    'message' => 'البريد الإلكتروني ' . $data['email'] . ' موجود بالفعل. الرجاء استخدام بريد إلكتروني آخر.',
                    'field' => 'email'
                ];
            }
        }
        
        // Process image upload if exists
        $imagePath = $member['image']; // Keep existing image by default
        
        if ($file && $file['size'] > 0) {
            // Create directory if it doesn't exist
            $targetDir = 'images/members/';
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            
            // Generate unique filename
            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFileName = 'member_' . time() . '_' . uniqid() . '.' . $fileExtension;
            $targetFilePath = $targetDir . $newFileName;
            
            // Check if file is an image
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array(strtolower($fileExtension), $allowedTypes)) {
                return [
                    'status' => 'error',
                    'message' => 'نوع الملف غير مدعوم. الأنواع المدعومة هي: ' . implode(', ', $allowedTypes)
                ];
            }
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                // Delete old image if exists
                if ($member['image'] && file_exists($member['image'])) {
                    unlink($member['image']);
                }
                
                $imagePath = $targetFilePath;
            } else {
                return [
                    'status' => 'error',
                    'message' => 'فشل في تحميل الصورة'
                ];
            }
        }
        
        // Prepare SQL statement
        $sql = "UPDATE members SET 
                image = :image,
                full_name = :full_name,
                id_card = :id_card,
                phone = :phone,
                email = :email,
                address = :address,
                education_level = :education_level,
                profession = :profession,
                period_display = :period_display,
                join_date = :join_date,
                membership_status = :membership_status,
                membership_fee = :membership_fee
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'image' => $imagePath,
            'full_name' => $data['fullName'],
            'id_card' => $data['idCard'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'address' => $data['address'],
            'education_level' => $data['educationLevel'],
            'profession' => $data['profession'],
            'period_display' => $data['period'],
            'join_date' => $data['joinDate'],
            'membership_status' => $data['membershipStatus'],
            'membership_fee' => $data['membershipFee'],
            'id' => $memberId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث بيانات المنخرط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث بيانات المنخرط'
            ];
        }
    } catch (PDOException $e) {
        // Check for duplicate key error
        if ($e->getCode() == '23000' && strpos($e->getMessage(), 'unique_id_card_per_association') !== false) {
            return [
                'status' => 'error',
                'message' => 'رقم بطاقة التعريف ' . $data['idCard'] . ' موجود بالفعل. الرجاء استخدام رقم بطاقة مختلف.',
                'field' => 'idCard'
            ];
        }
        
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * Function to delete member
 * 
 * @param int $memberId Member ID
 * @return array Response with status and message
 */
function deleteMember($memberId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // First get the image path to delete the file
        $imageSql = "SELECT image FROM members WHERE id = :id AND association_id = :association_id";
        $imageStmt = $pdo->prepare($imageSql);
        $imageStmt->execute([
            'id' => $memberId,
            'association_id' => $associationId
        ]);
        
        $member = $imageStmt->fetch(PDO::FETCH_ASSOC);
        
        // Prepare SQL statement to delete the record
        $sql = "DELETE FROM members WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $memberId,
            'association_id' => $associationId
        ]);
        
        if($result && $stmt->rowCount() > 0) {
            // Delete the image file if it exists
            if ($member && $member['image'] && file_exists($member['image'])) {
                unlink($member['image']);
            }
            
            return [
                'status' => 'success',
                'message' => 'تم حذف المنخرط بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المنخرط أو حدث خطأ أثناء الحذف'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * Function to calculate and return the total membership fees
 * 
 * @return array Response with status and total fees
 */
function getTotalMembershipFees() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement to sum the membership fees
        $sql = "SELECT SUM(membership_fee) as total_fees
                FROM members 
                WHERE association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'association_id' => $associationId
        ]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Format the total fees (remove any decimals if it's a whole number)
        $totalFees = $result['total_fees'] ?? 0;
        
        return [
            'status' => 'success',
            'total_fees' => $totalFees
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage(),
            'total_fees' => 0
        ];
    }
}
?> 