<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// بدء جلسة إذا لم تكن بدأت بالفعل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل الدخول
require_once 'config.php';
requireLogin();

// التحقق من وجود بيانات النموذج
$isPOST = ($_SERVER['REQUEST_METHOD'] === 'POST');

// استلام البيانات من النموذج
$activityId = isset($_POST['activityId']) ? intval($_POST['activityId']) : 0;
$electionPeriodId = isset($_POST['electionPeriod']) ? intval($_POST['electionPeriod']) : 0;

// بناء الاستعلام بناءً على المعلمات المقدمة
$params = [];
$whereConditions = [];

// إضافة شرط الجمعية دائمًا
$whereConditions[] = "ae.association_id = ?";
$params[] = $_SESSION['association_id'];

// إعداد جزء من شرط الاستعلام الخاص بالنشاط
if ($activityId > 0) {
    $whereConditions[] = "ae.activity_id = ?";
    $params[] = $activityId;
}

// إعداد جزء من شرط الاستعلام الخاص بالفترة الانتدابية
if ($electionPeriodId > 0) {
    $whereConditions[] = "ae.election_period_id = ?";
    $params[] = $electionPeriodId;
}

// دمج شروط الاستعلام (WHERE)
$whereClause = '';
if (!empty($whereConditions)) {
    $whereClause = " WHERE " . implode(" AND ", $whereConditions);
}

