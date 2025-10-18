<?php
// Start the session
session_start();

// Check if user is logged in
requireLogin();

// Check if period parameter is provided
if (!isset($_GET['period'])) {
    die('يرجى تحديد الفترة الانتدابية');
}

$period = $_GET['period'];

// Include database connection
require_once 'config.php';

// Function to get association details
function getAssociationDetails($pdo, $associationId) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM basicInformation WHERE association_id = :id");
        $stmt->execute(['id' => $associationId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching association details: " . $e->getMessage());
        return null;
    }
}

// Function to fetch office members for the specified period
function getOfficeMembers($pdo, $associationId, $period) {
    try {
        $sql = "SELECT * FROM offices 
                WHERE association_id = :association_id 
                AND period_display = :period
                ORDER BY 
                    CASE 
                        WHEN position = 'الرئيس' THEN 1
                        WHEN position = 'نائب الرئيس' THEN 2
                        WHEN position = 'الكاتب العام' THEN 3
                        WHEN position = 'نائب الكاتب' THEN 4
                        WHEN position = 'أمين المال' THEN 5
                        WHEN position = 'نائب أمين المال' THEN 6
                        WHEN position = 'مستشار' THEN 7
                        ELSE 8
                    END";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'association_id' => $associationId,
            'period' => $period
        ]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching office members: " . $e->getMessage());
        return [];
    }
}

// Function to create a color-coded position badge
function getPositionBadge($position) {
    $badgeClass = '';
    
    switch($position) {
        case 'الرئيس':
            $badgeClass = 'bg-danger';
            break;
        case 'نائب الرئيس':
            $badgeClass = 'bg-warning text-dark';
            break;
        case 'الكاتب العام':
            $badgeClass = 'bg-primary';
            break;
        case 'نائب الكاتب':
            $badgeClass = 'bg-info text-dark';
            break;
        case 'أمين المال':
            $badgeClass = 'bg-success';
            break;
        case 'نائب أمين المال':
            $badgeClass = 'bg-success text-white';
            break;
        case 'مستشار':
            $badgeClass = 'bg-secondary';
            break;
        default:
            $badgeClass = 'bg-light text-dark';
    }
    
    return '<span class="badge ' . $badgeClass . '">' . $position . '</span>';
}

// Get the association details
$associationId = $_SESSION['association_id'];
$association = getAssociationDetails($pdo, $associationId);

if (!$association) {
    die('خطأ في الوصول إلى بيانات الجمعية');
}

// Get office members for the specified period
$members = getOfficeMembers($pdo, $associationId, $period);

// Count by profession
$professionCounts = [];
$totalMembers = count($members);

foreach ($members as $member) {
    $profession = $member['profession'];
    if (!isset($professionCounts[$profession])) {
        $professionCounts[$profession] = 0;
    }
    $professionCounts[$profession]++;
}

