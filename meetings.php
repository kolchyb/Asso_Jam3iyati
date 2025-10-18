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
    <title>الاجتماعات - نظام إدارة الجمعية</title>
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
            padding: 0.5rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-size: 1.4rem;
            font-weight: 700;
            color: white !important;
            padding: 0.5rem 1rem;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            margin: 0 0.25rem;
            transition: color 0.3s, background-color 0.3s;
            font-size: 0.92rem;
            padding: 0.75rem 0.75rem;
            display: flex;
            align-items: center;
            border-radius: 4px;
        }

        .nav-link:hover {
            color: white !important;
            background-color: rgba(255,255,255,0.1);
        }
        
        .nav-link.active {
            color: white !important;
            background-color: rgba(255,255,255,0.15);
        }

        .nav-link i {
            margin-left: 0.5rem;
            font-size: 1rem;
        }

        .dropdown-menu {
            background-color: #fff;
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 0.5rem;
            min-width: 220px;
        }

        .dropdown-item {
            color: #2c3e50;
            padding: 0.6rem 1rem;
            border-radius: 4px;
            transition: background-color 0.3s;
            font-size: 0.9rem;
        }

        .dropdown-item:hover {
            background-color: #f5f5f5;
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
            padding: 0.5rem 0.8rem;
            border-radius: 4px;
            background-color: rgba(220, 53, 69, 0.1);
        }

        .logout-btn:hover {
            color: white !important;
            background-color: rgba(220, 53, 69, 0.2);
        }
        
        /* Fix nested dropdowns on mobile */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                max-height: 80vh;
                overflow-y: auto;
            }
            
            .user-info {
                margin: 1rem 0;
                justify-content: center;
            }
            
            .dropdown-menu {
                border: none;
                box-shadow: none;
                padding-right: 1.5rem;
                background-color: rgba(0,0,0,0.05);
            }
            
            .dropdown-item {
                padding: 0.5rem 1rem;
            }
            
            .nav-link {
                padding: 0.6rem 1rem;
            }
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
        
        /* Fixed footer styles */
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 100;
        }

        /* Total meetings box styles */
        .total-meetings-box {
            background-color: #1a5f7a;
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .total-meetings-box:hover {
            transform: translateY(-5px);
        }
        
        .total-meetings-box .icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .total-meetings-box h3 {
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .total-meetings-box .amount {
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

    <!-- Content -->
    <div class="content">
    <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>الاجتماعات</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMeetingModal">
                        <i class="fas fa-plus me-1"></i> إضافة اجتماع جديد
                    </button>
                </div>
            </div>
            
            <!-- Total Meetings Box -->
            <div class="total-meetings-box mb-4">
                
                <h3>مجموع الاجتماعات الخاصة بالجمعية</h3>
                <div class="amount"><span id="totalMeetings">0</span> اجتماع</div>
            </div>
            
            
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center" id="meetingsTableHeader" style="cursor: pointer;">
                    <div>
                        <i class="fas fa-handshake me-2"></i>
                        قائمة الاجتماعات الخاصة بالجمعية
                    </div>
                    <button class="btn btn-sm btn-light" id="toggleMeetingsTable">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="meetingsTableBody">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="meetingsTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم الاجتماع</th>
                                    <th>عنوان الاجتماع</th>
                                    <th>تاريخ الاجتماع</th>
                                    <th>مكان الاجتماع</th>
                                    <th>الساعة المقررة</th>
                                    <th>ساعة البدأ</th>
                                    <th>ساعة النهاية</th>
                                    <th>عدد الحاضرين</th>
                                    <th>عدد الغائبين</th>
                                    <th>عدد الضيوف</th>
                                    <th>الفترة الانتدابية</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Dummy data for demonstration -->
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <!-- قسم الإحصائيات والمخططات البيانية المصغر -->
    <div class="container-fluid">
        <div class="card mt-4 mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center" id="statisticsHeader" style="cursor: pointer;">
                <div>
                    <i class="fas fa-chart-pie me-2"></i>
                    إحصائيات ومخططات الاجتماعات
                </div>
                <button class="btn btn-sm btn-light" id="toggleCharts">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
            <div class="card-body" id="statisticsBody">
                <div class="row">
                    <!-- مخطط دائري للاجتماعات الأكثر حضوراً -->
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="chart-container" style="position: relative; height: 250px; max-width: 100%;">
                                <canvas id="topMeetingsChart"></canvas>
                            </div>
                            <div class="card-footer text-center">
                                <h6 class="text-muted fw-bold">الاجتماعات الأكثر حضوراً (رقم الاجتماع بدلالة عدد الحضور)</h6>
                            </div>
                        </div>
                    </div>
                    
                    <!-- مخطط توزيع الحضور والغياب -->
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="chart-container" style="position: relative; height: 250px; max-width: 100%;">
                                <canvas id="attendanceDistributionChart"></canvas>
                            </div>
                            <div class="card-footer text-center">
                                <small class="text-muted fw-bold">توزيع الحضور والغياب (على جميع الاجتماعات)</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- مخطط عمودي لعدد الاجتماعات حسب آخر فترتي انتدابية -->
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="chart-container" style="position: relative; height: 250px; max-width: 100%;">
                                <canvas id="electionPeriodsChart"></canvas>
                            </div>
                            <div class="card-footer text-center">
                                <small class="text-muted fw-bold">عدد الاجتماعات حسب آخر فترتي انتدابية</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Meeting Modal -->
    <div class="modal fade" id="addMeetingModal" tabindex="-1" aria-labelledby="addMeetingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addMeetingModalLabel">إضافة اجتماع جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addMeetingForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">عنوان الاجتماع</label>
                                <input type="text" class="form-control" id="title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">تاريخ الاجتماع</label>
                                <input type="date" class="form-control" id="date" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">مكان الاجتماع</label>
                                <input type="text" class="form-control" id="location" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="scheduledTime" class="form-label">الساعة المقررة</label>
                                <input type="time" class="form-control" id="scheduledTime" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="startTime" class="form-label">ساعة البدأ</label>
                                <input type="time" class="form-control" id="startTime" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="endTime" class="form-label">ساعة النهاية</label>
                                <input type="time" class="form-control" id="endTime" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="attendeesCount" class="form-label">عدد الحاضرين</label>
                                <input type="number" class="form-control" id="attendeesCount" min="0" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="absenteesCount" class="form-label">عدد الغائبين</label>
                                <input type="number" class="form-control" id="absenteesCount" min="0" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="guestsCount" class="form-label">عدد الضيوف</label>
                                <input type="number" class="form-control" id="guestsCount" min="0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="electionPeriod" class="form-label">الفترة الانتدابية</label>
                            <select class="form-select" id="electionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveNewMeeting">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Meeting Modal -->
    <div class="modal fade" id="editMeetingModal" tabindex="-1" aria-labelledby="editMeetingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMeetingModalLabel">تعديل الاجتماع</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editMeetingForm">
                        <input type="hidden" id="editMeetingId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editTitle" class="form-label">عنوان الاجتماع</label>
                                <input type="text" class="form-control" id="editTitle" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editDate" class="form-label">تاريخ الاجتماع</label>
                                <input type="date" class="form-control" id="editDate" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editLocation" class="form-label">مكان الاجتماع</label>
                                <input type="text" class="form-control" id="editLocation" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editScheduledTime" class="form-label">الساعة المقررة</label>
                                <input type="time" class="form-control" id="editScheduledTime" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editStartTime" class="form-label">ساعة البدأ</label>
                                <input type="time" class="form-control" id="editStartTime" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editEndTime" class="form-label">ساعة النهاية</label>
                                <input type="time" class="form-control" id="editEndTime" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="editAttendeesCount" class="form-label">عدد الحاضرين</label>
                                <input type="number" class="form-control" id="editAttendeesCount" min="0" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="editAbsenteesCount" class="form-label">عدد الغائبين</label>
                                <input type="number" class="form-control" id="editAbsenteesCount" min="0" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="editGuestsCount" class="form-label">عدد الضيوف</label>
                                <input type="number" class="form-control" id="editGuestsCount" min="0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editElectionPeriod" class="form-label">الفترة الانتدابية</label>
                            <select class="form-select" id="editElectionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateMeeting">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Meeting Modal -->
    <div class="modal fade" id="viewMeetingModal" tabindex="-1" aria-labelledby="viewMeetingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewMeetingModalLabel">تفاصيل الاجتماع</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>عنوان الاجتماع:</strong>
                            <p id="viewTitle"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>تاريخ الاجتماع:</strong>
                            <p id="viewDate"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>مكان الاجتماع:</strong>
                            <p id="viewLocation"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>الساعة المقررة:</strong>
                            <p id="viewScheduledTime"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>ساعة البدأ:</strong>
                            <p id="viewStartTime"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>ساعة النهاية:</strong>
                            <p id="viewEndTime"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <strong>عدد الحاضرين:</strong>
                            <p id="viewAttendeesCount"></p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>عدد الغائبين:</strong>
                            <p id="viewAbsenteesCount"></p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>عدد الضيوف:</strong>
                            <p id="viewGuestsCount"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>الفترة الانتدابية:</strong>
                        <p id="viewElectionPeriod"></p>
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
                    هل أنت متأكد من رغبتك في حذف هذا الاجتماع؟
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">تأكيد الحذف</button>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- إضافة مكتبة Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script>
        

        $(document).ready(function() {
            // Initialize DataTable with search
            const meetingsTable = $('#meetingsTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
                    "emptyTable": "لا توجد بيانات متاحة في الجدول",
                    "info": "عرض _START_ إلى _END_ من _TOTAL_ اجتماعات",
                    "infoEmpty": "عرض 0 إلى 0 من 0 اجتماعات",
                    "infoFiltered": "(تمت تصفيته من _MAX_ اجتماعات إجمالية)",
                    "lengthMenu": "عرض _MENU_ اجتماعات",
                    "loadingRecords": "جاري التحميل...",
                    "processing": "جاري المعالجة...",
                    "search": "بحث عن اجتماع:",
                    "zeroRecords": "لم يتم العثور على سجلات مطابقة",
                    "paginate": {
                        "first": "الأول",
                        "last": "الأخير",
                        "next": "التالي",
                        "previous": "السابق"
                    },
                    "aria": {
                        "sortAscending": ": تفعيل لفرز العمود تصاعديًا",
                        "sortDescending": ": تفعيل لفرز العمود تنازليًا"
                    }
                }
            });
            // حل مشكلة تحرك الصفحة عند فتح المودال
        $(document).ready(function() {
            // معالجة مشكلة تحرك الصفحة عند فتح المودال
            const scrollBarWidth = window.innerWidth - document.documentElement.clientWidth;
            
            $('.modal').on('show.bs.modal', function () {
                // حفظ وضع التمرير الحالي
                const scrollY = window.scrollY;
                
                // إضافة تباعد يساوي عرض شريط التمرير للحفاظ على ثبات المحتوى
                document.body.style.paddingRight = scrollBarWidth + 'px';
                
                // تثبيت الصفحة في مكانها
                document.body.style.position = 'fixed';
                document.body.style.top = `-${scrollY}px`;
                document.body.style.width = '100%';
            });
            
            $('.modal').on('hidden.bs.modal', function () {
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
            // تعيين حالة المخططات البيانية عند تحميل الصفحة (مرئية افتراضياً)
            // استخدام show() مباشرة بدون تأثيرات حركية للعرض الأولي
            $('#statisticsBody').show();
            $('#toggleCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
            
            // حفظ الحالة الابتدائية في متغير
            let chartsVisible = true;

            // Load election periods for dropdowns
            loadElectionPeriods();
            
            // Function to load election periods
            function loadElectionPeriods() {
                $.ajax({
                    url: 'meetings.php',
                    type: 'POST',
                    data: { action: 'getElectionPeriods' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data.length > 0) {
                            // Clear existing options except the first one
                            $('#electionPeriod option:not(:first)').remove();
                            $('#editElectionPeriod option:not(:first)').remove();
                            
                            // Add new options to both dropdowns
                            response.data.forEach(function(period) {
                                const option = `<option value="${period.period_display}">${period.period_display}</option>`;
                                $('#electionPeriod').append(option);
                                $('#editElectionPeriod').append(option);
                            });
                            
                            // Load meetings after loading periods
                            loadMeetings();
                        } else {
                            console.error('No election periods found or error occurred');
                            // Add a default option if no periods found
                            const defaultOption = '<option value="غير محدد">غير محدد</option>';
                            $('#electionPeriod').append(defaultOption);
                            $('#editElectionPeriod').append(defaultOption);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading election periods:', error);
                        // Add a default option if error occurs
                        const defaultOption = '<option value="غير محدد">غير محدد</option>';
                        $('#electionPeriod').append(defaultOption);
                        $('#editElectionPeriod').append(defaultOption);
                    }
                });
            }
            
            // متغيرات عالمية لتخزين المخططات البيانية
            let topMeetingsChart;
            let attendanceDistributionChart;
            let electionPeriodsChart;
            
            // إضافة وظيفة طي وفتح قسم الإحصائيات
            $('#toggleCharts').on('click', function(e) {
                e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
                toggleStatisticsBody();
            });
            
            // عند النقر على الهيدر فقط (وليس على الزر)
            $('#statisticsHeader').on('click', function(e) {
                // تأكد من أن النقر ليس على الزر نفسه
                if (!$(e.target).closest('#toggleCharts').length) {
                    toggleStatisticsBody();
                }
            });
            
            // دالة لتبديل حالة عرض/إخفاء المخططات البيانية
            function toggleStatisticsBody() {
                // عكس حالة الرؤية
                chartsVisible = !chartsVisible;
                
                // تطبيق التأثير الحركي للطي/الفتح
                $('#statisticsBody').slideToggle(400);
                
                // تحديث أيقونة الزر فوراً
                if (chartsVisible) {
                    // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
                    $('#toggleCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                } else {
                    // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
                    $('#toggleCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                }
            }
            
            // دالة لتحديث المخططات البيانية
            function updateCharts(meetingsData) {
                // تحديث مخطط الاجتماعات الأكثر حضوراً
                updateTopMeetingsChart(meetingsData);
                
                // تحديث مخطط توزيع الحضور والغياب
                updateAttendanceDistributionChart(meetingsData);
                
                // تحديث مخطط عدد الاجتماعات حسب فترات الانتداب
                updateElectionPeriodsChart(meetingsData);
            }

            // دالة لتحديث مخطط الاجتماعات الأكثر حضوراً
            function updateTopMeetingsChart(meetingsData) {
                // ترتيب الاجتماعات حسب عدد الحضور تنازلياً وأخذ أعلى 5 اجتماعات
                const sortedMeetings = [...meetingsData].sort((a, b) => parseInt(b.attendees_count) - parseInt(a.attendees_count)).slice(0, 5);
                
                // تحضير البيانات للمخطط
                const labels = sortedMeetings.map(meeting => `اجتماع ${meeting.id}`);
                const data = sortedMeetings.map(meeting => parseInt(meeting.attendees_count));
                
                // إنشاء تدرج لوني للمخطط مع ألوان أكثر حيوية
                const colors = [
                    'rgba(75, 192, 192, 0.9)',  // تركواز
                    'rgba(255, 159, 64, 0.9)',  // برتقالي
                    'rgba(153, 102, 255, 0.9)', // بنفسجي
                    'rgba(54, 162, 235, 0.9)',  // أزرق
                    'rgba(255, 99, 132, 0.9)'   // وردي
                ];
                
                const ctx = document.getElementById('topMeetingsChart').getContext('2d');
                
                // تدمير المخطط القديم إذا كان موجوداً
                if (topMeetingsChart) {
                    topMeetingsChart.destroy();
                }
                
                // إنشاء المخطط الجديد
                topMeetingsChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'عدد الحاضرين',
                            data: data,
                            backgroundColor: colors,
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    padding: 15,
                                    boxWidth: 20
                                }
                            },
                            tooltip: {
                                titleFont: {
                                    size: 14,
                                    family: 'Cairo'
                                },
                                bodyFont: {
                                    size: 14,
                                    family: 'Cairo'
                                },
                                callbacks: {
                                    label: function(context) {
                                        return `${context.label}: ${context.raw} شخص`;
                                    }
                                }
                            }
                        }
                    }
                });
                
                // في حالة عدم وجود بيانات
                if (sortedMeetings.length === 0) {
                    ctx.font = '16px Cairo';
                    ctx.fillStyle = '#666';
                    ctx.textAlign = 'center';
                    ctx.fillText('لا توجد بيانات متاحة', ctx.canvas.width/2, ctx.canvas.height/2);
                }
            }

            // دالة لتحديث مخطط توزيع الحضور والغياب
            function updateAttendanceDistributionChart(meetingsData) {
                // حساب إجمالي الحضور والغياب
                const totalAttendees = meetingsData.reduce((sum, meeting) => sum + parseInt(meeting.attendees_count), 0);
                const totalAbsentees = meetingsData.reduce((sum, meeting) => sum + parseInt(meeting.absentees_count), 0);
                
                const ctx = document.getElementById('attendanceDistributionChart').getContext('2d');
                
                // تدمير المخطط القديم إذا كان موجوداً
                if (attendanceDistributionChart) {
                    attendanceDistributionChart.destroy();
                }
                
                // إنشاء المخطط الجديد
                attendanceDistributionChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['الحاضرون', 'الغائبون'],
                        datasets: [{
                            data: [totalAttendees, totalAbsentees],
                            backgroundColor: [
                                'rgba(46, 204, 113, 0.9)', // أخضر فاتح للحاضرين
                                'rgba(231, 76, 60, 0.9)'   // أحمر للغائبين
                            ],
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    },
                                    padding: 15,
                                    boxWidth: 20
                                }
                            },
                            tooltip: {
                                titleFont: {
                                    size: 14,
                                    family: 'Cairo'
                                },
                                bodyFont: {
                                    size: 14,
                                    family: 'Cairo'
                                },
                                callbacks: {
                                    label: function(context) {
                                        const total = totalAttendees + totalAbsentees;
                                        const percentage = Math.round((context.raw / total) * 100);
                                        return `${context.label}: ${context.raw} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
                
                // في حالة عدم وجود بيانات
                if (meetingsData.length === 0) {
                    ctx.font = '16px Cairo';
                    ctx.fillStyle = '#666';
                    ctx.textAlign = 'center';
                    ctx.fillText('لا توجد بيانات متاحة', ctx.canvas.width/2, ctx.canvas.height/2);
                }
            }

            // دالة لتحديث مخطط عدد الاجتماعات حسب آخر فترتي انتدابية
            function updateElectionPeriodsChart(meetingsData) {
                // إذا لم تكن هناك بيانات
                if (!meetingsData || meetingsData.length === 0) {
                    const ctx = document.getElementById('electionPeriodsChart').getContext('2d');
                    
                    // تدمير المخطط القديم إذا كان موجوداً
                    if (electionPeriodsChart) {
                        electionPeriodsChart.destroy();
                    }
                    
                    // عرض رسالة عدم وجود بيانات
                    ctx.font = '16px Cairo';
                    ctx.fillStyle = '#666';
                    ctx.textAlign = 'center';
                    ctx.fillText('لا توجد بيانات متاحة', ctx.canvas.width/2, ctx.canvas.height/2);
                    return;
                }
                
                // استخراج وعد الاجتماعات لكل فترة انتدابية
                const periodsCount = {};
                
                meetingsData.forEach(meeting => {
                    const period = meeting.period_display;
                    if (periodsCount[period]) {
                        periodsCount[period]++;
                    } else {
                        periodsCount[period] = 1;
                    }
                });
                
                // تحويل البيانات إلى صيغة تناسب المخطط العمودي
                const periodsData = Object.entries(periodsCount);
                
                // ترتيب الفترات حسب السنة الثانية في عرض الفترة
                periodsData.sort((a, b) => {
                    const yearA = parseInt(a[0].split('-')[1]);
                    const yearB = parseInt(b[0].split('-')[1]);
                    return yearB - yearA;
                });
                
                // أخذ آخر فترتين
                const latestPeriods = periodsData.slice(0, 2);
                
                // تحضير البيانات للمخطط
                const labels = latestPeriods.map(period => period[0]);
                const data = latestPeriods.map(period => period[1]);
                
                const ctx = document.getElementById('electionPeriodsChart').getContext('2d');
                
                // تدمير المخطط القديم إذا كان موجوداً
                if (electionPeriodsChart) {
                    electionPeriodsChart.destroy();
                }
                
                // إنشاء المخطط الجديد
                electionPeriodsChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'عدد الاجتماعات',
                            data: data,
                            backgroundColor: [
                                'rgba(52, 152, 219, 0.9)',  // أزرق فاتح
                                'rgba(155, 89, 182, 0.9)'   // بنفسجي
                            ],
                            borderColor: [
                                'rgba(52, 152, 219, 1)',
                                'rgba(155, 89, 182, 1)'
                            ],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    font: {
                                        family: 'Cairo',
                                        size: 14,
                                        weight: 'bold'
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'عدد الاجتماعات',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    },
                                    padding: 10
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
                                    text: 'الفترة نتدابية',
                                    font: {
                                        family: 'Cairo',
                                        size: 16,
                                        weight: 'bold'
                                    },
                                    padding: 10
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                titleFont: {
                                    size: 14,
                                    family: 'Cairo'
                                },
                                bodyFont: {
                                    size: 14,
                                    family: 'Cairo'
                                },
                                callbacks: {
                                    label: function(context) {
                                        return `${context.raw} اجتماع`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Function to load meetings
            function loadMeetings() {
                // Show loading indicator
                meetingsTable.clear().draw();
                $('#meetingsTable tbody').html('<tr><td colspan="12" class="text-center"><i class="fas fa-spinner fa-spin"></i> جاري تحميل البيانات...</td></tr>');
                
                $.ajax({
                    url: 'meeting_handler.php',
                    type: 'POST',
                    data: { 
                        action: 'load'
                    },
                    dataType: 'json',
                    success: function(response) {
                        // Clear the table
                        meetingsTable.clear();
                        
                        if (response.status === 'success' && response.data && response.data.length > 0) {
                            // Add data to table
                            response.data.forEach(function(meeting) {
                                meetingsTable.row.add([
                                    meeting.id,
                                    meeting.title,
                                    meeting.meeting_date,
                                    meeting.location,
                                    meeting.scheduled_time,
                                    meeting.start_time,
                                    meeting.end_time,
                                    meeting.attendees_count,
                                    meeting.absentees_count,
                                    meeting.guests_count,
                                    meeting.period_display,
                                    `<div class="table-actions">
                                        <button class="btn btn-sm btn-info view-btn" data-id="${meeting.id}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning edit-btn" data-id="${meeting.id}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-btn" data-id="${meeting.id}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>`
                                ]);
                            });
                            
                            // Draw table with new data
                            meetingsTable.draw();

                            // Update total meetings count
                            updateTotalMeetings();
                            
                            // تحديث المخططات البيانية
                            updateCharts(response.data);
                        } else {
                            // Show no data message
                            $('#meetingsTable tbody').html('<tr><td colspan="12" class="text-center">لا توجد بيانات لعرضها</td></tr>');
                            // Reset total meetings count
                            $('#totalMeetings').text('0');
                            
                            // إعادة تعيين المخططات البيانية بقيم فارغة
                            updateCharts([]);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading meetings:', error);
                        $('#meetingsTable tbody').html('<tr><td colspan="12" class="text-center text-danger">حدث خطأ أثناء تحميل البيانات</td></tr>');
                        // Reset total meetings count
                        $('#totalMeetings').text('0');
                        // إعادة تعيين المخططات البيانية بقيم فارغة
                        updateCharts([]);
                    }
                });
            }

            // Function to update total meetings count
            function updateTotalMeetings() {
                const totalMeetings = meetingsTable.rows().count();
                $('#totalMeetings').text(totalMeetings);
            }

            // Reset form when add meeting modal is closed
            $('#addMeetingModal').on('hidden.bs.modal', function () {
                $('#addMeetingForm')[0].reset();
            });
            
            // Reset form when edit meeting modal is closed
            $('#editMeetingModal').on('hidden.bs.modal', function () {
                $('#editMeetingForm')[0].reset();
            });
            
            // Reset form when cancel button is clicked in add meeting modal
            $('#addMeetingModal .btn-secondary').click(function() {
                $('#addMeetingForm')[0].reset();
            });
            
            // Reset form when cancel button is clicked in edit meeting modal
            $('#editMeetingModal .btn-secondary').click(function() {
                $('#editMeetingForm')[0].reset();
            });

            // Save new meeting
            $('#saveNewMeeting').click(function() {
                // Validate form
                if (!$('#addMeetingForm')[0].checkValidity()) {
                    $('#addMeetingForm')[0].reportValidity();
                    return;
                }
                
                // Disable save button to prevent multiple clicks
                $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...');
                
                // Get form values
                const data = {
                    action: 'save',
                    title: $('#title').val(),
                    meeting_date: $('#date').val(),
                    location: $('#location').val(),
                    scheduled_time: $('#scheduledTime').val(),
                    start_time: $('#startTime').val(),
                    end_time: $('#endTime').val(),
                    attendees_count: $('#attendeesCount').val(),
                    absentees_count: $('#absenteesCount').val(),
                    guests_count: $('#guestsCount').val(),
                    period_display: $('#electionPeriod').val()
                };
                
                // Send data to server
                $.ajax({
                    url: 'meeting_handler.php',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        // Re-enable save button
                        $('#saveNewMeeting').prop('disabled', false).html('حفظ');
                        
                        if (response.status === 'success') {
                            // Show success notification
                            Swal.fire({ // الإشعار الجديد
                                icon: 'success',
                                title: 'تم الحفظ',
                                text: response.message
                            });
                            
                            // Reset form and close modal
                            $('#addMeetingForm')[0].reset();
                            $('#addMeetingModal').modal('hide');
                            
                            // Reload meetings table
                            loadMeetings();
                        } else {
                            // Show error notification
                             Swal.fire({ // الإشعار الجديد
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Re-enable save button
                        $('#saveNewMeeting').prop('disabled', false).html('حفظ');
                        
                        console.error('Error saving meeting:', error);
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: "حدث خطأ أثناء حفظ الاجتماع: " + error
                        });
                    }
                });
            });

            // View meeting functionality
            $(document).on('click', '.view-btn', function() {
                const meetingId = $(this).data('id');
                
                // Get meeting data from server
                $.ajax({
                    url: 'meeting_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        meetingId: meetingId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const meeting = response.data;
                            
                            // Format the date in dd/mm/yyyy format
                            const meetingDate = new Date(meeting.meeting_date);
                            const day = String(meetingDate.getDate()).padStart(2, '0');
                            const month = String(meetingDate.getMonth() + 1).padStart(2, '0');
                            const year = meetingDate.getFullYear();
                            const formattedDate = day + '/' + month + '/' + year;
                            
                            // Set values in view modal
                            $('#viewTitle').text(meeting.title);
                            $('#viewDate').text(formattedDate);
                            $('#viewLocation').text(meeting.location);
                            $('#viewScheduledTime').text(meeting.scheduled_time);
                            $('#viewStartTime').text(meeting.start_time);
                            $('#viewEndTime').text(meeting.end_time);
                            $('#viewAttendeesCount').text(meeting.attendees_count);
                            $('#viewAbsenteesCount').text(meeting.absentees_count);
                            $('#viewGuestsCount').text(meeting.guests_count);
                            $('#viewElectionPeriod').text(meeting.period_display);
                            
                            // Show modal
                            $('#viewMeetingModal').modal('show');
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
                        console.error('Error getting meeting data:', error);
                        // showNotification('حدث خطأ أثناء جلب بيانات الاجتماع', 'error'); // تم التعليق
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: "حدث خطأ أثناء جلب بيانات الاجتماع: " + error
                        });
                    }
                });
            });

            // Edit meeting functionality
            $(document).on('click', '.edit-btn', function() {
                const meetingId = $(this).data('id');
                
                // Get meeting data from server
                $.ajax({
                    url: 'meeting_handler.php',
                    type: 'POST',
                    data: {
                        action: 'get',
                        meetingId: meetingId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const meeting = response.data;
                            
                            // Set values in edit form
                            $('#editMeetingId').val(meeting.id);
                            $('#editTitle').val(meeting.title);
                            $('#editDate').val(meeting.meeting_date);
                            $('#editLocation').val(meeting.location);
                            $('#editScheduledTime').val(meeting.scheduled_time);
                            $('#editStartTime').val(meeting.start_time);
                            $('#editEndTime').val(meeting.end_time);
                            $('#editAttendeesCount').val(meeting.attendees_count);
                            $('#editAbsenteesCount').val(meeting.absentees_count);
                            $('#editGuestsCount').val(meeting.guests_count);
                            
                            // Set the election period in the dropdown
                            $('#editElectionPeriod option').each(function() {
                                if ($(this).val() === meeting.period_display) {
                                    $(this).prop('selected', true);
                                    return false; // Break the loop
                                }
                            });
                            
                            // Show modal
                            $('#editMeetingModal').modal('show');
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
                        console.error('Error getting meeting data:', error);
                        // showNotification('حدث خطأ أثناء جلب بيانات الاجتماع', 'error'); // تم التعليق
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: "حدث خطأ أثناء جلب بيانات الاجتماع: " + error
                        });
                    }
                });
            });

            // Update meeting
            $('#updateMeeting').click(function() {
                // Validate form
                if (!$('#editMeetingForm')[0].checkValidity()) {
                    $('#editMeetingForm')[0].reportValidity();
                    return;
                }
                
                // Disable update button to prevent multiple clicks
                $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري التحديث...');
                
                // Get form values
                const data = {
                    action: 'update',
                    meetingId: $('#editMeetingId').val(),
                    title: $('#editTitle').val(),
                    meeting_date: $('#editDate').val(),
                    location: $('#editLocation').val(),
                    scheduled_time: $('#editScheduledTime').val(),
                    start_time: $('#editStartTime').val(),
                    end_time: $('#editEndTime').val(),
                    attendees_count: $('#editAttendeesCount').val(),
                    absentees_count: $('#editAbsenteesCount').val(),
                    guests_count: $('#editGuestsCount').val(),
                    period_display: $('#editElectionPeriod').val()
                };
                
                // Send data to server
                $.ajax({
                    url: 'meeting_handler.php',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        // Re-enable update button
                        $('#updateMeeting').prop('disabled', false).html('تحديث');
                        
                        if (response.status === 'success') {
                            // Show success notification
                            Swal.fire({ // الإشعار الجديد
                                icon: 'success',
                                title: 'تم التحديث',
                                text: response.message
                            });
                            
                            // Close modal
                            $('#editMeetingModal').modal('hide');
                            
                            // Reload meetings table
                            loadMeetings();
                        } else {
                            // Show error notification
                             Swal.fire({ // الإشعار الجديد
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Re-enable update button
                        $('#updateMeeting').prop('disabled', false).html('تحديث');
                        
                        console.error('Error updating meeting:', error);
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: "حدث خطأ أثناء تحديث الاجتماع: " + error
                        });
                    }
                });
            });

            // Delete meeting functionality
            $(document).on('click', '.delete-btn', function() {
                const meetingId = $(this).data('id');
                
                // Show confirmation modal and store ID
                $('#confirmDeleteModal').data('id', meetingId);
                $('#confirmDeleteModal').modal('show');
            });
            
            // Confirm delete action
            $('#confirmDelete').click(function() {
                const meetingId = $('#confirmDeleteModal').data('id');
                
                // Disable delete button to prevent multiple clicks
                $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري الحذف...');
                
                // Delete meeting from server
                $.ajax({
                    url: 'meeting_handler.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        meetingId: meetingId
                    },
                    dataType: 'json',
                    success: function(response) {
                        // Re-enable delete button
                        $('#confirmDelete').prop('disabled', false).html('تأكيد الحذف');
                
                        // Close confirmation modal
                        $('#confirmDeleteModal').modal('hide');
                
                        if (response.status === 'success') {
                            // Show success notification
                            Swal.fire({ // الإشعار الجديد
                                icon: 'success',
                                title: 'تم الحذف',
                                text: response.message
                            });
                            
                            // Reload meetings table
                            loadMeetings();
                        } else {
                            // Show error notification
                             Swal.fire({ // الإشعار الجديد
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Re-enable delete button
                        $('#confirmDelete').prop('disabled', false).html('تأكيد الحذف');
                        
                        // Close confirmation modal
                        $('#confirmDeleteModal').modal('hide');
                        
                        console.error('Error deleting meeting:', error);
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: "حدث خطأ أثناء حذف الاجتماع: " + error
                        });
                    }
                });
            });

            // Export to Excel
            $('#exportExcel').click(function() {
                // Create a new workbook
                const wb = XLSX.utils.book_new();
                
                // Convert table to worksheet
                const table = document.getElementById('meetingsTable');
                const ws = XLSX.utils.table_to_sheet(table, {raw: true});
                
                // Add the worksheet to the workbook
                XLSX.utils.book_append_sheet(wb, ws, 'الاجتماعات');
                
                // Generate Excel file and trigger download
                XLSX.writeFile(wb, 'الاجتماعات.xlsx');
            });
            
           
        });
        // دالة حذف الاجتماع
