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
require_once 'expense_functions.php';

// Check if request is POST and action is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Set headers for JSON response
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'save':
            // Check if all required fields are provided
            $requiredFields = [
                'description', 'invoice_number', 'amount', 'date', 
                'account', 'expense_type', 'period_display'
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
                'invoice_number' => $_POST['invoice_number'],
                'amount' => $_POST['amount'],
                'date' => $_POST['date'],
                'account' => $_POST['account'],
                'expense_type' => $_POST['expense_type'],
                'period_display' => $_POST['period_display']
            ];
            
            // Save expense
            $result = saveExpense($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // Get period filter if provided
            $periodDisplay = isset($_POST['period']) ? $_POST['period'] : null;
            
            // Get expenses
            $result = getExpenses($periodDisplay);
            echo json_encode($result);
            break;
            
        case 'get':
            // Check if expense ID is provided
            if (!isset($_POST['expenseId']) || empty($_POST['expenseId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المصروف مطلوب'
                ]);
                exit();
            }
            
            // Get expense by ID
            $result = getExpenseById($_POST['expenseId']);
            echo json_encode($result);
            break;
            
        case 'update':
            // Check if expense ID is provided
            if (!isset($_POST['expenseId']) || empty($_POST['expenseId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المصروف مطلوب'
                ]);
                exit();
            }
            
            // Check if all required fields are provided
            $requiredFields = [
                'description', 'invoice_number', 'amount', 'date', 
                'account', 'expense_type', 'period_display'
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
                'invoice_number' => $_POST['invoice_number'],
                'amount' => $_POST['amount'],
                'date' => $_POST['date'],
                'account' => $_POST['account'],
                'expense_type' => $_POST['expense_type'],
                'period_display' => $_POST['period_display']
            ];
            
            // Update expense
            $result = updateExpense($_POST['expenseId'], $data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // Check if expense ID is provided
            if (!isset($_POST['expenseId']) || empty($_POST['expenseId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المصروف مطلوب'
                ]);
                exit();
            }
            
            // Delete expense
            $result = deleteExpense($_POST['expenseId']);
            echo json_encode($result);
            break;
            
        case 'getTotalExpenses':
            // Get period filter if provided
            $periodDisplay = isset($_POST['period']) ? $_POST['period'] : null;
            
            // Get total expenses
            $result = getTotalExpenses($periodDisplay);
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