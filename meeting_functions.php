<?php
// Include database connection
require_once 'config.php';

/**
 * Function to save new meeting
 * 
 * @param array $data Meeting data
 * @return array Response with status and message
 */
function saveMeeting($data) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "INSERT INTO meetings (
                association_id, title, meeting_date, location, scheduled_time,
                start_time, end_time, attendees_count, absentees_count,
                guests_count, period_display
            ) VALUES (
                :association_id, :title, :meeting_date, :location, :scheduled_time,
                :start_time, :end_time, :attendees_count, :absentees_count,
                :guests_count, :period_display
            )";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'association_id' => $associationId,
            'title' => $data['title'],
            'meeting_date' => $data['meeting_date'],
            'location' => $data['location'],
            'scheduled_time' => $data['scheduled_time'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'attendees_count' => $data['attendees_count'],
            'absentees_count' => $data['absentees_count'],
            'guests_count' => $data['guests_count'],
            'period_display' => $data['period_display']
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم إضافة الاجتماع بنجاح',
                'id' => $pdo->lastInsertId()
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء إضافة الاجتماع'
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
 * Function to get meetings
 * 
 * @param string|null $periodDisplay Optional period display filter
 * @return array Response with status and data
 */
function getMeetings($periodDisplay = null) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare base SQL statement
        $sql = "SELECT id, title, meeting_date, location, scheduled_time,
                start_time, end_time, attendees_count, absentees_count,
                guests_count, period_display, created_at, updated_at
                FROM meetings 
                WHERE association_id = :association_id";
        
        $params = ['association_id' => $associationId];
        
        // Add period filter if provided
        if ($periodDisplay) {
            $sql .= " AND period_display = :period_display";
            $params['period_display'] = $periodDisplay;
        }
        
        // Add order by
        $sql .= " ORDER BY meeting_date DESC, scheduled_time DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
        $meetings = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'status' => 'success',
            'data' => $meetings
        ];
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}

/**
 * Function to get a single meeting by ID
 * 
 * @param int $meetingId Meeting ID
 * @return array Response with status and data
 */
function getMeetingById($meetingId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT id, title, meeting_date, location, scheduled_time,
                start_time, end_time, attendees_count, absentees_count,
                guests_count, period_display, created_at, updated_at
                FROM meetings 
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $meetingId,
            'association_id' => $associationId
        ]);
        
        $meeting = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($meeting) {
            return [
                'status' => 'success',
                'data' => $meeting
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على الاجتماع'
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
 * Function to update meeting
 * 
 * @param int $meetingId Meeting ID
 * @param array $data Meeting data
 * @return array Response with status and message
 */
function updateMeeting($meetingId, $data) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // First check if meeting exists and belongs to this association
        $checkSql = "SELECT id FROM meetings WHERE id = :id AND association_id = :association_id";
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([
            'id' => $meetingId,
            'association_id' => $associationId
        ]);
        
        $meeting = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$meeting) {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على الاجتماع'
            ];
        }
        
        // Prepare SQL statement
        $sql = "UPDATE meetings SET 
                title = :title,
                meeting_date = :meeting_date,
                location = :location,
                scheduled_time = :scheduled_time,
                start_time = :start_time,
                end_time = :end_time,
                attendees_count = :attendees_count,
                absentees_count = :absentees_count,
                guests_count = :guests_count,
                period_display = :period_display
                WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'title' => $data['title'],
            'meeting_date' => $data['meeting_date'],
            'location' => $data['location'],
            'scheduled_time' => $data['scheduled_time'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'attendees_count' => $data['attendees_count'],
            'absentees_count' => $data['absentees_count'],
            'guests_count' => $data['guests_count'],
            'period_display' => $data['period_display'],
            'id' => $meetingId,
            'association_id' => $associationId
        ]);
        
        if($result) {
            return [
                'status' => 'success',
                'message' => 'تم تحديث بيانات الاجتماع بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تحديث بيانات الاجتماع'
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
 * Function to delete meeting
 * 
 * @param int $meetingId Meeting ID
 * @return array Response with status and message
 */
function deleteMeeting($meetingId) {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement to delete the record
        $sql = "DELETE FROM meetings WHERE id = :id AND association_id = :association_id";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([
            'id' => $meetingId,
            'association_id' => $associationId
        ]);
        
        if($result && $stmt->rowCount() > 0) {
            return [
                'status' => 'success',
                'message' => 'تم حذف الاجتماع بنجاح'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'لم يتم العثور على الاجتماع أو حدث خطأ أثناء الحذف'
            ];
        }
    } catch (PDOException $e) {
        return [
            'status' => 'error',
            'message' => 'حدث خطأ في قاعدة البيانات: ' . $e->getMessage()
        ];
    }
}
?> 