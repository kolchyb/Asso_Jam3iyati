<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// التحقق من وجود معرف النشاط
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: activities_details.php");
    exit;
}

$detailsId = intval($_GET['id']);

try {
    // استعلام لجلب بيانات تفاصيل النشاط أولاً
    $detailsSql = "SELECT * FROM activity_details WHERE id = ?";
    $detailsStmt = $pdo->prepare($detailsSql);
    $detailsStmt->execute([$detailsId]);
    $detailsData = $detailsStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$detailsData) {
        echo "لم يتم العثور على تفاصيل النشاط المطلوب";
        exit;
    }
    
    // استعلام لجلب بيانات النشاط من جدول activities_list
    $activitySql = "SELECT al.*, ep.period_display  
                   FROM activities_list al
                   LEFT JOIN election_periods ep ON al.election_period_id = ep.id
                   WHERE al.association_id = ? AND al.activity_name = ? AND al.election_period_id = ?";
    $activityStmt = $pdo->prepare($activitySql);
    $activityStmt->execute([
        $detailsData['association_id'], 
        $detailsData['activity_name'], 
        $detailsData['election_period_id']
    ]);
    $activityData = $activityStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$activityData) {
        echo "لم يتم العثور على بيانات النشاط الأساسية";
        exit;
    }
    
    // الحصول على معلومات الجمعية من قاعدة البيانات
    $association_id = $detailsData['association_id'];
    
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
    <title>البطاقة التقنية للنشاط</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="البطاقة التقنية للنشاط">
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
        .activity-card {
            background-color: #f0f0f0;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .table {
            width: 100%; /* جعل الجدول بعرض كامل */
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            background-color: #d0e2f3; /* تغيير لون خلفية العناوين لتصبح أزرق فاتح */
            color: #333;
            width: 25%; /* تحديد عرض ثابت لخلايا العناوين */
            font-size: 14px; /* تصغير حجم خط العناوين */
            white-space: nowrap; /* منع التفاف النص */
            vertical-align: middle;
            font-weight: 600; /* تحسين وزن خط العناوين */
        }
        .table td {
            border: 1px solid #000;
            padding: 8px 15px;
            text-align: right;
            width: 75%; /* جعل خلايا البيانات تأخذ مساحة أكبر */
            vertical-align: middle;
        }
        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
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
            
            /* احتفاظ بلون خلفية العناوين */
            .table th {
                background-color: #d0e2f3 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* احتفاظ بلون عنوان التقرير */
            .report-title {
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
                <img src="/images/QR.gif" alt="رمز QR" class="qr-code">
            </div>
        </div>
        
        <!-- معلومات التاريخ -->
        <div class="date-info">
            <div>الفترة الانتدابية: <?php echo $activityData['period_display']; ?></div>
            <div>تاريخ وتوقيت إنجاز البطاقة التقنية: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام ادارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            بطاقة تقنية للنشاط: <?php echo htmlspecialchars($activityData['activity_name']); ?>
 
        </div>
        
        <!-- بيانات النشاط -->
        <table class="table table-bordered">
            <tr>
                <th>رقم النشاط</th>
                <td><?php echo htmlspecialchars($activityData['activity_id']); ?></td>
            </tr>
            <tr>
                <th>اسم النشاط</th>
                <td><?php echo htmlspecialchars($activityData['activity_name']); ?></td>
            </tr>
            <tr>
                <th>وصف النشاط</th>
                <td><?php echo isset($detailsData['activity_description']) ? htmlspecialchars($detailsData['activity_description']) : ''; ?></td>
            </tr>
            <tr>
                <th>المسؤول عن النشاط</th>
                <td><?php echo htmlspecialchars($activityData['activity_supervisor']); ?></td>
            </tr>
            <tr>
                <th>موضوع النشاط</th>
                <td><?php echo htmlspecialchars($activityData['activity_subject']); ?></td>
            </tr>
            <tr>
                <th>أهداف النشاط</th>
                <td><?php echo isset($detailsData['activity_goals']) ? htmlspecialchars($detailsData['activity_goals']) : ''; ?></td>
            </tr>
            <tr>
                <th>الفئة المستهدفة</th>
                <td><?php echo isset($detailsData['target_group']) ? htmlspecialchars($detailsData['target_group']) : ''; ?></td>
            </tr>
            <tr>
                <th>مكان النشاط</th>
                <td><?php echo htmlspecialchars($activityData['location']); ?></td>
            </tr>
            <tr>
                <th>تاريخ النشاط</th>
                <td><?php echo date("Y-m-d", strtotime($activityData['activity_date'])); ?></td>
            </tr>
            <tr>
                <th rowspan="2">وقت النشاط</th>
                <td>وقت البداية: <?php echo date("H:i", strtotime($activityData['start_time'])); ?></td>
            </tr>
            <tr>
                <td>وقت النهاية: <?php echo date("H:i", strtotime($activityData['end_time'])); ?></td>
            </tr>
            <tr>
                <th>عدد الحضور</th>
                <td><?php echo htmlspecialchars($activityData['attendance_count']); ?></td>
            </tr>
            <tr>
                <th>الشركاء</th>
                <td><?php echo isset($detailsData['partners']) ? htmlspecialchars($detailsData['partners']) : ''; ?></td>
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
                title: 'البطاقة التقنية للنشاط',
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