<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// التحقق من وجود البيانات المطلوبة
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

// استلام البيانات من النموذج
$electionPeriodId = isset($_POST['electionPeriod']) ? intval($_POST['electionPeriod']) : 0;
$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
$endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';
$reportType = isset($_POST['reportType']) ? $_POST['reportType'] : 'partial';

// التحقق من صحة البيانات
if ($electionPeriodId <= 0 || empty($startDate) || empty($endDate)) {
    echo "بيانات غير صالحة، يرجى المحاولة مرة أخرى.";
    exit;
}

// الحصول على معلومات المستخدم
// في هذا المثال، نستخدم بيانات ثابتة مشابهة للصورة، يمكن تعديلها لاستخدام بيانات المستخدم الحالي
$associationName = "جمعيتي";
$userEmail = "jam3iyati@gmail.com";
$userPhone = "+212 - 767 579 153";
$currentDateTime = date("Y-m-d H:i:s");

try {
    // الحصول على معلومات الفترة الانتدابية
    $periodSql = "SELECT period_display FROM election_periods WHERE id = ?";
    $periodStmt = $pdo->prepare($periodSql);
    $periodStmt->execute([$electionPeriodId]);
    $periodName = $periodStmt->fetchColumn();
    
    // الحصول على إجمالي المداخيل - استخدام رقم الفترة الانتدابية المناسب
    $incomeSql = "SELECT SUM(amount) AS total, income_type AS category FROM incomes 
                 WHERE election_period = ? AND date BETWEEN ? AND ?
                 GROUP BY income_type
                 ORDER BY income_type";
    $incomeStmt = $pdo->prepare($incomeSql);
    $incomeStmt->execute([$periodName, $startDate, $endDate]);
    $incomeData = $incomeStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // الحصول على إجمالي المصاريف
    $expensesSql = "SELECT SUM(amount) AS total, expense_type AS category FROM expenses 
                   WHERE election_period_id = ? AND date BETWEEN ? AND ?
                   GROUP BY expense_type
                   ORDER BY expense_type";
    $expensesStmt = $pdo->prepare($expensesSql);
    $expensesStmt->execute([$electionPeriodId, $startDate, $endDate]);
    $expensesData = $expensesStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // حساب الإجماليات
    $totalIncome = 0;
    foreach ($incomeData as $income) {
        $totalIncome += floatval($income['total']);
    }
    
    $totalExpenses = 0;
    foreach ($expensesData as $expense) {
        $totalExpenses += floatval($expense['total']);
    }
    
    // حساب الرصيد (الفرق بين المداخيل والمصاريف)
    $balance = $totalIncome - $totalExpenses;
    
    // الحصول على معلومات الجمعية من قاعدة البيانات
    // استخراج رقم الجمعية الحالية - هنا نفترض أن هناك متغير يحتوي على معرف الجمعية
    // يمكن تعديله حسب منطق التطبيق الخاص بك
    $association_id = 1; // قم بتعديل هذا الرقم حسب منطق التطبيق
    
    $associationSql = "SELECT association_name, email, phone, logo, address FROM basicInformation WHERE association_id = ?";
    $associationStmt = $pdo->prepare($associationSql);
    $associationStmt->execute([$association_id]);
    $associationInfo = $associationStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($associationInfo) {
        $userCode = "JM3-00002"; // يمكن تعديله لاستخدام رقم من قاعدة البيانات إذا كان متاحاً
        $userEmail = $associationInfo['email'];
        $userPhone = $associationInfo['phone'];
        $associationName = $associationInfo['association_name'];
        $logoPath = $associationInfo['logo'];
        $associationAddress = $associationInfo['address'];
    } else {
        // استخدام قيم افتراضية في حالة عدم وجود بيانات
        $userCode = "JM3-00002";
        $userEmail = "jam3iyati@gmail.com";
        $userPhone = "+212 - 767 579 153";
        $associationName = "جمعيتي";
        $logoPath = "assets/images/logo.png";
        $associationAddress = "المغرب";
    }
    
    $currentDateTime = date("Y-m-d H:i:s");
    
} catch(PDOException $e) {
    echo "حدث خطأ في استرجاع البيانات: " . $e->getMessage();
    exit;
}

// توجيه إلى التقرير المناسب بناءً على النوع
if ($reportType === 'detailed') {
    // توجيه البيانات إلى التقرير المفصل
    echo '<form id="redirect_form" action="financial_report_detailed.php" method="post">';
    echo '<input type="hidden" name="electionPeriod" value="'.$electionPeriodId.'">';
    echo '<input type="hidden" name="startDate" value="'.$startDate.'">';
    echo '<input type="hidden" name="endDate" value="'.$endDate.'">';
    echo '<input type="hidden" name="reportType" value="'.$reportType.'">';
    echo '</form>';
    echo '<script>document.getElementById("redirect_form").submit();</script>';
    exit; // توقف التنفيذ هنا لمنع تحميل بقية الصفحة
}

