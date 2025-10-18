<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
require_once 'config.php';
requireLogin();

// Include the functions file
require_once 'election_periods_functions.php';

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'save':
            $firstYear = $_POST['firstYear'] ?? '';
            $secondYear = $_POST['secondYear'] ?? '';
            
            if (!empty($firstYear) && !empty($secondYear)) {
                echo json_encode(saveElectionPeriod($firstYear, $secondYear));
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'جميع الحقول مطلوبة'
                ]);
            }
            exit();
            
        case 'update':
            $periodId = $_POST['periodId'] ?? '';
            $firstYear = $_POST['firstYear'] ?? '';
            $secondYear = $_POST['secondYear'] ?? '';
            
            if (!empty($periodId) && !empty($firstYear) && !empty($secondYear)) {
                echo json_encode(updateElectionPeriod($periodId, $firstYear, $secondYear));
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'جميع الحقول مطلوبة'
                ]);
            }
            exit();
            
        case 'delete':
            $periodId = $_POST['periodId'] ?? '';
            
            if (!empty($periodId)) {
                echo json_encode(deleteElectionPeriod($periodId));
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'معرف الفترة الانتدابية مطلوب'
                ]);
            }
            exit();
            
        case 'load':
            echo json_encode(loadElectionPeriods());
            exit();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الفترات الانتدابية - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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

        /* Ensure dropdown works properly */
        .dropdown-menu {
            display: none;
        }
        
        .dropdown-menu.show {
            display: block;
        }
        
        .dropdown-toggle::after {
            display: inline-block;
            margin-right: 0.255em;
            vertical-align: 0.255em;
            content: "";
            border-top: 0.3em solid;
            border-left: 0.3em solid transparent;
            border-right: 0.3em solid transparent;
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
                        <a class="nav-link dropdown-toggle active" href="#" id="associationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                                <a class="dropdown-item active" href="election_periods.php">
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
                <h2>الفترات الانتدابية</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPeriodModal">
                        <i class="fas fa-plus me-1"></i> إضافة فترة انتدابية
                    </button>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history me-2"></i>
                    قائمة الفترات الانتدابية
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="periodsTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم الفترة الانتدابية</th>
                                    <th>السنة الأولى</th>
                                    <th>السنة الثانية</th>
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
        </div>
    </div>

    <!-- Add Period Modal -->
    <div class="modal fade" id="addPeriodModal" tabindex="-1" aria-labelledby="addPeriodModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPeriodModalLabel">إضافة فترة انتدابية جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addPeriodForm">
                        <div class="mb-3">
                            <label for="firstYear" class="form-label">السنة الأولى</label>
                            <input type="number" class="form-control" id="firstYear" min="1900" max="2100" required>
                        </div>
                        <div class="mb-3">
                            <label for="secondYear" class="form-label">السنة الثانية</label>
                            <input type="number" class="form-control" id="secondYear" min="1900" max="2100" required>
                        </div>
                        <div class="mb-3">
                            <label for="periodDisplay" class="form-label">الفترة الانتدابية</label>
                            <input type="text" class="form-control" id="periodDisplay" readonly>
                        </div>

                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>معلومة مهمة:</strong> قم بادخال تاريخ السنة الاولى والثانية وسيتم تلقائيا كتابة الفترة الانتدابية انطلاقا من التواريخ السابقة التي قمت باضافتها، اذن قم بادخال التواريخ الصحيحة
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveNewPeriod">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Period Modal -->
    <div class="modal fade" id="editPeriodModal" tabindex="-1" aria-labelledby="editPeriodModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPeriodModalLabel">تعديل الفترة الانتدابية</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editPeriodForm">
                        <input type="hidden" id="editPeriodId">
                        <div class="mb-3">
                            <label for="editFirstYear" class="form-label">السنة الأولى</label>
                            <input type="number" class="form-control" id="editFirstYear" min="1900" max="2100" required>
                        </div>
                        <div class="mb-3">
                            <label for="editSecondYear" class="form-label">السنة الثانية</label>
                            <input type="number" class="form-control" id="editSecondYear" min="1900" max="2100" required>
                        </div>
                        <div class="mb-3">
                            <label for="editPeriodDisplay" class="form-label">الفترة الانتدابية</label>
                            <input type="text" class="form-control" id="editPeriodDisplay" readonly>
                        </div>

                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>معلومة مهمة:</strong> قم بادخال تاريخ السنة الاولى والثانية وسيتم تلقائيا كتابة الفترة الانتدابية انطلاقا من التواريخ السابقة التي قمت باضافتها، اذن قم بادخال التواريخ الصحيحة
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updatePeriod">تحديث</button>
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
    <script>
        $(document).ready(function() {
            // Initialize Bootstrap dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });
            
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

            // Initialize the DataTable globally
            let periodsTable;
            
            // Load election periods on page load
            initializeDataTable();
            loadPeriods();
            
            // Function to initialize DataTable
            function initializeDataTable() {
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#periodsTable')) {
                    $('#periodsTable').DataTable().destroy();
                }
                
                // Initialize a new DataTable
                periodsTable = $('#periodsTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
                    "emptyTable": "لا توجد بيانات متاحة في الجدول",
                    "info": "عرض _START_ إلى _END_ من _TOTAL_ مدخلات",
                    "infoEmpty": "عرض 0 إلى 0 من 0 مدخلات",
                    "infoFiltered": "(تمت تصفيته من _MAX_ مدخلات إجمالية)",
                    "lengthMenu": "عرض _MENU_ مدخلات",
                    "loadingRecords": "جاري التحميل...",
                    "processing": "جاري المعالجة...",
                    "search": "بحث:",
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
                    },
                    "processing": true,
                    "pagingType": "full_numbers",
                    "responsive": true
                });
                
                return periodsTable;
            }
            
            // Function to load election periods
            function loadPeriods() {
                // Show loading indicator
                $('#periodsTable tbody').html('<tr><td colspan="5" class="text-center"><i class="fas fa-spinner fa-spin"></i> جاري تحميل البيانات...</td></tr>');
                
                $.ajax({
                    url: 'election_periods.php',
                    type: 'POST',
                    data: { action: 'load' },
                    dataType: 'json',
                    cache: false,
                    success: function(response) {
                        if (response.status === 'success') {
                            // Clear the table and add new data
                            refreshTable(response.data);
                    } else {
                            // Show error message
                            $('#periodsTable tbody').html('<tr><td colspan="5" class="text-center text-danger"><i class="fas fa-exclamation-circle"></i> ' + (response.message || 'حدث خطأ أثناء تحميل البيانات') + '</td></tr>');
                            console.error('Error loading data:', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        // Show error message
                        $('#periodsTable tbody').html('<tr><td colspan="5" class="text-center text-danger"><i class="fas fa-exclamation-circle"></i> حدث خطأ أثناء تحميل البيانات</td></tr>');
                        console.error('AJAX error:', status, error, xhr.responseText);
                    }
                });
            }

            // Function to refresh the table with new data
            function refreshTable(data) {
                // Clear existing table
                periodsTable.clear();
                
                // Add new rows
                if (data && data.length > 0) {
                    data.forEach(function(period, index) {
                        periodsTable.row.add([
                            index + 1,
                            period.first_year,
                            period.second_year,
                            period.period_display,
                            `<div class="table-actions">
                                <button class="btn btn-sm btn-warning edit-btn" data-id="${period.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger delete-btn" data-id="${period.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>`
                        ]);
                    });
                }
                
                // Draw the table with new data
                periodsTable.draw();
            }

            // Save new period
            $('#saveNewPeriod').click(function() {
                const firstYear = $('#firstYear').val();
                const secondYear = $('#secondYear').val();
                
                if (!firstYear || !secondYear) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'يرجى ملء جميع الحقول المطلوبة'
                    });
                    return;
                }
                
                // Disable save button to prevent multiple submissions
                $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...');
                
                $.ajax({
                    url: 'election_periods.php',
                    type: 'POST',
                    data: {
                        action: 'save',
                        firstYear: firstYear,
                        secondYear: secondYear
                    },
                    dataType: 'json',
                    success: function(response) {
                        // Re-enable save button
                        $('#saveNewPeriod').prop('disabled', false).html('حفظ');
                        
                        if (response.status === 'success') {
                // Reset form and close modal
                $('#addPeriodForm')[0].reset();
                $('#addPeriodModal').modal('hide');
                
                            // استخدام Swal لعرض رسالة نجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحفظ',
                                text: response.message
                            });
                            
                            // Reload periods
                            loadPeriods();
                        } else {
                            // استخدام Swal لعرض رسالة خطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Re-enable save button
                        $('#saveNewPeriod').prop('disabled', false).html('حفظ');
                        
                        // استخدام Swal لعرض رسالة خطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء حفظ البيانات: ' + error
                        });
                        console.error('AJAX error:', status, error, xhr.responseText);
                    }
                });
            });

            // Handle edit button clicks
            $(document).on('click', '.edit-btn', function() {
                const periodId = $(this).data('id');
                const row = $(this).closest('tr');
                const cells = row.find('td');
                
                // Populate the edit form
                $('#editPeriodId').val(periodId);
                $('#editFirstYear').val($(cells[1]).text().trim());
                $('#editSecondYear').val($(cells[2]).text().trim());
                $('#editPeriodDisplay').val($(cells[3]).text().trim());
                
                // Show modal
                $('#editPeriodModal').modal('show');
            });

            // Update period
            $('#updatePeriod').click(function() {
                const periodId = $('#editPeriodId').val();
                const firstYear = $('#editFirstYear').val();
                const secondYear = $('#editSecondYear').val();
                
                if (!firstYear || !secondYear) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'يرجى ملء جميع الحقول المطلوبة'
                    });
                    return;
                }
                
                // Disable update button to prevent multiple submissions
                $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> جاري التحديث...');
                
                $.ajax({
                    url: 'election_periods.php',
                    type: 'POST',
                    data: {
                        action: 'update',
                        periodId: periodId,
                        firstYear: firstYear,
                        secondYear: secondYear
                    },
                    dataType: 'json',
                    success: function(response) {
                        // Re-enable update button
                        $('#updatePeriod').prop('disabled', false).html('تحديث');
                        
                        if (response.status === 'success') {
                // Close modal
                $('#editPeriodModal').modal('hide');
                            
                            // استخدام Swal لعرض رسالة نجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم التحديث',
                                text: response.message
                            });
                            
                            // Reload periods
                            loadPeriods();
                        } else {
                            // استخدام Swal لعرض رسالة خطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Re-enable update button
                        $('#updatePeriod').prop('disabled', false).html('تحديث');
                        
                        // استخدام Swal لعرض رسالة خطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء تحديث البيانات: ' + error
                        });
                        console.error('AJAX error:', status, error, xhr.responseText);
                    }
                });
            });

            // Handle delete button clicks
            $(document).on('click', '.delete-btn', function() {
                const periodId = $(this).data('id');
                
                // استخدام Swal للتأكيد قبل الحذف
                Swal.fire({
                    title: 'تأكيد الحذف',
                    text: "هل أنت متأكد من رغبتك في حذف هذه الفترة الانتدابية؟",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'نعم، قم بالحذف',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // استدعاء دالة الحذف إذا تم التأكيد
                        deletePeriod(periodId);
                    }
                });
            });
            
            // Function to handle the actual deletion after confirmation
            function deletePeriod(periodId) {
                // يمكنك إضافة مؤشر تحميل هنا إذا أردت
                // Swal.showLoading();

                $.ajax({
                    url: 'election_periods.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        periodId: periodId
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // استخدام Swal لعرض رسالة نجاح الحذف
                            Swal.fire({
                                icon: 'success',
                                title: 'تم الحذف',
                                text: response.message
                            });

                            // Reload periods
                            loadPeriods();
                        } else {
                            // استخدام Swal لعرض رسالة خطأ
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // استخدام Swal لعرض رسالة خطأ
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حدث خطأ أثناء حذف البيانات: ' + error
                        });
                        console.error('AJAX error:', status, error, xhr.responseText);
                    }
                });
            }

            // Export to Excel
            $('#exportExcel').click(function() {
                const table = document.getElementById('periodsTable');
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.table_to_sheet(table, {raw: true});
                XLSX.utils.book_append_sheet(wb, ws, 'الفترات الانتدابية');
                XLSX.writeFile(wb, 'الفترات_الانتدابية.xlsx');
            });
            
            // Auto-calculate period display
            function updatePeriodDisplay(firstYearId, secondYearId, displayId) {
                $(firstYearId + ', ' + secondYearId).on('input', function() {
                    const firstYear = $(firstYearId).val();
                    const secondYear = $(secondYearId).val();
                    
                    if (firstYear && secondYear) {
                        $(displayId).val(secondYear + '/' + firstYear);
                } else {
                        $(displayId).val('');
                    }
                });
            }

            // Call for add form
            updatePeriodDisplay('#firstYear', '#secondYear', '#periodDisplay');
            
            // Call for edit form
            updatePeriodDisplay('#editFirstYear', '#editSecondYear', '#editPeriodDisplay');
            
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
                            // استخدام Swal لعرض رسالة نجاح
                            Swal.fire({
                                icon: 'success',
                                title: 'تم التحديث',
                                text: 'تم تغيير كلمة المرور بنجاح',
                                timer: 2000, // إغلاق الرسالة تلقائيًا بعد ثانيتين
                                showConfirmButton: false // إخفاء زر التأكيد
                            }).then(() => {
                                $('#changePasswordForm')[0].reset();
                                $('#passwordSuccessMessage').addClass('d-none');
                                $('#changePasswordModal').modal('hide');
                            });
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
            
            // Reset form when password modal is hidden
            $('#changePasswordModal').on('hidden.bs.modal', function () {
                $('#changePasswordForm')[0].reset();
                $('#currentPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#confirmPasswordError').text('').parent().find('input').removeClass('is-invalid');
                $('#passwordSuccessMessage').addClass('d-none');
            });
            
            // Handle backup creation
            $('#createBackup').click(function() {
                // Show loading indicator
                $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> جاري إنشاء النسخة الاحتياطية...');
                $(this).prop('disabled', true);
                
                // Simulate backup process (in a real app, this would be an AJAX call)
                setTimeout(function() {
                    $('#createBackup').html('<i class="fas fa-download me-2"></i> إنشاء نسخة احتياطية');
                    $('#createBackup').prop('disabled', false);
                    
                    // استخدام Swal لعرض رسالة نجاح
                    Swal.fire({
                        icon: 'success',
                        title: 'تم الإنشاء',
                        text: 'تم إنشاء النسخة الاحتياطية بنجاح'
                    });
                    
                    // In a real application, this would trigger a file download
                    // window.location.href = 'download_backup.php';
                }, 2000);
            });
            
            // Handle backup restoration
            $('#restoreBackup').click(function() {
                // Check if a file is selected
                if (!$('#backupFile').val()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: 'الرجاء اختيار ملف النسخة الاحتياطية'
                    });
                    return;
                }
                
                // Confirm restoration
                if (confirm('هل أنت متأكد من استعادة هذه النسخة الاحتياطية؟ سيتم استبدال جميع البيانات الحالية.')) {
                    // Show loading indicator
                    $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> جاري استعادة النسخة الاحتياطية...');
                    $(this).prop('disabled', true);
                    
                    // Simulate restoration process (in a real app, this would be an AJAX file upload)
                    setTimeout(function() {
                        $('#restoreBackup').html('<i class="fas fa-upload me-2"></i> استعادة النسخة الاحتياطية');
                        $('#restoreBackup').prop('disabled', false);
                        $('#backupFile').val('');
                        
                        // استخدام Swal لعرض رسالة نجاح
                        Swal.fire({
                            icon: 'success',
                            title: 'تمت الاستعادة',
                            text: 'تم استعادة النسخة الاحتياطية بنجاح'
                        });
                        
                        // Close modal
                        $('#backupModal').modal('hide');
                    }, 2000);
                }
            });
            
            // Handle data deletion
            $('#confirmDataDelete').click(function() {
                Swal.fire({
                    title: 'تأكيد الحذف النهائي',
                    text: "هل أنت متأكد تمامًا من رغبتك في حذف جميع بيانات الجمعية؟ لا يمكن التراجع عن هذه العملية!",
                    icon: 'error', // استخدام أيقونة خطأ للتأكيد على خطورة العملية
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'نعم، قم بالحذف النهائي',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // ... (الكود الموجود لمحاكاة الحذف) ...
                        Swal.fire({
                            icon: 'success',
                            title: 'تم الحذف',
                            text: 'تم حذف جميع البيانات بنجاح'
                        });
                        $('#deleteConfirmation').val('');
                        $('#confirmDataDelete').prop('disabled', true);
                        $('#deleteDataModal').modal('hide');
                    }
                });
            });
        });
    </script>

</body>
</html> 