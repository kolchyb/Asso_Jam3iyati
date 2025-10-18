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

// Function to get members for the current association
function getMembers() {
    global $pdo;
    
    try {
        // Get association_id from session
        $associationId = $_SESSION['association_id'];
        
        // Prepare SQL statement to get members with join date
        $sql = "SELECT id, full_name, join_date FROM members 
                WHERE association_id = :association_id 
                ORDER BY full_name";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['association_id' => $associationId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching members: " . $e->getMessage());
        return [];
    }
}


// Handle AJAX request to load election periods
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getElectionPeriods') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getElectionPeriods()]);
    exit();
}

// Handle AJAX request to load members
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'getMembers') {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'data' => getMembers()]);
    exit();
}


?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لائحة الأنشطة - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <style>
         @font-face {
            font-family: 'Tajawal';
            src: url('font/Tajawal-Regular.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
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

        body {
            font-family: 'Tajawal', sans-serif !important;
            background-color: #f8f9fa;
            padding-bottom: 60px; /* Add padding to prevent content from being hidden behind fixed footer */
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
        
        /* Multi-select styling for activity responsible */
        select[multiple] {
            height: 150px;
            padding: 0.5rem;
        }
        
        select[multiple] option {
            padding: 0.5rem;
            margin-bottom: 2px;
            border-radius: 3px;
        }
        
        select[multiple] option:hover {
            background-color: #f8f9fa;
        }
        
        select[multiple] option:checked {
            background-color: #1a5f7a;
            color: white;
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
                        <a class="nav-link dropdown-toggle" href="#" id="meetingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                        <a class="nav-link dropdown-toggle active" href="#" id="activitiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                <h2>لائحة الأنشطة</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                        <i class="fas fa-plus me-1"></i> إضافة نشاط جديد
                        </button>
                </div>
                    </div>
                    
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-calendar-alt me-2"></i>
                    قائمة الأنشطة
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="activitiesTable" class="table table-bordered table-hover">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم النشاط</th>
                                    <th>اسم النشاط</th>
                                    <th>موضوع النشاط</th>
                                    <th>المكان</th>
                                    <th>تاريخ النشاط</th>
                                    <th>وقت البداية</th>
                                    <th>وقت النهاية</th>
                                    <th>عدد الحضور</th>
                                    <th>الفترة الانتدابية</th>
                                    <th>المسئول عن النشاط</th>
                                    <th>مجال النشاط</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                              <!-- سيتم ملؤها بواسطة DataTables -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- قسم الإحصائيات والمخططات البيانية للأنشطة -->
    <div class="container-fluid">
        <div class="card mt-4 mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center" id="activitiesStatisticsHeader" style="cursor: pointer;">
                <div>
                    <i class="fas fa-chart-pie me-2"></i>
                    إحصائيات ومخططات الأنشطة
                </div>
                <button class="btn btn-sm btn-light" id="toggleActivityCharts">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
            <div class="card-body" id="activitiesStatisticsBody">
                <div class="row">
                    <!-- مخطط أعمدة مجال النشاط بدلالة عدد الحضور -->
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="chart-container" style="position: relative; height: 250px; max-width: 100%;">
                                <canvas id="activityFieldsAttendanceChart"></canvas>
                            </div>
                            <div class="card-footer text-center">
                                <h6 class="text-muted fw-bold">مجالات الأنشطة بدلالة عدد الحضور</h6>
                            </div>
                        </div>
                    </div>
                    
                    <!-- مخطط خطي يبين أشهر السنة بدلالة عدد الأنشطة -->
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="chart-container" style="position: relative; height: 250px; max-width: 100%;">
                                <canvas id="activitiesByMonthChart"></canvas>
                            </div>
                            <div class="card-footer text-center">
                                <small class="text-muted fw-bold">عدد الأنشطة حسب الأشهر</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- مخطط دائري يبين نسب الأنشطة حسب المجالات -->
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="chart-container" style="position: relative; height: 250px; max-width: 100%;">
                                <canvas id="activitiesByFieldChart"></canvas>
                            </div>
                            <div class="card-footer text-center">
                                <small class="text-muted fw-bold">توزيع الأنشطة حسب المجالات</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Activity Modal -->
    <div class="modal fade" id="addActivityModal" tabindex="-1" aria-labelledby="addActivityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addActivityModalLabel">إضافة نشاط جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addActivityForm">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="activityName" class="form-label">اسم النشاط</label>
                                    <input type="text" class="form-control" id="activityName" name="activityName" required>
                                </div>
                                <div class="mb-3">
                                    <label for="activityTopic" class="form-label">موضوع النشاط</label>
                                    <textarea class="form-control" id="activityTopic" name="activityTopic" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="activityLocation" class="form-label">المكان</label>
                                    <input type="text" class="form-control" id="activityLocation" name="activityLocation" required>
                                </div>
                                <div class="mb-3">
                                    <label for="activityDate" class="form-label">تاريخ النشاط</label>
                                    <input type="date" class="form-control" id="activityDate" name="activityDate" required>
                                </div>
                                <div class="mb-3">
                                    <label for="activityResponsible" class="form-label">المسؤول عن النشاط</label>
                                    <select class="form-select" id="activityResponsible" name="activityResponsible" required>
                                        <option value="" selected disabled>-- اختر المسؤول عن النشاط --</option>
                                        <!-- سيتم تحميل قائمة المنخرطين هنا بواسطة JavaScript -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="startTime" class="form-label">وقت البداية</label>
                                    <input type="time" class="form-control" id="startTime" name="startTime" required>
                                </div>
                                <div class="mb-3">
                                    <label for="endTime" class="form-label">وقت النهاية</label>
                                    <input type="time" class="form-control" id="endTime" name="endTime" required>
                                </div>
                                <div class="mb-3">
                                    <label for="attendeesCount" class="form-label">عدد الحضور</label>
                                    <input type="number" class="form-control" id="attendeesCount" name="attendeesCount" min="0" required>
                                </div>
                                <div class="mb-3">
                                    <label for="electionPeriod" class="form-label">الفترة الانتدابية</label>
                                    <select class="form-select" id="electionPeriod" name="electionPeriod" required>
                                        <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                        <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="activityField" class="form-label">مجال النشاط</label>
                                    <select class="form-select" id="activityField" name="activityField" required>
                                        <option value="" selected disabled>-- اختر مجال النشاط --</option>
                                        <option value="المجال الاجتماعي والتضامن">المجال الاجتماعي والتضامن</option>
                                        <option value="المجال الثقفي والفني">المجال الثقفي والفني</option>
                                        <option value="المجال الرياضي">المجال الرياضي</option>
                                        <option value="المجال التعليمي والتربوي">المجال التعليمي والتربوي</option>
                                        <option value="المجال البيئي">المجال البيئي</option>
                                        <option value="المجال الصحي">المجال الصحي</option>
                                        <option value="المجال الحقوقي">المجال الحقوقي</option>
                                        <option value="المجال الشبابي">المجال الشبابي</option>
                                        <option value="المجال التنموي">المجال التنموي</option>
                                        <option value="مجال حقوق المرأة">مجال حقوق المرأة</option>
                                        <option value="المجال الديني">المجال الديني</option>
                                        <option value="المجال العلمي والتكنولوجي">المجال العلمي والتكنولوجي</option>
                                        <option value="المجال السياحي والثؤاثس">المجال السياحي والتراث</option>
                                        <option value="المجال الاعلامي">المجال الاعلامي</option>
                                        <option value="المجال التعاون الدولي">المجال التعاون الدولي</option>
                                        <option value="مجال حماية الحيوانات">مجال حماية الحيوانات</option>
                                        <option value="مجال أخر">مجال أخر</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelAddActivity" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveActivity">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Activity Modal -->
    <div class="modal fade" id="editActivityModal" tabindex="-1" aria-labelledby="editActivityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editActivityModalLabel">تعديل النشاط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editActivityForm">
                        <input type="hidden" id="editActivityId">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editActivityName" class="form-label">اسم النشاط</label>
                                    <input type="text" class="form-control" id="editActivityName" name="editActivityName" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editActivityTopic" class="form-label">موضوع النشاط</label>
                                    <textarea class="form-control" id="editActivityTopic" name="editActivityTopic" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="editActivityLocation" class="form-label">المكان</label>
                                    <input type="text" class="form-control" id="editActivityLocation" name="editActivityLocation" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editActivityDate" class="form-label">تاريخ النشاط</label>
                                    <input type="date" class="form-control" id="editActivityDate" name="editActivityDate" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editActivityResponsible" class="form-label">المسؤول عن النشاط</label>
                                    <select class="form-select" id="editActivityResponsible" name="editActivityResponsible" required>
                                        <option value="" selected disabled>-- اختر المسؤول عن النشاط --</option>
                                        <!-- سيتم تحميل قائمة المنخرطين هنا بواسطة JavaScript -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editStartTime" class="form-label">وقت البداية</label>
                                    <input type="time" class="form-control" id="editStartTime" name="editStartTime" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editEndTime" class="form-label">وقت النهاية</label>
                                    <input type="time" class="form-control" id="editEndTime" name="editEndTime" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editAttendeesCount" class="form-label">عدد الحضور</label>
                                    <input type="number" class="form-control" id="editAttendeesCount" name="editAttendeesCount" min="0" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editElectionPeriod" class="form-label">الفترة الانتدابية</label>
                                    <select class="form-select" id="editElectionPeriod" name="editElectionPeriod" required>
                                        <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                        <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="editActivityField" class="form-label">مجال النشاط</label>
                                    <select class="form-select" id="editActivityField" name="editActivityField" required>
                                        <option value="" selected disabled>-- اختر مجال النشاط --</option>
                                        <option value="المجال الاجتماعي والتضامن">المجال الاجتماعي والتضامن</option>
                                        <option value="المجال الثقفي والفني">المجال الثقفي والفني</option>
                                        <option value="المجال الرياضي">المجال الرياضي</option>
                                        <option value="المجال التعليمي والتربوي">المجال التعليمي والتربوي</option>
                                        <option value="المجال البيئي">المجال البيئي</option>
                                        <option value="المجال الصحي">المجال الصحي</option>
                                        <option value="المجال الحقوقي">المجال الحقوقي</option>
                                        <option value="المجال الشبابي">المجال الشبابي</option>
                                        <option value="المجال التنموي">المجال التنموي</option>
                                        <option value="مجال حقوق المرأة">مجال حقوق المرأة</option>
                                        <option value="المجال الديني">المجال الديني</option>
                                        <option value="المجال العلمي والتكنولوجي">المجال العلمي والتكنولوجي</option>
                                        <option value="المجال السياحي والثؤاثس">المجال السياحي والتراث</option>
                                        <option value="المجال الاعلامي">المجال الاعلامي</option>
                                        <option value="المجال التعاون الدولي">المجال التعاون الدولي</option>
                                        <option value="مجال حماية الحيوانات">مجال حماية الحيوانات</option>
                                        <option value="مجال أخر">مجال أخر</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelEditActivity" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateActivity">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Activity Modal -->
    <div class="modal fade" id="viewActivityModal" tabindex="-1" aria-labelledby="viewActivityModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewActivityModalLabel">تفاصيل النشاط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>رقم النشاط:</strong>
                            <p id="viewActivityId"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>اسم النشاط:</strong>
                            <p id="viewActivityName"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <strong>موضوع النشاط:</strong>
                            <p id="viewActivityTopic"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>المكان:</strong>
                            <p id="viewActivityLocation"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>تاريخ النشاط:</strong>
                            <p id="viewActivityDate"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>وقت البداية:</strong>
                            <p id="viewStartTime"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>وقت النهاية:</strong>
                            <p id="viewEndTime"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>عدد الحضور:</strong>
                            <p id="viewAttendeesCount"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>الفترة الانتدابية:</strong>
                            <p id="viewElectionPeriod"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>المسئول عن النشاط:</strong>
                            <p id="viewActivityResponsible"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>مجال النشاط:</strong>
                            <p id="viewActivityField"></p>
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
                    هل أنت متأكد من رغبتك في حذف هذا النشاط؟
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

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>

    <script>
        // حل مشكلة تحرك الصفحة عند فتح المودال
        $(document).ready(function() {
            // معالجة مشكلة تحرك الصفحة عند فتح المودال
            const scrollBarWidth = window.innerWidth - document.documentElement.clientWidth;
            
            // تحديد العناصر التي سيتم تطبيق الضبابية عليها
            const contentElements = '.navbar, .content, footer';

            // إضافة تأثير الضبابية عند فتح أي نافذة منبثقة
            $('.modal').on('show.bs.modal', function () {
                $(contentElements).addClass('blur-effect');
                
                // حفظ وضع التمرير الحالي
                const scrollY = window.scrollY;
                
                // إضافة تباعد يساوي عرض شريط التمرير للحفاظ على ثبات المحتوى
                document.body.style.paddingRight = scrollBarWidth + 'px';
                
                // تثبيت الصفحة في مكانها
                document.body.style.position = 'fixed';
                document.body.style.top = `-${scrollY}px`;
                document.body.style.width = '100%';
            });
            
            // إزالة تأثير الضبابية عند إغلاق النافذة المنبثقة
            $('.modal').on('hidden.bs.modal', function () {
                $(contentElements).removeClass('blur-effect');
                
                // استعادة وضع التمرير الأصلي
                const scrollY = parseInt(document.body.style.top || '0') * -1;
                
                // إعادة الصفحة إلى وضعها الطبيعي
                document.body.style.position = '';
                document.body.style.top = '';
                document.body.style.paddingRight = '';
                document.body.style.width = '';
                
                // التمرير إلى الموضع السابق
                window.scrollTo(0, scrollY);
            });
        });

        $(document).ready(function() {
            // تهيئة جدول البيانات باستخدام AJAX
            let activitiesTable = $('#activitiesTable').DataTable({
                processing: true,
                serverSide: false,
                ajax: {
                    url: 'activity_handler.php',
                    type: 'POST',
                    data: function(d) {
                        d.action = 'load';
                        // إضافة معرف الفترة الانتدابية إذا تم اختياره
                        if ($('#periodFilter').val()) {
                            d.electionPeriodId = $('#periodFilter').val();
                        }
                    },
                    dataSrc: function(json) {
                        console.log("Server response:", json);
                        
                        // التحقق من نجاح الاستجابة
                        if (json.status === 'success' && json.data) {
                            // معالجة البيانات قبل عرضها
                            return json.data.map(function(activity, index) {
                                const activityDate = new Date(activity.activity_date);
                                const formattedDate = activityDate.toLocaleDateString('ar-MA');
                                
                                const startTime = activity.start_time ? activity.start_time.substring(0, 5) : '';
                                const endTime = activity.end_time ? activity.end_time.substring(0, 5) : '';
                                
                                // إنشاء أزرار الإجراءات
                                const actionsButtons = `
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-info btn-sm view-activity" data-id="${activity.activity_id}" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm edit-activity" data-id="${activity.activity_id}" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-danger btn-sm delete-activity" data-id="${activity.activity_id}" title="حذف">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                `;
                                
                                // إرجاع مصفوفة البيانات
                                return {
                                    'DT_RowId': 'activity-' + activity.activity_id,
                                    '0': activity.row_number || (index + 1),
                                    '1': activity.activity_name || '',
                                    '2': activity.activity_subject || '',
                                    '3': activity.location || '',
                                    '4': formattedDate,
                                    '5': startTime,
                                    '6': endTime,
                                    '7': activity.attendance_count || 0,
                                    '8': activity.period_display || '',
                                    '9': activity.activity_supervisor || '',
                                    '10': activity.activity_field || '',
                                    '11': actionsButtons
                                };
                            });
                        }
                        return [];
                    }
                },
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json',
                },
                columnDefs: [
                    { className: "text-center", targets: "_all" },
                    { orderable: false, targets: -1 }
                ],
                order: [[0, 'asc']],
                responsive: true,
                dom: '<"d-flex justify-content-between align-items-center"lf>rt<"d-flex justify-content-between align-items-center"ip>'
            });
            
            // تحديث الجدول عند تغيير الفترة الانتدابية
            $(document).on('change', '#periodFilter', function() {
                activitiesTable.ajax.reload();
            });
            
            // تحميل الفترات الانتدابية في النماذج
            loadElectionPeriods();
            
            // تحميل المنخرطين النشطين للاختيار منهم كمسؤولين عن النشاط
            loadMembersForActivity();
            
            // إضافة مستمع لزر إضافة نشاط جديد
            $('#addActivityButton').click(function() {
                $('#addActivityModal').modal('show');
            });
            
            /**
             * دالة لعرض رسالة إشعار باستخدام SweetAlert2
             * 
             * @param {string} title - عنوان الرسالة
             * @param {string} text - نص الرسالة
             * @param {string} icon - نوع الأيقونة (success, error, warning, info, question)
             */
            function showSwalNotification(title, text, icon) {
                Swal.fire({
                    title: title,
                    text: text,
                    icon: icon,
                    confirmButtonText: 'حسناً'
                });
            }
            
            /**
             * تحميل الفترات الانتدابية في نماذج الإضافة والتعديل
             */
            function loadElectionPeriods() {
                $.ajax({
                    url: 'activity_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getElectionPeriods'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data.length > 0) {
                            // تفريغ قوائم الخيارات
                            $('#electionPeriod, #editElectionPeriod, #periodFilter').find('option:not(:first)').remove();
                            
                            // إضافة خيارات من استجابة السيرفر
                            response.data.forEach(function(period) {
                                const option = `<option value="${period.id}">${period.period_display}</option>`;
                                $('#electionPeriod, #editElectionPeriod, #periodFilter').append(option);
                            });
                        } else if (response.status !== 'success') {
                             showSwalNotification('خطأ', 'فشل تحميل الفترات الانتدابية: ' + response.message, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading election periods:', error);
                        showSwalNotification('خطأ', 'حدث خطأ أثناء تحميل الفترات الانتدابية', 'error');
                    }
                });
            }
            
            /**
             * تحميل المنخرطين النشطين للاختيار منهم كمسؤولين عن النشاط
             */
            function loadMembersForActivity() {
                $.ajax({
                    url: 'activities_list.php',
                    type: 'POST',
                    data: {
                        action: 'getMembers'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // تفريغ القوائم المنسدلة
                            $('#activityResponsible, #editActivityResponsible').find('option:not(:first)').remove();
                            
                            // إضافة المنخرطين كخيارات
                            response.data.forEach(function(member) {
                                // تنسيق تاريخ الانخراط
                                const joinDate = new Date(member.join_date);
                                const formattedDate = joinDate.toLocaleDateString('ar-MA');
                                
                                const option = `<option value="${member.full_name}">${member.full_name} (تاريخ الانخراط: ${formattedDate})</option>`;
                                $('#activityResponsible').append(option);
                                $('#editActivityResponsible').append(option);
                            });
                        } else {
                            console.error('Error loading members:', response.message);
                            showSwalNotification('خطأ', 'فشل تحميل قائمة المنخرطين', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error loading members:', error);
                        showSwalNotification('خطأ', 'حدث خطأ أثناء تحميل قائمة المنخرطين', 'error');
                    }
                });
            }
            
            /**
             * تصدير بيانات الأنشطة إلى Excel
             */
            $('#exportExcel').click(function(e) {
                e.preventDefault();
                
                // الحصول على بيانات الجدول
                const table = document.getElementById('activitiesTable');
                const wb = XLSX.utils.table_to_book(table, {sheet: "الأنشطة"});
                
                // حفظ الملف
                XLSX.writeFile(wb, "قائمة_الأنشطة.xlsx");
            });
            
            // إعادة تعيين نماذج الإضافة والتعديل عند إغلاق النوافذ المنبثقة
            $('#addActivityModal, #editActivityModal').on('hidden.bs.modal', function() {
                // إعادة تعيين النموذج
                if ($(this).attr('id') === 'addActivityModal') {
                    $('#addActivityForm')[0].reset();
                } else {
                    $('#editActivityForm')[0].reset();
                }
            });
            
            // إضافة مستمع لأزرار الإلغاء
            $('#cancelAddActivity, #cancelEditActivity').click(function() {
                // إغلاق النافذة المنبثقة المناسبة
                if ($(this).attr('id') === 'cancelAddActivity') {
                    $('#addActivityModal').modal('hide');
                } else {
                    $('#editActivityModal').modal('hide');
                }
            });

            // إضافة مكتبة Chart.js
            const chartScript = document.createElement('script');
            chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
            document.head.appendChild(chartScript);

            chartScript.onload = function() {
                // تهيئة المخططات البيانية بعد تحميل مكتبة Chart.js
                initializeCharts();
            };

            // متغيرات للمخططات البيانية
            let activityFieldsAttendanceChart;
            let activitiesByMonthChart;
            let activitiesByFieldChart;

            // دالة تهيئة المخططات البيانية
            function initializeCharts() {
                // تهيئة مخطط مجالات الأنشطة وعدد الحضور
                const activityFieldsAttendanceCtx = document.getElementById('activityFieldsAttendanceChart').getContext('2d');
                activityFieldsAttendanceChart = new Chart(activityFieldsAttendanceCtx, {
                    type: 'bar',
                    data: {
                        labels: [],
                        datasets: [{
                            label: 'عدد الحضور',
                            data: [],
                            backgroundColor: [
                                'rgba(75, 192, 192, 0.7)',
                                'rgba(54, 162, 235, 0.7)',
                                'rgba(153, 102, 255, 0.7)',
                                'rgba(255, 206, 86, 0.7)',
                                'rgba(255, 99, 132, 0.7)',
                                'rgba(255, 159, 64, 0.7)'
                            ],
                            borderColor: [
                                'rgba(75, 192, 192, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(255, 99, 132, 1)',
                                'rgba(255, 159, 64, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                }
                            },
                            tooltip: {
                                titleFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                bodyFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                callbacks: {
                                    label: function(context) {
                                        return `عدد الحضور: ${context.raw}`;
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'مجالات الأنشطة بدلالة عدد الحضور',
                                font: {
                                    family: 'Cairo',
                                    size: 16,
                                    weight: 'bold'
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'عدد الحضور',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'المجالات',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    }
                                }
                            }
                        }
                    }
                });

                 // تهيئة مخطط الأنشطة حسب الأشهر
                 const activitiesByMonthCtx = document.getElementById('activitiesByMonthChart').getContext('2d');
                activitiesByMonthChart = new Chart(activitiesByMonthCtx, {
                    type: 'line',
                    data: {
                        labels: [],
                        datasets: [{
                            label: 'عدد الأنشطة',
                            data: [],
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            borderWidth: 3,
                            tension: 0.1,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top',
                                labels: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                }
                            },
                            tooltip: {
                                titleFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                bodyFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                callbacks: {
                                    label: function(context) {
                                        return `عدد الأنشطة: ${context.raw}`;
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'عدد الأنشطة حسب الأشهر',
                                font: {
                                    family: 'Cairo',
                                    size: 16,
                                    weight: 'bold'
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'عدد الأنشطة',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'الأشهر',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    }
                                }
                            }
                        }
                    }
                });

                // تهيئة مخطط توزيع الأنشطة حسب المجالات
                const activitiesByFieldCtx = document.getElementById('activitiesByFieldChart').getContext('2d');
                activitiesByFieldChart = new Chart(activitiesByFieldCtx, {
                    type: 'doughnut',
                    data: {
                        labels: [],
                        datasets: [{
                            data: [],
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.7)',
                                'rgba(54, 162, 235, 0.7)',
                                'rgba(255, 206, 86, 0.7)',
                                'rgba(75, 192, 192, 0.7)',
                                'rgba(153, 102, 255, 0.7)',
                                'rgba(255, 159, 64, 0.7)',
                                'rgba(201, 203, 207, 0.7)',
                                'rgba(94, 233, 133, 0.7)',
                                'rgba(242, 140, 40, 0.7)',
                                'rgba(166, 85, 215, 0.7)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)',
                                'rgba(201, 203, 207, 1)',
                                'rgba(94, 233, 133, 1)',
                                'rgba(242, 140, 40, 1)',
                                'rgba(166, 85, 215, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'right',
                                labels: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    padding: 15
                                }
                            },
                            tooltip: {
                                titleFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                bodyFont: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw || 0;
                                        const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                                        const percentage = Math.round((value / total) * 100);
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'توزيع الأنشطة حسب المجالات',
                                font: {
                                    family: 'Cairo',
                                    size: 16,
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                });

                // تحميل بيانات المخططات
                loadChartsData();
            }

            // دالة لتحميل بيانات المخططات
            function loadChartsData() {
                // تحميل بيانات مجالات الأنشطة وعدد الحضور
                $.ajax({
                    url: 'activity_statistics_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getActivityFieldsAttendance'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            updateActivityFieldsAttendanceChart(response.data);
                        } else {
                            console.error('Error loading activity fields attendance data:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error for activity fields attendance:', error);
                    }
                });

                // تحميل بيانات الأنشطة حسب الأشهر
                $.ajax({
                    url: 'activity_statistics_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getActivitiesByMonth'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            updateActivitiesByMonthChart(response.data);
                        } else {
                            console.error('Error loading activities by month data:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error for activities by month:', error);
                    }
                });

                // تحميل بيانات توزيع الأنشطة حسب المجالات
                $.ajax({
                    url: 'activity_statistics_handler.php',
                    type: 'POST',
                    data: {
                        action: 'getActivitiesByField'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            updateActivitiesByFieldChart(response.data);
                        } else {
                            console.error('Error loading activities by field data:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error for activities by field:', error);
                    }
                });
            }

            // دالة لتحديث مخطط مجالات الأنشطة وعدد الحضور
            function updateActivityFieldsAttendanceChart(data) {
                if (!activityFieldsAttendanceChart || !data || data.length === 0) return;

                const labels = data.map(item => item.activity_field);
                const attendance = data.map(item => parseInt(item.total_attendance));

                activityFieldsAttendanceChart.data.labels = labels;
                activityFieldsAttendanceChart.data.datasets[0].data = attendance;
                activityFieldsAttendanceChart.update();
            }

            // دالة لتحديث مخطط الأنشطة حسب الأشهر
            function updateActivitiesByMonthChart(data) {
                if (!activitiesByMonthChart || !data || !data.labels || data.labels.length === 0) return;

                // تحويل أسماء الأشهر الإنجليزية إلى العربية
                const arabicMonthLabels = data.labels.map(function(monthLabel) {
                    // تقسيم نص الشهر إلى اسم الشهر والسنة
                    let parts = monthLabel.split(' ');
                    let month = parts[0]; // اسم الشهر بالإنجليزية
                    let year = parts[1]; // السنة
                    
                    // ترجمة أسماء الأشهر الإنجليزية إلى العربية
                    const monthsMap = {
                        'January': 'يناير',
                        'February': 'فبراير',
                        'March': 'مارس',
                        'April': 'أبريل',
                        'May': 'مايو',
                        'June': 'يونيو',
                        'July': 'يوليو',
                        'August': 'أغسطس',
                        'September': 'سبتمبر',
                        'October': 'أكتوبر',
                        'November': 'نوفمبر',
                        'December': 'ديسمبر'
                    };
                    
                    // استخدام الترجمة العربية إذا كانت متاحة، وإلا الإبقاء على الاسم الإنجليزي
                    let arabicMonth = monthsMap[month] || month;
                    
                    // إعادة الشهر باللغة العربية مع السنة
                    return arabicMonth + ' ' + year;
                });
                
                // تعيين الأشهر المترجمة كمحور سيني
                activitiesByMonthChart.data.labels = arabicMonthLabels;

                // إنشاء مجموعة بيانات لعدد الأنشطة
                activitiesByMonthChart.data.datasets = [{
                    label: 'عدد الأنشطة',
                    data: data.counts,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderWidth: 2,
                    tension: 0.1,
                    fill: true
                }];

                activitiesByMonthChart.update();
            }

            // دالة لتحديث مخطط توزيع الأنشطة حسب المجالات
            function updateActivitiesByFieldChart(data) {
                if (!activitiesByFieldChart || !data || data.length === 0) return;

                const labels = data.map(item => item.activity_field);
                const counts = data.map(item => parseInt(item.activity_count));

                activitiesByFieldChart.data.labels = labels;
                activitiesByFieldChart.data.datasets[0].data = counts;
                activitiesByFieldChart.update();
            }

            // تطبيق إظهار/إخفاء قسم الإحصائيات
            $('#activitiesStatisticsHeader, #toggleActivityCharts').on('click', function() {
                $('#activitiesStatisticsBody').slideToggle();
                const icon = $('#toggleActivityCharts').find('i');
                icon.toggleClass('fa-chevron-down fa-chevron-up');
            });

            // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل أو الحذف
            $('#saveActivity, #updateActivity').on('click', function() {
                // تحديد نوع الإجراء (إضافة أم تعديل)
                const isAddAction = $(this).attr('id') === 'saveActivity';
                
                if (isAddAction) {
                    // التحقق من صحة نموذج الإضافة
                    if (!validateAddActivityForm()) {
                        return;
                    }
                    
                    // جمع بيانات النموذج
                    const formData = {
                        action: 'save',
                        activityName: $('#activityName').val(),
                        activityTopic: $('#activityTopic').val(),
                        activityLocation: $('#activityLocation').val(),
                        activityDate: $('#activityDate').val(),
                        startTime: $('#startTime').val(),
                        endTime: $('#endTime').val(),
                        attendeesCount: $('#attendeesCount').val(),
                        electionPeriod: $('#electionPeriod').val(),
                        activityResponsible: $('#activityResponsible').val(),
                        activityField: $('#activityField').val()
                    };
                    
                    // إرسال البيانات إلى السيرفر
                    $.ajax({
                        url: 'activity_handler.php',
                        type: 'POST',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                // إغلاق النافذة المنبثقة
                                $('#addActivityModal').modal('hide');
                                
                                // إعادة تعيين النموذج
                                $('#addActivityForm')[0].reset();
                                
                                // إظهار رسالة النجاح
                                Swal.fire({
                                    icon: 'success',
                                    title: 'تمت العملية بنجاح',
                                    text: response.message || 'تم إضافة النشاط بنجاح',
                                    confirmButtonText: 'حسناً'
                                });
                                
                                // إعادة تحميل قائمة الأنشطة
                                loadActivities();
                                
                                // تحديث المخططات البيانية
                                loadChartsData();
                            } else {
                                // إظهار رسالة الخطأ
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطأ',
                                    text: response.message || 'حدث خطأ أثناء إضافة النشاط',
                                    confirmButtonText: 'حسناً'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            // إظهار رسالة خطأ الاتصال
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ في الاتصال',
                                text: 'حدث خطأ أثناء الاتصال بالسيرفر: ' + error,
                                confirmButtonText: 'حسناً'
                            });
                        }
                    });
                } else {
                    // معالجة تحديث النشاط (سيتم تنفيذها في وقت لاحق)
                }
            });

            // دالة للتحقق من صحة نموذج إضافة النشاط
            function validateAddActivityForm() {
                // إزالة رسائل الخطأ السابقة
                $('#addActivityForm .is-invalid').removeClass('is-invalid');
                $('#addActivityForm .invalid-feedback').remove();
                
                let isValid = true;
                
                // التحقق من كل حقل مطلوب
                $('#addActivityForm [required]').each(function() {
                    const $field = $(this);
                    if (!$field.val()) {
                        isValid = false;
                        
                        // إضافة فئة الخطأ
                        $field.addClass('is-invalid');
                        
                        // إضافة رسالة الخطأ
                        $field.after('<div class="invalid-feedback">هذا الحقل مطلوب</div>');
                    }
                });
                
                // التحقق من صحة وقت البداية والنهاية
                const startTime = $('#startTime').val();
                const endTime = $('#endTime').val();
                
                if (startTime && endTime && startTime >= endTime) {
                    isValid = false;
                    $('#endTime').addClass('is-invalid');
                    $('#endTime').after('<div class="invalid-feedback">يجب أن يكون وقت النهاية بعد وقت البداية</div>');
                }
                
                return isValid;
            }

            // تحديث المخططات عند حذف نشاط
            $(document).on('click', '.delete-activity', function() {
                const activityId = $(this).data('id');
                
                // عرض مربع حوار تأكيد الحذف
                $('#confirmDeleteModal').modal('show');
                
                // تعيين معرف النشاط للحذف
                $('#confirmDelete').data('id', activityId);
            });
            
            // تأكيد حذف النشاط
            $('#confirmDelete').click(function() {
                const activityId = $(this).data('id');
                
                // إرسال طلب حذف النشاط
                $.ajax({
                    url: 'activity_handler.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        activityId: activityId
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#confirmDeleteModal').modal('hide');
                        
                        if (response.status === 'success') {
                            // عرض رسالة نجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحذف بنجاح',
                                text: response.message || 'تم حذف النشاط بنجاح',
                                confirmButtonText: 'حسناً'
                            });
                            
                            // إعادة تحميل الجدول
                            loadActivities();
                            
                            // تحديث المخططات البيانية
                            loadChartsData();
                        } else {
                            // عرض رسالة خطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'حدث خطأ أثناء حذف النشاط',
                                confirmButtonText: 'حسناً'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#confirmDeleteModal').modal('hide');
                        
                        // عرض رسالة خطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ أثناء الاتصال بالسيرفر: ' + error,
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            });

            /**
             * دالة لتحميل قائمة الأنشطة من الخادم
             * 
             * @param {number} electionPeriodId - معرف الفترة الانتدابية للتصفية (اختياري)
             */
            function loadActivities(electionPeriodId = null) {
                // تحديث الجدول باستخدام DataTables API
                let table = $('#activitiesTable').DataTable();
                table.ajax.reload();
            }

            // مستمع للنقر على زر عرض النشاط
            $(document).on('click', '.view-activity', function() {
                const activityId = $(this).data('id');
                
                // جلب بيانات النشاط من الخادم
                $.ajax({
                    url: 'activity_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        activityId: activityId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data) {
                            const activity = response.data;
                            
                            // تنسيق التاريخ للعرض
                            const activityDate = new Date(activity.activity_date);
                            const formattedDate = activityDate.toLocaleDateString('ar-MA');
                            
                            // ملء بيانات النشاط في نافذة العرض
                            $('#viewActivityId').text(activity.activity_id);
                            $('#viewActivityName').text(activity.activity_name);
                            $('#viewActivityTopic').text(activity.activity_subject);
                            $('#viewActivityLocation').text(activity.location);
                            $('#viewActivityDate').text(formattedDate);
                            $('#viewStartTime').text(activity.start_time);
                            $('#viewEndTime').text(activity.end_time);
                            $('#viewAttendeesCount').text(activity.attendance_count);
                            $('#viewElectionPeriod').text(activity.period_display);
                            $('#viewActivityResponsible').text(activity.activity_supervisor);
                            $('#viewActivityField').text(activity.activity_field);
                            
                            // عرض النافذة المنبثقة
                            $('#viewActivityModal').modal('show');
                        } else {
                            // عرض رسالة خطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'فشل في الحصول على بيانات النشاط',
                                confirmButtonText: 'حسناً'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // عرض رسالة خطأ الاتصال
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ أثناء الاتصال بالسيرفر: ' + error,
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            });
            
            // مستمع للنقر على زر تعديل النشاط
            $(document).on('click', '.edit-activity', function() {
                const activityId = $(this).data('id');
                
                // جلب بيانات النشاط من الخادم
                $.ajax({
                    url: 'activity_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        activityId: activityId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data) {
                            const activity = response.data;
                            
                            // تعيين معرف النشاط في الحقل المخفي
                            $('#editActivityId').val(activity.activity_id);
                            
                            // ملء نموذج التعديل ببيانات النشاط
                            $('#editActivityName').val(activity.activity_name);
                            $('#editActivityTopic').val(activity.activity_subject);
                            $('#editActivityLocation').val(activity.location);
                            $('#editActivityDate').val(activity.activity_date);
                            $('#editStartTime').val(activity.start_time);
                            $('#editEndTime').val(activity.end_time);
                            $('#editAttendeesCount').val(activity.attendance_count);
                            
                            // تحديد الفترة الانتدابية المناسبة
                            $('#editElectionPeriod option').each(function() {
                                if ($(this).text() === activity.period_display || $(this).val() === activity.election_period_id) {
                                    $(this).prop('selected', true);
                                }
                            });
                            
                            // تحديد المسؤول عن النشاط
                            $('#editActivityResponsible option').each(function() {
                                if ($(this).val() === activity.activity_supervisor) {
                                    $(this).prop('selected', true);
                                }
                            });
                            
                            // تحديد مجال النشاط
                            $('#editActivityField').val(activity.activity_field);
                            
                            // عرض نافذة التعديل
                            $('#editActivityModal').modal('show');
                        } else {
                            // عرض رسالة خطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'فشل في الحصول على بيانات النشاط',
                                confirmButtonText: 'حسناً'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // عرض رسالة خطأ الاتصال
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ أثناء الاتصال بالسيرفر: ' + error,
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            });
            
            // معالجة تحديث النشاط عند النقر على زر التحديث
            $('#updateActivity').click(function() {
                // التحقق من صحة نموذج التعديل
                if (!validateEditActivityForm()) {
                    return;
                }
                
                // جمع بيانات النموذج
                const formData = {
                    action: 'update',
                    activityId: $('#editActivityId').val(),
                    activityName: $('#editActivityName').val(),
                    activityTopic: $('#editActivityTopic').val(),
                    activityLocation: $('#editActivityLocation').val(),
                    activityDate: $('#editActivityDate').val(),
                    startTime: $('#editStartTime').val(),
                    endTime: $('#editEndTime').val(),
                    attendeesCount: $('#editAttendeesCount').val(),
                    electionPeriod: $('#editElectionPeriod').val(),
                    activityResponsible: $('#editActivityResponsible').val(),
                    activityField: $('#editActivityField').val()
                };
                
                // إرسال البيانات إلى السيرفر
                $.ajax({
                    url: 'activity_handler.php',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إغلاق النافذة المنبثقة
                            $('#editActivityModal').modal('hide');
                            
                            // إعادة تعيين النموذج
                            $('#editActivityForm')[0].reset();
                            
                            // إظهار رسالة النجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تمت العملية بنجاح',
                                text: response.message || 'تم تحديث النشاط بنجاح',
                                confirmButtonText: 'حسناً'
                            });
                            
                            // إعادة تحميل قائمة الأنشطة
                            loadActivities();
                            
                            // تحديث المخططات البيانية
                            loadChartsData();
                        } else {
                            // إظهار رسالة الخطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'حدث خطأ أثناء تحديث النشاط',
                                confirmButtonText: 'حسناً'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // إظهار رسالة خطأ الاتصال
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ في الاتصال',
                            text: 'حدث خطأ أثناء الاتصال بالسيرفر: ' + error,
                            confirmButtonText: 'حسناً'
                        });
                    }
                });
            });
            
            // دالة للتحقق من صحة نموذج تعديل النشاط
            function validateEditActivityForm() {
                // إزالة رسائل الخطأ السابقة
                $('#editActivityForm .is-invalid').removeClass('is-invalid');
                $('#editActivityForm .invalid-feedback').remove();
                
                let isValid = true;
                
                // التحقق من كل حقل مطلوب
                $('#editActivityForm [required]').each(function() {
                    const $field = $(this);
                    if (!$field.val()) {
                        isValid = false;
                        
                        // إضافة فئة الخطأ
                        $field.addClass('is-invalid');
                        
                        // إضافة رسالة الخطأ
                        $field.after('<div class="invalid-feedback">هذا الحقل مطلوب</div>');
                    }
                });
                
                // التحقق من صحة وقت البداية والنهاية
                const startTime = $('#editStartTime').val();
                const endTime = $('#editEndTime').val();
                
                if (startTime && endTime && startTime >= endTime) {
                    isValid = false;
                    $('#editEndTime').addClass('is-invalid');
                    $('#editEndTime').after('<div class="invalid-feedback">يجب أن يكون وقت النهاية بعد وقت البداية</div>');
                }
                
                return isValid;
            }

        });
    </script>
</body>
</html> 