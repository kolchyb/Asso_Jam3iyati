<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// التحقق من وجود بيانات النموذج
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

// استلام البيانات من النموذج
$electionPeriod = isset($_POST['electionPeriod']) ? $_POST['electionPeriod'] : 'all';
$membershipStatus = isset($_POST['membershipStatus']) ? $_POST['membershipStatus'] : 'all';
$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
$endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';

// إعادة توجيه النموذج إلى صفحة تقرير المنخرطين
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>توجيه...</title>
</head>
<body>
    <form id="redirectForm" method="post" action="members_report.php">
        <input type="hidden" name="electionPeriod" value="<?php echo htmlspecialchars($electionPeriod); ?>">
        <input type="hidden" name="membershipStatus" value="<?php echo htmlspecialchars($membershipStatus); ?>">
        <input type="hidden" name="startDate" value="<?php echo htmlspecialchars($startDate); ?>">
        <input type="hidden" name="endDate" value="<?php echo htmlspecialchars($endDate); ?>">
    </form>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('redirectForm').submit();
        });
    </script>
</body>
</html> 