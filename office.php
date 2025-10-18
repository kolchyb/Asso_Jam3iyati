<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
require_once 'config.php';
requireLogin();

// Include database connection
require_once 'config.php';

// Function to get election periods for the current association
function getElectionPeriods() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement
        $sql = "SELECT id, period_display FROM election_periods 
                WHERE association_id = :association_id 
                ORDER BY second_year DESC, first_year DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching election periods: " . $e->getMessage());
        return [];
    }
}

// Handle AJAX request to load election periods
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getElectionPeriods') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getElectionPeriods()]);
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المكتب - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css"> <!-- تمت الإضافة -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css"> <!-- تمت الإضافة -->
    <style>
       
        html, body {
            height: 100%; /* تأكد من أن html و body يأخذان الارتفاع الكامل */
            overflow-x: hidden; /* منع التمرير الأفقي */
        }

        @font-face {
            font-family: 'Tajawal';
            src: url('font/Tajawal-Regular.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }   
        body {
            font-family: 'Tajawal', sans-serif !important;
            background-color: #f8f9fa;
            display: flex; /* استخدام Flexbox لتنظيم العناصر */
            flex-direction: column; /* ترتيب العناصر عمودياً */
            min-height: 100vh; /* ضمان أن يأخذ الجسم على الأقل ارتفاع الشاشة الكامل */
        }
         /* إخفاء شريط التمرير مع الحفاظ على وظيفة التمرير */
         ::-webkit-scrollbar {
            width: 0;
            background: transparent;
        }

        /* لمتصفح Firefox */
        * {
            scrollbar-width: none;
        }

        /* لمتصفح IE */
        * {
            -ms-overflow-style: none;
        }

        /* تعديل لضمان عدم تداخل المحتوى مع الفوتر الثابت */
        .content-wrapper {
             flex: 1; /* السماح للمحتوى بالتمدد لملء المساحة المتاحة */
             padding-bottom: 80px; /* زيادة المساحة السفلية لتجنب التداخل مع الفوتر */
             overflow-y: auto; /* إضافة شريط تمرير للمحتوى إذا لزم الأمر */
        }

        .navbar {
            background-color: #2c3e50;
            padding: 1rem 0;
            flex-shrink: 0; /* منع النافبار من الانكماش */
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white !important;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            margin: 0 0.5rem;
            transition: color 0.3s;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            color: white !important;
        }

        .nav-link i {
            margin-left: 0.5rem;
            font-size: 1.1rem;
        }

        .content {
            padding: 2rem 0;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: #1a5f7a;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #1a5f7a;
            border-color: #1a5f7a;
        }

        .btn-primary:hover {
            background-color: #164d63;
            border-color: #164d63;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #218838;
        }

        .table-actions {
            display: flex;
            justify-content: center;
            gap: 5px;
        }

        .table-actions .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .user-info {
            display: flex;
            align-items: center;
        }
        .user-info {
            display: flex;
            align-items: center;
            background-color: rgba(255,255,255,0.1);
            border-radius: 50px;
            padding: 0.25rem 0.8rem;
            margin-right: 1rem;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            margin-right: 0.5rem;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .user-name {
            color: white;
            margin-left: 0.5rem;
            font-size: 0.9rem;
        }

        .logout-btn {
            color: rgba(255,255,255,0.8) !important;
            transition: color 0.3s;
        }

        .logout-btn:hover {
            color: white !important;
        }

        /* Fixed footer styles */
        footer {
            position: fixed; /* تغيير إلى fixed */
            bottom: 0;
            width: 100%;
            z-index: 1000; /* زيادة z-index */
            background-color: #343a40; /* إضافة لون خلفية للتأكد من ظهوره */
            flex-shrink: 0; /* منع الفوتر من الانكماش */
            padding: 1rem 0; /* إضافة بعض المساحة الداخلية */
        }

        /* منع القفز عند فتح النوافذ المنبثقة */
        body.modal-open {
            overflow: hidden; /* منع التمرير */
            padding-right: 15px; /* قيمة تقريبية لعرض شريط التمرير، قد تحتاج للتعديل */
        }

        .modal {
            overflow-y: auto; /* السماح بالتمرير داخل النافذة المنبثقة نفسها إذا كان محتواها طويلاً */
        }

        .table-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        .preview-image {
            max-width: 150px;
            max-height: 150px;
            margin-top: 10px;
            border-radius: 10px;
        }
         /* تأثير الضبابية للمحتوى عند فتح النوافذ المنبثقة */
         .blur-effect {
            filter: blur(5px);
            transition: filter 0.3s ease;
            pointer-events: none;
        }

        /* تنسيق النوافذ المنبثقة */
        .modal {
            backdrop-filter: blur(10px);
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            border: none;
            border-radius: 15px;
        }

        .modal-header {
            border-radius: 15px 15px 0 0;
        }

        .modal-footer {
            border-radius: 0 0 15px 15px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">نظام إدارة جمعيتي</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-home"></i>
                            الصفحة الرئيسية
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="associationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-building"></i>
                            المكتب
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="associationDropdown">
                            <li>
                                <a class="dropdown-item" href="association_info.php">
                                    <i class="fas fa-info-circle me-2"></i>
                                    معلومات حول الجمعية
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="election_periods.php">
                                    <i class="fas fa-history me-2"></i>
                                    الفترات الانتدابية
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="office.php">
                                    <i class="fas fa-user-tie me-2"></i>
                                    لاءحة الأعضاء
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="membersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-users"></i>
                            المنخرطين
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="membersDropdown">
                            <li>
                                <a class="dropdown-item" href="members.php">
                                    <i class="fas fa-users me-2"></i>
                                    قائمة المنخرطين
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="manage_member.php">
                                    <i class="fas fa-user-cog me-2"></i>
                                    إدارة المنخرطين
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="treasuryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-vault"></i>
                            الخزينة
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="treasuryDropdown">
                            <li>
                                <a class="dropdown-item" href="expenses.php">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    المصاريف
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="income.php">
                                    <i class="fas fa-hand-holding-usd me-2"></i>
                                    المداخيل
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="treasury_balance.php">
                                    <i class="fas fa-balance-scale me-2"></i>
                                    الرصيد العام
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" id="meetingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-handshake"></i>
                            الاجتماعات
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="meetingsDropdown">
                            <li>
                                <a class="dropdown-item" href="meetings.php">
                                    <i class="fas fa-list me-2"></i>
                                    لائحة الاجتماعات
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="meetings_details.php">
                                    <i class="fas fa-info-circle me-2"></i>
                                    تفاصيل الاجتماعات
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="activitiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-calendar-alt"></i>
                            الأنشطة
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="activitiesDropdown">
                            <li>
                                <a class="dropdown-item" href="activities_list.php">
                                    <i class="fas fa-list me-2"></i>
                                    لائحة الانشطة
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="activities_details.php">
                                    <i class="fas fa-info-circle me-2"></i>
                                    تفاصيل الأنشطة
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="activities_expenses.php">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    مصاريف الأنشطة
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="activities_income.php">
                                    <i class="fas fa-hand-holding-usd me-2"></i>
                                    مداخيل الأنشطة
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="otherDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-h"></i>
                            أخرى
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="otherDropdown">
                            <li>
                                <a class="dropdown-item" href="association_properties.php">
                                    <i class="fas fa-box me-2"></i>
                                    ممتلكات الجمعية
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="membership_requests.php">
                                    <i class="fas fa-user-plus me-2"></i>
                                    طلبات الانخراط
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="correspondence.php">
                                    <i class="fas fa-envelope me-2"></i>
                                    المراسلات
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                </ul>
                <div class="d-flex">
                <div class="user-info me-3">
                        <span class="user-name" style="font-size: 1.2rem; font-weight: 600;">مرحباً، <?php echo $_SESSION['username']; ?></span>
                        <?php
                        // دالة لجلب شعار الجمعية
                        function getAssociationLogo($pdo, $associationId) {
                            try {
                                $sql = "SELECT logo FROM basicInformation WHERE association_id = :association_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute(['association_id' => $associationId]);
                                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                                
                                // التحقق من وجود شعار
                                if ($result && !empty($result['logo'])) {
                                    return $result['logo'];
                                }
                                
                                // إرجاع الشعار الافتراضي إذا لم يتم العثور على شعار مخصص
                                return 'images/logo/default.png';
                            } catch (Exception $e) {
                                // تسجيل الخطأ وإرجاع الشعار الافتراضي
                                error_log("خطأ في جلب شعار الجمعية: " . $e->getMessage());
                                return 'images/logo/default.png';
                            }
                        }
                        
                        // جلب شعار الجمعية
                        require_once 'config.php';
                        $logoPath = getAssociationLogo($pdo, $_SESSION['association_id']);
                        ?>
                        <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="شعار الجمعية" class="user-avatar" title="شعار الجمعية">
                    </div>
                    <a href="logout.php" class="nav-link logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        تسجيل الخروج
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content Wrapper -->
    <div class="content-wrapper"> 
        <!-- Content -->
        <div class="content">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>أعضاء المكتب</h2>
                    <div>
                        <button class="btn btn-danger me-2" id="exportPDF">
                            <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                        </button>
                        <button class="btn btn-success me-2" id="exportExcel">
                            <i class="fas fa-file-excel me-1"></i> تحميل Excel
                        </button>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                            <i class="fas fa-plus me-1"></i> إضافة عضو جديد
                        </button>
                    </div>
                        </div>
                        
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-briefcase me-2"></i>
                        قائمة أعضاء المكتب
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="membersTable" class="table table-bordered table-hover">
                                <thead>
                                    <tr class="table-primary">
                                        <th>رقم العضو</th>
                                        <th>صورة العضو</th>
                                        <th>الاسم الكامل</th>
                                        <th>رقم بطاقة التعريف</th>
                                        <th>الهاتف</th>
                                        <th>البريد الإلكتروني</th>
                                        <th>العنوان</th>
                                        <th>المستوى الدراسي</th>
                                        <th>الصفة</th>
                                        <th>المهنة</th>
                                        <th>الفترة الانتدابية</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- إحصائيات أعضاء المكتب -->
                <div class="card mt-4">
                    <div class="card-header d-flex justify-content-between align-items-center" id="officeStatisticsHeader">
                        <div>
                            <i class="fas fa-chart-pie me-2"></i>
                            إحصائيات أعضاء المكتب
                        </div>
                        <button type="button" class="btn btn-sm btn-link" id="toggleOfficeCharts">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="card-body" id="officeStatisticsBody">
                        <div class="row">
                            <!-- مخطط دائري يعرض نسبة كل مهنة من إجمالي عدد الأعضاء -->
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header text-center bg-danger text-white">
                                        توزيع أعضاء المكتب حسب المهنة
                                    </div>
                                    <div class="card-body">
                                        <div style="height: 300px;">
                                            <canvas id="officesByProfessionChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- مخطط أعمدة يعرض عدد الأعضاء حسب المستويات الدراسية -->
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header text-center bg-primary text-white">
                                        عدد أعضاء المكتب حسب المستوى الدراسي
                                    </div>
                                    <div class="card-body">
                                        <div style="height: 300px;">
                                            <canvas id="officesByEducationChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Member Modal -->
    <div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addMemberModalLabel">إضافة عضو جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addMemberForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="memberImage" class="form-label">صورة العضو</label>
                                    <input type="file" class="form-control" id="memberImage" name="memberImage" accept="image/*">
                                    <div id="imagePreviewContainer" class="mt-2 text-center d-none">
                                        <img id="imagePreview" src="#" alt="معاينة الصورة" class="preview-image">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="fullName" class="form-label">الاسم الكامل</label>
                                    <input type="text" class="form-control" id="fullName" name="fullName" required>
                                </div>
                                <div class="mb-3">
                                    <label for="idCard" class="form-label">رقم بطاقة التعريف</label>
                                    <input type="text" class="form-control" id="idCard" name="idCard" pattern="[A-Za-z0-9]+" required>
                                    <small class="form-text text-muted">يجب أن يحتوي على أرقام وحروف فرنسية فقط</small>
                                    <div class="invalid-feedback">
                                        المعلومات التي قمت بادخالها غير صحيحة، ادخل المعلومات بشكل صحيح (أرقام وحروف فرنسية فقط)
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">الهاتف</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]{10}" required>
                                    <small class="form-text text-muted">يجب أن يتكون من 10 أرقام فقط</small>
                                    <div class="invalid-feedback">
                                        المعلومات التي قمت بادخالها غير صحيحة، ادخل المعلومات بشكل صحيح (10 أرقام فقط)
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" id="email" name="email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" required>
                                    <small class="form-text text-muted">يجب أن يكون بالحروف الفرنسية وأن يحتوي على رمز @</small>
                                    <div class="invalid-feedback">
                                        المعلومات التي قمت بادخالها غير صحيحة، ادخل المعلومات بشكل صحيح (بريد إلكتروني يحتوي على @ ويكون بالحروف الفرنسية)
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="address" class="form-label">العنوان</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="educationLevel" class="form-label">المستوى الدراسي</label>
                                    <select class="form-select" id="educationLevel" name="educationLevel" required>
                                        <option value="">اختر المستوى الدراسي</option>
                                        <option value="ابتدائي">ابتدائي</option>
                                        <option value="اعدادي">اعدادي</option>
                                        <option value="ثانوي">ثانوي</option>
                                        <option value="جامعي">جامعي</option>
                                        <option value="بدون">بدون</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="position" class="form-label">الصفة</label>
                                    <select class="form-select" id="position" name="position" required>
                                        <option value="">اختر الصفة</option>
                                        <option value="الرئيس">الرئيس</option>
                                        <option value="نائب الرئيس">نائب الرئيس</option>
                                        <option value="الكاتب العام">الكاتب العام</option>
                                        <option value="نائب الكاتب">نائب الكاتب</option>
                                        <option value="أمين المال">أمين المال</option>
                                        <option value="نائب أمين المال">نائب أمين المال</option>
                                        <option value="مستشار">مستشار</option>
                                        <option value="منخرط">منخرط</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="profession" class="form-label">المهنة</label>
                                    <select class="form-select" id="profession" name="profession" required>
                                        <option value="">اختر المهنة</option>
                                        <option value="طالب">طالب</option>
                                        <option value="مستخدم">مستخدم</option>
                                        <option value="عامل">عامل</option>
                                        <option value="موظف">موظف</option>
                                        <option value="بدون">بدون</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="period" class="form-label">الفترة الانتدابية</label>
                                    <select class="form-select" id="period" name="period" required>
                                        <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                        <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveMember">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Member Modal -->
    <div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMemberModalLabel">تعديل بيانات العضو</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editMemberForm">
                        <input type="hidden" id="editMemberId">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editMemberImage" class="form-label">صورة العضو</label>
                                    <input type="file" class="form-control" id="editMemberImage" name="editMemberImage" accept="image/*">
                                    <div id="editImagePreviewContainer" class="mt-2 text-center">
                                        <img id="editImagePreview" src="https://placehold.co/150x150" alt="معاينة الصورة" class="preview-image">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="editFullName" class="form-label">الاسم الكامل</label>
                                    <input type="text" class="form-control" id="editFullName" name="editFullName" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editIdCard" class="form-label">رقم بطاقة التعريف</label>
                                    <input type="text" class="form-control" id="editIdCard" name="editIdCard" pattern="[A-Za-z0-9]+" required>
                                    <small class="form-text text-muted">يجب أن يحتوي على أرقام وحروف فرنسية فقط</small>
                                    <div class="invalid-feedback">
                                        المعلومات التي قمت بادخالها غير صحيحة، ادخل المعلومات بشكل صحيح (أرقام وحروف فرنسية فقط)
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="editPhone" class="form-label">الهاتف</label>
                                    <input type="tel" class="form-control" id="editPhone" name="editPhone" pattern="[0-9]{10}" required>
                                    <small class="form-text text-muted">يجب أن يتكون من 10 أرقام فقط</small>
                                    <div class="invalid-feedback">
                                        المعلومات التي قمت بادخالها غير صحيحة، ادخل المعلومات بشكل صحيح (10 أرقام فقط)
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="editEmail" class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" id="editEmail" name="editEmail" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" required>
                                    <small class="form-text text-muted">يجب أن يكون بالحروف الفرنسية وأن يحتوي على رمز @</small>
                                    <div class="invalid-feedback">
                                        المعلومات التي قمت بادخالها غير صحيحة، ادخل المعلومات بشكل صحيح (بريد إلكتروني يحتوي على @ ويكون بالحروف الفرنسية)
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editAddress" class="form-label">العنوان</label>
                                    <textarea class="form-control" id="editAddress" name="editAddress" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="editEducationLevel" class="form-label">المستوى الدراسي</label>
                                    <select class="form-select" id="editEducationLevel" name="editEducationLevel" required>
                                        <option value="">اختر المستوى الدراسي</option>
                                        <option value="ابتدائي">ابتدائي</option>
                                        <option value="اعدادي">اعدادي</option>
                                        <option value="ثانوي">ثانوي</option>
                                        <option value="جامعي">جامعي</option>
                                        <option value="بدون">بدون</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="editPosition" class="form-label">الصفة</label>
                                    <select class="form-select" id="editPosition" name="editPosition" required>
                                        <option value="">اختر الصفة</option>
                                        <option value="الرئيس">الرئيس</option>
                                        <option value="نائب الرئيس">نائب الرئيس</option>
                                        <option value="الكاتب العام">الكاتب العام</option>
                                        <option value="نائب الكاتب">نائب الكاتب</option>
                                        <option value="أمين المال">أمين المال</option>
                                        <option value="نائب أمين المال">نائب أمين المال</option>
                                        <option value="مستشار">مستشار</option>
                                        <option value="منخرط">منخرط</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="editProfession" class="form-label">المهنة</label>
                                    <select class="form-select" id="editProfession" name="editProfession" required>
                                        <option value="">اختر المهنة</option>
                                        <option value="طالب">طالب</option>
                                        <option value="مستخدم">مستخدم</option>
                                        <option value="عامل">عامل</option>
                                        <option value="موظف">موظف</option>
                                        <option value="بدون">بدون</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="editPeriod" class="form-label">الفترة الانتدابية</label>
                                    <select class="form-select" id="editPeriod" name="editPeriod" required>
                                        <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                        <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateMember">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Member Modal -->
    <div class="modal fade" id="viewMemberModal" tabindex="-1" aria-labelledby="viewMemberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewMemberModalLabel">تفاصيل العضو</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <img id="viewMemberImage" src="https://placehold.co/150x150" alt="صورة العضو" class="img-fluid rounded" style="max-width: 150px;">
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>رقم العضو:</strong>
                                    <p id="viewMemberId"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>الاسم الكامل:</strong>
                                    <p id="viewFullName"></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>رقم بطاقة التعريف:</strong>
                                    <p id="viewIdCard"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>الهاتف:</strong>
                                    <p id="viewPhone"></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>البريد الإلكتروني:</strong>
                                    <p id="viewEmail"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>العنوان:</strong>
                                    <p id="viewAddress"></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>المستوى الدراسي:</strong>
                                    <p id="viewEducationLevel"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>الصفة:</strong>
                                    <p id="viewPosition"></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>المهنة:</strong>
                                    <p id="viewProfession"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>الفترة الانتدابية:</strong>
                                    <p id="viewPeriod"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF Export Modal -->
    <div class="modal fade" id="pdfExportModal" tabindex="-1" aria-labelledby="pdfExportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfExportModalLabel">تحميل تقرير PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="pdfExportForm">
                        <div class="mb-3">
                            <label for="pdfExportPeriod" class="form-label">الفترة الانتدابية</label>
                            <select class="form-select" id="pdfExportPeriod" name="pdfExportPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <button type="button" class="btn btn-danger" id="downloadPDF">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> نظام إدارة جمعيتي. جميع الحقوق محفوظة</p>
        </div>
    </footer>

    <!-- Custom Error Modals for Duplicate Fields -->
    <!-- Duplicate ID Card Modal -->
    <div class="modal fade" id="duplicateIdCardModal" tabindex="-1" aria-labelledby="duplicateIdCardModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="duplicateIdCardModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        خطأ في رقم بطاقة التعريف
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-id-card fa-4x text-danger mb-3"></i>
                        <h4 id="duplicateIdCardMessage">رقم بطاقة التعريف مستخدم بالفعل</h4>
                        <p class="text-muted">يرجى استخدام رقم بطاقة تعريف مختلف، حيث أن هذا الرقم مرتبط بعضو آخر.</p>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> رقم بطاقة التعريف يجب أن يكون فريداً لكل عضو.
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="fas fa-check me-1"></i>
                        فهمت
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Duplicate Full Name Modal -->
    <div class="modal fade" id="duplicateFullNameModal" tabindex="-1" aria-labelledby="duplicateFullNameModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="duplicateFullNameModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        خطأ في الاسم الكامل
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user fa-4x text-danger mb-3"></i>
                        <h4 id="duplicateFullNameMessage">الاسم الكامل مستخدم بالفعل</h4>
                        <p class="text-muted">يرجى التحقق من الاسم المدخل، حيث أنه مرتبط بعضو آخر في قاعدة البيانات.</p>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> الاسم الكامل يجب أن يكون فريداً لكل عضو.
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="fas fa-check me-1"></i>
                        فهمت
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Duplicate Phone Modal -->
    <div class="modal fade" id="duplicatePhoneModal" tabindex="-1" aria-labelledby="duplicatePhoneModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="duplicatePhoneModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        خطأ في رقم الهاتف
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-phone fa-4x text-danger mb-3"></i>
                        <h4 id="duplicatePhoneMessage">رقم الهاتف مستخدم بالفعل</h4>
                        <p class="text-muted">يرجى التحقق من رقم الهاتف المدخل، حيث أنه مرتبط بعضو آخر في قاعدة البيانات.</p>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> رقم الهاتف يجب أن يكون فريداً لكل عضو.
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="fas fa-check me-1"></i>
                        فهمت
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Duplicate Email Modal -->
    <div class="modal fade" id="duplicateEmailModal" tabindex="-1" aria-labelledby="duplicateEmailModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="duplicateEmailModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        خطأ في البريد الإلكتروني
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-envelope fa-4x text-danger mb-3"></i>
                        <h4 id="duplicateEmailMessage">البريد الإلكتروني مستخدم بالفعل</h4>
                        <p class="text-muted">يرجى استخدام بريد إلكتروني آخر، حيث أن هذا البريد مرتبط بعضو آخر.</p>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> البريد الإلكتروني يجب أن يكون فريداً لكل عضو.
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="fas fa-check me-1"></i>
                        فهمت
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Duplicate Position Modal -->
    <div class="modal fade" id="duplicatePositionModal" tabindex="-1" aria-labelledby="duplicatePositionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="duplicatePositionModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        خطأ في الصفة
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-tie fa-4x text-danger mb-3"></i>
                        <h4 id="duplicatePositionMessage">هذه الصفة مستخدمة بالفعل في هذه الفترة الانتدابية</h4>
                        <p class="text-muted">لا يمكن وجود شخصين بنفس الصفة في نفس الفترة الانتدابية.</p>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> يرجى اختيار صفة أخرى أو فترة انتدابية مختلفة.
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="fas fa-check me-1"></i>
                        فهمت
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script> <!-- تمت الإضافة -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- تمت الإضافة -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="office_charts.js"></script>
    <script>
        $(document).ready(function() {
            // تحديد العناصر التي سيتم تطبيق الضبابية عليها
            const contentElements = '.navbar, .content, footer';

            // إضافة تأثير الضبابية عند فتح أي نافذة منبثقة
            $('.modal').on('show.bs.modal', function () {
                $(contentElements).addClass('blur-effect');
            });
            
            // إزالة تأثير الضبابية عند إغلاق النافذة المنبثقة
            $('.modal').on('hidden.bs.modal', function () {
                $(contentElements).removeClass('blur-effect');
            });

            // Initialize DataTable
            var membersTable = $('#membersTable').DataTable({
                language: {
                    "sProcessing": "جارٍ التحميل...",
                    "sLengthMenu": "أظهر _MENU_ مدخلات",
                    "sZeroRecords": "لم يعثر على أية سجلات",
                    "sInfo": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
                    "sInfoEmpty": "يعرض 0 إلى 0 من أصل 0 سجل",
                    "sInfoFiltered": "(منتقاة من مجموع _MAX_ مُدخل)",
                    "sInfoPostFix": "",
                    "sSearch": "ابحث:",
                    "sUrl": "",
                    "oPaginate": {
                        "sFirst": "الأول",
                        "sPrevious": "السابق",
                        "sNext": "التالي",
                        "sLast": "الأخير"
                    }
                },
                responsive: true,
                "columnDefs": [
                    { "orderable": false, "targets": [1, -1] } // Disable sorting on image and actions columns
                ]
            });
            
            // Handle Export PDF button click
            $('#exportPDF').click(function() {
                // Open the PDF export modal
                $('#pdfExportModal').modal('show');
            });
            
            // Handle Download PDF button click in the modal
            $('#downloadPDF').click(function() {
                const selectedPeriod = $('#pdfExportPeriod').val();
                
                if (!selectedPeriod) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'يرجى اختيار الفترة الانتدابية',
                        confirmButtonText: 'حسنا'
                    });
                    return;
                }
                
                // Close the modal
                $('#pdfExportModal').modal('hide');
                
                // Redirect to PDF generation with the selected period
                window.location.href = `office_pdf.php?period=${encodeURIComponent(selectedPeriod)}`;
            });
            
            // Load election periods for dropdowns
            loadElectionPeriods();
            
            // Function to load election periods
            function loadElectionPeriods() {
                $.ajax({
                    url: 'office.php',
                    type: 'POST',
                    data: { action: 'getElectionPeriods' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data.length > 0) {
                            // Clear existing options except the first one
                            $('#period option:not(:first)').remove();
                            $('#editPeriod option:not(:first)').remove();
                            $('#pdfExportPeriod option:not(:first)').remove();
                            
                            // Add new options to all dropdowns
                            response.data.forEach(function(period) {
                                const option = `<option value="${period.period_display}">${period.period_display}</option>`;
                                $('#period').append(option);
                                $('#editPeriod').append(option);
                                $('#pdfExportPeriod').append(option);
                            });
                            
                            // Load members after loading periods
                            loadOfficeMembers();
                        } else {
                            console.error('No election periods found or error occurred');
                            // Add a default option if no periods found
                            const defaultOption = '<option value="غير محدد">غير محدد</option>';
                            $('#period').append(defaultOption);
                            $('#editPeriod').append(defaultOption);
                            $('#pdfExportPeriod').append(defaultOption);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading election periods:', error);
                        // Add a default option if error occurs
                        const defaultOption = '<option value="غير محدد">غير محدد</option>';
                        $('#period').append(defaultOption);
                        $('#editPeriod').append(defaultOption);
                        $('#pdfExportPeriod').append(defaultOption);
                    }
                });
            }
            
            // Function to load office members
            function loadOfficeMembers(periodFilter = null) {
                // Show loading indicator
                membersTable.clear().draw();
                $('#membersTable tbody').html('<tr><td colspan="12" class="text-center"><i class="fas fa-spinner fa-spin"></i> جاري تحميل البيانات...</td></tr>');
                
                $.ajax({
                    url: 'office_handler.php',
                    type: 'POST',
                    data: { 
                        action: 'load',
                        period: periodFilter
                    },
                    dataType: 'json',
                    success: function(response) {
                        // Clear the table
                        membersTable.clear();
                        
                        if (response.status === 'success' && response.data && response.data.length > 0) {
                            // Add data to table
                            response.data.forEach(function(member) {
                                const imageSrc = member.image ? member.image : 'https://placehold.co/50x50';
                                
                                membersTable.row.add([
                                    member.row_number, // استخدام الرقم التسلسلي بدلاً من المعرف
                                    `<img src="${imageSrc}" alt="صورة العضو" class="table-img">`,
                                    member.full_name,
                                    member.id_card,
                                    member.phone,
                                    member.email || '-',
                                    member.address,
                                    member.education_level,
                                    createPositionBadge(member.position),
                                    member.profession,
                                    member.period_display,
                                    `<div class="table-actions">
                                        <button class="btn btn-sm btn-info view-btn" data-id="${member.id}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        <button class="btn btn-sm btn-warning edit-btn" data-id="${member.id}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-btn" data-id="${member.id}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>`
                                ]);
                            });
                            
                            // Draw table with new data
                            membersTable.draw();
                        } else {
                            // Show no data message
                            $('#membersTable tbody').html('<tr><td colspan="12" class="text-center">لا توجد بيانات لعرضها</td></tr>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading office members:', error);
                        $('#membersTable tbody').html('<tr><td colspan="12" class="text-center text-danger">حدث خطأ أثناء تحميل البيانات</td></tr>');
                    }
                });
            }

            // Image preview functionality for add form
            $('#memberImage').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#imagePreview').attr('src', e.target.result);
                        $('#imagePreviewContainer').removeClass('d-none');
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Image preview functionality for edit form
            $('#editMemberImage').change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#editImagePreview').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });

            // View member functionality
            $(document).on('click', '.view-btn', function() {
                const memberId = $(this).data('id');
                
                // Open the membership form in a new window/tab
                window.open('member_form_pdf.php?id=' + memberId, '_blank');
            });

            // Print membership form functionality
            $(document).on('click', '.print-form-btn', function() {
                const memberId = $(this).data('id');
                
                // Open the membership form in a new window and trigger print
                const printWindow = window.open('member_form_pdf.php?id=' + memberId, '_blank');
                
                // Trigger print when the page is loaded
                if (printWindow) {
                    printWindow.onload = function() {
                        setTimeout(function() {
                            printWindow.print();
                        }, 1000); // Short delay to ensure page is fully loaded
                    };
                }
            });
            
            // Edit member functionality
            $(document).on('click', '.edit-btn', function() {
                const memberId = $(this).data('id');
                
                // Get member data from server
                $.ajax({
                    url: 'office_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        memberId: memberId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const member = response.data;
                
                // Set values in edit modal
                            $('#editMemberId').val(member.id);
                            $('#editFullName').val(member.full_name);
                            $('#editIdCard').val(member.id_card);
                            $('#editPhone').val(member.phone);
                            $('#editEmail').val(member.email || '');
                            $('#editAddress').val(member.address);
                            $('#editEducationLevel').val(member.education_level);
                            $('#editPosition').val(member.position);
                            $('#editProfession').val(member.profession);
                
                // Set the period in the dropdown
                $('#editPeriod option').each(function() {
                                if ($(this).val() === member.period_display) {
                        $(this).prop('selected', true);
                        return false; // Break the loop
                    }
                });
                
                            // Set image source and filename
                            const imageSrc = member.image ? member.image : 'https://placehold.co/150x150';
                            $('#editImagePreview').attr('src', imageSrc);
                            
                            // Extract filename from image path and set it as a data attribute
                            if (member.image) {
                                const filename = member.image.split('/').pop();
                                const fileInput = $('#editMemberImage');
                                
                                // Create a new FileList-like object
                                const dataTransfer = new DataTransfer();
                                
                                // Create a new File object
                                const file = new File([], filename, {
                                    type: 'image/*',
                                });
                                
                                // Add the file to the DataTransfer object
                                dataTransfer.items.add(file);
                                
                                // Set the files property of the input element
                                fileInput[0].files = dataTransfer.files;
                            }
                            
                            // Show modal
                            $('#editMemberModal').modal('show');
                        } else {
                            // استخدام Swal للإشعار بالخطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error getting member data:', error);
                        // استخدام Swal للإشعار بالخطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء جلب بيانات العضو: ' + error
                        });
                    }
                });
            });

            // Delete member functionality
            $(document).on('click', '.delete-btn', function() {
                const memberId = $(this).data('id');

                // استخدام Swal للتأكيد قبل الحذف
                Swal.fire({
                    title: 'تأكيد الحذف',
                    text: "هل أنت متأكد من رغبتك في حذف هذا العضو؟",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'نعم، قم بالحذف',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Call the delete function if confirmed
                        deleteMember(memberId);
                    }
                });
            });

            // Function to handle the actual deletion after confirmation
            function deleteMember(memberId) {
                // Delete member from server
                $.ajax({
                    url: 'office_handler.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        memberId: memberId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // استخدام Swal للإشعار بالنجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحذف',
                                text: response.message
                            });

                            // Reload members table
                            loadOfficeMembers();
                        } else {
                            // استخدام Swal للإشعار بالخطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting member:', error);
                        // استخدام Swal للإشعار بالخطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء حذف العضو: ' + error
                        });
                    }
                });
            }

            // Save member functionality
            $('#saveMember').click(function() {
                // Remove required attribute from image input before validation
                $('#memberImage').removeAttr('required');
                
                // Validate form
                if (!$('#addMemberForm')[0].checkValidity()) {
                    $('#addMemberForm')[0].reportValidity();
                    return;
                }
                
                // Disable save button to prevent multiple clicks
                $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...');
                
                // Create FormData object
                const formData = new FormData($('#addMemberForm')[0]);
                formData.append('action', 'save');
                
                // Send data to server
                $.ajax({
                    url: 'office_handler.php',
                    type: 'POST',
                    data: formData,
                    contentType: false, // Required for FormData
                    processData: false, // Required for FormData
                    dataType: 'json',
                    success: function(response) {
                        // Re-enable save button
                        $('#saveMember').prop('disabled', false).html('حفظ');
                        
                        if (response.status === 'success') {
                            // استخدام Swal للإشعار بالنجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحفظ',
                                text: response.message
                            });
                    
                            // Reset form and close modal
                    $('#addMemberForm')[0].reset();
                    $('#imagePreviewContainer').addClass('d-none');
                            $('#addMemberModal').modal('hide');
                            
                            // Reload members table
                            loadOfficeMembers();
                            
                            // تحديث المخططات البيانية
                            if (typeof loadOfficeChartsData === 'function') {
                                setTimeout(function() {
                                    loadOfficeChartsData();
                                }, 500);
                            }
                            
                            // إطلاق حدث إضافة عضو المكتب
                            $(document).trigger('officeMemberAdded');
                } else {
                            // التحقق من وجود حقل خطأ محدد للبيانات المكررة
                            if (response.status === 'error' && response.field) {
                                // تحديد الحقل الذي به خطأ
                                switch (response.field) {
                                    case 'idCard':
                                        $('#idCard').addClass('is-invalid');
                                        $('#duplicateIdCardMessage').text(response.message);
                                        $('#duplicateIdCardModal').modal('show');
                                        break;
                                    case 'fullName':
                                        $('#fullName').addClass('is-invalid');
                                        $('#duplicateFullNameMessage').text(response.message);
                                        $('#duplicateFullNameModal').modal('show');
                                        break;
                                    case 'phone':
                                        $('#phone').addClass('is-invalid');
                                        $('#duplicatePhoneMessage').text(response.message);
                                        $('#duplicatePhoneModal').modal('show');
                                        break;
                                    case 'email':
                                        $('#email').addClass('is-invalid');
                                        $('#duplicateEmailMessage').text(response.message);
                                        $('#duplicateEmailModal').modal('show');
                                        break;
                                    case 'position':
                                        $('#position').addClass('is-invalid');
                                        $('#duplicatePositionMessage').text(response.message);
                                        $('#duplicatePositionModal').modal('show');
                                        break;
                                    default:
                            // استخدام Swal للإشعار بالخطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                                }
                            } else {
                                // استخدام Swal للإشعار بالخطأ
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطأ',
                                    text: response.message
                                });
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        // Re-enable save button
                        $('#saveMember').prop('disabled', false).html('حفظ');
                        
                        console.error('Error saving member:', error);
                        // استخدام Swal للإشعار بالخطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء حفظ العضو: ' + error
                        });
                }
                });
            });

            // Update member functionality
            $('#updateMember').click(function() {
                // Remove required attribute from image input before validation
                $('#editMemberImage').removeAttr('required');
                
                // Validate form
                // Validate form
                if (!$('#editMemberForm')[0].checkValidity()) {
                    $('#editMemberForm')[0].reportValidity();
                    return;
                }
                
                // Disable update button to prevent multiple clicks
                $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري التحديث...');
                
                // Create FormData object
                const formData = new FormData($('#editMemberForm')[0]);
                formData.append('action', 'update');
                formData.append('memberId', $('#editMemberId').val());
                formData.append('fullName', $('#editFullName').val());
                formData.append('idCard', $('#editIdCard').val());
                formData.append('phone', $('#editPhone').val());
                formData.append('email', $('#editEmail').val());
                formData.append('address', $('#editAddress').val());
                formData.append('educationLevel', $('#editEducationLevel').val());
                formData.append('position', $('#editPosition').val());
                formData.append('profession', $('#editProfession').val());
                formData.append('period', $('#editPeriod').val());
                
                // If file input has a file, add it to FormData
                if ($('#editMemberImage')[0].files.length > 0) {
                    formData.append('memberImage', $('#editMemberImage')[0].files[0]);
                }
                
                // Send data to server
                $.ajax({
                    url: 'office_handler.php',
                    type: 'POST',
                    data: formData,
                    contentType: false, // Required for FormData
                    processData: false, // Required for FormData
                    dataType: 'json',
                    success: function(response) {
                        // Re-enable update button
                        $('#updateMember').prop('disabled', false).html('تحديث');
                        
                        if (response.status === 'success') {
                            // استخدام Swal للإشعار بالنجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم التحديث',
                                text: response.message
                            });
                            
                            // Close modal
                    $('#editMemberModal').modal('hide');
                            
                            // Reload members table
                            loadOfficeMembers();
                            
                            // تحديث المخططات البيانية
                            if (typeof loadOfficeChartsData === 'function') {
                                setTimeout(function() {
                                    loadOfficeChartsData();
                                }, 500);
                            }
                            
                            // إطلاق حدث تعديل عضو المكتب
                            $(document).trigger('officeMemberUpdated');
                } else {
                            // التحقق من وجود حقل خطأ محدد للبيانات المكررة
                            if (response.status === 'error' && response.field) {
                                // تحديد الحقل الذي به خطأ
                                switch (response.field) {
                                    case 'idCard':
                                        $('#editIdCard').addClass('is-invalid');
                                        $('#duplicateIdCardMessage').text(response.message);
                                        $('#duplicateIdCardModal').modal('show');
                                        break;
                                    case 'fullName':
                                        $('#editFullName').addClass('is-invalid');
                                        $('#duplicateFullNameMessage').text(response.message);
                                        $('#duplicateFullNameModal').modal('show');
                                        break;
                                    case 'phone':
                                        $('#editPhone').addClass('is-invalid');
                                        $('#duplicatePhoneMessage').text(response.message);
                                        $('#duplicatePhoneModal').modal('show');
                                        break;
                                    case 'email':
                                        $('#editEmail').addClass('is-invalid');
                                        $('#duplicateEmailMessage').text(response.message);
                                        $('#duplicateEmailModal').modal('show');
                                        break;
                                    case 'position':
                                        $('#editPosition').addClass('is-invalid');
                                        $('#duplicatePositionMessage').text(response.message);
                                        $('#duplicatePositionModal').modal('show');
                                        break;
                                    default:
                            // استخدام Swal للإشعار بالخطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                                }
                            } else {
                                // استخدام Swal للإشعار بالخطأ
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطأ',
                                    text: response.message
                                });
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        // Re-enable update button
                        $('#updateMember').prop('disabled', false).html('تحديث');
                        
                        console.error('Error updating member:', error);
                        // استخدام Swal للإشعار بالخطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء تحديث العضو: ' + error
                        });
                    }
                });
            });

            // Export to Excel
            $('#exportExcel').click(function(e) {
                e.preventDefault();
                
                // Get table data
                const table = document.getElementById('membersTable');
                const wb = XLSX.utils.table_to_book(table, {sheet: "أعضاء المكتب"});
                
                // Save file
                XLSX.writeFile(wb, "أعضاء_المكتب.xlsx");
            });

            

            // Function to create position badge based on member position
            function createPositionBadge(position) {
                let badgeClass = '';
                
                switch(position) {
                    case "الرئيس":
                        badgeClass = 'bg-danger';
                        break;
                    case "نائب الرئيس":
                        badgeClass = 'bg-warning text-dark';
                        break;
                    case "الكاتب العام":
                        badgeClass = 'bg-primary';
                        break;
                    case "نائب الكاتب":
                        badgeClass = 'bg-info text-dark';
                        break;
                    case "أمين المال":
                        badgeClass = 'bg-success';
                        break;
                    case "نائب أمين المال":
                        badgeClass = 'bg-success text-white';
                        break;
                    case "مستشار":
                        badgeClass = 'bg-secondary';
                        break;
                    case "منخرط":
                        badgeClass = 'bg-light text-dark';
                        break;
                    default:
                        badgeClass = 'bg-dark';
                }
                
                return `<span class="badge ${badgeClass}">${position}</span>`;
            }

            // التحقق من صحة البيانات عند إضافة عضو جديد
            $('#saveOfficeMemeber').click(function() {
                // الحصول على قيم الحقول
                const idCard = $('#idCard');
                const phone = $('#phone');
                const email = $('#email');
                let isValid = true;
                
                // التحقق من صحة رقم بطاقة التعريف (أرقام وحروف فرنسية)
                if (!idCard.val() || !/^[A-Za-z0-9]+$/.test(idCard.val())) {
                    idCard.addClass('is-invalid');
                    isValid = false;
                } else {
                    idCard.removeClass('is-invalid');
                }
                
                // التحقق من صحة رقم الهاتف (10 أرقام)
                if (!phone.val() || !/^[0-9]{10}$/.test(phone.val())) {
                    phone.addClass('is-invalid');
                    isValid = false;
                } else {
                    phone.removeClass('is-invalid');
                }
                
                // التحقق من صحة البريد الإلكتروني (يحتوي على @ ويكون بالحروف الفرنسية)
                if (!email.val() || !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email.val())) {
                    email.addClass('is-invalid');
                    isValid = false;
                } else {
                    email.removeClass('is-invalid');
                }
                
                // إذا كانت البيانات غير صحيحة، أوقف العملية
                if (!isValid) {
                    return false;
                }
            });
            
            // التحقق من صحة البيانات عند تحديث عضو موجود
            $('#updateOfficeMember').click(function() {
                // الحصول على قيم الحقول
                const idCard = $('#editIdCard');
                const phone = $('#editPhone');
                const email = $('#editEmail');
                let isValid = true;
                
                // التحقق من صحة رقم بطاقة التعريف (أرقام وحروف فرنسية)
                if (!idCard.val() || !/^[A-Za-z0-9]+$/.test(idCard.val())) {
                    idCard.addClass('is-invalid');
                    isValid = false;
                } else {
                    idCard.removeClass('is-invalid');
                }
                
                // التحقق من صحة رقم الهاتف (10 أرقام)
                if (!phone.val() || !/^[0-9]{10}$/.test(phone.val())) {
                    phone.addClass('is-invalid');
                    isValid = false;
                } else {
                    phone.removeClass('is-invalid');
                }
                
                // التحقق من صحة البريد الإلكتروني (يحتوي على @ ويكون بالحروف الفرنسية)
                if (!email.val() || !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email.val())) {
                    email.addClass('is-invalid');
                    isValid = false;
                } else {
                    email.removeClass('is-invalid');
                }
                
                // إذا كانت البيانات غير صحيحة، أوقف العملية
                if (!isValid) {
                    return false;
                }
            });
            
            // التحقق المباشر عند تغيير قيمة الحقل لإعطاء ملاحظات فورية
            $('#idCard, #phone, #email, #editIdCard, #editPhone, #editEmail').on('input', function() {
                const el = $(this);
                const id = el.attr('id');
                
                // إذا كان الحقل فارغًا تمامًا، قم بمسح رسالة الخطأ
                if (!el.val()) {
                    el.removeClass('is-invalid');
                    return;
                }
                
                // تحديد نوع الحقل
                if (id === 'idCard' || id === 'editIdCard') {
                    // التحقق من صحة رقم بطاقة التعريف (أرقام وحروف فرنسية)
                    if (!/^[A-Za-z0-9]+$/.test(el.val())) {
                        el.addClass('is-invalid');
                    } else {
                        el.removeClass('is-invalid');
                    }
                } else if (id === 'phone' || id === 'editPhone') {
                    // التحقق من صحة رقم الهاتف (10 أرقام)
                    if (!/^[0-9]{10}$/.test(el.val())) {
                        el.addClass('is-invalid');
                    } else {
                        el.removeClass('is-invalid');
                    }
                } else if (id === 'email' || id === 'editEmail') {
                    // التحقق من صحة البريد الإلكتروني
                    if (!/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(el.val())) {
                        el.addClass('is-invalid');
                    } else {
                        el.removeClass('is-invalid');
                    }
                }
            });
            
            // مسح رسائل الخطأ عند إغلاق نوافذ الإضافة والتعديل
            $('#addOfficeMemberModal, #editOfficeMemberModal').on('hidden.bs.modal', function () {
                // مسح أي رسائل خطأ ظاهرة
                $('.is-invalid').removeClass('is-invalid');
                
                // إعادة تعيين النماذج
                if ($(this).attr('id') === 'addOfficeMemberModal') {
                    $('#addOfficeMemberForm')[0].reset();
                    $('#imagePreviewContainer').addClass('d-none');
                } else {
                    $('#editOfficeMemberForm')[0].reset();
                }
            });
            
            // مسح رسائل الخطأ عند النقر على أزرار الإلغاء
            $('#addOfficeMemberModal .btn-secondary, #editOfficeMemberModal .btn-secondary').click(function() {
                // مسح أي رسائل خطأ ظاهرة في النافذة الحالية
                const modalId = $(this).closest('.modal').attr('id');
                if (modalId === 'addOfficeMemberModal') {
                    $('#addOfficeMemberForm .is-invalid').removeClass('is-invalid');
                } else if (modalId === 'editOfficeMemberModal') {
                    $('#editOfficeMemberForm .is-invalid').removeClass('is-invalid');
                }
            });
            
            // إضافة مستمع لأحداث keydown للحقول النصية لمسح رسائل الخطأ عند الضغط على زر مسح (ESC)
            $('#idCard, #phone, #email, #editIdCard, #editPhone, #editEmail').on('keydown', function(e) {
                // رمز مفتاح ESC هو 27
                if (e.keyCode === 27) {
                    $(this).removeClass('is-invalid');
                    $(this).val('');
                }
            });
            
            // Add event handlers for duplicate field modals
            $('#duplicateIdCardModal, #duplicateFullNameModal, #duplicatePhoneModal, #duplicateEmailModal, #duplicatePositionModal').on('hidden.bs.modal', function () {
                const modalId = $(this).attr('id');
                // Focus on the appropriate field based on which modal was shown
                if ($('#addMemberModal').hasClass('show')) {
                    // Handle fields in the add member modal
                    switch (modalId) {
                        case 'duplicateIdCardModal':
                            $('#idCard').focus();
                            break;
                        case 'duplicateFullNameModal':
                            $('#fullName').focus();
                            break;
                        case 'duplicatePhoneModal':
                            $('#phone').focus();
                            break;
                        case 'duplicateEmailModal':
                            $('#email').focus();
                            break;
                        case 'duplicatePositionModal':
                            $('#position').focus();
                            break;
                    }
                } else if ($('#editMemberModal').hasClass('show')) {
                    // Handle fields in the edit member modal
                    switch (modalId) {
                        case 'duplicateIdCardModal':
                            $('#editIdCard').focus();
                            break;
                        case 'duplicateFullNameModal':
                            $('#editFullName').focus();
                            break;
                        case 'duplicatePhoneModal':
                            $('#editPhone').focus();
                            break;
                        case 'duplicateEmailModal':
                            $('#editEmail').focus();
                            break;
                        case 'duplicatePositionModal':
                            $('#editPosition').focus();
                            break;
                    }
                }
            });
            
            // When the "فهمت" button is clicked in any duplicate modal
            $('.modal .btn-primary').click(function() {
                // Get the modal ID
                const modalId = $(this).closest('.modal').attr('id');
                // The modal will be hidden automatically due to data-bs-dismiss="modal"
                // Focus on the appropriate field based on which modal this button belongs to
                                setTimeout(function() {
                    if ($('#addMemberModal').hasClass('show')) {
                        // Handle fields in the add member modal
                        switch (modalId) {
                            case 'duplicateIdCardModal':
                                $('#idCard').focus().select();
                                break;
                            case 'duplicateFullNameModal':
                                $('#fullName').focus().select();
                                break;
                            case 'duplicatePhoneModal':
                                $('#phone').focus().select();
                                break;
                            case 'duplicateEmailModal':
                                $('#email').focus().select();
                                break;
                            case 'duplicatePositionModal':
                                $('#position').focus();
                                break;
                        }
                    } else if ($('#editMemberModal').hasClass('show')) {
                        // Handle fields in the edit member modal
                        switch (modalId) {
                            case 'duplicateIdCardModal':
                                $('#editIdCard').focus().select();
                                break;
                            case 'duplicateFullNameModal':
                                $('#editFullName').focus().select();
                                break;
                            case 'duplicatePhoneModal':
                                $('#editPhone').focus().select();
                                break;
                            case 'duplicateEmailModal':
                                $('#editEmail').focus().select();
                                break;
                            case 'duplicatePositionModal':
                                $('#editPosition').focus();
                                break;
                        }
                    }
                }, 500);
            });
            
            // كود تحديث المخططات البيانية عند إضافة أو تعديل أو حذف بيانات
            
            // تحديث المخططات البيانية بعد إضافة عضو جديد
            // المستمع الذي يتسبب في الحفظ المكرر تمت إزالته هنا لأنه مكرر مع المستمع الموجود في السطر 1291
            
            // تحديث المخططات بعد التعديل
            $('#updateMember').on('click', function() {
                const form = $('#editMemberForm')[0];
                const formData = new FormData(form);
                formData.append('action', 'update');
                formData.append('memberId', $('#editMemberId').val());
                
                $.ajax({
                    url: 'office_handler.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إغلاق النافذة المنبثقة
                            $('#editMemberModal').modal('hide');
                            
                            // عرض رسالة النجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم!',
                                text: response.message,
                                confirmButtonText: 'حسناً'
                            });
                            
                            // تحديث قائمة الأعضاء
                            loadOfficeMembers();
                            
                            // تحديث المخططات البيانية
                            if (typeof loadOfficeChartsData === 'function') {
                                setTimeout(function() {
                                    loadOfficeChartsData();
                                }, 500);
                            }
                            
                            // إطلاق حدث تعديل عضو المكتب
                            $(document).trigger('officeMemberUpdated');
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ!',
                                text: response.message,
                                confirmButtonText: 'حسناً'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال!',
                            text: 'حدث خطأ أثناء الاتصال بالخادم',
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            });
            
            // تحديث المخططات البيانية بعد حذف عضو
            $(document).on('click', '.delete-btn', function() {
                const memberId = $(this).data('id');
                
                // استخدام SweetAlert2 للتأكيد على الحذف
                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: "لن تتمكن من التراجع عن هذا الإجراء!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'نعم، احذفه!',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'office_handler.php',
                            type: 'POST',
                            data: {
                                action: 'delete',
                                memberId: memberId
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.status === 'success') {
                                    // عرض رسالة النجاح
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'تم!',
                                        text: response.message,
                                        confirmButtonText: 'حسناً'
                                    });
                                    
                                    // تحديث قائمة الأعضاء
                                    loadOfficeMembers();
                                    
                                    // تحديث المخططات البيانية
                                    if (typeof loadOfficeChartsData === 'function') {
                                        setTimeout(function() {
                                            loadOfficeChartsData();
                                        }, 500);
                                    }
                                    
                                    // إطلاق حدث حذف عضو المكتب
                                    $(document).trigger('officeMemberDeleted');
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'خطأ!',
                                        text: response.message,
                                        confirmButtonText: 'حسناً'
                                    });
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('خطأ:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطأ في الاتصال!',
                                    text: 'حدث خطأ أثناء الاتصال بالخادم',
                                    confirmButtonText: 'حسناً'
                                });
                            }
                        });
                    }
                });
            });
            
            // تحديث المخططات البيانية بشكل دوري كل 2 دقيقة
            if (typeof loadOfficeChartsData === 'function') {
                setInterval(function() {
                    loadOfficeChartsData();
                }, 120000); // تحديث كل 2 دقيقة (120000 مللي ثانية)
            }
        }); // نهاية وظيفة $(document).ready
    </script>
</body>
</html> 