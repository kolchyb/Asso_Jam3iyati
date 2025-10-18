<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// التحقق من الجلسة
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

requireLogin();

// استلام البيانات من النموذج
$accountType = isset($_POST['accountType']) ? $_POST['accountType'] : 'all';
$electionPeriodId = isset($_POST['electionPeriod']) ? $_POST['electionPeriod'] : 'all';
$transactionType = isset($_POST['transactionType']) ? $_POST['transactionType'] : 'all';
$startDate = isset($_POST['startDate']) && !empty($_POST['startDate']) ? $_POST['startDate'] : '';
$endDate = isset($_POST['endDate']) && !empty($_POST['endDate']) ? $_POST['endDate'] : '';

// الحصول على المعرف الفريد للجمعية من الجلسة
$associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 0;

// بناء استعلام لجلب المعاملات المالية حسب المعايير المحددة
try {
    // جلب معلومات الجمعية
    $associationSql = "SELECT association_name, email, phone, logo, address FROM basicInformation WHERE association_id = ?";
    $associationStmt = $pdo->prepare($associationSql);
    $associationStmt->execute([$associationId]);
    $associationInfo = $associationStmt->fetch(PDO::FETCH_ASSOC);
    
    // استخدام قيم افتراضية في حالة عدم وجود بيانات
    $associationName = $associationInfo ? $associationInfo['association_name'] : "جمعيتي";
    $userEmail = $associationInfo ? $associationInfo['email'] : "jam3iyati@gmail.com";
    $userPhone = $associationInfo ? $associationInfo['phone'] : "+212 - 767 579 153";
    $logoPath = $associationInfo ? $associationInfo['logo'] : "images/logo/default.png";
    $associationAddress = $associationInfo ? $associationInfo['address'] : "المغرب";
    
    // جلب معلومات الفترة الانتدابية إذا تم تحديدها
    $periodName = "جميع الفترات الانتدابية";
    if ($electionPeriodId !== 'all') {
        $periodSql = "SELECT period_display FROM election_periods WHERE id = ?";
        $periodStmt = $pdo->prepare($periodSql);
        $periodStmt->execute([$electionPeriodId]);
        $periodResult = $periodStmt->fetch(PDO::FETCH_ASSOC);
        if ($periodResult) {
            $periodName = $periodResult['period_display'];
        }
    }
    
    // بناء جزء من الاستعلام الخاص بالمداخيل
    $incomeWhereConditions = ["association_id = :association_id"];
    $incomeParams = [':association_id' => $associationId];
    
    if ($accountType !== 'all') {
        $incomeWhereConditions[] = "account = :account";
        $incomeParams[':account'] = $accountType;
    }
    
    if (!empty($startDate)) {
        $incomeWhereConditions[] = "date >= :start_date";
        $incomeParams[':start_date'] = $startDate;
    }
    
    if (!empty($endDate)) {
        $incomeWhereConditions[] = "date <= :end_date";
        $incomeParams[':end_date'] = $endDate;
    }
    
    if ($electionPeriodId !== 'all') {
        $incomeWhereConditions[] = "election_period = :period_name";
        $incomeParams[':period_name'] = $periodName;
    }
    
    $incomeWhere = implode(" AND ", $incomeWhereConditions);
    
    // بناء جزء من الاستعلام الخاص بالمصاريف
    $expenseWhereConditions = ["e.association_id = :association_id"];
    $expenseParams = [':association_id' => $associationId];
    
    if ($accountType !== 'all') {
        $expenseWhereConditions[] = "e.account = :account";
        $expenseParams[':account'] = $accountType;
    }
    
    if (!empty($startDate)) {
        $expenseWhereConditions[] = "e.date >= :start_date";
        $expenseParams[':start_date'] = $startDate;
    }
    
    if (!empty($endDate)) {
        $expenseWhereConditions[] = "e.date <= :end_date";
        $expenseParams[':end_date'] = $endDate;
    }
    
    if ($electionPeriodId !== 'all') {
        $expenseWhereConditions[] = "e.election_period_id = :election_period_id";
        $expenseParams[':election_period_id'] = $electionPeriodId;
    }
    
    $expenseWhere = implode(" AND ", $expenseWhereConditions);
    
    // تنفيذ استعلام المداخيل
    $incomeSql = "SELECT id, description, income_type AS type, amount, date, account, election_period, 'دخل' AS transaction_type FROM incomes WHERE " . $incomeWhere;
    
    // تنفيذ استعلام المصاريف
    $expenseSql = "SELECT e.id, e.description, e.expense_type AS type, e.amount, e.date, e.account, ep.period_display AS election_period, 'مصروف' AS transaction_type 
                  FROM expenses e 
                  JOIN election_periods ep ON e.election_period_id = ep.id 
                  WHERE " . $expenseWhere;
                  
    // جلب المداخيل فقط إذا كان نوع المعاملة "المداخيل" أو "الكل"
    $incomeRecords = [];
    if ($transactionType === 'all' || $transactionType === 'دخل') {
        $incomeStmt = $pdo->prepare($incomeSql);
        $incomeStmt->execute($incomeParams);
        $incomeRecords = $incomeStmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // جلب المصاريف فقط إذا كان نوع المعاملة "المصاريف" أو "الكل"
    $expenseRecords = [];
    if ($transactionType === 'all' || $transactionType === 'مصروف') {
        $expenseStmt = $pdo->prepare($expenseSql);
        $expenseStmt->execute($expenseParams);
        $expenseRecords = $expenseStmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // دمج المداخيل والمصاريف
    $transactions = array_merge($incomeRecords, $expenseRecords);
    
    // ترتيب المعاملات حسب التاريخ (الأحدث أولاً)
    usort($transactions, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    // حساب الإجماليات
    $totalIncome = 0;
    $totalExpenses = 0;
    $bankIncome = 0;
    $bankExpense = 0;
    $cashIncome = 0;
    $cashExpense = 0;
    
    foreach ($transactions as $transaction) {
        if ($transaction['transaction_type'] === 'دخل') {
            $totalIncome += floatval($transaction['amount']);
            
            if ($transaction['account'] === 'الحساب البنكي') {
                $bankIncome += floatval($transaction['amount']);
            } elseif ($transaction['account'] === 'صندوق الجمعية') {
                $cashIncome += floatval($transaction['amount']);
            }
        } else {
            $totalExpenses += floatval($transaction['amount']);
            
            if ($transaction['account'] === 'الحساب البنكي') {
                $bankExpense += floatval($transaction['amount']);
            } elseif ($transaction['account'] === 'صندوق الجمعية') {
                $cashExpense += floatval($transaction['amount']);
            }
        }
    }
    
    // حساب الأرصدة
    $totalBalance = $totalIncome - $totalExpenses;
    $bankBalance = $bankIncome - $bankExpense;
    $cashBalance = $cashIncome - $cashExpense;
    
    // تحديد عنوان التصفية
    $filterTitle = "لائحة المعاملات المالية الخاصة بالجمعية";
    
    // تحديد عنوان فترة المعاملات
    $dateRangeTitle = "";
    if (!empty($startDate) && !empty($endDate)) {
        $dateRangeTitle = "خلال الفترة من " . date("Y-m-d", strtotime($startDate)) . " إلى " . date("Y-m-d", strtotime($endDate));
    } elseif (!empty($startDate)) {
        $dateRangeTitle = "من تاريخ " . date("Y-m-d", strtotime($startDate));
    } elseif (!empty($endDate)) {
        $dateRangeTitle = "إلى تاريخ " . date("Y-m-d", strtotime($endDate));
    }
    
    // تحديد عنوان نوع المعاملات
    $transactionTypeTitle = "";
    if ($transactionType !== 'all') {
        $transactionTypeTitle = "نوع المعاملات: " . ($transactionType === 'دخل' ? "المداخيل" : "المصاريف");
    }
    
} catch (PDOException $e) {
    die("خطأ في قاعدة البيانات: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير المعاملات المالية - <?php echo $associationName; ?></title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="تقرير المعاملات المالية للجمعية">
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
            padding: 8px;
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
        .positive-amount {
            color: #28a745;
            font-weight: bold;
        }
        .negative-amount {
            color: #dc3545;
            font-weight: bold;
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
            /* تحسين عرض الجداول عند الطباعة */
            table {
                page-break-inside: avoid;
            }
            
            /* الحفاظ على مجموعات العناصر المرتبطة معًا */
            .section-title, table {
                page-break-before: auto;
                page-break-after: avoid;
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
            
            /* احتفاظ بألوان المبالغ المالية */
            .amount-positive, .positive-amount {
                color: #28a745 !important;
                font-weight: bold !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .amount-negative, .negative-amount {
                color: #dc3545 !important;
                font-weight: bold !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* احتفاظ بألوان عناوين أنواع المعاملات */
            .income-header {
                background-color: #a7dba2 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .expense-header {
                background-color: #f8bdc0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .all-header {
                background-color: #a8c1e3 !important;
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
                <button type="button" class="btn btn-success me-2" id="printButton" onclick="window.print()">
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
            
            <?php if (!empty($startDate)): ?>
            <div>من تاريخ: <?php echo date("Y-m-d", strtotime($startDate)); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($endDate)): ?>
            <div>الى تاريخ: <?php echo date("Y-m-d", strtotime($endDate)); ?></div>
            <?php endif; ?>
            
            <div>تاريخ وتوقيت إنجاز التقرير: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام ادارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            <?php echo $filterTitle; ?>
            <?php if (!empty($dateRangeTitle)): ?>
            <br><?php echo $dateRangeTitle; ?>
            <?php endif; ?>
            
        </div>
        
        <!-- جدول المعاملات المالية -->
        <?php 
        // تحديد الصنف المناسب لعنوان الجدول حسب نوع المعاملة
        $headerClass = 'all-header';
        $headerColor = '#a8c1e3'; // أزرق فاتح للكل
        
        if ($transactionType === 'دخل') {
            $headerClass = 'income-header';
            $headerColor = '#a7dba2'; // أخضر فاتح للمداخيل
        } elseif ($transactionType === 'مصروف') {
            $headerClass = 'expense-header';
            $headerColor = '#f8bdc0'; // أحمر فاتح للمصاريف
        }
        ?>
        <div class="section-title <?php echo $headerClass; ?>" style="background-color: <?php echo $headerColor; ?>;">
            نوع المعاملات: <?php echo $transactionType === 'all' ? 'جميع أنواع المعاملات' : ($transactionType === 'دخل' ? 'المداخيل' : 'المصاريف'); ?>
        </div>
        
        <table class="table table-bordered">
            <thead>
                <tr class="table-primary">
                    <th>نوع الحساب</th>
                    <th>بيان العملية</th>
                    <th>نوع المعاملة</th>
                    <th>الفترة الانتدابية</th>
                    <th>التاريخ</th>
                    <th>المبلغ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($transactions) > 0): ?>
                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($transaction['account']); ?></td>
                            <td><?php echo htmlspecialchars($transaction['description']); ?></td>
                            <td><?php echo htmlspecialchars($transaction['type']); ?></td>
                            <td><?php echo htmlspecialchars($transaction['election_period']); ?></td>
                            <td><?php echo date("Y-m-d", strtotime($transaction['date'])); ?></td>
                            <td>
                                <?php if ($transaction['transaction_type'] === 'دخل'): ?>
                                    <span class="positive-amount">+<?php echo number_format((float)$transaction['amount'], 2); ?> درهم</span>
                                <?php else: ?>
                                    <span class="negative-amount">-<?php echo number_format((float)$transaction['amount'], 2); ?> درهم</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">لا توجد معاملات مالية تطابق المعايير المحددة</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- جدول الإحصائيات -->
        <div class="report-title">
خلاصة المعاملات المالية         </div>
        
        <table class="table table-bordered">
            <tr>
                <th style="width: 60%;">عدد المعاملات المالية خلال هذه الفترة</th>
                <td><?php echo count($transactions); ?></td>
            </tr>
            <tr>
                <th>مجموع المصاريف</th>
                <td><span class="negative-amount">-<?php echo number_format($totalExpenses, 2); ?> درهم</span></td>
            </tr>
            <tr>
                <th>مجموع المداخيل</th>
                <td><span class="positive-amount">+<?php echo number_format($totalIncome, 2); ?> درهم</span></td>
            </tr>
            <tr>
                <th>اجمالي مبلغ الحساب البنكي</th>
                <td>
                    <?php if ($bankBalance >= 0): ?>
                        <span class="positive-amount">+<?php echo number_format($bankBalance, 2); ?> درهم</span>
                    <?php else: ?>
                        <span class="negative-amount"><?php echo number_format($bankBalance, 2); ?> درهم</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>اجمالي مبلغ صندوق الجمعية</th>
                <td>
                    <?php if ($cashBalance >= 0): ?>
                        <span class="positive-amount">+<?php echo number_format($cashBalance, 2); ?> درهم</span>
                    <?php else: ?>
                        <span class="negative-amount"><?php echo number_format($cashBalance, 2); ?> درهم</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>الرصيد النهائي</th>
                <td>
                    <?php if ($totalBalance >= 0): ?>
                        <span class="positive-amount">+<?php echo number_format($totalBalance, 2); ?> درهم</span>
                    <?php else: ?>
                        <span class="negative-amount"><?php echo number_format($totalBalance, 2); ?> درهم</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        
        <!-- مساحة فارغة قبل التذييل لمنع التداخل -->
        <div class="footer-spacer"></div>
        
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
</body>
</html> 