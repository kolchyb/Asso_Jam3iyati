<?php
// Include database connection
require_once 'config.php';

/**
 * Function to save new expense
 * 
 * @param array $data Expense data
 * @return array Response with status and message
 */
function saveExpense($data) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Get election_period_id from period_display
        $periodId = getElectionPeriodIdByDisplay($data['period_display']);
        
        if (!$periodId) {
            return [
                'status' => 'error',
                'message' => 'الفترة الانتدابية غير صالحة'
            ];
        }
        
        // Prepare SQL statement
        $sql = "INSERT INTO expenses (
                association_id, election_period_id, description, invoice_number,
                amount, date, account, expense_type
            ) VALUES (
                :association_id, :election_period_id, :description, :invoice_number,
                :amount, :date, :account, :expense_type
            )";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'election_period_id' => $periodId,
            'description' => $data['description'],
            'invoice_number' => $data['invoice_number'],
            'amount' => $data['amount'],
            'date' => $data['date'],
            'account' => $data['account'],
            'expense_type' => $data['expense_type']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة المصروف بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة المصروف'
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
 * Function to get expenses
 * 
 * @param string|null $periodDisplay Optional period display filter
 * @return array Response with status and data
 */
function getExpenses($periodDisplay = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement with JOINS to display the period
        $sql = "SELECT e.id, e.description, e.invoice_number, e.amount, 
                e.date, e.account, e.expense_type, e.created_at, 
                ep.period_display
                FROM expenses e
                JOIN election_periods ep ON e.election_period_id = ep.id
                WHERE e.association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // Add period filter if provided
        if ($periodDisplay) {
            $sql .= " AND ep.period_display = :period_display";
            $params['period_display'] = $periodDisplay;
        }
        
        // Add order by
        $sql .= " ORDER BY e.date DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => $expenses
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * Function to get a single expense by ID
 * 
 * @param int $expenseId Expense ID
 * @return array Response with status and data
 */
function getExpenseById($expenseId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT e.id, e.description, e.invoice_number, e.amount,
                e.date, e.account, e.expense_type, e.created_at,
                ep.period_display
                FROM expenses e
                JOIN election_periods ep ON e.election_period_id = ep.id
                WHERE e.id = :id AND e.association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $expenseId,
            'association_id' => $associationId
        ]);
        
        $expense = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($expense) {
            return [
                'status' => 'success',
                'data' => $expense
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المصروف'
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
 * Function to update expense
 * 
 * @param int $expenseId Expense ID
 * @param array $data Expense data
 * @return array Response with status and message
 */
function updateExpense($expenseId, $data) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Get election_period_id from period_display
        $periodId = getElectionPeriodIdByDisplay($data['period_display']);
        
        if (!$periodId) {
            return [
                'status' => 'error',
                'message' => 'الفترة الانتدابية غير صالحة'
            ];
        }
        
        // First check if expense exists and belongs to this association
        $checkSql = "SELECT id FROM expenses WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $expenseId,
            'association_id' => $associationId
        ]);
        
        $expense = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$expense) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المصروف'
            ];
        }
        
        // Prepare SQL statement
        $sql = "UPDATE expenses SET 
                election_period_id = :election_period_id,
                description = :description,
                invoice_number = :invoice_number,
                amount = :amount,
                date = :date,
                account = :account,
                expense_type = :expense_type
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'election_period_id' => $periodId,
            'description' => $data['description'],
            'invoice_number' => $data['invoice_number'],
            'amount' => $data['amount'],
            'date' => $data['date'],
            'account' => $data['account'],
            'expense_type' => $data['expense_type'],
            'id' => $expenseId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث بيانات المصروف بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث بيانات المصروف'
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
 * Function to delete expense
 * 
 * @param int $expenseId Expense ID
 * @return array Response with status and message
 */
function deleteExpense($expenseId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement to delete the record
        $sql = "DELETE FROM expenses WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $expenseId,
            'association_id' => $associationId
        ]);
        
        if($result && $stmt->rowCount() > 0) {
            return [
                'status' => 'success',
                'message' => 'تم حذف المصروف بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المصروف أو حدث خطأ أثناء الحذف'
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
 * Function to get the total expenses
 * حساب إجمالي المصاريف للجمعية بناءً على رقم الجمعية والفترة الانتدابية (اختياري)
 * 
 * @param string|null $periodDisplay Optional period display filter
 * @return array Response with status and total amount
 */
function getTotalExpenses($periodDisplay = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement
        $sql = "SELECT SUM(e.amount) as total
                FROM expenses e
                JOIN election_periods ep ON e.election_period_id = ep.id
                WHERE e.association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // Add period filter if provided
        if ($periodDisplay) {
            $sql .= " AND ep.period_display = :period_display";
            $params['period_display'] = $periodDisplay;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $total = $result['total'] ?: 0;
        
        return [
            'status' => 'success',
            'total' => $total
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage(),
            'total' => 0
        ];
    }
}

/**
 * Function to get total expenses by account type
 * حساب إجمالي المصاريف للجمعية حسب نوع الحساب (الحساب البنكي أو صندوق الجمعية)
 *
 * @param string $accountType The account type ('الحساب البنكي' or 'صندوق الجمعية')
 * @param string|null $periodDisplay Optional period display filter
 * @return array Response with status and total amount
 */
function getTotalExpensesByAccount($accountType, $periodDisplay = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement
        $sql = "SELECT SUM(e.amount) as total
                FROM expenses e
                JOIN election_periods ep ON e.election_period_id = ep.id
                WHERE e.association_id = :association_id 
                AND e.account = :account_type";
        
        $params = [
            'association_id' => $associationId,
            'account_type' => $accountType
        ];
        
        // Add period filter if provided
        if ($periodDisplay) {
            $sql .= " AND ep.period_display = :period_display";
            $params['period_display'] = $periodDisplay;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $total = $result['total'] ?: 0;
        
        return [
            'status' => 'success',
            'total' => $total
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage(),
            'total' => 0
        ];
    }
}

/**
 * Helper function to get election_period_id from period_display
 * 
 * @param string $periodDisplay Period display text
 * @return int|null Election period ID or null if not found
 */
function getElectionPeriodIdByDisplay($periodDisplay) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        $sql = "SELECT id FROM election_periods 
                WHERE period_display = :period_display 
                AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'period_display' => $periodDisplay,
            'association_id' => $associationId
        ]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? $result['id'] : null;
    } catch (PDOException $e) {
        return null;
    }
}
?> 