<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// بدء جلسة إذا لم تكن بدأت بالفعل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// منع التخزين المؤقت للصفحة
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");


// التحقق من تسجيل الدخول
requireLogin();

// التحقق من وجود معرف العضو في الطلب
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("يرجى تحديد العضو");
}

$member_id = intval($_GET['id']);

try {
    // الحصول على معلومات الجمعية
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
    
    // الحصول على معلومات العضو المحدد
    $memberSql = "
        SELECT id, image, full_name, id_card, phone, email, address, education_level, position, profession, period_display
        FROM offices
        WHERE id = ? AND association_id = ?";
    
    $memberStmt = $pdo->prepare($memberSql);
    $memberStmt->execute([$member_id, $association_id]);
    $memberData = $memberStmt->fetch(PDO::FETCH_ASSOC);
    
    // التحقق من وجود العضو
    if (!$memberData) {
        die("العضو غير موجود أو لا تملك صلاحية الوصول إليه");
    }
    
    // تحويل مسار الصورة إلى المسار الكامل
    $memberImage = !empty($memberData['image']) ? $memberData['image'] : "assets/images/user-placeholder.png";
    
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
    <title>استمارة العضوية</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="استمارة عضوية الجمعية">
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
            max-width: 800px;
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
            vertical-align: middle;
        }
        .table td {
            border: 1px solid #000;
            padding: 8px 15px;
            text-align: right;
            vertical-align: middle;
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

        /* نمط صورة العضو */
        .member-photo {
            width: 120px;
            height: 150px;
            border: 1px solid #000;
            object-fit: cover;
        }

        /* نمط النموذج */
        .form-field {
            border-bottom: 1px dotted #000;
            padding: 3px 0;
            min-height: 25px;
            display: inline-block;
            width: 100%;
            text-align: center;
        }

        /* نمط التوقيع */
        .signature-section {
            display: flex;
            justify-content: space-around;
            margin-top: 30px;
        }
        .signature-box {
            border-top: 1px solid #000;
            width: 150px;
            text-align: center;
            padding-top: 5px;
        }

        /* تنسيق للطباعة */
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
            /* تحسين عرض الجداول عند الطباعة */
            table {
                page-break-inside: avoid;
            }
            
            /* الحفاظ على مجموعات العناصر المرتبطة معًا */
            .section-title, table {
                page-break-before: auto;
                page-break-after: avoid;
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
            <!-- بيانات الجمعية -->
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
            <div>الفترة الانتدابية: <?php echo $memberData['period_display']; ?></div>
            
            <div>تاريخ وتوقيت الطباعة: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام إدارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            استمارة العضوية
        </div>
        
        <!-- بيانات العضو -->
        <table class="table table-bordered mb-4">
            <tr>
                <th style="width: 30%;">الاسم الكامل:</th>
                <td style="width: 50%;"><?php echo $memberData['full_name']; ?></td>
                <td rowspan="5" style="width: 20%; text-align: center; vertical-align: middle;">
                    <div class="text-center">
                        <img src="<?php echo $memberImage; ?>" alt="صورة العضو" class="member-photo">
                    </div>
                </td>
            </tr>
            <tr>
                <th>رقم بطاقة التعريف الوطنية:</th>
                <td><?php echo $memberData['id_card']; ?></td>
            </tr>
            <tr>
                <th>الصفة:</th>
                <td><?php echo $memberData['position']; ?></td>
            </tr>
            <tr>
                <th>الهاتف:</th>
                <td><?php echo $memberData['phone']; ?></td>
            </tr>
            <tr>
                <th>البريد الإلكتروني:</th>
                <td><?php echo $memberData['email']; ?></td>
            </tr>
            <tr>
                <th>العنوان:</th>
                <td colspan="2"><?php echo $memberData['address']; ?></td>
            </tr>
            <tr>
                <th>المستوى الدراسي:</th>
                <td colspan="2"><?php echo $memberData['education_level']; ?></td>
            </tr>
            <tr>
                <th>المهنة:</th>
                <td colspan="2"><?php echo $memberData['profession']; ?></td>
            </tr>
        </table>
        
        <!-- قسم التعهد -->
        <p style="text-align: right; margin-top: 20px;">
            <strong style="color: #d9001a;">أقر أنا الموقع أسفله، <?php echo $memberData['full_name']; ?></strong>، بصحة جميع المعلومات الواردة في هذا الطلب،
            وأتعهد بالالتزام بالقانون الأساسي للجمعية والنظام الداخلي. كما أتعهد باحترام قيم العمل الجمعوي ونشاط الجمعية.
        </p>
        
        <!-- قسم التوقيعات -->
        <div class="signature-section">
            <div class="signature-box">
                توقيع العضو:
            </div>
            <div class="signature-box">
                توقيع رئيس الجمعية:
            </div>
        </div>
        
        <!-- مساحة فارغة قبل التذييل لمنع التداخل -->
        <div class="footer-spacer"></div>
        <div style="margin-top: 40px; clear: both;"></div>
        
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
                title: 'استمارة العضوية',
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