try {
    // الحصول على معلومات الجمعية من قاعدة البيانات
    $association_id = $_SESSION['association_id']; // استخدام معرف الجمعية من الجلسة
    
    $associationSql = "SELECT association_name, email, phone, logo, address FROM basicInformation WHERE association_id = ?";
    $associationStmt = $pdo->prepare($associationSql);
    $associationStmt->execute([$association_id]);
    $associationInfo = $associationStmt->fetch(PDO::FETCH_ASSOC);
    
    // استخدام قيم افتراضية في حالة عدم وجود بيانات
    $associationName = $associationInfo ? $associationInfo['association_name'] : "جمعيتي";
    $userEmail = $associationInfo ? $associationInfo['email'] : "jam3iyati@gmail.com";
    $userPhone = $associationInfo ? $associationInfo['phone'] : "+212 - 767 579 153";
    $logoPath = $associationInfo ? $associationInfo['logo'] : "images/logo/default.png";
    $associationAddress = $associationInfo ? $associationInfo['address'] : "المغرب";
    
    // الحصول على اسم النشاط وفترته الانتدابية إذا تم تحديده
    $activityName = "";
    $activityPeriodName = "";
    if ($activityId > 0) {
        $activitySql = "SELECT al.activity_name, ep.period_display 
                        FROM activities_list al
                        JOIN election_periods ep ON al.election_period_id = ep.id
                        WHERE al.activity_id = ?";
        $activityStmt = $pdo->prepare($activitySql);
        $activityStmt->execute([$activityId]);
        $activityData = $activityStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($activityData) {
            $activityName = $activityData['activity_name'];
            $activityPeriodName = $activityData['period_display'];
        }
    }
    
    // الحصول على معلومات الفترة الانتدابية إذا تم تحديدها وتم اختيار جميع الأنشطة
    $periodName = "";
    if ($electionPeriodId > 0 && $activityId == 0) {
        $periodSql = "SELECT period_display FROM election_periods WHERE id = ?";
        $periodStmt = $pdo->prepare($periodSql);
        $periodStmt->execute([$electionPeriodId]);
        $periodName = $periodStmt->fetchColumn();
    }
    
    // الحصول على مصاريف الأنشطة من قاعدة البيانات
    $expensesSql = "
        SELECT 
            ae.expense_id,
            al.activity_name,
            ae.expense_type,
            ae.quantity,
            ae.unit_price,
            ae.total_price,
            ep.period_display
        FROM activity_expenses ae
        JOIN activities_list al ON ae.activity_id = al.activity_id
        JOIN election_periods ep ON ae.election_period_id = ep.id
        " . $whereClause . "
        ORDER BY al.activity_name, ae.expense_type";
    
    $expensesStmt = $pdo->prepare($expensesSql);
    $expensesStmt->execute($params);
    $expensesData = $expensesStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // حساب عدد المصاريف
    $expensesCount = count($expensesData);
    
    // حساب مجموع المصاريف
    $totalExpensesAmount = 0;
    foreach ($expensesData as $expense) {
        $totalExpensesAmount += $expense['total_price'];
    }
    
} catch(PDOException $e) {
    echo "حدث خطأ في استرجاع البيانات: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة مصاريف النشاط</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="قائمة مصاريف النشاط">
    <style>
        /* نمط التقرير */
        @font-face {
            font-family: 'Tajawal';
            src: url('font/Tajawal-Regular.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }   
        body {
            font-family: 'Tajawal', sans-serif !important;
            background-color: #f8f9fa;
        }
        .report-container {
            max-width: 900px;
            margin: 20px auto;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 20px;
            position: relative;
        }
        .report-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .organization-logo {
            width: 80px;
            height: 80px;
        }
        .qr-code {
            width: 80px;
            height: 80px;
        }
        .user-info {
            display: flex;
            flex-direction: column;
            font-size: 14px;
        }
        .date-info {
            display: flex;
            justify-content: space-around;
            margin: 15px 0;
            text-align: center;
            font-size: 14px;
        }
        .report-title {
            background-color: #c0c0c0;
            color: #d9001a;
            text-align: center;
            padding: 10px;
            font-weight: bold;
            margin: 20px 0;
        }
        .section-title {
            color: #333;
            text-align: center;
            padding: 8px;
            font-weight: bold;
            margin: 15px 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            background-color: #f0f0f0;
        }
        .table td {
            border: 1px solid #000;
            padding: 8px 15px;
            text-align: right;
        }
        /* تنسيق لون المبالغ المالية باللون الأحمر */
        .amount-cell {
            color: #d9001a;
            font-weight: bold;
        }
        .summary-table {
            width: 50%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        .summary-table th, .summary-table td {
            border: 1px solid #000;
            padding: 8px 15px;
            text-align: right;
            background-color: #e0f7e0;
        }
        .summary-amount {
            color: #d9001a;
            font-weight: bold;
        }
        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .table-secondary {
            background-color: #e2e3e5;
        }
        /* نمط تذييل الصفحة */
        .page-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 5px;
            margin-top: 20px;
            border-top: 1px solid #dee2e6;
            clear: both;
            position: relative;
            z-index: 10;
        }
        
        /* تنسيق الباركود */
        .barcode-container {
            height: 40px;
            min-width: 180px;
        }
        
        .barcode-container img {
            height: 100%;
            object-fit: contain;
        }

        /* إضافة مساحة للتذييل الثابت */
        .footer-spacer {
            height: 60px;
            width: 100%;
            clear: both;
            margin-top: 20px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                background-color: white;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .report-container {
                box-shadow: none;
                max-width: 100%;
                margin: 0;
                padding: 15px;
                display: block !important;
            }
            /* ضمان ظهور الألوان في الطباعة */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
            /* احتفاظ بخلفيات الجداول */
            .table th, .table td {
                background-color: inherit !important;
                color: black !important;
                border: 1px solid black !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* الحفاظ على اللون الأحمر للمبالغ عند الطباعة */
            .amount-cell, .summary-amount {
                color: #d9001a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* احتفاظ بخلفية جدول الملخص */
            .summary-table th, .summary-table td {
                background-color: #e0f7e0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* احتفاظ بلون عنوان التقرير */
            .report-title {
                background-color: #c0c0c0 !important;
                color: #d9001a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* إضافة تصميم صفحة للطباعة */
            @page {
                size: A4;
                margin: 0.5cm;
                counter-increment: page;
            }
            
            /* تنسيق تذييل الصفحة عند الطباعة */
            .page-footer {
                position: fixed;
                bottom: 0.3cm;
                left: 0.5cm;
                right: 0.5cm;
                width: calc(100% - 1cm);
                border-top: 1px solid #dee2e6;
                padding-top: 0.1cm;
                padding-bottom: 0.1cm;
                background-color: white;
                z-index: 1000;
            }
            
            /* إضافة مساحة في أسفل كل صفحة لمنع تداخل المحتوى مع التذييل */
            @page {
                margin-bottom: 2cm;
            }
            
            /* ضمان مساحة كافية في نهاية كل صفحة للتذييل */
            .footer-spacer {
                height: 1.8cm;
                display: block;
                page-break-after: always;
            }
            
            /* عرض رقم الصفحة بشكل صحيح في كل صفحة */
            .page-number::after {
                content: counter(page) " من " attr(data-total);
            }
            
            /* إخفاء النص الأصلي لأرقام الصفحات */
            .current-page, .total-pages {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="report-container">
        <!-- أزرار الإجراءات في الأعلى -->
        <div class="action-buttons no-print">
            <div>
                <button type="button" class="btn btn-secondary" onclick="window.close()">
                    <i class="fas fa-times"></i> إغلاق
                </button>
            </div>
            <div>
                <button type="button" class="btn btn-success me-2" id="printButton">
                    <i class="fas fa-print"></i> طباعة
                </button>
            </div>
        </div>

        <!-- رأس التقرير -->
        <div class="report-header">
            <!-- بيانات المستخدم -->
            <div class="user-info">
                <div><?php echo $associationName; ?></div>
                <div><?php echo $userEmail; ?></div>
                <div><?php echo $userPhone; ?></div>
                <div><?php echo $associationAddress; ?></div>
            </div>
            
            <!-- شعار المنظمة -->
            <div>
                <img src="<?php echo $logoPath; ?>" alt="شعار الجمعية" class="organization-logo">
            </div>
            
            <!-- رمز QR -->
            <div>
                <img src="images/QR.gif" alt="رمز QR" class="qr-code">
            </div>
        </div>
        
        <!-- معلومات التاريخ -->
        <div class="date-info">
            <div>
                الفترة الانتدابية: 
                <?php 
                if (!empty($activityPeriodName)) {
                    // عرض الفترة الانتدابية الخاصة بالنشاط المختار
                    echo $activityPeriodName;
                } elseif (!empty($periodName)) {
                    // عرض الفترة الانتدابية المختارة (في حالة اختيار جميع الأنشطة)
                    echo $periodName;
                } else {
                    // عرض "جميع الفترات الانتدابية" في حالة عدم تحديد نشاط أو فترة
                    echo "جميع الفترات الانتدابية";
                }
                ?>
            </div>
            <div>تاريخ وتوقيت إنجاز التقرير المالي: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام إدارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            قائمة مصاريف النشاط: <?php echo !empty($activityName) ? $activityName : "جميع الأنشطة"; ?>
        </div>
        
        <!-- جدول المصاريف -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>نوع المصاريف</th>
                    <th>العدد</th>
                    <th>ثمن الوحدة</th>
                    <th>الثمن الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($expensesCount > 0): ?>
                    <?php foreach ($expensesData as $expense): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($expense['expense_type']); ?></td>
                            <td><?php echo htmlspecialchars($expense['quantity']); ?></td>
                            <td><?php echo number_format($expense['unit_price'], 2) . " درهم"; ?></td>
                            <td class="amount-cell"><?php echo "- " . number_format($expense['total_price'], 2) . " درهم"; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">لا توجد مصاريف مسجلة</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- ملخص المصاريف -->
        <table class="summary-table">
            <tr>
                <td colspan="2" style="text-align: center; background-color: #e0f7e0;">مجموع المصاريف: <?php echo $expensesCount; ?></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center; background-color: #e0f7e0;">إجمالي مبالغ المصاريف: <span class="summary-amount"><?php echo "- " . number_format($totalExpensesAmount, 2) . " درهم"; ?></span></td>
            </tr>
        </table>
        
        <!-- مساحة فارغة قبل التذييل لمنع التداخل -->
        <div class="footer-spacer"></div>
        
        <!-- باركود ورقم الصفحة في الأسفل -->
        <div class="d-flex justify-content-between align-items-center mt-2 page-footer">
            <div class="barcode-container">
                <img src="images/barcode.gif" alt="باركود" style="height: 40px; max-width: 100%;">
            </div>
        </div>
    </div>

    <!-- تضمين Bootstrap و jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // تحسين وظيفة الطباعة
        function printReport() {
            // تعيين خيارات الطباعة
            const printOptions = {
                title: 'قائمة مصاريف النشاط',
                paperWidth: 210,  // A4 width in mm
                paperHeight: 297, // A4 height in mm
                preserveColors: true
            };
            
            // طباعة التقرير مع الحفاظ على الألوان
            window.print();
            
            return false;
        }
        
        // عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            // تعيين وظيفة الطباعة المحسنة لزر الطباعة
            const printBtn = document.getElementById('printButton');
            if (printBtn) {
                printBtn.onclick = printReport;
            }
        });
    </script>
</body>
</html> 