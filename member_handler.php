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
require_once 'member_functions.php';

// Check if request is POST and action is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Set headers for JSON response
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // Check if all required fields are provided
            $requiredFields = ['fullName', 'idCard', 'phone', 'address', 'educationLevel', 'profession', 'period', 'joinDate', 'membershipStatus', 'membershipFee'];
            $missingFields = [];
            
            foreach ($requiredFields as $field) {
                if (!isset($_POST[$field]) || empty($_POST[$field])) {
                    $missingFields[] = $field;
                }
            }
            
            if (!empty($missingFields)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'الحقول التالية مطلوبة: ' . implode(', ', $missingFields)
                ]);
                exit();
            }
            
            // Prepare data array
            $data = [
                'fullName' => $_POST['fullName'],
                'idCard' => $_POST['idCard'],
                'phone' => $_POST['phone'],
                'email' => isset($_POST['email']) ? $_POST['email'] : null,
                'address' => $_POST['address'],
                'educationLevel' => $_POST['educationLevel'],
                'profession' => $_POST['profession'],
                'period' => $_POST['period'],
                'joinDate' => $_POST['joinDate'],
                'membershipStatus' => $_POST['membershipStatus'],
                'membershipFee' => $_POST['membershipFee']
            ];
            
            // Handle image upload if exists
            $file = isset($_FILES['memberImage']) ? $_FILES['memberImage'] : null;
            
            // Save member
            $result = saveMember($data, $file);
            echo json_encode($result);
            break;
            
        case 'load':
            // Get period filter if provided
            $periodDisplay = isset($_POST['period']) ? $_POST['period'] : null;
            
            // Get members
            $result = getMembers($periodDisplay);
            echo json_encode($result);
            break;
            
        case 'get':
            // Check if member ID is provided
            if (!isset($_POST['memberId']) || empty($_POST['memberId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المنخرط مطلوب'
                ]);
                exit();
            }
            
            // Get member by ID
            $result = getMemberById($_POST['memberId']);
            echo json_encode($result);
            break;
            
        case 'update':
            // Check if member ID is provided
            if (!isset($_POST['memberId']) || empty($_POST['memberId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المنخرط مطلوب'
                ]);
                exit();
            }
            
            // Check if all required fields are provided
            $requiredFields = ['fullName', 'idCard', 'phone', 'address', 'educationLevel', 'profession', 'period', 'joinDate', 'membershipStatus', 'membershipFee'];
            $missingFields = [];
            
            foreach ($requiredFields as $field) {
                if (!isset($_POST[$field]) || empty($_POST[$field])) {
                    $missingFields[] = $field;
                }
            }
            
            if (!empty($missingFields)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'الحقول التالية مطلوبة: ' . implode(', ', $missingFields)
                ]);
                exit();
            }
            
            // Prepare data array
            $data = [
                'fullName' => $_POST['fullName'],
                'idCard' => $_POST['idCard'],
                'phone' => $_POST['phone'],
                'email' => isset($_POST['email']) ? $_POST['email'] : null,
                'address' => $_POST['address'],
                'educationLevel' => $_POST['educationLevel'],
                'profession' => $_POST['profession'],
                'period' => $_POST['period'],
                'joinDate' => $_POST['joinDate'],
                'membershipStatus' => $_POST['membershipStatus'],
                'membershipFee' => $_POST['membershipFee']
            ];
            
            // Handle image upload if exists
            $file = isset($_FILES['memberImage']) ? $_FILES['memberImage'] : null;
            
            // Update member
            $result = updateMember($_POST['memberId'], $data, $file);
            echo json_encode($result);
            break;
            
        case 'delete':
            // Check if member ID is provided
            if (!isset($_POST['memberId']) || empty($_POST['memberId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المنخرط مطلوب'
                ]);
                exit();
            }
            
            // Delete member
            $result = deleteMember($_POST['memberId']);
            echo json_encode($result);
            break;
            
        case 'getTotalMembershipFees':
            // Get the total membership fees
            $result = getTotalMembershipFees();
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