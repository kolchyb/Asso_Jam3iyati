<?php
// Include database connection
require_once 'config.php';

// Function to save new election period
function saveElectionPeriod($firstYear, $secondYear) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Create period display
        $periodDisplay = $secondYear . '/' . $firstYear;
        
        // Prepare SQL statement
        $sql = "INSERT INTO election_periods (association_id, first_year, second_year, period_display) 
                VALUES (:association_id, :first_year, :second_year, :period_display)";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'first_year' => $firstYear,
            'second_year' => $secondYear,
            'period_display' => $periodDisplay
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم حفظ الفترة الانتدابية بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حفظ الفترة الانتدابية'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

// Function to load election periods
function loadElectionPeriods() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT id, first_year, second_year, period_display, created_at 
                FROM election_periods 
                WHERE association_id = :association_id 
                ORDER BY first_year DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        $periods = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => $periods
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

// Function to update election period
function updateElectionPeriod($periodId, $firstYear, $secondYear) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Create period display
        $periodDisplay = $secondYear . '/' . $firstYear;
        
        // Prepare SQL statement
        $sql = "UPDATE election_periods 
                SET first_year = :first_year, 
                    second_year = :second_year, 
                    period_display = :period_display 
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'first_year' => $firstYear,
            'second_year' => $secondYear,
            'period_display' => $periodDisplay,
            'id' => $periodId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            if($stmt->rowCount() > 0) {
                return [
                    'status' => 'success',
                    'message' => 'تم تحديث الفترة الانتدابية بنجاح'
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'لم يتم العثور على الفترة الانتدابية أو لم يتم إجراء أي تغييرات'
                ];
            }
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث الفترة الانتدابية'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

// Function to delete election period
function deleteElectionPeriod($periodId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "DELETE FROM election_periods WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $periodId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            if($stmt->rowCount() > 0) {
                return [
                    'status' => 'success',
                    'message' => 'تم حذف الفترة الانتدابية بنجاح'
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'لم يتم العثور على الفترة الانتدابية'
                ];
            }
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء حذف الفترة الانتدابية'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
} 