<?php
// Include database connection
require_once 'config.php';

/**
 * Function to save new income
 * 
 * @param array $data Income data
 * @return array Response with status and message
 */
function saveIncome($data) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Process amount - keep as is with formatting
        $amount = $data['amount'];
        
        // Prepare SQL statement
        $sql = "INSERT INTO incomes (
                association_id, description, income_type,
                amount, date, account, election_period
            ) VALUES (
                :association_id, :description, :income_type,
                :amount, :date, :account, :election_period
            )";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'description' => $data['description'],
            'income_type' => $data['income_type'],
            'amount' => $amount, // Keep original format
            'date' => $data['date'],
            'account' => $data['account'],
            'election_period' => $data['election_period']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة المدخول بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة المدخول'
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
 * Function to get incomes
 * 
 * @param string|null $electionPeriod Optional election period filter
 * @return array Response with status and data
 */
function getIncomes($electionPeriod = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement
        $sql = "SELECT id, description, income_type, amount, 
                date, account, election_period, created_at
                FROM incomes
                WHERE association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // Add period filter if provided
        if ($electionPeriod) {
            $sql .= " AND election_period = :election_period";
            $params['election_period'] = $electionPeriod;
        }
        
        // Add order by
        $sql .= " ORDER BY date DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $incomes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => $incomes
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * Function to get a single income by ID
 * 
 * @param int $incomeId Income ID
 * @return array Response with status and data
 */
function getIncomeById($incomeId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT id, description, income_type, amount,
                date, account, election_period, created_at
                FROM incomes
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $incomeId,
            'association_id' => $associationId
        ]);
        
        $income = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($income) {
            return [
                'status' => 'success',
                'data' => $income
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المدخول'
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
 * Function to update income
 * 
 * @param int $incomeId Income ID
 * @param array $data Income data
 * @return array Response with status and message
 */
function updateIncome($incomeId, $data) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Process amount - keep as is with formatting
        $amount = $data['amount'];
        
        // First check if income exists and belongs to this association
        $checkSql = "SELECT id FROM incomes WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $incomeId,
            'association_id' => $associationId
        ]);
        
        $income = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$income) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المدخول'
            ];
        }
        
        // Prepare SQL statement
        $sql = "UPDATE incomes SET 
                description = :description,
                income_type = :income_type,
                amount = :amount,
                date = :date,
                account = :account,
                election_period = :election_period
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'description' => $data['description'],
            'income_type' => $data['income_type'],
            'amount' => $amount, // Keep original format including commas, decimal points
            'date' => $data['date'],
            'account' => $data['account'],
            'election_period' => $data['election_period'],
            'id' => $incomeId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث بيانات المدخول بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث بيانات المدخول'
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
 * Function to delete income
 * 
 * @param int $incomeId Income ID
 * @return array Response with status and message
 */
function deleteIncome($incomeId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement to delete the record
        $sql = "DELETE FROM incomes WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $incomeId,
            'association_id' => $associationId
        ]);
        
        if($result && $stmt->rowCount() > 0) {
            return [
                'status' => 'success',
                'message' => 'تم حذف المدخول بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على المدخول أو حدث خطأ أثناء الحذف'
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
 * Function to get the total incomes
 * حساب إجمالي المداخيل للجمعية بناءً على رقم الجمعية والفترة الانتدابية (اختياري)
 * 
 * @param string|null $electionPeriod Optional election period filter
 * @return array Response with status and total amount
 */
function getTotalIncomes($electionPeriod = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement
        $sql = "SELECT SUM(amount) as total
                FROM incomes
                WHERE association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // Add period filter if provided
        if ($electionPeriod) {
            $sql .= " AND election_period = :election_period";
            $params['election_period'] = $electionPeriod;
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
 * Function to get total incomes by account type
 * حساب إجمالي المداخيل للجمعية حسب نوع الحساب (الحساب البنكي أو صندوق الجمعية)
 *
 * @param string $accountType The account type ('الحساب البنكي' or 'صندوق الجمعية')
 * @param string|null $electionPeriod Optional election period filter
 * @return array Response with status and total amount
 */
function getTotalIncomesByAccount($accountType, $electionPeriod = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement
        $sql = "SELECT SUM(i.amount) as total
                FROM incomes i
                WHERE i.association_id = :association_id 
                AND i.account = :account_type";
        
        $params = [
            'association_id' => $associationId,
            'account_type' => $accountType
        ];
        
        // Add period filter if provided
        if ($electionPeriod) {
            $sql .= " AND i.election_period = :election_period";
            $params['election_period'] = $electionPeriod;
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
 * Function to get income by type
 * حساب المداخيل حسب النوع (رسوم العضوية، تبرعات، إلخ)
 *
 * @param string|null $electionPeriod Optional election period filter
 * @return array Response with status and data grouped by income type
 */
function getIncomesByType($electionPeriod = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement
        $sql = "SELECT income_type, SUM(amount) as total
                FROM incomes
                WHERE association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // Add period filter if provided
        if ($electionPeriod) {
            $sql .= " AND election_period = :election_period";
            $params['election_period'] = $electionPeriod;
        }
        
        $sql .= " GROUP BY income_type
                  ORDER BY total DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => $results
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage(),
            'data' => []
        ];
    }
}
?>
