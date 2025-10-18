<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// بدء جلسة إذا لم تكن بدأت بالفعل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل الدخول
requireLogin();

// استلام معرف المراسلة
$correspondenceId = isset($_GET['id']) ? $_GET['id'] : null;

if (!$correspondenceId) {
    echo "خطأ: معرف المراسلة غير موجود";
    exit();
}

try {
    // الحصول على معرف الجمعية من الجلسة
    $associationId = $_SESSION['association_id'];
    
    // بناء استعلام SQL للبحث عن المراسلة المحددة
    $sql = "SELECT c.*, ep.period_display as election_period_name
            FROM correspondence c
            LEFT JOIN election_periods ep ON c.election_period_id = ep.id
            WHERE c.id = :correspondence_id AND c.association_id = :association_id";
    
    // إعداد وتنفيذ الاستعلام
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':correspondence_id' => $correspondenceId, 
        ':association_id' => $associationId
    ]);
    
    // جلب نتائج الاستعلام
    $correspondence = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$correspondence) {
        echo "خطأ: المراسلة غير موجودة أو ليس لديك صلاحية للوصول إليها";
        exit();
    }
    
    // الحصول على معلومات الجمعية من قاعدة البيانات
    $associationSql = "SELECT association_name, email, phone, logo, address FROM basicInformation WHERE association_id = :association_id";
    $associationStmt = $pdo->prepare($associationSql);
    $associationStmt->execute([':association_id' => $associationId]);
    $associationInfo = $associationStmt->fetch(PDO::FETCH_ASSOC);
    
    // تعيين القيم الافتراضية في حالة عدم وجود بيانات للجمعية
    if ($associationInfo) {
        $associationName = $associationInfo['association_name'];
        $userEmail = $associationInfo['email'];
        $userPhone = $associationInfo['phone'];
        $logoPath = $associationInfo['logo'];
        $associationAddress = $associationInfo['address'];
    } else {
        $associationName = "جمعيتي";
        $userEmail = "jam3iyati@gmail.com";
        $userPhone = "+212 - 767 579 153";
        $logoPath = "images/logo/default.png";
        $associationAddress = "المغرب";
    }
    
} catch (PDOException $e) {
    echo "حدث خطأ في استرجاع البيانات: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مراسلة</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="مراسلة">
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
            max-width: 800px; /* عرض أقل للمراسلة */
            margin: 20px auto;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 20px;
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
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
            justify-content: space-between;
            margin: 15px 0;
            text-align: center;
            font-size: 14px;
            padding: 0 50px;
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
            margin-top: auto;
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
        
        /* لون خلفية عنوان التقرير */
        .report-title {
            background-color: #c0c0c0;
            color: #d9001a;
        }
        
        /* تنسيق محتوى المراسلة */
        .correspondence-content {
            margin: 20px 0;
            line-height: 1.6;
        }
        
        .correspondence-field {
            margin-bottom: 15px;
        }
        
        .correspondence-label {
            font-weight: bold;
            color: #333;
            margin-left: 10px;
        }
        
        .correspondence-value {
            display: inline-block;
        }
        
        .correspondence-details {
            padding: 15px;
            margin-top: 10px;
            min-height: 150px;
            white-space: pre-line;
        }

        .correspondence-subject {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 30px;
            margin-top: 30px;
        }
        
        .message-header {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .message-intro {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .signature-area {
            margin-top: 30px;
            text-align: center;
        }
        
        /* إضافة عنصر مرن لملء المساحة بين المحتوى والتذييل */
        .flex-spacer {
            flex-grow: 1;
            min-height: 100px;
        }
        
        /* إعدادات الطباعة */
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
                display: flex !important;
                flex-direction: column;
                min-height: 100vh;
            }
            /* ضمان ظهور الألوان في الطباعة */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            /* احتفاظ بلون خلفية عنوان التقرير */
            .report-title {
                background-color: #c0c0c0 !important;
                color: #d9001a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* إضافة تصميم صفحة للطباعة */
            @page {
                size: A4 portrait; /* تعيين اتجاه الصفحة عمودي */
                margin: 1cm;
                counter-increment: page;
            }
            
            /* تثبيت محتوى الأسفل في أسفل الصفحة */
            .bottom-content {
                page-break-inside: avoid;
                break-inside: avoid;
            }
            
            /* تنسيق تذييل الصفحة عند الطباعة */
            .page-footer {
                margin-top: 15px;
                border-top: 1px solid #dee2e6;
                padding-top: 0.1cm;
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
            
            /* تأكد من الحفاظ على المحتوى السفلي معًا */
            .signature-area, .correspondence-field {
                break-inside: avoid;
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
        <div class="date-info">
            <div>الفترة الانتدابية: <?php echo htmlspecialchars($correspondence['election_period_name'] ?? '-'); ?></div>
            
            <div class="correspondence-field">
                    
                    <span class="correspondence-value">
                        <?php 
                        $location = htmlspecialchars($correspondence['location']);
                        $date = strtotime($correspondence['correspondence_date']);
                        
                        // تحويل التاريخ إلى الصيغة العربية
                        $months = [
                            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 
                            5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
                            9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
                        ];
                        
                        $day = date('j', $date);
                        $month = $months[intval(date('n', $date))];
                        $year = date('Y', $date);
                        
                        echo "{$location}، في {$day} {$month} {$year}";
                        ?>
                    </span>
                </div>
        </div>
        
        
        <div class="text-center">
            <h5>نظام إدارة جمعيتي</h5>
            <h5><?php echo $associationName; ?></h5>
        </div>
        
        <div class="text-right">
               
            </div>
        
        <!-- معلومات المراسلة -->
        <div class="row">
            
            
            <div class="col-md-6">
                <div class="correspondence-field">
                    <span class="correspondence-label">من:</span>
                    <span class="correspondence-value"><?php echo htmlspecialchars($correspondence['sender']); ?></span>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="text-center">
                <div class="correspondence-field">
                    <span class="correspondence-label">الى:</span>
                    <span class="correspondence-value"><?php echo htmlspecialchars($correspondence['recipient']); ?></span>
                </div>
            </div>
            <div class="col-md-6 text-left">
                <div class="correspondence-subject">
                    الموضوع : <?php echo htmlspecialchars($correspondence['subject']); ?>
                </div>
            </div>
        </div>
        <div class="message-intro">
            سلام تام بوجود مولانا الإمام
        </div>
        
        <div class="message-content">
        <span class="correspondence-details-label">وبعد، </span>
            <div class="correspondence-details" style="width: 100%; height: auto; min-height: 100px; overflow: auto;">
                <?php echo nl2br(htmlspecialchars($correspondence['details'])); ?>
            </div>
        </div>
        
        <!-- عنصر مرن لدفع المحتوى السفلي للأسفل -->
        <div class="flex-spacer"></div>
        
        <!-- محتوى أسفل الصفحة -->
        <div class="bottom-content">
            <?php if (!empty($correspondence['attachments'])): ?>
            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="correspondence-field">
                        <span class="correspondence-label">المرفقات:</span>
                        <span class="correspondence-value"><?php echo htmlspecialchars($correspondence['attachments']); ?></span>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="signature-area mt-3">
                <div>إمضاء رئيس الجمعية</div>
                <div class="mt-3">
                    <hr style="width: 200px; margin: 0 auto; border-top: 1px solid #000;">
                </div>
            </div>
             <!-- مساحة فارغة قبل التذييل لمنع التداخل -->
        <div class="footer-spacer"></div>
        <div style="margin-top: 10px; clear: both;"></div>
            <!-- باركود ورقم الصفحة في الأسفل -->
            <div class="d-flex justify-content-between align-items-center mt-3 page-footer">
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