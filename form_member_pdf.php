<?php
// تضمين ملف الإعدادات
require_once 'config.php';

// منع التخزين المؤقت للصفحة بشكل كامل
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // تاريخ في الماضي

// التحقق من وجود معرف المنخرط
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "معرف المنخرط غير صالح.";
    exit;
}

$memberId = intval($_GET['id']);

try {
    // الحصول على معرف الجمعية من الجلسة أو استخدام قيمة افتراضية للاختبار
    $associationId = isset($_SESSION['association_id']) ? $_SESSION['association_id'] : 1;

    // استعلام لجلب بيانات المنخرط
    $sql = "SELECT * FROM membership_forms WHERE id = ? AND association_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$memberId, $associationId]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$member) {
        echo "لم يتم العثور على بيانات المنخرط.";
        exit;
    }

    // الحصول على معلومات الجمعية من قاعدة البيانات
    $associationSql = "SELECT association_name, email, phone, logo, address FROM basicInformation WHERE association_id = ?";
    $associationStmt = $pdo->prepare($associationSql);
    $associationStmt->execute([$associationId]);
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
    <!-- منع التخزين المؤقت للصفحة -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>استمارة الانخراط</title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="استمارة الانخراط">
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
        
        /* تنسيق مخصص لبيانات المنخرط */
        .member-info-section {
            margin: 20px 0;
            border: 1px solid #dee2e6;
            padding: 15px;
            border-radius: 5px;
            background-color: #f8f9fa;
        }
        
        .member-info-row {
            margin-bottom: 10px;
            display: flex;
        }
        
        .member-info-label {
            font-weight: bold;
            width: 150px;
            min-width: 150px;
        }
        
        .member-info-value {
            flex: 1;
        }
        
        .member-signature {
            margin-top: 30px;
            border-top: 1px dashed #000;
            padding-top: 10px;
            text-align: center;
        }
        
        .signature-box {
            border: 1px solid #000;
            height: 80px;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        
        .registration-info {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #dee2e6;
            background-color: #f0f0f0;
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
            <div>تاريخ طلب الانخراط: <?php echo date("Y-m-d", strtotime($member['submission_date'])); ?></div>
            <div>تاريخ وتوقيت طباعة الاستمارة: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام ادارة جمعيتي</h3>
            <h3><?php echo $associationName; ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
            استمارة طلب الانخراط بالجمعيــة
        </div>
        
        <!-- معلومات المنخرط الشخصية -->
        <div class="member-info-section">
            <div class="text-right mb-3">
                <h4>أنا الموقع اسمه :</h4>
            </div>
            
            <div class="row"> <!-- First main row -->
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">الاسم الكامل:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['full_name']); ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">رقم البطاقة الوطنية:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['id_number']); ?></div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">الجنس:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['gender']); ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">تاريخ الازدياد:</div>
                        <div class="member-info-value"><?php echo date("Y-m-d", strtotime($member['birth_date'])); ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">مكان الازدياد:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['birth_place']); ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">الحالة العائلية:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['marital_status']); ?></div>
                    </div>
                </div>
                 <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">الجنسية:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['nationality']); ?></div>
                    </div>
                </div>
            </div> <!-- End of first main row -->

            <div class="row mt-3"> <!-- Second main row -->
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">المهنة:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['occupation']); ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">المستوى الدراسي:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['education_level']); ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">عنوان السكن:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['address']); ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">الهاتف:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['phone']); ?></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="member-info-row">
                        <div class="member-info-label">البريد الإلكتروني:</div>
                        <div class="member-info-value"><?php echo !empty($member['email']) ? htmlspecialchars($member['email']) : '-'; ?></div>
                    </div>
                </div>
                <?php if (!empty($member['additional_notes'])): ?>
                <div class="col-md-12"> <!-- Make notes span full width -->
                    <div class="member-info-row">
                        <div class="member-info-label">ملاحظات إضافية:</div>
                        <div class="member-info-value"><?php echo htmlspecialchars($member['additional_notes']); ?></div>
                    </div>
                </div>
                <?php endif; ?>
            </div> <!-- End of second main row -->
        </div>
        
        <div class="text-center mt-3 mb-3">
            <p>يشرفني أن أتقدم بطلب الانخراط في جمعيتكم وذلك بعد الاطلاع على قانونها الأساسي وقوانينها الداخلية والتزم بأهداف الجمعية وتلبية وتنفيذ القرارات وبأداء واجبات الانخراط</p>
        </div>
        
        <div class="row">
            <div class="col-6">
                <div class="member-signature">
                    <p>توقيع رئيس الجمعية</p>
                    <div class="signature-box"></div>
                </div>
            </div>
            <div class="col-6">
                <div class="member-signature">
                    <p>توقيع المنخرط</p>
                    <div class="signature-box"></div>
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

    <!-- تضمين Bootstrap و jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // منع التخزين المؤقت للصفحة
        document.addEventListener('DOMContentLoaded', function() {
            // إعادة تحميل الصفحة عند الرجوع إليها
            if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
                window.location.reload(true);
            }
            
            // إضافة معلمة عشوائية لجميع الروابط في الصفحة
            document.querySelectorAll('a').forEach(function(link) {
                if (link.href && link.href.indexOf('#') === -1) {
                    link.href = link.href + (link.href.indexOf('?') === -1 ? '?' : '&') + 'nocache=' + new Date().getTime();
                }
            });
        });

        // تحسين وظيفة الطباعة
        function printReport() {
            // تعيين خيارات الطباعة
            const printOptions = {
                title: 'استمارة الانخراط',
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