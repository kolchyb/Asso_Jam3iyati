<?php
// أضف هذا في بداية الملف للتحقق من وجود OPCache وتفريغه
if (function_exists('opcache_reset')) {
    opcache_reset();
}

// ضع هذا في بداية الملف
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // تاريخ في الماضي

// إضافة قيمة عشوائية لفرض تحديث الصفحة
$randomValue = rand();

// منع التخزين المؤقت للصفحة
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// تضمين ملف الإعدادات
require_once 'config.php';

// بدء جلسة إذا لم تكن بدأت بالفعل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل الدخول
require_once 'config.php';
requireLogin();

try {
    // الحصول على معلومات الجمعية من قاعدة البيانات
    $association_id = $_SESSION['association_id']; // استخدام معرف الجمعية من الجلسة
    
    // استعلام للحصول على المعلومات الأساسية
    $basicInfoSql = "SELECT * FROM basicInformation WHERE association_id = ?";
    $basicInfoStmt = $pdo->prepare($basicInfoSql);
    $basicInfoStmt->execute([$association_id]);
    $basicInfo = $basicInfoStmt->fetch(PDO::FETCH_ASSOC);
    
    // استخدام قيم افتراضية في حالة عدم وجود بيانات
    $associationName = $basicInfo ? $basicInfo['association_name'] : "جمعيتي";
    $foundingDate = $basicInfo ? $basicInfo['founding_date'] : "";
    $userEmail = $basicInfo ? $basicInfo['email'] : "jam3iyati@gmail.com";
    $userPhone = $basicInfo ? $basicInfo['phone'] : "+212 - 767 579 153";
    $logoPath = $basicInfo ? $basicInfo['logo'] : "assets/images/logo.png";
    $associationAddress = $basicInfo ? $basicInfo['address'] : "المغرب";
    $headquarters = $basicInfo ? $basicInfo['headquarters'] : "";
    $website = $basicInfo ? $basicInfo['website'] : "";
    
    // استعلام للحصول على المعلومات الإضافية
    $associnfoSql = "SELECT * FROM associnformation WHERE association_id = ?";
    $associnfoStmt = $pdo->prepare($associnfoSql);
    $associnfoStmt->execute([$association_id]);
    $associnfo = $associnfoStmt->fetch(PDO::FETCH_ASSOC);
    
    // استخدام قيم افتراضية في حالة عدم وجود بيانات
    $associationType = $associnfo ? $associnfo['association_type'] : "";
    $publicBenefit = $associnfo ? $associnfo['public_benefit'] : "";
    $nationalCamping = $associnfo ? $associnfo['national_camping'] : "";
    $lastGeneralAssembly = $associnfo ? $associnfo['last_general_assembly'] : "";
    $officeValidity = $associnfo ? $associnfo['office_validity'] : "";
    $bankAccount = $associnfo ? $associnfo['bank_account'] : "";
    $cnssNumber = $associnfo ? $associnfo['cnss_number'] : "";
    $taxId = $associnfo ? $associnfo['tax_id'] : "";
    $approvalNumber = $associnfo ? $associnfo['approval_number'] : "";
    $approvalDate = $associnfo ? $associnfo['approval_date'] : "";
    
    // استعلام للحصول على أهداف الجمعية
    $objectivesSql = "SELECT * FROM objectifs WHERE association_id = ?";
    $objectivesStmt = $pdo->prepare($objectivesSql);
    $objectivesStmt->execute([$association_id]);
    $objectivesData = $objectivesStmt->fetch(PDO::FETCH_ASSOC);
    
    // استخدام قيم افتراضية في حالة عدم وجود بيانات
    $introduction = $objectivesData ? $objectivesData['introduction'] : "";
    $objectives = $objectivesData ? $objectivesData['objectives'] : "";
    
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
    <title>معلومات الجمعية</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="معلومات الجمعية">
    <link href="style.css?v=<?php echo time(); ?>" rel="stylesheet">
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
            background-color: #a6e9a6;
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
        
        /* تنسيق بطاقة معلومات الجمعية */
        .association-info-card {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .association-logo {
            width: 120px;
            height: 120px;
            border: 1px solid #ddd;
            margin: 0 auto 10px;
            display: block;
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
            
            .section-title {
                background-color: #a6e9a6 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
    <script src="script.js?v=<?php echo time(); ?>"></script>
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
            
            <div>تاريخ وتوقيت إنجاز التقرير: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام إدارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            المعلومات الأساسية
        </div>
        
        <!-- بطاقة معلومات الجمعية -->
        <div class="row mb-4">
            <div class="col-md-4 text-center">
                <img src="<?php echo $logoPath; ?>" alt="شعار الجمعية" class="association-logo">
                <h5>شعار الجمعية</h5>
            </div>
            <div class="col-md-8">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th style="width: 30%;">اسم الجمعية:</th>
                        <td><?php echo $associationName; ?></td>
                    </tr>
                    <tr>
                        <th>تاريخ التأسيس:</th>
                        <td><?php echo $foundingDate ? date("Y-m-d", strtotime($foundingDate)) : "-"; ?></td>
                    </tr>
                    <tr>
                        <th>الهاتف:</th>
                        <td><?php echo $userPhone; ?></td>
                    </tr>
                    <tr>
                        <th>البريد الإلكتروني:</th>
                        <td><?php echo $userEmail; ?></td>
                    </tr>
                    <tr>
                        <th>العنوان:</th>
                        <td><?php echo $associationAddress; ?></td>
                    </tr>
                    <tr>
                        <th>المقر:</th>
                        <td><?php echo $headquarters; ?></td>
                    </tr>
                    <tr>
                        <th>الموقع الإلكتروني:</th>
                        <td><?php echo $website; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- المعلومات الإدارية -->
        <div class="section-title">
            المعلومات حول الجمعية
        </div>
        
        <div class="row mb-4">
            <div class="col-md-12">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th style="width: 40%;">فئة الجمعية:</th>
                        <td><?php echo $associationType ?: "-"; ?></td>
                    </tr>
                    <tr>
                        <th>صفة المنفعة العامة:</th>
                        <td><?php echo $publicBenefit ?: "-"; ?></td>
                    </tr>
                    <tr>
                        <th>الإنتماء إلى الجامعة الوطنية للتخييم:</th>
                        <td><?php echo $nationalCamping ?: "-"; ?></td>
                    </tr>
                    <tr>
                        <th>آخر جمع عام:</th>
                        <td><?php echo $lastGeneralAssembly ? date("Y-m-d", strtotime($lastGeneralAssembly)) : "-"; ?></td>
                    </tr>
                    <tr>
                        <th>صلاحية المكتب:</th>
                        <td><?php echo $officeValidity ?: "-"; ?></td>
                    </tr>
                    <tr>
                        <th>رقم الحساب البنكي (RIB):</th>
                        <td><?php echo $bankAccount ?: "-"; ?></td>
                    </tr>
                    <tr>
                        <th>رقم الإنخراط في ص.و.ض.ج (C.N.S.S):</th>
                        <td><?php echo $cnssNumber ?: "-"; ?></td>
                    </tr>
                    <tr>
                        <th>التعريف الضريبي:</th>
                        <td><?php echo $taxId ?: "-"; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- معلومات الإعتماد -->
        <div class="section-title">
            إعتماد وزارة الشباب والثقافة والتواصل
        </div>
        
        <div class="row mb-4">
            <div class="col-md-12">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th style="width: 40%;">الرقم:</th>
                        <td><?php echo $approvalNumber ?: "-"; ?></td>
                    </tr>
                    <tr>
                        <th>التاريخ:</th>
                        <td><?php echo $approvalDate ? date("Y-m-d", strtotime($approvalDate)) : "-"; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- جدول الجموع العامة -->
        <div class="section-title">
            قائمة الجموع العامة
        </div>
        
        <table class="table table-bordered mb-4">
            <tr>
                <th>نوع الجمع العام</th>
                <th>تاريخ الإنعقاد</th>
                <th>مكان الإنعقاد</th>
                <th>موضوع الجمع العام</th>
            </tr>
            <tr>
                <td colspan="4" class="text-center">لا توجد بيانات متاحة</td>
            </tr>
        </table>
        
        <!-- تقديم وأهداف الجمعية -->
        <div class="section-title">
            تقديم الجمعية
        </div>
        
        <div class="mb-4">
            <p><?php echo nl2br($introduction) ?: "لا يوجد تقديم متاح"; ?></p>
        </div>
        
        <div class="section-title">
            أهداف الجمعية
        </div>
        
        <div class="mb-4">
            <p><?php echo nl2br($objectives) ?: "لا توجد أهداف متاحة"; ?></p>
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

    <!-- تضمين Bootstrap و jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // تحسين وظيفة الطباعة
        function printReport() {
            // تعيين خيارات الطباعة
            const printOptions = {
                title: 'معلومات الجمعية',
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