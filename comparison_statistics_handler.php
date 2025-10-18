<?php
// بدء الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التأكد من تسجيل دخول المستخدم
if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'غير مصرح بالوصول']);
    exit();
}

// تضمين ملف الاتصال بقاعدة البيانات
require_once 'config.php';

// الاستجابة للطلبات
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    switch ($action) {
        case 'getComparisonData':
            getComparisonData();
            break;
        default:
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'إجراء غير صالح']);
            break;
    }
} else {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'طلب غير صالح']);
}

/**
 * دالة للحصول على بيانات المقارنة بين المداخيل والمصاريف وأرصدة الحسابات
 */
function getComparisonData() {
    global $pdo;
    
    try {
        // الحصول على معرف الجمعية من الجلسة
        $associationId = $_SESSION['association_id'];
        
        // الحصول على مجموع المداخيل
        $incomeSql = "SELECT SUM(amount) as total_income FROM incomes WHERE association_id = :association_id";
        $incomeStmt = $pdo->prepare($incomeSql);
        $incomeStmt->execute(['association_id' => $associationId]);
        $incomeResult = $incomeStmt->fetch(PDO::FETCH_ASSOC);
        $totalIncome = $incomeResult['total_income'] ?: 0;
        
        // الحصول على مجموع المصاريف
        $expenseSql = "SELECT SUM(amount) as total_expenses FROM expenses WHERE association_id = :association_id";
        $expenseStmt = $pdo->prepare($expenseSql);
        $expenseStmt->execute(['association_id' => $associationId]);
        $expenseResult = $expenseStmt->fetch(PDO::FETCH_ASSOC);
        $totalExpenses = $expenseResult['total_expenses'] ?: 0;
        
        // الحصول على رصيد الحساب البنكي
        // مداخيل الحساب البنكي
        $bankIncomeSql = "SELECT SUM(amount) as total FROM incomes WHERE association_id = :association_id AND account = 'الحساب البنكي'";
        $bankIncomeStmt = $pdo->prepare($bankIncomeSql);
        $bankIncomeStmt->execute(['association_id' => $associationId]);
        $bankIncomeResult = $bankIncomeStmt->fetch(PDO::FETCH_ASSOC);
        $bankIncome = $bankIncomeResult['total'] ?: 0;
        
        // مصاريف الحساب البنكي
        $bankExpenseSql = "SELECT SUM(amount) as total FROM expenses WHERE association_id = :association_id AND account = 'الحساب البنكي'";
        $bankExpenseStmt = $pdo->prepare($bankExpenseSql);
        $bankExpenseStmt->execute(['association_id' => $associationId]);
        $bankExpenseResult = $bankExpenseStmt->fetch(PDO::FETCH_ASSOC);
        $bankExpense = $bankExpenseResult['total'] ?: 0;
        
        // حساب رصيد الحساب البنكي
        $bankBalance = $bankIncome - $bankExpense;
        
        // الحصول على رصيد صندوق الجمعية
        // مداخيل صندوق الجمعية
        $cashIncomeSql = "SELECT SUM(amount) as total FROM incomes WHERE association_id = :association_id AND account = 'صندوق الجمعية'";
        $cashIncomeStmt = $pdo->prepare($cashIncomeSql);
        $cashIncomeStmt->execute(['association_id' => $associationId]);
        $cashIncomeResult = $cashIncomeStmt->fetch(PDO::FETCH_ASSOC);
        $cashIncome = $cashIncomeResult['total'] ?: 0;
        
        // مصاريف صندوق الجمعية
        $cashExpenseSql = "SELECT SUM(amount) as total FROM expenses WHERE association_id = :association_id AND account = 'صندوق الجمعية'";
        $cashExpenseStmt = $pdo->prepare($cashExpenseSql);
        $cashExpenseStmt->execute(['association_id' => $associationId]);
        $cashExpenseResult = $cashExpenseStmt->fetch(PDO::FETCH_ASSOC);
        $cashExpense = $cashExpenseResult['total'] ?: 0;
        
        // حساب رصيد صندوق الجمعية
        $cashBalance = $cashIncome - $cashExpense;
        
        // إعداد البيانات للإرجاع
        $data = [
            'total_income' => $totalIncome,
            'total_expenses' => $totalExpenses,
            'bank_balance' => $bankBalance,
            'cash_balance' => $cashBalance
        ];
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $data]);
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    }
} 