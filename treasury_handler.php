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

// Include database connection
require_once 'config.php';

// Check if request is POST and action is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Set headers for JSON response
    header('Content-Type: application/json');
    
    // Get association_id
    $associationId = isset($_POST['association_id']) ? $_POST['association_id'] : $_SESSION['association_id'];
    
    switch ($action) {
        case 'getTotalExpenses':
            // Get total expenses
            try {
                $sql = "SELECT SUM(amount) as total FROM expenses WHERE association_id = :association_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['association_id' => $associationId]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $totalExpenses = $result['total'] ?: 0;
                
                echo json_encode([
                    'status' => 'success',
                    'total' => $totalExpenses
                ]);
            } catch (PDOException $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
                ]);
            }
            break;
            
        case 'getTotalIncome':
            // Get total income
            try {
                $sql = "SELECT SUM(amount) as total FROM incomes WHERE association_id = :association_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['association_id' => $associationId]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $totalIncome = $result['total'] ?: 0;
                
                echo json_encode([
                    'status' => 'success',
                    'total' => $totalIncome
                ]);
            } catch (PDOException $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
                ]);
            }
            break;
            
        case 'getAccountBalance':
            // Check if account type is provided
            if (!isset($_POST['account_type']) || empty($_POST['account_type'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'نوع الحساب مطلوب'
                ]);
                exit();
            }
            
            $accountType = $_POST['account_type'];
            
            try {
                // Get total income for account
                $incomeSql = "SELECT SUM(amount) as total FROM incomes 
                             WHERE association_id = :association_id 
                             AND account = :account_type";
                $incomeStmt = $pdo->prepare($incomeSql);
                $incomeStmt->execute([
                    'association_id' => $associationId,
                    'account_type' => $accountType
                ]);
                $incomeResult = $incomeStmt->fetch(PDO::FETCH_ASSOC);
                $accountIncome = $incomeResult['total'] ?: 0;
                
                // Get total expenses for account
                $expenseSql = "SELECT SUM(amount) as total FROM expenses 
                              WHERE association_id = :association_id 
                              AND account = :account_type";
                $expenseStmt = $pdo->prepare($expenseSql);
                $expenseStmt->execute([
                    'association_id' => $associationId,
                    'account_type' => $accountType
                ]);
                $expenseResult = $expenseStmt->fetch(PDO::FETCH_ASSOC);
                $accountExpense = $expenseResult['total'] ?: 0;
                
                // Calculate balance
                $accountBalance = $accountIncome - $accountExpense;
                
                echo json_encode([
                    'status' => 'success',
                    'balance' => $accountBalance
                ]);
            } catch (PDOException $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
                ]);
            }
            break;
            
        case 'getCurrentBalance':
            // Get current balance (total income - total expenses)
            try {
                // Get total income
                $incomeSql = "SELECT SUM(amount) as total FROM incomes 
                             WHERE association_id = :association_id";
                $incomeStmt = $pdo->prepare($incomeSql);
                $incomeStmt->execute(['association_id' => $associationId]);
                $incomeResult = $incomeStmt->fetch(PDO::FETCH_ASSOC);
                $totalIncome = $incomeResult['total'] ?: 0;
                
                // Get total expenses
                $expenseSql = "SELECT SUM(amount) as total FROM expenses 
                              WHERE association_id = :association_id";
                $expenseStmt = $pdo->prepare($expenseSql);
                $expenseStmt->execute(['association_id' => $associationId]);
                $expenseResult = $expenseStmt->fetch(PDO::FETCH_ASSOC);
                $totalExpenses = $expenseResult['total'] ?: 0;
                
                // Calculate current balance
                $currentBalance = $totalIncome - $totalExpenses;
                
                echo json_encode([
                    'status' => 'success',
                    'balance' => $currentBalance
                ]);
            } catch (PDOException $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
                ]);
            }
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