function deleteMeeting(meetingId) {
    Swal.fire({
        title: 'تأكيد الحذف',
        text: 'هل أنت متأكد من رغبتك في حذف هذا الاجتماع؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'نعم، احذف',
        cancelButtonText: 'إلغاء',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'delete_meeting.php',
                type: 'POST',
                data: { meeting_id: meetingId },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({ // الإشعار الجديد
                            icon: 'success',
                            title: 'تم الحذف',
                            text: 'تم حذف الاجتماع بنجاح'
                        });
                        // تحديث جدول الاجتماعات
                        $('#meetingsTable').DataTable().ajax.reload();
                        // تحديث المخططات البيانية بعد الحذف
                        loadMeetings();
                    } else {
                        Swal.fire({ // الإشعار الجديد
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء حذف الاجتماع'
                        });
                    }
                },
                error: function() {
                    Swal.fire({ // الإشعار الجديد
                        icon: 'error',
                        title: 'خطأ',
                        text: 'حدث خطأ في الاتصال بالخادم'
                    });
                }
            });
        }
    });
}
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

            // متغير لتتبع حالة ظهور قائمة الاجتماعات
            let meetingsTableVisible = true;

            // إضافة وظيفة طي وفتح قائمة الاجتماعات
            $('#toggleMeetingsTable').on('click', function(e) {
                e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
                toggleMeetingsTableBody();
            });
            
            // عند النقر على الهيدر فقط (وليس على الزر)
            $('#meetingsTableHeader').on('click', function(e) {
                // تأكد من أن النقر ليس على الزر نفسه
                if (!$(e.target).closest('#toggleMeetingsTable').length) {
                    toggleMeetingsTableBody();
                }
            });
            
            // دالة لتبديل حالة عرض/إخفاء قائمة الاجتماعات
            function toggleMeetingsTableBody() {
                // عكس حالة الرؤية
                meetingsTableVisible = !meetingsTableVisible;
                
                // تطبيق التأثير الحركي للطي/الفتح
                $('#meetingsTableBody').slideToggle(400);
                
                // تحديث أيقونة الزر فوراً
                if (meetingsTableVisible) {
                    // إذا كانت القائمة ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
                    $('#toggleMeetingsTable i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                } else {
                    // إذا كانت القائمة ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
                    $('#toggleMeetingsTable i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                }
            }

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

    </script>
</body>
</html> 