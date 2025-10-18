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

// بناء استعلام قاعدة البيانات
try {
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
    
    // بناء استعلام SQL حسب الفلاتر المحددة
    $query = "SELECT * FROM members WHERE association_id = ?";
    $params = [$association_id];
    
    // إضافة شرط الفترة الانتدابية
    if ($electionPeriod !== 'all') {
        $query .= " AND period_display = ?";
        $params[] = $electionPeriod;
    }
    
    // إضافة شرط حالة الانخراط
    if ($membershipStatus !== 'all') {
        $query .= " AND membership_status = ?";
        $params[] = $membershipStatus;
    }
    
    // إضافة شرط تاريخ الانخراط
    if (!empty($startDate)) {
        $query .= " AND join_date >= ?";
        $params[] = $startDate;
    }
    
    if (!empty($endDate)) {
        $query .= " AND join_date <= ?";
        $params[] = $endDate;
    }
    
    // ترتيب حسب تاريخ الانخراط
    $query .= " ORDER BY join_date DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // حساب المجاميع
    $totalMembers = count($members);
    $totalFees = 0;
    
    foreach ($members as $member) {
        $totalFees += floatval($member['membership_fee']);
    }
    
    // الحصول على قائمة الفترات الانتدابية للعرض
    if ($electionPeriod !== 'all') {
        $periodSql = "SELECT period_display FROM election_periods WHERE period_display = ?";
        $periodStmt = $pdo->prepare($periodSql);
        $periodStmt->execute([$electionPeriod]);
        $periodName = $periodStmt->fetchColumn();
    } else {
        $periodName = "جميع الفترات الانتدابية";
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
    <title>تقرير المنخرطين بالجمعية</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="تقرير المنخرطين بالجمعية">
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
            max-width: 1200px;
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
            font-size: 14px;
        }
        .table td {
            border: 1px solid #000;
            padding: 6px 10px;
            text-align: right;
            font-size: 13px;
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
        
        /* تخصيص ألوان عناوين الأقسام */
        .members-title {
            background-color: #b4d6f4; /* لون خلفية أزرق فاتح للمنخرطين */
        }
        
        /* ألوان الجدول */
        .table-members-header {
            background-color: #c0c0c0 !important;
        }

        /* أنماط للمبالغ المالية */
        .amount-positive {
            color: #28a745;
            font-weight: bold;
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
            
            /* منع تقسيم الصفوف في الجداول */
            tr {
                page-break-inside: avoid;
            }
            
            /* احتفاظ بلون عنوان التقرير */
            .report-title, .section-title {
                background-color: #c0c0c0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* احتفاظ بلون عنوان المنخرطين */
            .members-title {
                background-color: #b4d6f4 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* احتفاظ بألوان خلفية عناوين الجداول */
            .table-members-header {
                background-color: #c0c0c0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* إضافة تصميم صفحة للطباعة */
            @page {
                size: A4 landscape;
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
                margin-bottom: 1.5cm;
            }
            
            /* عرض رقم الصفحة بشكل صحيح في كل صفحة */
            .page-number::after {
                content: counter(page) " من " attr(data-total);
            }
            
            /* إخفاء النص الأصلي لأرقام الصفحات */
            .current-page, .total-pages {
                display: none;
            }
            
            /* احتفاظ بألوان المبالغ المالية */
            .amount-positive {
                color: #28a745 !important;
                font-weight: bold !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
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
                <img src="/images/QR.gif" alt="رمز QR" class="qr-code">
            </div>
        </div>
        
        <!-- معلومات التاريخ -->
        <div class="date-info">
            <div>الفترة الانتدابية: <?php echo $periodName; ?></div>
            <div>تاريخ وتوقيت إنجاز اللائحة: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام ادارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            لائحة المنخرطين بالجمعية
            
        </div>
        
        <!-- المنخرطين بالجمعية -->
        <div class="section-title members-title">
           
            <?php if (!empty($startDate) && !empty($endDate)): ?>
            خلال الفترة الانتدابية: <?php echo $periodName; ?>
            <br>من تاريخ: <?php echo date("Y-m-d", strtotime($startDate)); ?>
            <br>إلى تاريخ: <?php echo date("Y-m-d", strtotime($endDate)); ?>
            <?php endif; ?> 
            <?php if ($membershipStatus !== 'all'): ?>
            (حالة الانخراط: <?php echo $membershipStatus; ?>)
            <?php endif; ?>
        </div>
        
        <table class="table table-bordered mb-4">
            <tr class="table-members-header">
                <th colspan="9">عدد المنخرطين خلال هذه الفترة: <?php echo $totalMembers; ?> منخرط (المبلغ الاجمالي للانخراطات: <span class="amount-positive"><?php echo number_format($totalFees, 2); ?> درهم</span>)</th>
            </tr>
            <tr>
                <th>الاسم الكامل</th>
                <th>تاريخ الانخراط</th>
                <th>رقم بطاقة التعريف</th>
                <th>المهنة</th>
                <th>المستوى الدراسي</th>
                
                <th>العنوان</th>
                
                <th>ثمن الانخراط</th>
                <th>الهاتف</th>
                <th>البريد الالكتروني</th>
            </tr>
            <?php 
            if (!empty($members)) {
                foreach ($members as $member) {
                    echo '<tr>
                        <td>'.htmlspecialchars($member['full_name']).'</td>
                        <td>'.date("Y-m-d", strtotime($member['join_date'])).'</td>
                        <td>'.htmlspecialchars($member['id_card']).'</td>
                        <td>'.htmlspecialchars($member['profession']).'</td>
                        <td>'.htmlspecialchars($member['education_level']).'</td>
                        
                        <td>'.htmlspecialchars($member['address']).'</td>
                        
                        <td><span class="amount-positive">'.number_format($member['membership_fee'], 2).' درهم</span></td>
                        <td>'.htmlspecialchars($member['phone']).'</td>
                        <td>'.htmlspecialchars($member['email']).'</td>
                    </tr>';
                }
            } else {
                echo '<tr><td colspan="9" class="text-center">لا يوجد منخرطين مسجلين خلال هذه الفترة</td></tr>';
            }
            ?>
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
                title: 'تقرير المنخرطين بالجمعية',
                paperWidth: 297,  // A4 landscape width in mm
                paperHeight: 210, // A4 landscape height in mm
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