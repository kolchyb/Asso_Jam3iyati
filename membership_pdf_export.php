<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// بدء جلسة إذا لم تكن بدأت بالفعل
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل الدخول
requireLogin();

// استلام البيانات من النموذج
$status = isset($_POST['status']) ? $_POST['status'] : 'all';
$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
$endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';

try {
    // الحصول على معرف الجمعية من الجلسة
    $associationId = $_SESSION['association_id'];
    
    // بناء استعلام SQL للبحث عن استمارات الانخراط
    $sql = "SELECT id, full_name, submission_date, address, occupation, education_level, phone, email, status 
            FROM membership_forms 
            WHERE association_id = :association_id";
    
    // إضافة فلترة حسب حالة الطلب إذا تم تحديدها
    $params = [':association_id' => $associationId];
    
    if ($status !== 'all') {
        $sql .= " AND status = :status";
        $params[':status'] = $status;
    }
    
    // إضافة فلترة حسب نطاق التاريخ إذا تم تحديده
    if (!empty($startDate) && !empty($endDate)) {
        $sql .= " AND submission_date BETWEEN :start_date AND :end_date";
        $params[':start_date'] = $startDate;
        $params[':end_date'] = $endDate;
    }
    
    // ترتيب النتائج حسب تاريخ التقديم تنازلياً
    $sql .= " ORDER BY submission_date DESC";
    
    // إعداد وتنفيذ الاستعلام
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    // جلب نتائج الاستعلام
    $membershipForms = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // حساب عدد استمارات الانخراط المستوفية للشروط
    $formCount = count($membershipForms);
    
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
    <title>لائحة استمارات الانخراط بالجمعية</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="لائحة استمارات الانخراط بالجمعية">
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
            max-width: 1200px; /* زيادة العرض للتناسب مع الصفحة الأفقية */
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
        
        /* لون خلفية عنوان التقرير */
        .report-title {
            background-color: #c0c0c0;
            color: #d9001a;
        }
        
        /* تنسيق جدول الاستمارات */
        .forms-table th {
            background-color: #f0f0f0;
            text-align: center;
            vertical-align: middle;
            font-size: 14px;
            padding: 6px;
        }
        
        .forms-table td {
            font-size: 14px;
            padding: 6px 8px;
            vertical-align: middle;
        }
        
        /* تعديل عرض الأعمدة */
        .forms-table .col-name { width: 18%; }
        .forms-table .col-date { width: 9%; }
        .forms-table .col-address { width: 15%; }
        .forms-table .col-occupation { width: 10%; }
        .forms-table .col-education { width: 10%; }
        .forms-table .col-phone { width: 10%; }
        .forms-table .col-email { width: 18%; }
        .forms-table .col-status { width: 10%; }
        
        /* تنسيق ملخص العدد الإجمالي */
        .total-forms-count {
            background-color: #ffff00;
            font-weight: bold;
            text-align: center;
            border: 1px solid #000;
            padding: 10px;
            width: 300px;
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
            
            .section-title, table {
                page-break-before: auto;
                page-break-after: avoid;
            }
            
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
            
            /* احتفاظ بلون خلفية عنوان التقرير */
            .report-title {
                background-color: #c0c0c0 !important;
                color: #d9001a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* احتفاظ بلون خلفية ملخص العدد الإجمالي */
            .total-forms-count {
                background-color: #ffff00 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* إضافة تصميم صفحة للطباعة */
            @page {
                size: A4 landscape; /* تعيين اتجاه الصفحة أفقي */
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
        <div class="date-info-right">
            <div>تاريخ وتوقيت إنجاز التقرير: <?php echo date("Y-m-d H:i:s"); ?></div>
            <?php if (!empty($startDate) && !empty($endDate)): ?>
            <div>الفترة: من <?php echo date("Y-m-d", strtotime($startDate)); ?> إلى <?php echo date("Y-m-d", strtotime($endDate)); ?></div>
            <?php endif; ?>
            <?php if ($status !== 'all'): ?>
            <div>حالة الطلب: <?php echo htmlspecialchars($status); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="text-center">
            <h3>نظام إدارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            لائحة استمارات الانخراط بالجمعية
        </div>
        
        <!-- جدول استمارات الانخراط -->
        <table class="table table-bordered forms-table">
            <thead>
                <tr>
                    <th class="col-name">الاسم الكامل</th>
                    <th class="col-date">تاريخ التقديم</th>
                    <th class="col-address">عنوان السكن</th>
                    <th class="col-occupation">المهنة</th>
                    <th class="col-education">المستوى الدراسي</th>
                    <th class="col-phone">الهاتف</th>
                    <th class="col-email">البريد الإلكتروني</th>
                    <th class="col-status">حالة الطلب</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($membershipForms) > 0): ?>
                    <?php foreach ($membershipForms as $form): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($form['full_name']); ?></td>
                        <td><?php echo date("Y-m-d", strtotime($form['submission_date'])); ?></td>
                        <td><?php echo htmlspecialchars($form['address']); ?></td>
                        <td><?php echo htmlspecialchars($form['occupation']); ?></td>
                        <td><?php echo htmlspecialchars($form['education_level']); ?></td>
                        <td><?php echo htmlspecialchars($form['phone']); ?></td>
                        <td><?php echo htmlspecialchars($form['email'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($form['status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">لا توجد استمارات انخراط مسجلة تطابق معايير البحث</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- ملخص عدد الاستمارات -->
        <div class="d-flex justify-content-end mb-4">
            <div class="total-forms-count">
                عدد استمارات الانخراط خلال هذه الفترة: <?php echo $formCount; ?>
            </div>
        </div>
        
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