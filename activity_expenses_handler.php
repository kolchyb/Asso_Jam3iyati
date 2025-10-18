<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'غير مصرح بالوصول']);
    exit();
}

// Include database connection
require_once 'config.php';
require_once 'activity_expenses_functions.php';

// Process AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Set response headers as JSON
    header('Content-Type: application/json');
    
    switch ($action) {
        case 'add':
            // Validate required fields
            $requiredFields = ['activity_id', 'expense_type', 'quantity', 
                              'unit_price', 'election_period_id'];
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
                'activity_id' => $_POST['activity_id'],
                'expense_type' => $_POST['expense_type'],
                'quantity' => $_POST['quantity'],
                'unit_price' => $_POST['unit_price'],
                'election_period_id' => $_POST['election_period_id']
            ];
            
            // Save activity expense
            $result = saveActivityExpense($data);
            echo json_encode($result);
            break;
            
        case 'load':
            // Get activity ID if provided
            $activityId = isset($_POST['activity_id']) ? $_POST['activity_id'] : null;
            
            // Get period ID if provided
            $periodId = isset($_POST['period_id']) ? $_POST['period_id'] : null;
            
            // Get list of activity expenses
            $expenses = getAllActivityExpenses($activityId, $periodId);

            // Add row number to results
            $indexedExpenses = [];
            $counter = 1;
            
            foreach ($expenses as $expense) {
                $expense['row_number'] = $counter++;
                $indexedExpenses[] = $expense;
            }
            
            echo json_encode([
                'status' => 'success',
                'data' => $indexedExpenses,
                'total' => getTotalActivityExpenses($activityId, $periodId)
            ]);
            break;
            
        case 'get':
            // Validate expense ID
            if (!isset($_POST['expense_id']) || empty($_POST['expense_id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المصروف مطلوب'
                ]);
                exit();
            }
            
            // Get expense details by ID
            $result = getActivityExpenseById($_POST['expense_id']);
            echo json_encode($result);
            break;
            
        case 'update':
        // Validate expense ID
            if (!isset($_POST['expense_id']) || empty($_POST['expense_id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المصروف مطلوب'
                ]);
                exit();
            }
            
            // Validate required fields
            $requiredFields = ['activity_id', 'expense_type', 'quantity', 
                              'unit_price', 'election_period_id'];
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
                'activity_id' => $_POST['activity_id'],
                'expense_type' => $_POST['expense_type'],
                'quantity' => $_POST['quantity'],
                'unit_price' => $_POST['unit_price'],
                'election_period_id' => $_POST['election_period_id']
            ];
        
        // Update activity expense
            $result = updateActivityExpense($_POST['expense_id'], $data);
            echo json_encode($result);
            break;
            
        case 'delete':
            // Validate expense ID
            if (!isset($_POST['expense_id']) || empty($_POST['expense_id'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف المصروف مطلوب'
                ]);
                exit();
            }
            
            // Delete activity expense
            $result = deleteActivityExpense($_POST['expense_id']);
            echo json_encode($result);
            break;
            
        case 'getActivities':
            // Get list of activities for selection
            $result = getActivitiesForSelection();
            echo json_encode($result);
            break;
            
        case 'getElectionPeriods':
            // Get list of election periods for selection
            $result = getElectionPeriodsForSelection();
            echo json_encode($result);
            break;
            
        case 'getTotal':
            // Get activity ID if provided
            $activityId = isset($_POST['activity_id']) ? $_POST['activity_id'] : null;
            
            // Get period ID if provided
            $periodId = isset($_POST['period_id']) ? $_POST['period_id'] : null;
            
            // Get total activity expenses
            $total = getTotalActivityExpenses($activityId, $periodId);
            echo json_encode([
                'status' => 'success',
                'total' => $total
            ]);
            break;
            
        default:
            echo json_encode([
                'status' => 'error',
                'message' => 'الإجراء غير معروف'
            ]);
            break;
    }
} else {
    // Return error if request is not POST or action is not specified
    echo json_encode([
        'status' => 'error',
        'message' => 'طلب غير صالح'
    ]);
}
?> 