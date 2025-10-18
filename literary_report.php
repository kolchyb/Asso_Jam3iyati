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
    
    // الحصول على إجمالي الاجتماعات حسب النوع
    $meetingsSql = "SELECT COUNT(*) AS count, md.meeting_type 
                   FROM meetings m
                   JOIN meeting_details md ON m.id = md.meeting_id
                   WHERE m.period_display = ? AND m.meeting_date BETWEEN ? AND ?
                   GROUP BY md.meeting_type
                   ORDER BY count DESC";
    $meetingsStmt = $pdo->prepare($meetingsSql);
    $meetingsStmt->execute([$periodName, $startDate, $endDate]);
    $meetingsData = $meetingsStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // الحصول على محاضر الاجتماعات مع جدول الأعمال ولائحة الحضور
    $minutesSql = "SELECT m.title, md.agenda, md.attendees_list
                  FROM meetings m
                  JOIN meeting_details md ON m.id = md.meeting_id
                  WHERE m.period_display = ? AND m.meeting_date BETWEEN ? AND ?
                  ORDER BY m.meeting_date DESC";
    $minutesStmt = $pdo->prepare($minutesSql);
    $minutesStmt->execute([$periodName, $startDate, $endDate]);
    $minutesData = $minutesStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // الحصول على الأنشطة خلال الفترة
    $activitiesSql = "SELECT al.activity_id, al.activity_name, al.activity_date, al.activity_supervisor, 
                      al.location, ad.target_group, ad.activity_description, ad.activity_goals AS activity_field
                     FROM activities_list al
                     LEFT JOIN activity_details ad ON al.activity_name = ad.activity_name AND al.association_id = ad.association_id
                     WHERE al.election_period_id = ? AND al.activity_date BETWEEN ? AND ?
                     ORDER BY al.activity_date DESC";
    $activitiesStmt = $pdo->prepare($activitiesSql);
    $activitiesStmt->execute([$electionPeriodId, $startDate, $endDate]);
    $activitiesData = $activitiesStmt->fetchAll(PDO::FETCH_ASSOC);
    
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
    <title>التقرير الأدبي للجمعية</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="التقرير الأدبي للجمعية">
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
            background-color: #ffffff;
            color: #007bff;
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
            التقرير الأدبي للجمعية
        </div>
        
        
        
        <!-- جدول اجتماعات الجمعية خلال هذه السنة -->
        <div class="section-title">
            عدد اجتماعات الجمعية خلال الفترة من <?php echo date("Y-m-d", strtotime($startDate)); ?> إلى <?php echo date("Y-m-d", strtotime($endDate)); ?>
        </div>
        
        <table class="table table-bordered">
            <tr>
                <th>نوع الاجتماع</th>
                <th>عدد الاجتماعات</th>
            </tr>
            <?php if (!empty($meetingsData)): ?>
                <?php foreach ($meetingsData as $meeting): ?>
                <tr>
                    <td><?php echo $meeting['meeting_type']; ?></td>
                    <td><?php echo $meeting['count']; ?></td>
                </tr>
                <?php endforeach; ?>
                
                <?php 
                // حساب إجمالي عدد الاجتماعات
                $totalMeetings = 0;
                foreach ($meetingsData as $meeting) {
                    $totalMeetings += $meeting['count'];
                }
                ?>
                <tr class="table-secondary">
                    <th>الإجمالي</th>
                    <th><?php echo $totalMeetings; ?></th>
                </tr>
            <?php else: ?>
                <tr><td colspan="2" class="text-center">لا توجد اجتماعات مسجلة للفترة المحددة</td></tr>
            <?php endif; ?>
        </table>
        
        <!--   اجتماعات الجمعية خلال هذه الفترة-->
        <div class="section-title">
            اجتماعات الجمعية خلال الفترة من  <?php echo date("Y-m-d", strtotime($startDate)); ?> إلى <?php echo date("Y-m-d", strtotime($endDate)); ?>
        </div>
        
        <table class="table table-bordered">
            <tr>
                <th>عنوان الاجتماع</th>
                <th>جدول أعمال الاجتماع</th>
                <th>لائحة الحضور</th>
            </tr>
            <?php if (!empty($minutesData)): ?>
                <?php foreach ($minutesData as $meeting): ?>
                <tr>
                    <td><?php echo $meeting['title']; ?></td>
                    <td><?php echo $meeting['agenda']; ?></td>
                    <td><?php echo $meeting['attendees_list']; ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3" class="text-center">لا توجد اجتماعات مسجلة للفترة المحددة</td></tr>
            <?php endif; ?>
        </table>
        
        <!-- جدول أنشطة الجمعية خلال هذه الفترة -->
        <div class="section-title">
            أنشطة الجمعية خلال الفترة من  <?php echo date("Y-m-d", strtotime($startDate)); ?> إلى <?php echo date("Y-m-d", strtotime($endDate)); ?>
        </div>
        
        <table class="table table-bordered">
            <tr>
                <th>اسم النشاط</th>
                <th>معلومات حول النشاط</th>
            </tr>
            <?php if (!empty($activitiesData)): ?>
                <?php foreach ($activitiesData as $activity): ?>
                <tr>
                    <td><?php echo $activity['activity_name']; ?></td>
                    <td>
                        <div><strong>رقم النشاط:</strong> <?php echo $activity['activity_id'] ?? 'غير متوفر'; ?></div>
                        <div><strong>تاريخ النشاط:</strong> <?php echo date("Y-m-d", strtotime($activity['activity_date'])); ?></div>
                        <div><strong>مجال النشاط:</strong> <?php echo $activity['activity_field'] ?? 'غير متوفر'; ?></div>
                        <div><strong>موضوع النشاط:</strong> <?php echo $activity['activity_description'] ?? 'غير متوفر'; ?></div>
                        <div><strong>المسؤول عن النشاط:</strong> <?php echo $activity['activity_supervisor'] ?? 'غير متوفر'; ?></div>
                        <div><strong>الفئة المستهدفة:</strong> <?php echo $activity['target_group'] ?? 'غير متوفر'; ?></div>
                        <div><strong>مكان النشاط:</strong> <?php echo $activity['location'] ?? 'غير متوفر'; ?></div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="2" class="text-center">لا توجد أنشطة مسجلة للفترة المحددة</td></tr>
            <?php endif; ?>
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
                title: 'التقرير الأدبي للجمعية',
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