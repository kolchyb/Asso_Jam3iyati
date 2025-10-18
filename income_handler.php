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
require_once 'income_functions.php';

// Check if request is POST and action is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Set headers for JSON response
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // Check if all required fields are provided
            $requiredFields = [
                'description', 'income_type', 'amount', 'date', 
                'account', 'election_period'
            ];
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
                'description' => $_POST['description'],
                'income_type' => $_POST['income_type'],
                'amount' => $_POST['amount'],
                'date' => $_POST['date'],
                'account' => $_POST['account'],
                'election_period' => $_POST['election_period']
            ];
            
            // Save income
            $result = saveIncome($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // Get period filter if provided
            $electionPeriod = isset($_POST['period']) ? $_POST['period'] : null;
            
            // Get incomes
            $result = getIncomes($electionPeriod);
            echo json_encode($result);
            break;
            
        case 'get':
            // Check if income ID is provided
            if (!isset($_POST['incomeId']) || empty($_POST['incomeId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المدخول مطلوب'
                ]);
                exit();
            }
            
            // Get income by ID
            $result = getIncomeById($_POST['incomeId']);
            echo json_encode($result);
            break;
            
        case 'update':
            // Check if income ID is provided
            if (!isset($_POST['incomeId']) || empty($_POST['incomeId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المدخول مطلوب'
                ]);
                exit();
            }
            
            // Check if all required fields are provided
            $requiredFields = [
                'description', 'income_type', 'amount', 'date', 
                'account', 'election_period'
            ];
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
                'description' => $_POST['description'],
                'income_type' => $_POST['income_type'],
                'amount' => $_POST['amount'],
                'date' => $_POST['date'],
                'account' => $_POST['account'],
                'election_period' => $_POST['election_period']
            ];
            
            // Update income
            $result = updateIncome($_POST['incomeId'], $data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // Check if income ID is provided
            if (!isset($_POST['incomeId']) || empty($_POST['incomeId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المدخول مطلوب'
                ]);
                exit();
            }
            
            // Delete income
            $result = deleteIncome($_POST['incomeId']);
            echo json_encode($result);
            break;
            
        case 'getTotalIncomes':
            // Get period filter if provided
            $electionPeriod = isset($_POST['period']) ? $_POST['period'] : null;
            
            // Get total incomes
            $result = getTotalIncomes($electionPeriod);
            echo json_encode($result);
            break;
            
        case 'getTotalIncomesByAccount':
            // Check if account type is provided
            if (!isset($_POST['accountType']) || empty($_POST['accountType'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'نوع الحساب مطلوب'
                ]);
                exit();
            }
            
            // Get period filter if provided
            $electionPeriod = isset($_POST['period']) ? $_POST['period'] : null;
            
            // Get total incomes by account type
            $result = getTotalIncomesByAccount($_POST['accountType'], $electionPeriod);
            echo json_encode($result);
            break;
            
        case 'getIncomesByType':
            // Get period filter if provided
            $electionPeriod = isset($_POST['period']) ? $_POST['period'] : null;
            
            // Get incomes by type
            $result = getIncomesByType($electionPeriod);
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