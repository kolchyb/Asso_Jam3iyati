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
    
    switch ($action) {
        case 'save':
            // Check if all required fields are provided
            $requiredFields = ['title', 'meeting_date', 'location', 'scheduled_time', 'start_time', 'end_time', 'attendees_count', 'absentees_count', 'guests_count', 'period_display'];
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
            
            // Prepare data for saving
            $associationId = $_SESSION['association_id'];
            $title = $_POST['title'];
            $meetingDate = $_POST['meeting_date'];
            $location = $_POST['location'];
            $scheduledTime = $_POST['scheduled_time'];
            $startTime = $_POST['start_time'];
            $endTime = $_POST['end_time'];
            $attendeesCount = $_POST['attendees_count'];
            $absenteesCount = $_POST['absentees_count'];
            $guestsCount = $_POST['guests_count'];
            $periodDisplay = $_POST['period_display'];
            
            try {
                // Prepare SQL statement
                $sql = "INSERT INTO meetings (association_id, title, meeting_date, location, scheduled_time, start_time, end_time, attendees_count, absentees_count, guests_count, period_display) 
                        VALUES (:association_id, :title, :meeting_date, :location, :scheduled_time, :start_time, :end_time, :attendees_count, :absentees_count, :guests_count, :period_display)";
                
                $stmt = $pdo->prepare($sql);
                $result = $stmt->execute([
                    'association_id' => $associationId,
                    'title' => $title,
                    'meeting_date' => $meetingDate,
                    'location' => $location,
                    'scheduled_time' => $scheduledTime,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'attendees_count' => $attendeesCount,
                    'absentees_count' => $absenteesCount,
                    'guests_count' => $guestsCount,
                    'period_display' => $periodDisplay
                ]);
                
                if ($result) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'تم إضافة الاجتماع بنجاح'
                    ]);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'فشل في إضافة الاجتماع'
                    ]);
                }
            } catch (PDOException $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
                ]);
            }
            break;
            
        case 'load':
            // Get meetings for current association
            try {
                // Get association_id from session
                $associationId = $_SESSION['association_id'];
                
                // Prepare SQL statement
                $sql = "SELECT id, title, DATE_FORMAT(meeting_date, '%Y-%m-%d') as meeting_date, location, 
                        TIME_FORMAT(scheduled_time, '%H:%i') as scheduled_time, 
                        TIME_FORMAT(start_time, '%H:%i') as start_time, 
                        TIME_FORMAT(end_time, '%H:%i') as end_time, 
                        attendees_count, absentees_count, guests_count, period_display
                        FROM meetings 
                        WHERE association_id = :association_id 
                        ORDER BY meeting_date DESC, id DESC";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['association_id' => $associationId]);
                
                $meetings = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo json_encode([
                    'status' => 'success',
                    'data' => $meetings
                ]);
            } catch (PDOException $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
                ]);
            }
            break;
            
        case 'get':
            // Check if meeting ID is provided
            if (!isset($_POST['meetingId']) || empty($_POST['meetingId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الاجتماع مطلوب'
                ]);
                exit();
            }
            
            // Get meeting by ID
            try {
                // Get association_id from session
                $associationId = $_SESSION['association_id'];
                $meetingId = $_POST['meetingId'];
                
                // Prepare SQL statement
                $sql = "SELECT id, title, DATE_FORMAT(meeting_date, '%Y-%m-%d') as meeting_date, location, 
                        TIME_FORMAT(scheduled_time, '%H:%i') as scheduled_time, 
                        TIME_FORMAT(start_time, '%H:%i') as start_time, 
                        TIME_FORMAT(end_time, '%H:%i') as end_time, 
                        attendees_count, absentees_count, guests_count, period_display
                        FROM meetings 
                        WHERE id = :id AND association_id = :association_id";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'id' => $meetingId,
                    'association_id' => $associationId
                ]);
                
                $meeting = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($meeting) {
                    echo json_encode([
                        'status' => 'success',
                        'data' => $meeting
                    ]);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'لم يتم العثور على الاجتماع'
                    ]);
                }
            } catch (PDOException $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
                ]);
            }
            break;
            
        case 'update':
            // Check if meeting ID is provided
            if (!isset($_POST['meetingId']) || empty($_POST['meetingId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الاجتماع مطلوب'
                ]);
                exit();
            }
            
            // Check if all required fields are provided
            $requiredFields = ['title', 'meeting_date', 'location', 'scheduled_time', 'start_time', 'end_time', 'attendees_count', 'absentees_count', 'guests_count', 'period_display'];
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
            
            // Prepare data for updating
            $associationId = $_SESSION['association_id'];
            $meetingId = $_POST['meetingId'];
            $title = $_POST['title'];
            $meetingDate = $_POST['meeting_date'];
            $location = $_POST['location'];
            $scheduledTime = $_POST['scheduled_time'];
            $startTime = $_POST['start_time'];
            $endTime = $_POST['end_time'];
            $attendeesCount = $_POST['attendees_count'];
            $absenteesCount = $_POST['absentees_count'];
            $guestsCount = $_POST['guests_count'];
            $periodDisplay = $_POST['period_display'];
            
            try {
                // Verify that the meeting belongs to the association
                $checkSql = "SELECT id FROM meetings WHERE id = :id AND association_id = :association_id";
                $checkStmt = $pdo->prepare($checkSql);
                $checkStmt->execute([
                    'id' => $meetingId,
                    'association_id' => $associationId
                ]);
                
                if ($checkStmt->rowCount() === 0) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'لم يتم العثور على الاجتماع أو ليس لديك صلاحيات للتعديل'
                    ]);
                    exit();
                }
                
                // Prepare SQL statement
                $sql = "UPDATE meetings 
                        SET title = :title, meeting_date = :meeting_date, location = :location,
                        scheduled_time = :scheduled_time, start_time = :start_time, end_time = :end_time,
                        attendees_count = :attendees_count, absentees_count = :absentees_count,
                        guests_count = :guests_count, period_display = :period_display
                        WHERE id = :id AND association_id = :association_id";
                
                $stmt = $pdo->prepare($sql);
                $result = $stmt->execute([
                    'title' => $title,
                    'meeting_date' => $meetingDate,
                    'location' => $location,
                    'scheduled_time' => $scheduledTime,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'attendees_count' => $attendeesCount,
                    'absentees_count' => $absenteesCount,
                    'guests_count' => $guestsCount,
                    'period_display' => $periodDisplay,
                    'id' => $meetingId,
                    'association_id' => $associationId
                ]);
                
                if ($result) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'تم تحديث الاجتماع بنجاح'
                    ]);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'فشل في تحديث الاجتماع'
                    ]);
                }
            } catch (PDOException $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
                ]);
            }
            break;
            
        case 'delete':
            // Check if meeting ID is provided
            if (!isset($_POST['meetingId']) || empty($_POST['meetingId'])) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الاجتماع مطلوب'
                ]);
                exit();
            }
            
            // Delete meeting
            try {
                // Get association_id from session
                $associationId = $_SESSION['association_id'];
                $meetingId = $_POST['meetingId'];
                
                // Verify that the meeting belongs to the association
                $checkSql = "SELECT id FROM meetings WHERE id = :id AND association_id = :association_id";
                $checkStmt = $pdo->prepare($checkSql);
                $checkStmt->execute([
                    'id' => $meetingId,
                    'association_id' => $associationId
                ]);
                
                if ($checkStmt->rowCount() === 0) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'لم يتم العثور على الاجتماع أو ليس لديك صلاحيات للحذف'
                    ]);
                    exit();
                }
                
                // Prepare SQL statement
                $sql = "DELETE FROM meetings WHERE id = :id AND association_id = :association_id";
                
                $stmt = $pdo->prepare($sql);
                $result = $stmt->execute([
                    'id' => $meetingId,
                    'association_id' => $associationId
                ]);
                
                if ($result) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'تم حذف الاجتماع بنجاح'
                    ]);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'فشل في حذف الاجتماع'
                    ]);
                }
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