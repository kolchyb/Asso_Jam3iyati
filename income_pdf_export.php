<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// التحقق من وجود بيانات النموذج
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

// استلام البيانات من النموذج
$electionPeriod = isset($_POST['electionPeriod']) ? $_POST['electionPeriod'] : '';
$incomeType = isset($_POST['incomeType']) ? $_POST['incomeType'] : 'all';
$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
$endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';

// التحقق من صحة البيانات
if (empty($electionPeriod) || empty($startDate) || empty($endDate)) {
    echo "بيانات غير صالحة، يرجى المحاولة مرة أخرى.";
    exit;
}

// توجيه البيانات إلى صفحة التقرير المفصل للمداخيل عن طريق نموذج
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>جاري التحويل...</title>
</head>
<body>
    <form id="redirectForm" action="income_report_detailed.php" method="post">
        <input type="hidden" name="electionPeriod" value="<?php echo $electionPeriod; ?>">
        <input type="hidden" name="incomeType" value="<?php echo $incomeType; ?>">
        <input type="hidden" name="startDate" value="<?php echo $startDate; ?>">
        <input type="hidden" name="endDate" value="<?php echo $endDate; ?>">
    </form>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('redirectForm').submit();
        });
    </script>
</body>
</html> 