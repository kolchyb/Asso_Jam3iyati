<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once 'config.php';

// Function to verify current password and update to new password
function verifyAndUpdatePassword($pdo, $association_id, $currentPassword, $newPassword) {
    try {
        // First, get the current hashed password for the association
        $sql = "SELECT password FROM associations WHERE id = :association_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $association_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && password_verify($currentPassword, $result['password'])) {
            // Current password is correct, update to new password
            $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            $updateSql = "UPDATE associations SET password = :password WHERE id = :association_id";
            $updateStmt = $pdo->prepare($updateSql);
            $updateResult = $updateStmt->execute([
                'password' => $hashedNewPassword,
                'association_id' => $association_id
            ]);
            
            return $updateResult ? true : false;
        }
        
        // Current password is incorrect
        return false;
    } catch (PDOException $e) {
        error_log("Password verification error: " . $e->getMessage());
        return false;
    }
}

// Process AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verifyPassword') {
    $response = ['status' => 'error', 'message' => 'عملية غير صالحة'];
    
    // Validate and sanitize input
    $association_id = isset($_POST['association_id']) ? (int)$_POST['association_id'] : 0;
    $currentPassword = isset($_POST['currentPassword']) ? trim($_POST['currentPassword']) : '';
    $newPassword = isset($_POST['newPassword']) ? trim($_POST['newPassword']) : '';
    
    // Basic validation
    if (empty($association_id) || empty($currentPassword) || empty($newPassword)) {
        $response['message'] = 'جميع الحقول مطلوبة';
    } elseif ($association_id !== (int)$_SESSION['association_id']) {
        $response['message'] = 'خطأ في التحقق من هوية الجمعية';
    } else {
        // Attempt to verify and update password
        $result = verifyAndUpdatePassword($pdo, $association_id, $currentPassword, $newPassword);
        
        if ($result) {
            $response = [
                'status' => 'success',
                'message' => 'تم تحديث كلمة المرور بنجاح'
            ];
        } else {
            $response = [
                'status' => 'error',
                'message' => 'كلمة المرور الحالية غير صحيحة'
            ];
        }
    }
    
    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
?> 