// Get education level distribution
$educationLevels = [];
foreach ($members as $member) {
    $level = $member['education_level'];
    if (!isset($educationLevels[$level])) {
        $educationLevels[$level] = 0;
    }
    $educationLevels[$level]++;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير أعضاء المكتب - <?php echo $period; ?></title>
    <!-- تضمين Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- تضمين Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- إضافة وصف للطباعة -->
    <meta name="description" content="تقرير أعضاء المكتب">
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
        .member-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #ddd;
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
        
        /* تنسيق للطباعة */
        @media print {
            body {
                background-color: white;
            }
            .report-container {
                box-shadow: none;
                margin: 0;
                padding: 0;
                max-width: 100%;
            }
            .action-buttons {
                display: none;
            }
            @page {
                size: landscape;
                margin: 0.5cm;
                counter-increment: page;
            }
            
            /* الاحتفاظ بألوان الشارات */
            .badge {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* تحسين مظهر الجدول عند الطباعة */
            .table {
                width: 100% !important;
                border-collapse: collapse !important;
            }
            
            .table th, .table td {
                background-color: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            .table th {
                background-color: #f0f0f0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* عرض رقم الصفحة في التذييل */
            .page-number::after {
                content: counter(page);
            }
            
            /* النص الأصلي لأرقام الصفحات */
            .current-page, .total-pages {
                display: none;
            }
            
            /* الاحتفاظ باللون في عنوان التقرير */
            .report-title {
                background-color: #c0c0c0 !important;
                color: #d9001a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            /* تصغير حجم الصورة عند الطباعة */
            .member-photo {
                width: 30px !important;
                height: 30px !important;
            }
        }
        
        /* تنسيق للشارات */
        .badge {
            display: inline-block;
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            font-weight: 700;
            line-height: 1;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
        }
        
        .bg-danger {
            background-color: #dc3545 !important;
        }
        
        .bg-warning {
            background-color: #ffc107 !important;
        }
        
        .bg-primary {
            background-color: #0d6efd !important;
        }
        
        .bg-info {
            background-color: #17a2b8 !important;
        }
        
        .bg-success {
            background-color: #28a745 !important;
        }
        
        .bg-secondary {
            background-color: #6c757d !important;
        }
        
        .bg-light {
            background-color: #f8f9fa !important;
        }
        
        .text-dark {
            color: #343a40 !important;
        }
        
        .text-white {
            color: #fff !important;
        }
    </style>
</head>
<body>
    <div class="report-container">
        <div class="report-header">
            <!-- بيانات المستخدم -->
            <div class="user-info">
                <div><?php echo htmlspecialchars($association['association_name'] ?? 'جمعيتي'); ?></div>
                <div><?php echo htmlspecialchars($association['email'] ?? 'info@example.com'); ?></div>
                <div><?php echo htmlspecialchars($association['phone'] ?? '+212-000-000-000'); ?></div>
                <div><?php echo htmlspecialchars($association['address'] ?? 'المغرب'); ?></div>
            </div>
            
            <!-- شعار المنظمة -->
            <div>
                <img src="<?php echo $association['logo'] ? htmlspecialchars($association['logo']) : 'images/logo/default.png'; ?>" alt="شعار الجمعية" class="organization-logo">
            </div>
            
            <!-- رمز QR -->
            <div>
                <img src="images/QR.gif" alt="رمز QR" class="qr-code" onerror="this.style.display='none'">
            </div>
        </div>
        
        <!-- معلومات التاريخ -->
        <div class="date-info">
            <div>الفترة الانتدابية: <?php echo htmlspecialchars($period); ?></div>
            <div>تاريخ وتوقيت إنجاز اللائحة: <?php echo date("Y-m-d H:i:s"); ?></div>
        </div>
        
        <div class="text-center">
            <h3>نظام ادارة جمعيتي</h3>
            <h3><?php echo htmlspecialchars($association['association_name'] ?? 'جمعيتي'); ?></h3>
        </div>
        
        <!-- عنوان التقرير -->
        <div class="report-title">
             أعضاء المكتب الاداري للجمعية <?php echo htmlspecialchars($association['association_name'] ?? 'جمعيتي'); ?> - الفترة الانتدابية <?php echo htmlspecialchars($period); ?>
        </div>
        
        
        
        <?php if (empty($members)): ?>
            <div class="alert alert-info text-center">
                لا توجد بيانات لعرضها للفترة الانتدابية المحددة
            </div>
        <?php else: ?>
            <table class="table table-bordered mb-4">
                <thead>
                    <tr>
                    <th>الصفة</th>
                        <th>الاسم الكامل</th>
                        <th>رقم البطاقة</th>
                        <th>الهاتف</th>
                        
                        <th>العنوان</th>
                        <th>المستوى الدراسي</th>
                        
                        <th>المهنة</th>
                        <th>البريد الإلكتروني</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    foreach ($members as $member): 
                        $imageSrc = $member['image'] ? htmlspecialchars($member['image']) : 'images/default-user.png';
                    ?>
                    <tr>
                    <td><?php echo getPositionBadge($member['position']); ?></td>
                        <td><?php echo htmlspecialchars($member['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($member['id_card']); ?></td>
                        <td><?php echo htmlspecialchars($member['phone']); ?></td>
                        
                        <td><?php echo htmlspecialchars($member['address']); ?></td>
                        <td><?php echo htmlspecialchars($member['education_level']); ?></td>
                        
                        <td><?php echo htmlspecialchars($member['profession']); ?></td>
                        <td><?php echo htmlspecialchars($member['email'] ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
        
        
        <!-- أزرار التحكم -->
        <div class="action-buttons">
            <button class="btn btn-primary" onclick="printReport()">
                <i class="fas fa-print"></i> طباعة التقرير
            </button>
            <a href="office.php" class="btn btn-secondary">
                <i class="fas fa-arrow-right"></i> العودة
            </a>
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

    <script>
        // دالة لطباعة التقرير
        function printReport() {
            window.print();
        }
        
        // طباعة تلقائية عند تحميل الصفحة
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        };
    </script>
</body>
</html> 