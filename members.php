<?php
// Include database connection and authentication
require_once 'config.php';
requireLogin();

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
    <title>المنخرطين - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <style>
       
        .positive-amount {
            color: #28a745;
            font-weight: 600;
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
            padding-bottom: 60px; /* Add padding to prevent content from being hidden behind fixed footer */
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

        .navbar {
            background-color: #2c3e50;
            padding: 1rem 0;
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
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 100;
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
        
        /* Total membership fees box styles */
        .total-fees-box {
            background-color: #1a5f7a;
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .total-fees-box h3 {
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .total-fees-box .amount {
            font-size: 2rem;
            font-weight: 700;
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
                        <a class="nav-link dropdown-toggle active" href="#" id="membersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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

    <!-- Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>المنخرطين</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-danger me-2" id="exportPdf" data-bs-toggle="modal" data-bs-target="#pdfExportModal">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                        <i class="fas fa-plus me-1"></i> إضافة منخرط جديد
                    </button>
                </div>
            </div>
            
            <!-- Total Membership Fees Box -->
            <div class="total-fees-box">
                <h3>مجموع الانخراطات</h3>
                <div class="amount"><span id="totalMembershipFees">0</span> درهم</div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-users me-2"></i>
                    قائمة المنخرطين
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="membersTable" class="table table-bordered table-hover">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم المنخرط</th>
                                    <th>صورة المنخرط</th>
                                    <th>الاسم الكامل</th>
                                    <th>رقم بطاقة التعريف</th>
                                    <th>الهاتف</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>العنوان</th>
                                    <th>المستوى الدراسي</th>
                                    <th>المهنة</th>
                                    <th>الفترة الانتدابية</th>
                                    <th>تاريخ الانخراط</th>
                                    <th>حالة الانخراط</th>
                                    <th>ثمن الانخراط (درهم)</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

      <!-- إحصائيات المنخرطين -->
      <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center" id="memberStatisticsHeader">
                    <div>
                        <i class="fas fa-chart-bar me-2"></i>
                        إحصائيات المنخرطين
                    </div>
                    <button type="button" class="btn btn-sm btn-link" id="toggleMemberCharts">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="memberStatisticsBody">
                    <div class="row">
                        <!-- مخطط عدد المنخرطين حسب حالة الانخراط -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-info text-white">
                                    عدد المنخرطين حسب حالة الانخراط
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="membersByStatusChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط مجموع الانخراطات حسب الفترات الانتدابية -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-success text-white">
                                    مجموع الانخراطات حسب الفترات الانتدابية
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="feesByPeriodChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط عدد المنخرطين حسب الفترات الانتدابية -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-primary text-white">
                                    عدد المنخرطين حسب الفترات الانتدابية
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="membersByPeriodChart"></canvas>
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
                    <h5 class="modal-title" id="addMemberModalLabel">إضافة منخرط جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addMemberForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="memberImage" class="form-label">صورة المنخرط</label>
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
                                <div class="mb-3">
                                    <label for="joinDate" class="form-label">تاريخ الانخراط</label>
                                    <input type="date" class="form-control" id="joinDate" name="joinDate" required>
                                </div>
                                <div class="mb-3">
                                    <label for="membershipStatus" class="form-label">حالة الانخراط</label>
                                    <select class="form-select" id="membershipStatus" name="membershipStatus" required>
                                        <option value="">اختر حالة الانخراط</option>
                                        <option value="في طور المعالجة">في طور المعالجة</option>
                                        <option value="نشط">نشط</option>
                                        <option value="غير نشط">غير نشط</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="membershipFee" class="form-label">ثمن الانخراط (درهم)</label>
                                    <input type="number" class="form-control" id="membershipFee" name="membershipFee" min="0" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>معلومة مهمة:</strong> اذا كان الشخص عضوا في مكتب الجمعية اضف معلوماته كمنخرط هو ايضا ولا تنسى مساهمته او ثمن انخراطه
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
                    <h5 class="modal-title" id="editMemberModalLabel">تعديل بيانات المنخرط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editMemberForm">
                        <input type="hidden" id="editMemberId">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editMemberImage" class="form-label">صورة المنخرط</label>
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
                                <div class="mb-3">
                                    <label for="editJoinDate" class="form-label">تاريخ الانخراط</label>
                                    <input type="date" class="form-control" id="editJoinDate" name="editJoinDate" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editMembershipStatus" class="form-label">حالة الانخراط</label>
                                    <select class="form-select" id="editMembershipStatus" name="editMembershipStatus" required>
                                        <option value="">اختر حالة الانخراط</option>
                                        <option value="في طور المعالجة">في طور المعالجة</option>
                                        <option value="نشط">نشط</option>
                                        <option value="غير نشط">غير نشط</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="editMembershipFee" class="form-label">ثمن الانخراط (درهم)</label>
                                    <input type="number" class="form-control" id="editMembershipFee" name="editMembershipFee" min="0" required>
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
                    <h5 class="modal-title" id="viewMemberModalLabel">تفاصيل المنخرط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <img id="viewMemberImage" src="https://placehold.co/150x150" alt="صورة المنخرط" class="img-fluid rounded" style="max-width: 150px;">
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>رقم المنخرط:</strong>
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
                                    <strong>المهنة:</strong>
                                    <p id="viewProfession"></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>الفترة الانتدابية:</strong>
                                    <p id="viewPeriod"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>تاريخ الانخراط:</strong>
                                    <p id="viewJoinDate"></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>حالة الانخراط:</strong>
                                    <p id="viewMembershipStatus"></p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>ثمن الانخراط (درهم):</strong>
                                    <p id="viewMembershipFee"></p>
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

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    هل أنت متأكد من رغبتك في حذف هذا المنخرط؟
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">تأكيد الحذف</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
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
                        <p class="text-muted">يرجى استخدام رقم بطاقة تعريف مختلف، حيث أن هذا الرقم مرتبط بمنخرط آخر.</p>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> رقم بطاقة التعريف يجب أن يكون فريداً لكل منخرط.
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
                        <p class="text-muted">يرجى التحقق من الاسم المدخل، حيث أنه مرتبط بمنخرط آخر في قاعدة البيانات.</p>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> الاسم الكامل يجب أن يكون فريداً لكل منخرط.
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
                        <p class="text-muted">يرجى التحقق من رقم الهاتف المدخل، حيث أنه مرتبط بمنخرط آخر في قاعدة البيانات.</p>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> رقم الهاتف يجب أن يكون فريداً لكل منخرط.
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
                        <p class="text-muted">يرجى استخدام بريد إلكتروني آخر، حيث أن هذا البريد مرتبط بمنخرط آخر.</p>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>ملاحظة:</strong> البريد الإلكتروني يجب أن يكون فريداً لكل منخرط.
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- إضافة SweetAlert2 -->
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

            // Initialize DataTable with proper options
            const membersTable = $('#membersTable').DataTable({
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
                responsive: true
            });
            
            // Load election periods for dropdowns
            loadElectionPeriods();
            
            // Function to load election periods
            function loadElectionPeriods() {
                $.ajax({
                    url: 'members.php',
                    type: 'POST',
                    data: { action: 'getElectionPeriods' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data.length > 0) {
                            // Clear existing options except the first one
                            $('#period option:not(:first)').remove();
                            $('#editPeriod option:not(:first)').remove();
                            
                            // Add new options to both dropdowns
                            response.data.forEach(function(period) {
                                const option = `<option value="${period.period_display}">${period.period_display}</option>`;
                                $('#period').append(option);
                                $('#editPeriod').append(option);
                            });
                            
                            // Load members after loading periods
                            loadMembers();
                        } else {
                            console.error('No election periods found or error occurred');
                            // Add a default option if no periods found
                            const defaultOption = '<option value="غير محدد">غير محدد</option>';
                            $('#period').append(defaultOption);
                            $('#editPeriod').append(defaultOption);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading election periods:', error);
                        // Add a default option if error occurs
                        const defaultOption = '<option value="غير محدد">غير محدد</option>';
                        $('#period').append(defaultOption);
                        $('#editPeriod').append(defaultOption);
                    }
                });
            }
            
            function loadMembers(periodFilter = null) {
                // Show loading indicator
                membersTable.clear().draw();
                $('#membersTable tbody').html('<tr><td colspan="14" class="text-center"><i class="fas fa-spinner fa-spin"></i> جاري تحميل البيانات...</td></tr>');
                
                $.ajax({
                    url: 'member_handler.php',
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
                            // Calculate total membership fees
                            let totalFees = 0;
                            
                            // Add data to table
                            response.data.forEach(function(member) {
                                const imageSrc = member.image ? member.image : 'https://placehold.co/50x50';
                                
                                // Add membership fee to total
                                totalFees += parseFloat(member.membership_fee) || 0;
                                
                                // Format membership fee with + sign and green color
                                const formattedFee = parseFloat(member.membership_fee).toLocaleString('ar-MA', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                                
                                membersTable.row.add([
                                    member.row_number, // استخدام الرقم التسلسلي بدلاً من المعرف
                                    `<img src="${imageSrc}" alt="صورة المنخرط" class="table-img">`,
                                    member.full_name,
                                    member.id_card,
                                    member.phone,
                                    member.email || '-',
                                    member.address,
                                    member.education_level,
                                    member.profession,
                                    member.period_display,
                                    member.join_date,
                                    createStatusBadge(member.membership_status),
                                    `<span class="positive-amount">+${formattedFee} درهم</span>`,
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
                            
                            // Update total membership fees display
                            $('#totalMembershipFees').text(totalFees.toLocaleString('ar-MA'));
                        } else {
                            // Show no data message
                            $('#membersTable tbody').html('<tr><td colspan="14" class="text-center">لا توجد بيانات لعرضها</td></tr>');
                            // Reset total membership fees
                            $('#totalMembershipFees').text('0');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading members:', error);
                        $('#membersTable tbody').html('<tr><td colspan="14" class="text-center text-danger">حدث خطأ أثناء تحميل البيانات</td></tr>');
                        // Reset total membership fees
                        $('#totalMembershipFees').text('0');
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
                
                // Open the member details in a new window
                window.open('mem_fiche_pdf.php?id=' + memberId, '_blank');
            });

            // Edit member functionality
            $(document).on('click', '.edit-btn', function() {
                const memberId = $(this).data('id');
                
                // Get member data from server
                $.ajax({
                    url: 'member_handler.php',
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
                            $('#editProfession').val(member.profession);
                            $('#editJoinDate').val(member.join_date);
                            $('#editMembershipStatus').val(member.membership_status);
                            $('#editMembershipFee').val(member.membership_fee);
                
                            // Set the period in the dropdown
                            $('#editPeriod option').each(function() {
                                if ($(this).val() === member.period_display) {
                                    $(this).prop('selected', true);
                                    return false; // Break the loop
                                }
                            });
                
                            // Set image source
                            const imageSrc = member.image ? member.image : 'https://placehold.co/150x150';
                            $('#editImagePreview').attr('src', imageSrc);
                            
                            // Show modal
                            $('#editMemberModal').modal('show');
                        } else {
                            // showNotification(response.message, 'error'); // تم التعليق
                            Swal.fire({ // الإشعار الجديد
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error getting member data:', error);
                        // showNotification('حدث خطأ أثناء جلب بيانات المنخرط', 'error'); // تم التعليق
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء جلب بيانات المنخرط: ' + error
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
                   text: "هل أنت متأكد من رغبتك في حذف هذا المنخرط؟",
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
                    url: 'member_handler.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        memberId: memberId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Show success notification
                            // showNotification(response.message, 'success'); // تم التعليق
                            Swal.fire({
                               icon: 'success',
                               title: 'تم الحذف',
                               text: response.message
                           });
                            
                            // Reload members table
                            loadMembers();
                        } else {
                            // Show error notification
                            // showNotification(response.message, 'error'); // تم التعليق
                            Swal.fire({
                               icon: 'error',
                               title: 'خطأ',
                               text: response.message
                           });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting member:', error);
                        // showNotification('حدث خطأ أثناء حذف المنخرط', 'error'); // تم التعليق
                        Swal.fire({
                           icon: 'error',
                           title: 'خطأ',
                           text: 'حدث خطأ أثناء حذف المنخرط: ' + error
                       });
                    }
                });
            }

            // Save member functionality
            $('#saveMember').click(function() {
                // Remove required attribute from image input before validation
                $('#memberImage').removeAttr('required');
                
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
                
                // Validate form (باقي الكود الأصلي)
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
                    url: 'member_handler.php',
                    type: 'POST',
                    data: formData,
                    contentType: false, // Required for FormData
                    processData: false, // Required for FormData
                    dataType: 'json',
                    success: function(response) {
                        // Re-enable save button
                        $('#saveMember').prop('disabled', false).html('حفظ');
                        
                        if (response.status === 'success') {
                            // Show success notification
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
                            loadMembers();
                        } else {
                            // Show specific error for duplicate fields
                            if (response.status === 'error' && response.field) {
                                // Mark the specific field as invalid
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
                                    default:
                                        // Show general error notification for other types of errors
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'خطأ',
                                            text: response.message
                                        });
                                }
                            } else {
                                // Show general error notification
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
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء حفظ المنخرط: ' + error
                        });
                    }
                });
            });

            // Update member functionality
            $('#updateMember').click(function() {
                // Remove required attribute from image input before validation
                $('#editMemberImage').removeAttr('required');
                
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
                
                // Validate form (باقي الكود الأصلي)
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
                formData.append('profession', $('#editProfession').val());
                formData.append('period', $('#editPeriod').val());
                formData.append('joinDate', $('#editJoinDate').val());
                formData.append('membershipStatus', $('#editMembershipStatus').val());
                formData.append('membershipFee', $('#editMembershipFee').val());
                
                // If file input has a file, add it to FormData
                if ($('#editMemberImage')[0].files.length > 0) {
                    formData.append('memberImage', $('#editMemberImage')[0].files[0]);
                }
                
                // Send data to server
                $.ajax({
                    url: 'member_handler.php',
                    type: 'POST',
                    data: formData,
                    contentType: false, // Required for FormData
                    processData: false, // Required for FormData
                    dataType: 'json',
                    success: function(response) {
                        // Re-enable update button
                        $('#updateMember').prop('disabled', false).html('تحديث');
                        
                        if (response.status === 'success') {
                            // Show success notification
                            Swal.fire({
                                icon: 'success',
                                title: 'تم التحديث',
                                text: response.message
                            });
                            
                            // Close modal
                            $('#editMemberModal').modal('hide');
                            
                            // Reload members table
                            loadMembers();
                        } else {
                            // Show specific error for duplicate fields
                            if (response.status === 'error' && response.field) {
                                // Mark the specific field as invalid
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
                                    default:
                                        // Show general error notification for other types of errors
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'خطأ',
                                            text: response.message
                                        });
                                }
                            } else {
                                // Show general error notification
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
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء تحديث المنخرط: ' + error
                        });
                    }
                });
            });

            // Export to Excel
            $('#exportExcel').click(function(e) {
                e.preventDefault();
                
                // Get table data
                const table = document.getElementById('membersTable');
                const wb = XLSX.utils.table_to_book(table, {sheet: "المنخرطين"});
                
                // Save file
                XLSX.writeFile(wb, "المنخرطين.xlsx");
            });

            // Function to show notification
            function showNotification(message, type) {
                // Create notification element if it doesn't exist
                if ($('#notification').length === 0) {
                    $('body').append('<div id="notification" class="position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>');
                }
                
                // Set notification type
                let bgClass = 'bg-info';
                let icon = 'info-circle';
                
                if (type === 'success') {
                    bgClass = 'bg-success';
                    icon = 'check-circle';
                } else if (type === 'error') {
                    bgClass = 'bg-danger';
                    icon = 'exclamation-circle';
                }
                
                // Create toast element
                const toastId = 'toast-' + Date.now();
                const toast = `
                    <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <i class="fas fa-${icon} me-2"></i> ${message}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="إغلاق"></button>
                        </div>
                    </div>
                `;
                
                // Add toast to notification container
                $('#notification').append(toast);
                
                // Initialize and show toast
                const toastElement = new bootstrap.Toast(document.getElementById(toastId), {
                    delay: 5000,
                    autohide: true
                });
                
                toastElement.show();
                
                // Remove toast after it's hidden
                $(`#${toastId}`).on('hidden.bs.toast', function() {
                    $(this).remove();
                });
            }

            // Function to create status badge based on membership status
            function createStatusBadge(status) {
                let badgeClass = '';
                
                switch(status) {
                    case "نشط":
                        badgeClass = 'bg-success';
                        break;
                    case "في طور المعالجة":
                        badgeClass = 'bg-info';
                        break;
                    case "غير نشط":
                        badgeClass = 'bg-danger';
                        break;
                    default:
                        badgeClass = 'bg-secondary';
                }
                
                return `<span class="badge ${badgeClass}">${status}</span>`;
            }

            // التحقق المباشر عند تغيير قيمة الحقل لإعطاء ملاحظات فورية
            $('#idCard, #phone, #email, #editIdCard, #editPhone, #editEmail').on('input', function() {
                const el = $(this);
                const id = el.attr('id');
                
                // تحديد نوع الحقل
                if (id === 'idCard' || id === 'editIdCard') {
                    // التحقق من صحة رقم بطاقة التعريف (أرقام وحروف فرنسية)
                    if (!el.val() || !/^[A-Za-z0-9]+$/.test(el.val())) {
                        el.addClass('is-invalid');
                    } else {
                        el.removeClass('is-invalid');
                    }
                } else if (id === 'phone' || id === 'editPhone') {
                    // التحقق من صحة رقم الهاتف (10 أرقام)
                    if (!el.val() || !/^[0-9]{10}$/.test(el.val())) {
                        el.addClass('is-invalid');
                    } else {
                        el.removeClass('is-invalid');
                    }
                } else if (id === 'email' || id === 'editEmail') {
                    // التحقق من صحة البريد الإلكتروني
                    if (!el.val() || !/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(el.val())) {
                        el.addClass('is-invalid');
                    } else {
                        el.removeClass('is-invalid');
                    }
                }
            });
            
            // مسح رسائل الخطأ عند إغلاق نوافذ الإضافة والتعديل
            $('#addMemberModal, #editMemberModal').on('hidden.bs.modal', function () {
                // مسح أي رسائل خطأ ظاهرة
                $('.is-invalid').removeClass('is-invalid');
                
                // إعادة تعيين النماذج
                if ($(this).attr('id') === 'addMemberModal') {
                    $('#addMemberForm')[0].reset();
                    $('#imagePreviewContainer').addClass('d-none');
                } else {
                    $('#editMemberForm')[0].reset();
                }
            });
            
            // مسح رسائل الخطأ عند النقر على أزرار الإلغاء
            $('#addMemberModal .btn-secondary, #editMemberModal .btn-secondary').click(function() {
                // مسح أي رسائل خطأ ظاهرة في النافذة الحالية
                const modalId = $(this).closest('.modal').attr('id');
                if (modalId === 'addMemberModal') {
                    $('#addMemberForm .is-invalid').removeClass('is-invalid');
                } else if (modalId === 'editMemberModal') {
                    $('#editMemberForm .is-invalid').removeClass('is-invalid');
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
            
        });
        // Handle password update
        $('#updatePassword').click(function() {
                // Validate form
                if (!$('#changePasswordForm')[0].checkValidity()) {
                    $('#changePasswordForm')[0].reportValidity();
                    return;
                }
                
                // Get form values
                const currentPassword = $('#currentPassword').val();
                const newPassword = $('#newPassword').val();
                const confirmPassword = $('#confirmPassword').val();
                
                // Reset error messages
                $('#currentPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#confirmPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#passwordSuccessMessage').addClass('d-none');
                
                // Check if new password and confirmation match
                if (newPassword !== confirmPassword) {
                    $('#confirmPasswordError').text('كلمة المرور الجديدة وتأكيدها غير متطابقين');
                    $('#confirmPassword').addClass('is-invalid');
                    return;
                }
                
                // In a real application, send AJAX request to verify current password and update if correct
                $.ajax({
                    url: 'verify_password.php',
                    type: 'POST',
                    data: {
                        action: 'verifyPassword',
                        currentPassword: currentPassword,
                        newPassword: newPassword,
                        association_id: <?php echo $_SESSION['association_id']; ?>
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Show success message
                            $('#passwordSuccessMessage').removeClass('d-none');
                            
                            // Reset form after 2 seconds and close modal
                            setTimeout(function() {
                                $('#changePasswordForm')[0].reset();
                                $('#passwordSuccessMessage').addClass('d-none');
                                $('#changePasswordModal').modal('hide');
                            }, 2000);
                        } else {
                            // Show error for incorrect current password
                            $('#currentPasswordError').text('كلمة المرور الحالية غير صحيحة');
                            $('#currentPassword').addClass('is-invalid');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating password:', error);
                        $('#currentPasswordError').text('حدث خطأ أثناء تحديث كلمة المرور');
                        $('#currentPassword').addClass('is-invalid');
                    }
                });
            });
            
            // Reset form when modal is hidden
            $('#changePasswordModal').on('hidden.bs.modal', function () {
                $('#changePasswordForm')[0].reset();
                $('#currentPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#confirmPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#passwordSuccessMessage').addClass('d-none');
            });
            
            // Load election periods for PDF export modal
            $('#exportPdf').click(function() {
                // Get election periods
                $.ajax({
                    url: 'members.php',
                    type: 'POST',
                    data: {
                        action: 'getElectionPeriods'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Clear previous options except the first one
                            $('#pdfElectionPeriod option:not(:first)').remove();
                            
                            // Add new options
                            $.each(response.data, function(index, period) {
                                $('#pdfElectionPeriod').append(
                                    $('<option></option>').val(period.period_display).text(period.period_display)
                                );
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading election periods:', error);
                    }
                });
            });
            
            // Handle PDF generation
            $('#generatePdf').click(function() {
                // Submit the form
                $('#pdfExportForm').submit();
                
                // Close the modal after submission
                setTimeout(function() {
                    $('#pdfExportModal').modal('hide');
                }, 500);
            });
            
            // Reset form when PDF modal is hidden
            $('#pdfExportModal').on('hidden.bs.modal', function () {
                $('#pdfExportForm')[0].reset();
                // Reset to default values
                $('#pdfElectionPeriod').val('all');
                $('#pdfMembershipStatus').val('all');
                $('#pdfStartDate').val('');
                $('#pdfEndDate').val('');
            });
            
            // Ensure focus on the ID card field when Duplicate ID Card modal is closed
            $('#duplicateIdCardModal').on('hidden.bs.modal', function () {
                // Focus on the ID card field that needs correction
                if ($('#addMemberModal').hasClass('show')) {
                    $('#idCard').focus();
                } else if ($('#editMemberModal').hasClass('show')) {
                    $('#editIdCard').focus();
                }
            });
            
            // When the "فهمت" button is clicked in the duplicate modal
            $('#duplicateIdCardModal .btn-primary').click(function() {
                // The modal will be hidden automatically due to data-bs-dismiss="modal"
                // Focus on the ID card field that needs correction
                if ($('#addMemberModal').hasClass('show')) {
                    setTimeout(function() {
                        $('#idCard').focus().select();
                    }, 500);
                } else if ($('#editMemberModal').hasClass('show')) {
                    setTimeout(function() {
                        $('#editIdCard').focus().select();
                    }, 500);
                }
            });
            
            // Add event handlers for duplicate field modals
            $('#duplicateIdCardModal, #duplicateFullNameModal, #duplicatePhoneModal, #duplicateEmailModal').on('hidden.bs.modal', function () {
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
                        }
                    }
                }, 500);
            });
    </script>
    
    <!-- إضافة ملف مخططات المنخرطين -->
    <script src="member_charts.js"></script>

    <!-- نافذة إعدادات تحميل PDF المنبثقة -->
    <div class="modal fade" id="pdfExportModal" tabindex="-1" aria-labelledby="pdfExportModalLabel" aria-hidden="true" dir="rtl">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfExportModalLabel">إعدادات تحميل PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <form id="pdfExportForm" method="post" target="_blank" action="member_pdf_export.php">
                        <div class="mb-3">
                            <label for="pdfElectionPeriod" class="form-label">الفترة الانتدابية:</label>
                            <select class="form-select" id="pdfElectionPeriod" name="electionPeriod">
                                <option value="all" selected>جميع الفترات الانتدابية</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="pdfMembershipStatus" class="form-label">حالة الانخراط:</label>
                            <select class="form-select" id="pdfMembershipStatus" name="membershipStatus">
                                <option value="all" selected>جميع حالات الانخراط</option>
                                <option value="في طور المعالجة">في طور المعالجة</option>
                                <option value="نشط">نشط</option>
                                <option value="غير نشط">غير نشط</option>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="pdfStartDate" class="form-label">تاريخ الانخراط من:</label>
                                <input type="date" class="form-control" id="pdfStartDate" name="startDate">
                            </div>
                            <div class="col-md-6">
                                <label for="pdfEndDate" class="form-label">إلى:</label>
                                <input type="date" class="form-control" id="pdfEndDate" name="endDate">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-danger" id="generatePdf">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>