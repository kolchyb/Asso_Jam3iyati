<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// التحقق من وجود بيانات النموذج
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

// استلام البيانات من النموذج
$electionPeriodId = isset($_POST['electionPeriod']) ? intval($_POST['electionPeriod']) : 0;
$expenseType = isset($_POST['expenseType']) ? $_POST['expenseType'] : 'all';
$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
$endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';

// التحقق من صحة البيانات
if ($electionPeriodId <= 0 || empty($startDate) || empty($endDate)) {
    echo "بيانات غير صالحة، يرجى المحاولة مرة أخرى.";
    exit;
}

// توجيه البيانات إلى صفحة التقرير المفصل للمصاريف عن طريق نموذج
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>جاري التحويل...</title>
</head>
<body>
    <form id="redirectForm" action="expense_report_detailed.php" method="post">
        <input type="hidden" name="electionPeriod" value="<?php echo $electionPeriodId; ?>">
        <input type="hidden" name="expenseType" value="<?php echo $expenseType; ?>">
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