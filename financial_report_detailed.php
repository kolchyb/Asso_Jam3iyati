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
$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
$endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';
$reportType = isset($_POST['reportType']) ? $_POST['reportType'] : 'detailed';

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
    
    // الحصول على مداخيل الجمعية مصنفة حسب النوع خلال الفترة المحددة
    $incomeSql = "SELECT i.id, i.description, i.income_type, i.amount, i.date, i.account
                  FROM incomes i
                  WHERE i.election_period = ? AND i.date BETWEEN ? AND ?
                  ORDER BY i.income_type, i.date";
    $incomeStmt = $pdo->prepare($incomeSql);
    $incomeStmt->execute([$periodName, $startDate, $endDate]);
    $incomeData = $incomeStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // الحصول على مصاريف الجمعية مصنفة حسب النوع خلال الفترة المحددة
    $expensesSql = "SELECT e.id, e.description, e.expense_type, e.amount, e.date, e.account
                   FROM expenses e
                   WHERE e.election_period_id = ? AND e.date BETWEEN ? AND ?
                   ORDER BY e.expense_type, e.date";
    $expensesStmt = $pdo->prepare($expensesSql);
    $expensesStmt->execute([$electionPeriodId, $startDate, $endDate]);
    $expensesData = $expensesStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // تنظيم المداخيل حسب النوع وحساب المجاميع لكل نوع
    $incomeCategories = [];
    $incomeTotals = [];
    $totalIncome = 0;
    
    foreach ($incomeData as $income) {
        $category = $income['income_type'];
        if (!isset($incomeCategories[$category])) {
            $incomeCategories[$category] = [];
            $incomeTotals[$category] = 0;
        }
        $incomeCategories[$category][] = $income;
        $incomeTotals[$category] += floatval($income['amount']);
        $totalIncome += floatval($income['amount']);
    }
    
    // تنظيم المصاريف حسب النوع وحساب المجاميع لكل نوع
    $expenseCategories = [];
    $expenseTotals = [];
    $totalExpenses = 0;
    
    foreach ($expensesData as $expense) {
        $category = $expense['expense_type'];
        if (!isset($expenseCategories[$category])) {
            $expenseCategories[$category] = [];
            $expenseTotals[$category] = 0;
        }
        $expenseCategories[$category][] = $expense;
        $expenseTotals[$category] += floatval($expense['amount']);
        $totalExpenses += floatval($expense['amount']);
    }
    
    $balance = $totalIncome - $totalExpenses;
    
    // الحصول على معلومات الجمعية من قاعدة البيانات
    $association_id = 1; // قم بتعديل هذا الرقم حسب منطق التطبيق
    
    $associationSql = "SELECT association_name, email, phone, logo, address FROM basicInformation WHERE association_id = ?";
    $associationStmt = $pdo->prepare($associationSql);
    $associationStmt->execute([$association_id]);
    $associationInfo = $associationStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($associationInfo) {
        $userEmail = $associationInfo['email'];
        $userPhone = $associationInfo['phone'];
        $associationName = $associationInfo['association_name'];
        $logoPath = $associationInfo['logo'];
        $associationAddress = $associationInfo['address'];
    } else {
        // استخدام قيم افتراضية في حالة عدم وجود بيانات
        $userEmail = "jam3iyati@gmail.com";
        $userPhone = "+212 - 767 579 153";
        $associationName = "جمعيتي";
        $logoPath = "assets/images/logo.png";
        $associationAddress = "المغرب";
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
    <title>التقرير المالي المفصل للجمعية</title>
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
        .section-title {
            color: #333;
            text-align: center;
            padding: 8px;
            font-weight: bold;
            margin: 15px 0;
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
            margin-top: 20px; /* تقليل المسافة فوق التذييل */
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
            height: 60px; /* زيادة ارتفاع المسافة الفارغة */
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
            .table-secondary {
                background-color: #e2e3e5 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            /* تحسين عرض الجداول عند الطباعة */
            table {
                page-break-inside: avoid; /* محاولة منع تقسيم الجداول بين الصفحات */
            }
            
            /* الحفاظ على مجموعات العناصر المرتبطة معًا */
            .section-title, table {
                page-break-before: auto; /* السماح بفاصل الصفحة قبل العنوان إذا لزم الأمر */
                page-break-after: avoid; /* منع فاصل الصفحة بعد العنوان مباشرة */
            }
            
            /* منع تقسيم الصفوف في الجداول */
            tr {
                page-break-inside: avoid;
            }
            
            /* احتفاظ بألوان النصوص */
            .text-success {
                color: #28a745 !important;
            }
            .text-danger {
                color: #dc3545 !important;
            }
            /* احتفاظ بلون عنوان التقرير */
            .report-title, .section-title {
                background-color: #c0c0c0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            /* حفظ ألوان البطاقات للطباعة */
            .bg-primary {
                background-color: #007bff !important;
                color: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .card {
                border: 1px solid #dee2e6 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            /* تأكيد الحفاظ على لون الخلايا في الجداول */
            [style*="background-color: #c0c0c0"] {
                background-color: #c0c0c0 !important;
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
                bottom: 0.3cm; /* تقليل المسافة من أسفل الصفحة */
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
                margin-bottom: 2cm; /* زيادة الهامش الأسفل أكثر */
            }
            
            /* ضمان مساحة كافية في نهاية كل صفحة للتذييل */
            .footer-spacer {
                height: 1.8cm; /* زيادة ارتفاع المسافة الفارغة عند الطباعة أكثر */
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
            
            /* احتفاظ بلون عنوان التقرير وأقسام المداخيل والمصاريف */
            .report-title, .section-title, .income-title, .expense-title {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* احتفاظ بألوان خلفية عناوين الجداول */
            .table-income-header, .table-expense-header {
                background-color: #c0c0c0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* تحديد ألوان الأقسام الرئيسية */
            .income-title {
                background-color: #a7dba2 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .expense-title {
                background-color: #f8bdc0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* احتفاظ بألوان المبالغ المالية */
            .amount-positive {
                color: #28a745 !important;
                font-weight: bold !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .amount-negative {
                color: #dc3545 !important;
                font-weight: bold !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
        
        /* تخصيص ألوان عناوين الأقسام المختلفة */
        .income-title {
            background-color: #a7dba2; /* لون خلفية أخضر فاتح للمداخيل */
        }
        
        .expense-title {
            background-color: #f8bdc0; /* لون خلفية وردي للمصاريف */
        }
        
        /* ألوان الجدول */
        .table-income-header {
            background-color: #c0c0c0 !important; /* لون خلفية رمادي لرؤوس جداول المداخيل */
        }
        
        .table-expense-header {
            background-color: #c0c0c0 !important; /* لون خلفية رمادي لرؤوس جداول المصاريف */
        }

        /* أنماط للمبالغ المالية */
        .amount-positive {
            color: #28a745;
            font-weight: bold;
        }
        
        .amount-negative {
            color: #dc3545;
            font-weight: bold;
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
                <img src="/images/QR.gif" alt="رمز QR" class="qr-code">
            </div>
        </div>
        
        <!-- معلومات التاريخ -->
        <div class="date-info">
            <div>الفترة الانتدابية: <?php echo $periodName; ?></div>
            
            <div>تاريخ وتوقيت إنجاز التقرير: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام ادارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            التقرير المالي المفصل للجمعية
            <br>من تاريخ: <?php echo date("Y-m-d", strtotime($startDate)); ?>
            <br>إلى تاريخ: <?php echo date("Y-m-d", strtotime($endDate)); ?>
        </div>
        
        <!-- مداخيل الجمعية خلال هذه الفترة -->
        <div class="section-title income-title">
            مداخيل الجمعية خلال هذه الفترة
        </div>
        
        <?php 
        // عرض مداخيل الجمعية مصنفة حسب النوع
        if (!empty($incomeCategories)) {
            foreach ($incomeCategories as $categoryName => $incomes) {
        ?>
        <table class="table table-bordered mb-4">
            <tr class="table-income-header">
                <th colspan="5"><?php echo htmlspecialchars($categoryName); ?> ( المبلغ الاجمالي: <span class="amount-positive">+<?php echo number_format($incomeTotals[$categoryName], 2); ?> درهم</span>)</th>
            </tr>
            <tr>
                <th>الرقم الترتيبي</th>
                <th>بيان العملية</th>
                <th>الحساب</th>
                <th>التاريخ</th>
                <th>المبلغ بالدرهم</th>
            </tr>
            <?php 
            if (!empty($incomes)) {
                foreach ($incomes as $income) {
                    echo '<tr>
                        <td>'.htmlspecialchars($income['id']).'</td>
                        <td>'.htmlspecialchars($income['description']).'</td>
                        <td>'.htmlspecialchars($income['account']).'</td>
                        <td>'.date("Y-m-d", strtotime($income['date'])).'</td>
                        <td><span class="amount-positive">+'.number_format($income['amount'], 2).' درهم</span></td>
                    </tr>';
                }
            } else {
                echo '<tr><td></td><td></td><td></td><td></td><td class="amount-positive">+0.00 درهم</td></tr>';
                echo '<tr><td></td><td></td><td></td><td></td><td></td></tr>';
            }
            ?>
        </table>
        <?php 
            }
        } else {
        ?>
        <table class="table table-bordered mb-4">
            <tr class="table-income-header">
                <th colspan="5">لا توجد مداخيل مسجلة (المجموع: <span class="amount-positive">+0.00 درهم</span>)</th>
            </tr>
            <tr>
                <th>الرقم الترتيبي</th>
                <th>بيان العملية</th>
                <th>الحساب</th>
                <th>التاريخ</th>
                <th>المبلغ بالدرهم</th>
            </tr>
            <tr><td></td><td></td><td></td><td></td><td class="amount-positive">+0.00 درهم</td></tr>
            <tr><td></td><td></td><td></td><td></td><td></td></tr>
        </table>
        <?php 
        }
        ?>
        
        <!-- مصاريف الجمعية خلال هذه الفترة -->
        <div class="section-title expense-title">
            مصاريف الجمعية خلال هذه الفترة
        </div>
        
        <?php 
        // عرض مصاريف الجمعية مصنفة حسب النوع
        if (!empty($expenseCategories)) {
            foreach ($expenseCategories as $categoryName => $expenses) {
        ?>
        <table class="table table-bordered mb-4">
            <tr class="table-expense-header">
                <th colspan="5"><?php echo htmlspecialchars($categoryName); ?> (المبلغ الاجمالي: <span class="amount-negative">-<?php echo number_format($expenseTotals[$categoryName], 2); ?> درهم</span>)</th>
            </tr>
            <tr>
                <th>الرقم الترتيبي</th>
                <th>بيان العملية</th>
                <th>الحساب</th>
                <th>التاريخ</th>
                <th>المبلغ بالدرهم</th>
            </tr>
            <?php 
            if (!empty($expenses)) {
                foreach ($expenses as $expense) {
                    echo '<tr>
                        <td>'.htmlspecialchars($expense['id']).'</td>
                        <td>'.htmlspecialchars($expense['description']).'</td>
                        <td>'.htmlspecialchars($expense['account']).'</td>
                        <td>'.date("Y-m-d", strtotime($expense['date'])).'</td>
                        <td><span class="amount-negative">-'.number_format($expense['amount'], 2).' درهم</span></td>
                    </tr>';
                }
            } else {
                echo '<tr><td></td><td></td><td></td><td></td><td class="amount-negative">-0.00 درهم</td></tr>';
                echo '<tr><td></td><td></td><td></td><td></td><td></td></tr>';
            }
            ?>
        </table>
        <?php 
            }
        } else {
        ?>
        <table class="table table-bordered mb-4">
            <tr class="table-expense-header">
                <th colspan="5">لا توجد مصاريف مسجلة (المجموع: <span class="amount-negative">-0.00 درهم</span>)</th>
            </tr>
            <tr>
                <th>الرقم الترتيبي</th>
                <th>بيان العملية</th>
                <th>الحساب</th>
                <th>التاريخ</th>
                <th>المبلغ بالدرهم</th>
            </tr>
            <tr><td></td><td></td><td></td><td></td><td class="amount-negative">-0.00 درهم</td></tr>
            <tr><td></td><td></td><td></td><td></td><td></td></tr>
        </table>
        <?php 
        }
        ?>
        
        <!-- ملخص الرصيد المالي للجمعية -->
        <div class="report-title">
            ملخص الوضع المالي للجمعية
            <br>من تاريخ: <?php echo date("Y-m-d", strtotime($startDate)); ?>
            <br>إلى تاريخ: <?php echo date("Y-m-d", strtotime($endDate)); ?>
        </div>
        
        <table class="table table-bordered">
            <tr>
                <th>مجموع المداخيل</th>
                <td><span class="amount-positive">+<?php echo number_format($totalIncome, 2); ?> درهم</span></td>
            </tr>
            <tr>
                <th>مجموع المصاريف</th>
                <td><span class="amount-negative">-<?php echo number_format($totalExpenses, 2); ?> درهم</span></td>
            </tr>
            <tr>
                <th>الرصيد</th>
                <td>
                    <?php if ($balance >= 0): ?>
                    <span class="amount-positive">+<?php echo number_format($balance, 2); ?> درهم</span>
                    <?php else: ?>
                    <span class="amount-negative"><?php echo number_format($balance, 2); ?> درهم</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        
        <!-- مساحة فارغة قبل التذييل لمنع التداخل -->
        <div class="footer-spacer"></div>
        <div style="margin-top: 40px; clear: both;"></div>
        
        <!-- باركود ورقم الصفحة في الأسفل -->
        <div class="d-flex justify-content-between align-items-center mt-2 page-footer">
            <div class="barcode-container">
                <img src="/images/barcode.gif" alt="باركود" style="height: 40px; max-width: 100%;">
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
                title: 'التقرير المالي المفصل للجمعية',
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
            
            // تأثير العداد للإجمالي
            const totalElement = document.querySelector('.card-title');
            if(totalElement) {
                const finalTotal = parseInt(totalElement.textContent.trim());
                
                if(!isNaN(finalTotal)) {
                    totalElement.textContent = '0';
                    
                    let current = 0;
                    const duration = 1500; // المدة بالميلي ثانية
                    const interval = 50; // الفاصل الزمني بين التحديثات
                    const steps = duration / interval;
                    const increment = finalTotal / steps;
                    
                    const counter = setInterval(function() {
                        current += increment;
                        if(current >= finalTotal) {
                            clearInterval(counter);
                            totalElement.textContent = finalTotal;
                        } else {
                            totalElement.textContent = Math.floor(current);
                        }
                    }, interval);
                }
            }
        });
    </script>
</body>
</html> 