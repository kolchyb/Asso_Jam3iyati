<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// التحقق من وجود معرف تفاصيل الاجتماع
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "معرف تفاصيل الاجتماع غير صالح.";
    exit;
}

$detailsId = intval($_GET['id']);

try {
    // الحصول على معلومات المستخدم والجمعية
    $association_id = $_SESSION['association_id'] ?? 1;
    
    // الحصول على معلومات الجمعية من قاعدة البيانات
    $associationSql = "SELECT association_name, email, phone, logo, address FROM basicInformation WHERE association_id = ?";
    $associationStmt = $pdo->prepare($associationSql);
    $associationStmt->execute([$association_id]);
    $associationInfo = $associationStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($associationInfo) {
        $associationName = $associationInfo['association_name'];
        $userEmail = $associationInfo['email'];
        $userPhone = $associationInfo['phone'];
        $logoPath = $associationInfo['logo'];
        $associationAddress = $associationInfo['address'];
    } else {
        // استخدام قيم افتراضية في حالة عدم وجود بيانات
        $associationName = "جمعيتي";
        $userEmail = "jam3iyati@gmail.com";
        $userPhone = "+212 - 767 579 153";
        $logoPath = "assets/images/logo.png";
        $associationAddress = "المغرب";
    }

    // الحصول على معلومات تفاصيل الاجتماع
    $meetingDetailsSql = "SELECT md.*, m.meeting_date, m.location, m.scheduled_time, 
                          m.start_time, m.end_time, m.attendees_count, m.absentees_count, 
                          m.guests_count, m.period_display
                          FROM meeting_details md
                          JOIN meetings m ON md.meeting_id = m.id
                          WHERE md.id = ? AND m.association_id = ?";
    $meetingDetailsStmt = $pdo->prepare($meetingDetailsSql);
    $meetingDetailsStmt->execute([$detailsId, $association_id]);
    
    $meetingDetails = $meetingDetailsStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$meetingDetails) {
        echo "لم يتم العثور على تفاصيل الاجتماع.";
        exit;
    }

    
    // تنسيق التاريخ والأوقات
    $formattedDate = date("Y-m-d", strtotime($meetingDetails['meeting_date']));
    $formattedScheduledTime = date("H:i", strtotime($meetingDetails['scheduled_time']));
    $formattedStartTime = date("H:i", strtotime($meetingDetails['start_time']));
    $formattedEndTime = date("H:i", strtotime($meetingDetails['end_time']));
    
} catch(PDOException $e) {
    echo "حدث خطأ في استرجاع البيانات: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>محضر الاجتماع</title>
    <link rel="stylesheet" href="styles/meeting_minutes.css">
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="محضر اجتماع الجمعية">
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
        .meeting-info {
            margin: 20px 0;
        }
        .meeting-info-row {
            display: flex;
            margin-bottom: 10px;
        }
        .meeting-info-label {
            min-width: 150px;
            font-weight: bold;
        }
        .meeting-info-value {
            flex-grow: 1;
        }
        .content-section {
            margin: 30px 0;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            background-color: #f8f9fa;
        }
        .content-section h4 {
            color: #d9001a;
            margin-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 5px;
        }
        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
            border-collapse: collapse;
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
            /* احتفاظ بلون عنوان التقرير */
            .report-title, .section-title {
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
    <div class="container">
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
                    <div><?php echo htmlspecialchars($associationName); ?></div>
                    <div><?php echo htmlspecialchars($userEmail); ?></div>
                    <div><?php echo htmlspecialchars($userPhone); ?></div>
                    <div><?php echo htmlspecialchars($associationAddress); ?></div>
                </div>
                
                <!-- شعار المنظمة -->
                <div>
                    <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="شعار الجمعية" class="organization-logo">
                </div>
                
                <!-- رمز QR -->
                <div>
                    <img src="/images/QR.gif" alt="رمز QR" class="qr-code">
                </div>
            </div>
            <!-- معلومات التاريخ -->
            <div class="date-info">
                <div>الفترة الانتدابية: <?php echo htmlspecialchars($meetingDetails['period_display']); ?></div>
                
                <div>تاريخ وتوقيت إنجاز المحضر: <?php echo date("Y-m-d H:i:s"); ?></div>
            </div>
            <div class="text-center">
                <h3>نظام ادارة جمعيتي</h3>
                <h3><?php echo htmlspecialchars($associationName); ?></h3>
            </div>
            
            <!-- عنوان التقرير -->
            <div class="report-title">
                محضر الاجتماع
               
            </div>

            <div class="meeting-info">
                <div class="row">
                    <div class="col-md-6">
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">رقم الاجتماع:</div>
                            <div class="meeting-info-value"><?php echo $meetingDetails['meeting_id']; ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">عنوان الاجتماع:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['meeting_title']); ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">تاريخ الاجتماع:</div>
                            <div class="meeting-info-value"><?php echo $formattedDate; ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">الفئة المستهدفة:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['target_group']); ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">عدد الضيوف:</div>
                            <div class="meeting-info-value"><?php echo $meetingDetails['guests_count']; ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">ساعة البداية:</div>
                            <div class="meeting-info-value"><?php echo $formattedStartTime; ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">جدول الاعمال:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['agenda']); ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">التوصيات والقرارات:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['decisions_recommendations']); ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">لائحة الحضور:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['attendees_list']); ?></div>
                        </div>
                        
                    </div>
                    <div class="col-md-6">
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">نوع الاجتماع:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['meeting_type']); ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">مكان الاجتماع:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['location']); ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">الساعة المقررة:</div>
                            <div class="meeting-info-value"><?php echo $formattedScheduledTime; ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">عدد الحاضرين:</div>
                            <div class="meeting-info-value"><?php echo $meetingDetails['attendees_count']; ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">عدد الغائبين:</div>
                            <div class="meeting-info-value"><?php echo $meetingDetails['absentees_count']; ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">ساعة النهاية:</div>
                            <div class="meeting-info-value"><?php echo $formattedEndTime; ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">دراسة جدول الأعمال:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['agenda_study']); ?></div>
                        </div>
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">أهداف الاجتماع:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['meeting_objectives']); ?></div>
                        </div>
                        
                        <div class="meeting-info-row">
                            <div class="meeting-info-label">لائحة الضيوف:</div>
                            <div class="meeting-info-value"><?php echo htmlspecialchars($meetingDetails['guests_list']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            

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
    </div>

    <!-- تضمين Bootstrap و jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
         // تحسين وظيفة الطباعة
         function printReport() {
            // تعيين خيارات الطباعة
            const printOptions = {
                title: 'محضر الاجتماع',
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