// إذا وصل التنفيذ إلى هنا، فهذا يعني أنه تقرير جزئي وسيتم عرضه مباشرة
// بقية الكود يعرض التقرير الجزئي
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التقرير المالي الجزئي</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="التقرير المالي للجمعية">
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
        .financial-tables {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .financial-table {
            width: 48%;
            margin-bottom: 20px;
        }
        .table {
            border: 1px solid #000;
        }
        .table th, .table td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }
        .table .bg-warning {
            background-color: #ffc107 !important;
        }
        .table .text-success {
            color: #28a745 !important;
        }
        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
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
                -webkit-print-color-adjust: exact !important;   /* Chrome, Safari 6 – 15.3, Edge */
                print-color-adjust: exact !important;           /* Firefox 97+, Safari 15.4+ */
                color-adjust: exact !important;                 /* Firefox */
            }
            /* احتفاظ بخلفيات الجداول */
            .table th, .table td {
                background-color: inherit !important;
                color: black !important;
                border: 1px solid black !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            /* احتفاظ بألوان الخلفية للخلايا */
            .bg-warning {
                background-color: #ffc107 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            /* احتفاظ بألوان النصوص */
            .text-success {
                color: #28a745 !important;
            }
            .text-danger {
                color: #dc3545 !important;
            }
            /* احتفاظ بلون عنوان التقرير */
            .report-title {
                background-color: #c0c0c0 !important;
                color: #d9001a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            /* تأكيد الحفاظ على لون الخلايا في الجداول */
            [style*="background-color: #c0c0c0"] {
                background-color: #c0c0c0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
             /* إضافة مساحة للتذييل الثابت */
        .footer-spacer {
            height: 60px;
            width: 100%;
            clear: both;
            margin-top: 20px;
        }
            /* إضافة تصميم صفحة للطباعة */
            @page {
                size: A4;
                margin: 0.5cm;
            }
            /* تأكد من طباعة جميع الجداول بشكل كامل */
            .financial-tables {
                break-inside: avoid;
            }
            /* تنسيق تذييل الصفحة عند الطباعة */
            .page-footer {
                position: fixed;
                bottom: 0.7cm;
                left: 0.5cm;
                right: 0.5cm;
                width: calc(100% - 1cm);
                border-top: 1px solid #dee2e6;
                padding-top: 0.2cm;
                padding-bottom: 0.2cm;
                background-color: white; /* خلفية بيضاء لمنع الشفافية */
                z-index: 1000; /* ضمان عرض التذييل فوق المحتوى الآخر */
            }
            
            /* إضافة مساحة في أسفل كل صفحة لمنع تداخل المحتوى مع التذييل */
            @page {
                margin-bottom: 1.8cm; /* هامش أسفل أكبر */
            }
            
            /* ضمان مساحة كافية في نهاية كل صفحة للتذييل */
            .footer-spacer {
                height: 1.5cm;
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
                <button type="button" class="btn btn-primary" onclick="redirectToDetailedReport()">
                    <i class="fas fa-file-pdf"></i> التقرير المفصل
                </button>
            </div>
            <div>
                <button type="button" class="btn btn-success me-2" id="printButton">
                    <i class="fas fa-print"></i> طباعة
                </button>
                <button type="button" class="btn btn-secondary" onclick="window.close()">
                    <i class="fas fa-times"></i> إغلاق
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
            
            <!-- شعار المنظمة (استخدم الشعار من الصورة) -->
            <div>
                <img src="<?php echo $logoPath; ?>" alt="شعار الجمعية" class="organization-logo">
            </div>
            
            <!-- رمز QR -->
            <div>
                <img src="/images/QR.gif" alt="رمز QR" class="qr-code">
            </div>
        </div>
        
        <!-- معلومات التاريخ -->
        <div class="date-info">
            <div>فترة الانتداب: <?php echo $periodName; ?></div>
            <div>من: <?php echo date("Y-m-d", strtotime($startDate)); ?></div>
            <div>إلى: <?php echo date("Y-m-d", strtotime($endDate)); ?></div>
            <div>تاريخ وتوقيت إنجاز التقرير: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام ادارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            التقرير المالي الجزئي للجمعية
        </div>
        
        <!-- الجداول المالية -->
        <div class="financial-tables">
            <!-- جدول المداخيل -->
            <div class="financial-table">
                <table class="table table-bordered">
                    <tr>
                        <th style="background-color: #c0c0c0;">المداخيل</th>
                        <th>المبلغ</th>
                    </tr>
                    <?php 
                    // عرض المداخيل الفعلية من قاعدة البيانات
                    if (!empty($incomeData)) {
                        foreach ($incomeData as $income) {
                            echo "<tr>
                                <td style=\"background-color: #c0c0c0;\">{$income['category']}</td>
                                <td class=\"text-success\">+ " . number_format($income['total'], 2) . " درهم</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2' class='text-center'>لا توجد بيانات مداخيل للفترة المحددة</td></tr>";
                    }
                    ?>
                    <tr>
                        <td style="background-color: #c0c0c0;">المجموع</td>
                        <td class="bg-warning text-success">+ <?php echo number_format($totalIncome, 2); ?> درهم</td>
                    </tr>
                </table>
            </div>
            
            <!-- جدول المصاريف -->
            <div class="financial-table">
                <table class="table table-bordered">
                    <tr>
                        <th style="background-color: #c0c0c0;">المصاريف</th>
                        <th>المبلغ</th>
                    </tr>
                    <?php 
                    // عرض المصاريف الفعلية من قاعدة البيانات
                    if (!empty($expensesData)) {
                        foreach ($expensesData as $expense) {
                            echo "<tr>
                                <td style=\"background-color: #c0c0c0;\">{$expense['category']}</td>
                                <td class=\"text-danger\">- " . number_format($expense['total'], 2) . " درهم</td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2' class='text-center'>لا توجد بيانات مصاريف للفترة المحددة</td></tr>";
                    }
                    ?>
                    <tr>
                        <td style="background-color: #c0c0c0;">المجموع</td>
                        <td class="bg-warning text-danger">- <?php echo number_format($totalExpenses, 2); ?> درهم</td>
                    </tr>
                </table>
            </div>
            
            <!-- جدول الرصيد النهائي -->
            <div class="financial-table text-center mx-auto" style="max-width: 500px;">
                <table class="table table-bordered">
                    <tr>
                        <th style="background-color: #c0c0c0;">المداخيل</th>
                        <td class="text-success">+ <?php echo number_format($totalIncome, 2); ?> درهم</td>
                    </tr>
                    <tr>
                        <th style="background-color: #c0c0c0;">المصاريف</th>
                        <td class="text-danger">- <?php echo number_format($totalExpenses, 2); ?> درهم</td>
                    </tr>
                    <tr>
                        <th style="background-color: #c0c0c0;">الرصيد</th>
                        <td class="<?php echo ($balance >= 0) ? 'text-success' : 'text-danger'; ?>"><?php echo ($balance >= 0) ? '+ ' : '- '; ?><?php echo number_format(abs($balance), 2); ?> درهم</td>
                    </tr>
                </table>
            </div>
        </div>
        <!-- مساحة فارغة قبل التذييل لمنع التداخل -->
        <div class="footer-spacer"></div>
        <div style="margin-top: 60px; clear: both;"></div>
        
        <!-- باركود ورقم الصفحة في الأسفل -->
        <div class="d-flex justify-content-between align-items-center mt-4 page-footer">
            <div class="barcode-container">
                <img src="/images/barcode.gif" alt="باركود" style="height: 40px; max-width: 100%;">
            </div>
        </div>
    </div>

    <!-- تضمين Bootstrap و jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // التعامل مع تقديم التقرير عند النقر على زر التقرير المفصل
        function redirectToDetailedReport() {
            // إنشاء نموذج جديد للانتقال إلى التقرير المفصل
            let form = document.createElement('form');
            form.method = 'post';
            form.action = 'financial_report_detailed.php';
            form.target = '_blank';
            
            // إضافة البيانات اللازمة
            let electionPeriod = document.createElement('input');
            electionPeriod.type = 'hidden';
            electionPeriod.name = 'electionPeriod';
            electionPeriod.value = '<?php echo $electionPeriodId; ?>';
            form.appendChild(electionPeriod);
            
            let startDateInput = document.createElement('input');
            startDateInput.type = 'hidden';
            startDateInput.name = 'startDate';
            startDateInput.value = '<?php echo $startDate; ?>';
            form.appendChild(startDateInput);
            
            let endDateInput = document.createElement('input');
            endDateInput.type = 'hidden';
            endDateInput.name = 'endDate';
            endDateInput.value = '<?php echo $endDate; ?>';
            form.appendChild(endDateInput);
            
            let reportTypeInput = document.createElement('input');
            reportTypeInput.type = 'hidden';
            reportTypeInput.name = 'reportType';
            reportTypeInput.value = 'detailed';
            form.appendChild(reportTypeInput);
            
            // إضافة النموذج إلى الصفحة وإرساله
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
        
        // تحسين وظيفة الطباعة
        function printReport() {
            // تعيين خيارات الطباعة
            const printOptions = {
                title: 'التقرير المالي للجمعية',
                paperWidth: 210,  // A4 width in mm
                paperHeight: 297, // A4 height in mm
                preserveColors: true
            };
            
            // طباعة التقرير مع الحفاظ على الألوان
            window.print();
            
            return false;
        }
        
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