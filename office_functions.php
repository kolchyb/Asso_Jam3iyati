<?php
// Include database connection
require_once 'config.php';

/**
 * Function to save new office member
 * 
 * @param array $data Member data
 * @param array $file Image file data
 * @return array Response with status and message
 */
function saveOfficeMember($data, $file = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود جميع البيانات المطلوبة
        $requiredFields = [
            'fullName' => 'الاسم الكامل',
            'idCard' => 'رقم بطاقة التعريف',
            'phone' => 'الهاتف',
            'address' => 'العنوان',
            'educationLevel' => 'المستوى الدراسي',
            'position' => 'الصفة',
            'profession' => 'المهنة',
            'period' => 'الفترة الانتدابية'
        ];
        
        foreach ($requiredFields as $field => $label) {
            if (empty($data[$field])) {
                return [
                    'status' => 'error',
                    'message' => 'جميع الحقول مطلوبة. يرجى ملء جميع البيانات.'
                ];
            }
        }
        
        // التحقق من عدم وجود بيانات مكررة
        // التحقق من رقم بطاقة التعريف
        if (isIdCardTaken($data['idCard'], $associationId)) {
            return [
                'status' => 'error',
                'message' => 'رقم بطاقة التعريف مستخدم بالفعل من قبل عضو آخر',
                'field' => 'idCard'
            ];
        }
        
        // التحقق من الاسم الكامل
        if (isFullNameTaken($data['fullName'], $associationId)) {
            return [
                'status' => 'error',
                'message' => 'الاسم الكامل مستخدم بالفعل من قبل عضو آخر',
                'field' => 'fullName'
            ];
        }
        
        // التحقق من رقم الهاتف
        if (isPhoneTaken($data['phone'], $associationId)) {
            return [
                'status' => 'error',
                'message' => 'رقم الهاتف مستخدم بالفعل من قبل عضو آخر',
                'field' => 'phone'
            ];
        }
        
        // التحقق من البريد الإلكتروني إذا كان موجودًا
        if (!empty($data['email']) && isEmailTaken($data['email'], $associationId)) {
            return [
                'status' => 'error',
                'message' => 'البريد الإلكتروني مستخدم بالفعل من قبل عضو آخر',
                'field' => 'email'
            ];
        }
        
        // التحقق من عدم تكرار نفس الصفة لنفس الفترة الانتدابية
        if ($data['position'] != 'منخرط' && isPositionTaken($associationId, $data['position'], $data['period'])) {
            return [
                'status' => 'error',
                'message' => 'هذه الصفة مستخدمة بالفعل في هذه الفترة الانتدابية. لا يمكن وجود شخصين بنفس الصفة في نفس الفترة.',
                'field' => 'position'
            ];
        }
        
        // Process image upload if exists
        $imagePath = null;
        if ($file && $file['size'] > 0) {
            // Create directory if it doesn't exist
            $targetDir = 'images/office/';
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
        $sql = "INSERT INTO offices (
                association_id, image, full_name, id_card, phone, email, address,
                education_level, position, profession, period_display
            ) VALUES (
                :association_id, :image, :full_name, :id_card, :phone, :email, :address,
                :education_level, :position, :profession, :period_display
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
            'position' => $data['position'],
            'profession' => $data['profession'],
            'period_display' => $data['period']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة عضو المكتب بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة عضو المكتب'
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
 * Function to get office members
 * 
 * @param string|null $periodDisplay Optional period display filter
 * @return array Response with status and data
 */
function getOfficeMembers($periodDisplay = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement
        $sql = "SELECT id, image, full_name, id_card, phone, email, address, 
                education_level, position, profession, period_display, created_at 
                FROM offices 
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
        
        // إضافة رقم تسلسلي للأعضاء في الجدول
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
 * Function to get a single office member by ID
 * 
 * @param int $memberId Member ID
 * @return array Response with status and data
 */
function getOfficeMemberById($memberId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT id, image, full_name, id_card, phone, email, address, 
                education_level, position, profession, period_display, created_at 
                FROM offices 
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
                'message' => 'لم يتم العثور على العضو'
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
 * Function to update office member
 * 
 * @param int $memberId Member ID
 * @param array $data Member data
 * @param array $file Image file data
 * @return array Response with status and message
 */
function updateOfficeMember($memberId, $data, $file = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // التحقق من وجود جميع البيانات المطلوبة
        $requiredFields = [
            'fullName' => 'الاسم الكامل',
            'idCard' => 'رقم بطاقة التعريف',
            'phone' => 'الهاتف',
            'address' => 'العنوان',
            'educationLevel' => 'المستوى الدراسي',
            'position' => 'الصفة',
            'profession' => 'المهنة',
            'period' => 'الفترة الانتدابية'
        ];
        
        foreach ($requiredFields as $field => $label) {
            if (empty($data[$field])) {
                return [
                    'status' => 'error',
                    'message' => 'جميع الحقول مطلوبة. يرجى ملء جميع البيانات.'
                ];
            }
        }
        
        // التحقق من عدم وجود بيانات مكررة
        // التحقق من رقم بطاقة التعريف
        if (isIdCardTaken($data['idCard'], $associationId, $memberId)) {
            return [
                'status' => 'error',
                'message' => 'رقم بطاقة التعريف مستخدم بالفعل من قبل عضو آخر',
                'field' => 'idCard'
            ];
        }
        
        // التحقق من الاسم الكامل
        if (isFullNameTaken($data['fullName'], $associationId, $memberId)) {
            return [
                'status' => 'error',
                'message' => 'الاسم الكامل مستخدم بالفعل من قبل عضو آخر',
                'field' => 'fullName'
            ];
        }
        
        // التحقق من رقم الهاتف
        if (isPhoneTaken($data['phone'], $associationId, $memberId)) {
            return [
                'status' => 'error',
                'message' => 'رقم الهاتف مستخدم بالفعل من قبل عضو آخر',
                'field' => 'phone'
            ];
        }
        
        // التحقق من البريد الإلكتروني إذا كان موجودًا
        if (!empty($data['email']) && isEmailTaken($data['email'], $associationId, $memberId)) {
            return [
                'status' => 'error',
                'message' => 'البريد الإلكتروني مستخدم بالفعل من قبل عضو آخر',
                'field' => 'email'
            ];
        }
        
        // التحقق من عدم تكرار نفس الصفة لنفس الفترة الانتدابية
        if ($data['position'] != 'منخرط' && isPositionTaken($associationId, $data['position'], $data['period'], $memberId)) {
            return [
                'status' => 'error',
                'message' => 'هذه الصفة مستخدمة بالفعل في هذه الفترة الانتدابية. لا يمكن وجود شخصين بنفس الصفة في نفس الفترة.',
                'field' => 'position'
            ];
        }
        
        // First check if member exists and belongs to this association
        $checkSql = "SELECT id, image, position, period_display FROM offices WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $memberId,
            'association_id' => $associationId
        ]);
        
        $member = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$member) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على العضو'
            ];
        }
        
        // Process image upload if exists
        $imagePath = $member['image']; // Keep existing image by default
        
        if ($file && $file['size'] > 0) {
            // Create directory if it doesn't exist
            $targetDir = 'images/office/';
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
        $sql = "UPDATE offices SET 
                image = :image,
                full_name = :full_name,
                id_card = :id_card,
                phone = :phone,
                email = :email,
                address = :address,
                education_level = :education_level,
                position = :position,
                profession = :profession,
                period_display = :period_display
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
            'position' => $data['position'],
            'profession' => $data['profession'],
            'period_display' => $data['period'],
            'id' => $memberId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث بيانات العضو بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث بيانات العضو'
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
 * Function to delete office member
 * 
 * @param int $memberId Member ID
 * @return array Response with status and message
 */
function deleteOfficeMember($memberId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // First get the image path to delete the file
        $imageSql = "SELECT image FROM offices WHERE id = :id AND association_id = :association_id";
        $imageStmt = $pdo->prepare($imageSql);
        $imageStmt->execute([
            'id' => $memberId,
            'association_id' => $associationId
        ]);
        
        $member = $imageStmt->fetch(PDO::FETCH_ASSOC);
        
        // Prepare SQL statement to delete the record
        $sql = "DELETE FROM offices WHERE id = :id AND association_id = :association_id";
        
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
                'message' => 'تم حذف العضو بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على العضو أو حدث خطأ أثناء الحذف'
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
 * دالة للتحقق ما إذا كانت الصفة مأخوذة بالفعل في فترة معينة
 * 
 * @param int $associationId معرف الجمعية
 * @param string $position الصفة
 * @param string $period الفترة الانتدابية
 * @param int|null $excludeMemberId معرف العضو المستثنى (للتحديث)
 * @return bool ترجع true إذا كانت الصفة مأخوذة بالفعل
 */
function isPositionTaken($associationId, $position, $period, $excludeMemberId = null) {
    global $pdo;
    
    try {
        $sql = "SELECT COUNT(*) FROM offices 
                WHERE association_id = :association_id 
                AND position = :position 
                AND period_display = :period_display";
                
        $params = [
            'association_id' => $associationId,
            'position' => $position,
            'period_display' => $period
        ];
        
        // استثناء العضو الحالي إذا كنا في وضع التحديث
        if ($excludeMemberId) {
            $sql .= " AND id != :exclude_member_id";
            $params['exclude_member_id'] = $excludeMemberId;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        // لوج الخطأ أو إعادة رميه
        error_log('خطأ في التحقق من الصفة: ' . $e->getMessage());
        return false; // نفترض أنه غير مأخوذ في حالة حدوث خطأ
    }
}

/**
 * Function to check if a full name is already used by another member
 * 
 * @param string $fullName The full name to check
 * @param int $associationId The association ID
 * @param int|null $excludeMemberId Optional member ID to exclude from the check (for updates)
 * @return bool True if the full name is already used, false otherwise
 */
function isFullNameTaken($fullName, $associationId, $excludeMemberId = null) {
    global $pdo;
    
    try {
        $sql = "SELECT COUNT(*) FROM offices WHERE full_name = :full_name AND association_id = :association_id";
        $params = [
            'full_name' => $fullName,
            'association_id' => $associationId
        ];
        
        if ($excludeMemberId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeMemberId;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error checking if full name is taken: " . $e->getMessage());
        return false;
    }
}

/**
 * Function to check if an ID card is already used by another member
 * 
 * @param string $idCard The ID card to check
 * @param int $associationId The association ID
 * @param int|null $excludeMemberId Optional member ID to exclude from the check (for updates)
 * @return bool True if the ID card is already used, false otherwise
 */
function isIdCardTaken($idCard, $associationId, $excludeMemberId = null) {
    global $pdo;
    
    try {
        $sql = "SELECT COUNT(*) FROM offices WHERE id_card = :id_card AND association_id = :association_id";
        $params = [
            'id_card' => $idCard,
            'association_id' => $associationId
        ];
        
        if ($excludeMemberId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeMemberId;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error checking if ID card is taken: " . $e->getMessage());
        return false;
    }
}

/**
 * Function to check if a phone number is already used by another member
 * 
 * @param string $phone The phone number to check
 * @param int $associationId The association ID
 * @param int|null $excludeMemberId Optional member ID to exclude from the check (for updates)
 * @return bool True if the phone is already used, false otherwise
 */
function isPhoneTaken($phone, $associationId, $excludeMemberId = null) {
    global $pdo;
    
    try {
        $sql = "SELECT COUNT(*) FROM offices WHERE phone = :phone AND association_id = :association_id";
        $params = [
            'phone' => $phone,
            'association_id' => $associationId
        ];
        
        if ($excludeMemberId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeMemberId;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error checking if phone is taken: " . $e->getMessage());
        return false;
    }
}

/**
 * Function to check if an email is already used by another member
 * 
 * @param string $email The email to check
 * @param int $associationId The association ID
 * @param int|null $excludeMemberId Optional member ID to exclude from the check (for updates)
 * @return bool True if the email is already used, false otherwise
 */
function isEmailTaken($email, $associationId, $excludeMemberId = null) {
    global $pdo;
    
    // If email is empty, return false (not taken)
    if (empty($email)) {
        return false;
    }
    
    try {
        $sql = "SELECT COUNT(*) FROM offices WHERE email = :email AND association_id = :association_id";
        $params = [
            'email' => $email,
            'association_id' => $associationId
        ];
        
        if ($excludeMemberId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeMemberId;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error checking if email is taken: " . $e->getMessage());
        return false;
    }
}
?> 