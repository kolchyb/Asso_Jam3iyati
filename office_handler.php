<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'غير مصرح بالوصول']);
    exit();
}

// Include database connection and functions
require_once 'config.php';
require_once 'office_functions.php';

// Check if request is POST and action is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Set headers for JSON response
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // Prepare data array
            $data = [
                'fullName' => $_POST['fullName'] ?? '',
                'idCard' => $_POST['idCard'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'email' => $_POST['email'] ?? null,
                'address' => $_POST['address'] ?? '',
                'educationLevel' => $_POST['educationLevel'] ?? '',
                'position' => $_POST['position'] ?? '',
                'profession' => $_POST['profession'] ?? '',
                'period' => $_POST['period'] ?? ''
            ];
            
            // Handle image upload if exists
            $file = isset($_FILES['memberImage']) ? $_FILES['memberImage'] : null;
            
            // Save member
            $result = saveOfficeMember($data, $file);
            echo json_encode($result);
            break;
            
        case 'load':
            // Get period filter if provided
            $periodDisplay = isset($_POST['period']) ? $_POST['period'] : null;
            
            // Get members
            $result = getOfficeMembers($periodDisplay);
            echo json_encode($result);
            break;
            
        case 'get':
            // Check if member ID is provided
            if (!isset($_POST['memberId']) || empty($_POST['memberId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف العضو مطلوب'
                ]);
                exit();
            }
            
            // Get member by ID
            $result = getOfficeMemberById($_POST['memberId']);
            echo json_encode($result);
            break;
            
        case 'update':
            // Check if member ID is provided
            if (!isset($_POST['memberId']) || empty($_POST['memberId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف العضو مطلوب'
                ]);
                exit();
            }
            
            // Prepare data array
            $data = [
                'fullName' => $_POST['fullName'] ?? '',
                'idCard' => $_POST['idCard'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'email' => $_POST['email'] ?? null,
                'address' => $_POST['address'] ?? '',
                'educationLevel' => $_POST['educationLevel'] ?? '',
                'position' => $_POST['position'] ?? '',
                'profession' => $_POST['profession'] ?? '',
                'period' => $_POST['period'] ?? ''
            ];
            
            // Handle image upload if exists
            $file = isset($_FILES['memberImage']) ? $_FILES['memberImage'] : null;
            
            // Update member
            $result = updateOfficeMember($_POST['memberId'], $data, $file);
            echo json_encode($result);
            break;
            
        case 'delete':
            // Check if member ID is provided
            if (!isset($_POST['memberId']) || empty($_POST['memberId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف العضو مطلوب'
                ]);
                exit();
            }
            
            // Delete member
            $result = deleteOfficeMember($_POST['memberId']);
            echo json_encode($result);
            break;
            
        default:
            echo json_encode([
                'status' => 'error',
                'message' => 'الإجراء غير معروف'
            ]);
            break;
    }
} else {
    // Return error if not POST or action not set
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'طلب غير صالح'
    ]);
}
?> 