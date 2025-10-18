<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// بدء جلسة إذا لم تكن بدأت بالفعل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل الدخول
requireLogin();

// التحقق من وجود بيانات النموذج
$isPOST = ($_SERVER['REQUEST_METHOD'] === 'POST');

// استلام البيانات من النموذج
$electionPeriodId = isset($_POST['electionPeriod']) ? intval($_POST['electionPeriod']) : 0;
$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
$endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';

// بناء الاستعلام بناءً على المعلمات المقدمة
$params = [];
$whereConditions = [];

// إضافة شرط الجمعية دائمًا
$whereConditions[] = "c.association_id = ?";
$params[] = $_SESSION['association_id'];

// إعداد جزء من شرط الاستعلام الخاص بالفترة الانتدابية
if ($electionPeriodId > 0) {
    $whereConditions[] = "c.election_period_id = ?";
    $params[] = $electionPeriodId;
}

// إعداد جزء من شرط الاستعلام الخاص بتاريخ البدء
if (!empty($startDate)) {
    $whereConditions[] = "c.correspondence_date >= ?";
    $params[] = $startDate;
}

// إعداد جزء من شرط الاستعلام الخاص بتاريخ الانتهاء
if (!empty($endDate)) {
    $whereConditions[] = "c.correspondence_date <= ?";
    $params[] = $endDate;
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
    $logoPath = $associationInfo ? $associationInfo['logo'] : "assets/images/logo.png";
    $associationAddress = $associationInfo ? $associationInfo['address'] : "المغرب";
    
    // الحصول على معلومات الفترة الانتدابية إذا تم تحديدها
    $periodName = "";
    if ($electionPeriodId > 0) {
        $periodSql = "SELECT period_display FROM election_periods WHERE id = ?";
        $periodStmt = $pdo->prepare($periodSql);
        $periodStmt->execute([$electionPeriodId]);
        $periodName = $periodStmt->fetchColumn();
    }
    
    // الحصول على المراسلات من قاعدة البيانات
    $correspondenceSql = "
        SELECT c.id, c.subject, c.recipient, c.details, c.attachments, c.correspondence_date
        FROM correspondence c
        " . $whereClause . "
        ORDER BY c.correspondence_date DESC";
    
    $correspondenceStmt = $pdo->prepare($correspondenceSql);
    $correspondenceStmt->execute($params);
    $correspondenceData = $correspondenceStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // حساب عدد المراسلات
    $correspondenceCount = count($correspondenceData);
    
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
    <title>لائحة المراسلات</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="لائحة المراسلات للجمعية">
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
            
            /* احتفاظ بلون عنوان التقرير */
            .report-title, .section-title {
                background-color: #c0c0c0 !important;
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
            <div>الفترة الانتدابية: <?php echo $electionPeriodId > 0 ? $periodName : 'جميع الفترات'; ?></div>
            
            <div>تاريخ وتوقيت إنجاز التقرير: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام إدارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            لائحة المراسلات
            <?php if (!empty($startDate) || !empty($endDate)): ?>
                <br>
                <?php if (!empty($startDate)): ?>من تاريخ: <?php echo date("Y-m-d", strtotime($startDate)); ?><?php endif; ?>
                <?php if (!empty($endDate)): ?><br>إلى تاريخ: <?php echo date("Y-m-d", strtotime($endDate)); ?><?php endif; ?>
            <?php else: ?>
                <br>جميع المراسلات
            <?php endif; ?>
        </div>
        
        <!-- جدول المراسلات -->
        <table class="table table-bordered mb-4">
            <tr>
                <th>موضوع المراسلة</th>
                <th>المرسل إليه</th>
                <th>تاريخ الإضافة</th>
                <th>محتوى المراسلة</th>
                <th>المرفقات</th>
            </tr>
            
            <?php 
            if (!empty($correspondenceData)) {
                foreach ($correspondenceData as $correspondence) {
                    // تقييد عرض محتوى المراسلة إلى 30 كلمة فقط
                    $details = htmlspecialchars($correspondence['details']);
                    if (!empty($details)) {
                        $words = explode(' ', $details);
                        if (count($words) > 30) {
                            $details = implode(' ', array_slice($words, 0, 30)) . '...';
                        }
                    } else {
                        $details = "-";
                    }
                    
                    echo '<tr>
                        <td>'.htmlspecialchars($correspondence['subject']).'</td>
                        <td>'.htmlspecialchars($correspondence['recipient']).'</td>
                        <td>'.date("Y-m-d", strtotime($correspondence['correspondence_date'])).'</td>
                        <td>'.$details.'</td>
                        <td>'.htmlspecialchars($correspondence['attachments']).'</td>
                    </tr>';
                }
            } else {
                echo '<tr><td colspan="5" class="text-center">لا توجد مراسلات مسجلة</td></tr>';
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
                title: 'لائحة المراسلات',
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