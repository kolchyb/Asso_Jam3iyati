<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
requireLogin();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استمارة الانخراط - نظام إدارة الجمعية</title>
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
            padding-bottom: 60px;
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
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 100;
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
                    <li class="nav-item">
                        <a class="nav-link active" href="members.php">
                            <i class="fas fa-users"></i>
                            المنخرطين
                        </a>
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
                                <a class="dropdown-item" href="membership_form.php">
                                    <i class="fas fa-file-alt me-2"></i>
                                    استمارة الانخراط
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
                <h2>استمارة الانخراط</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-danger me-2" id="exportPDF" data-bs-toggle="modal" data-bs-target="#pdfExportModal">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                    <a href="membership_add_form.php" class="btn btn-primary" target="_blank">
                        <i class="fas fa-plus me-1"></i> إضافة استمارة جديدة
                    </a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-file-alt me-2"></i>
                    قائمة استمارات الانخراط
                </div>
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="membershipFormsTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>الرقم</th>
                                    <th>الاسم الكامل</th>
                                    <th>المستوى الدراسي</th>
                                    <th>الجنس</th>
                                    <th>تاريخ الازدياد</th>
                                    <th>مكان الازدياد</th>
                                    <th>عنوان السكن</th>
                                    <th>الجنسية</th>
                                    <th>رقم بطاقة التعريف</th>
                                    <th>المهنة</th>
                                    <th>الحالة العائلية</th>
                                    <th>الهاتف</th>
                                    <th>البريد الالكتروني</th>
                                    <th>اضافات اخرى</th>
                                    <th>تاريخ التقديم</th>
                                    <th>حالة الطلب</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- سيتم تحميل البيانات عبر AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- إحصائيات استمارات الانخراط -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center" id="membershipStatisticsHeader">
                    <div>
                        <i class="fas fa-chart-pie me-2"></i>
                        إحصائيات استمارات الانخراط
                    </div>
                    <button type="button" class="btn btn-sm btn-link" id="toggleMembershipCharts">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="membershipStatisticsBody">
                    <div class="row">
                        <!-- مخطط عدد استمارات الانخراط حسب الجنس -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-info text-white">
                                    عدد الاستمارات حسب الجنس
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="membershipFormsByGenderChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط نسبة استمارات الانخراط حسب حالة الطلب -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-primary text-white">
                                    نسبة الاستمارات حسب حالة الطلب
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="membershipFormsByStatusChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- مخطط عدد استمارات الانخراط حسب أشهر التقديم -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-success text-white">
                                    عدد الاستمارات حسب أشهر التقديم
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="membershipFormsByMonthChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Edit Form Modal -->
    <div class="modal fade" id="editMembershipModal" tabindex="-1" aria-labelledby="editMembershipModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMembershipModalLabel">تعديل استمارة الانخراط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editMembershipForm">
                        <input type="hidden" id="editMembershipId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editFullName" class="form-label">الاسم الكامل</label>
                                <input type="text" class="form-control" id="editFullName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editEducationLevel" class="form-label">المستوى الدراسي</label>
                                <select class="form-select" id="editEducationLevel" required>
                                    <option value="" selected disabled>اختر المستوى الدراسي</option>
                                    <option value="ابتدائي">ابتدائي</option>
                                    <option value="اعدادي">اعدادي</option>
                                    <option value="ثانوي">ثانوي</option>
                                    <option value="جامعي">جامعي</option>
                                    <option value="بدون">بدون</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editGender" class="form-label">الجنس</label>
                                <select class="form-select" id="editGender" required>
                                    <option value="" selected disabled>اختر الجنس</option>
                                    <option value="ذكر">ذكر</option>
                                    <option value="أنثى">أنثى</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editBirthDate" class="form-label">تاريخ الازدياد</label>
                                <input type="date" class="form-control" id="editBirthDate" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editBirthPlace" class="form-label">مكان الازدياد</label>
                                <input type="text" class="form-control" id="editBirthPlace" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editAddress" class="form-label">عنوان السكن</label>
                                <input type="text" class="form-control" id="editAddress" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editNationality" class="form-label">الجنسية</label>
                                <input type="text" class="form-control" id="editNationality" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editIdNumber" class="form-label">رقم بطاقة التعريف</label>
                                <input type="text" class="form-control" id="editIdNumber" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editOccupation" class="form-label">المهنة</label>
                                <input type="text" class="form-control" id="editOccupation" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editMaritalStatus" class="form-label">الحالة العائلية</label>
                                <select class="form-select" id="editMaritalStatus" required>
                                    <option value="" selected disabled>اختر الحالة العائلية</option>
                                    <option value="أعزب">أعزب</option>
                                    <option value="متزوج">متزوج</option>
                                    <option value="مطلق">مطلق</option>
                                    <option value="أرمل">أرمل</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editPhone" class="form-label">الهاتف</label>
                                <input type="tel" class="form-control" id="editPhone" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editEmail" class="form-label">البريد الالكتروني</label>
                                <input type="email" class="form-control" id="editEmail">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editSubmissionDate" class="form-label">تاريخ التقديم</label>
                                <input type="date" class="form-control" id="editSubmissionDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editStatus" class="form-label">حالة الطلب</label>
                                <select class="form-select" id="editStatus" required>
                                    <option value="" selected disabled>اختر حالة الطلب</option>
                                    <option value="مقبول">مقبول</option>
                                    <option value="مقيد">مقيد</option>
                                    <option value="غير مقبول">غير مقبول</option>
                                    <option value="في طور المعالجة">في طور المعالجة</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editAdditionalNotes" class="form-label">اضافات اخرى</label>
                            <textarea class="form-control" id="editAdditionalNotes" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateMembership">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Form Modal -->
    <div class="modal fade" id="viewMembershipModal" tabindex="-1" aria-labelledby="viewMembershipModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewMembershipModalLabel">تفاصيل استمارة الانخراط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>الاسم الكامل:</strong>
                            <p id="viewFullName"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>المستوى الدراسي:</strong>
                            <p id="viewEducationLevel"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>الجنس:</strong>
                            <p id="viewGender"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>تاريخ الازدياد:</strong>
                            <p id="viewBirthDate"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>مكان الازدياد:</strong>
                            <p id="viewBirthPlace"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>عنوان السكن:</strong>
                            <p id="viewAddress"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>الجنسية:</strong>
                            <p id="viewNationality"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>رقم بطاقة التعريف:</strong>
                            <p id="viewIdNumber"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>المهنة:</strong>
                            <p id="viewOccupation"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>الحالة العائلية:</strong>
                            <p id="viewMaritalStatus"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>الهاتف:</strong>
                            <p id="viewPhone"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>البريد الالكتروني:</strong>
                            <p id="viewEmail"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>تاريخ التقديم:</strong>
                            <p id="viewSubmissionDate"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>حالة الطلب:</strong>
                            <p id="viewStatus"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>اضافات اخرى:</strong>
                        <p id="viewAdditionalNotes"></p>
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
                    هل أنت متأكد من رغبتك في حذف هذه الاستمارة؟
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">تأكيد الحذف</button>
                </div>
            </div>
        </div>
    </div>

    <!-- نافذة إعدادات تحميل PDF المنبثقة -->
    <div class="modal fade" id="pdfExportModal" tabindex="-1" aria-labelledby="pdfExportModalLabel" aria-hidden="true" dir="rtl">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfExportModalLabel">إعدادات تحميل PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="pdfExportForm" method="post" target="_blank" action="membership_pdf_export.php">
                        <div class="mb-3">
                            <label for="pdfStatus" class="form-label">حالة الطلب:</label>
                            <select class="form-select" id="pdfStatus" name="status">
                                <option value="all" selected>جميع الحالات</option>
                                <option value="مقبول">مقبول</option>
                                <option value="مقيد">مقيد</option>
                                <option value="غير مقبول">غير مقبول</option>
                                <option value="في طور المعالجة">في طور المعالجة</option>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="pdfStartDate" class="form-label">تاريخ التقديم من:</label>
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
    // تهيئة جدول البيانات
    $('#membershipFormsTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
            "emptyTable": "لا توجد بيانات متاحة في الجدول",
            "info": "عرض _START_ إلى _END_ من _TOTAL_ استمارات",
            "infoEmpty": "عرض 0 إلى 0 من 0 استمارات",
            "infoFiltered": "(تمت تصفيته من _MAX_ استمارات إجمالية)",
            "lengthMenu": "عرض _MENU_ استمارات",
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
        "scrollX": true // تمكين التمرير الأفقي
    });

    // تعيين التاريخ الحالي كقيمة افتراضية لحقول التاريخ
    const today = new Date().toISOString().split('T')[0];
    $('#submissionDate').val(today);

    // تحميل بيانات استمارات الانخراط
    loadMembershipForms();

    // حدث النقر على زر حفظ استمارة انخراط جديدة
    $('#saveNewMembership').click(function() {
        saveMembershipForm();
    });

    // حدث النقر على زر تحديث استمارة انخراط
    $('#updateMembership').click(function() {
        updateMembershipForm();
    });

    // حدث النقر على زر حذف استمارة انخراط
    $(document).on('click', '.delete-btn', function() {
        const membershipId = $(this).data('id');
        showDeleteConfirmation(membershipId);
    });

    // حدث النقر على زر عرض تفاصيل استمارة انخراط
    $(document).on('click', '.view-btn', function() {
        const membershipId = $(this).data('id');
        window.open('form_member_pdf.php?id=' + membershipId, '_blank');
    });

    // حدث النقر على زر تعديل استمارة انخراط
    $(document).on('click', '.edit-btn', function() {
        const membershipId = $(this).data('id');
        editMembershipForm(membershipId);
    });

    // حدث النقر على زر تصدير البيانات إلى Excel
    $('#exportExcel').click(function() {
        exportToExcel();
    });
    
    // حدث النقر على زر تنزيل PDF
    $('#generatePdf').click(function() {
        generatePDF();
    });
    
    // تحميل قيم حالات الطلب
    loadStatusValues();
    
    // تهيئة حقول التاريخ بالقيم الافتراضية
    initializeDateFields();
});

/**
 * دالة تحميل وعرض بيانات استمارات الانخراط
 */
function loadMembershipForms() {
    $.ajax({
        url: 'membership_form_handler.php',
        type: 'POST',
        data: { action: 'load' },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إعادة تهيئة جدول البيانات
                const dataTable = $('#membershipFormsTable').DataTable();
                dataTable.clear();
                
                // إضافة البيانات إلى الجدول
                if (response.data && response.data.length > 0) {
                    response.data.forEach(function(member) {
                        // إنشاء شارة الحالة بناءً على حالة الطلب
                        let statusBadge;
                        switch(member.status) {
                            case "مقبول":
                                statusBadge = '<span class="badge bg-success">مقبول</span>';
                                break;
                            case "مقيد":
                                statusBadge = '<span class="badge bg-warning text-dark">مقيد</span>';
                                break;
                            case "غير مقبول":
                                statusBadge = '<span class="badge bg-danger">غير مقبول</span>';
                                break;
                            case "في طور المعالجة":
                                statusBadge = '<span class="badge bg-info">في طور المعالجة</span>';
                                break;
                            default:
                                statusBadge = '<span class="badge bg-secondary">غير محدد</span>';
                        }
                        
                        // إنشاء أزرار الإجراءات
                        const actions = `
                            <div class="table-actions">
                                <button class="btn btn-sm btn-info view-btn" data-id="${member.id}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning edit-btn" data-id="${member.id}" data-bs-toggle="modal" data-bs-target="#editMembershipModal">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger delete-btn" data-id="${member.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        `;
                        
                        // إضافة صف جديد إلى الجدول
                        dataTable.row.add([
                            member.id,
                            member.full_name,
                            member.education_level,
                            member.gender,
                            member.birth_date,
                            member.birth_place,
                            member.address,
                            member.nationality,
                            member.id_number,
                            member.occupation,
                            member.marital_status,
                            member.phone,
                            member.email || '-',
                            member.additional_notes || '-',
                            member.submission_date,
                            statusBadge,
                            actions
                        ]);
                    });
                    
                    dataTable.draw();
                    // عرض رسالة نجاح
                    Swal.fire({
                        icon: 'success',
                        title: 'نجاح',
                        text: 'تم تحميل بيانات استمارات الانخراط بنجاح',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    dataTable.draw();
                    // عرض رسالة تنبيه
                    Swal.fire({
                        icon: 'info',
                        title: 'تنبيه',
                        text: 'لا توجد استمارات انخراط مسجلة'
                    });
                }
            } else {
                // عرض رسالة خطأ
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: response.message || 'حدث خطأ أثناء تحميل البيانات'
                });
            }
        },
        error: function(xhr, status, error) {
            // عرض رسالة خطأ
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ أثناء الاتصال بالخادم: ' + error
            });
            console.error('Error loading membership forms:', error);
        }
    });
}

/**
 * دالة حفظ استمارة انخراط جديدة
 */
function saveMembershipForm() {
    // التحقق من صحة النموذج
    if (!$('#addMembershipForm')[0].checkValidity()) {
        $('#addMembershipForm')[0].reportValidity();
        return;
    }
    
    // الحصول على قيم النموذج
    const formData = {
        action: 'save',
        fullName: $('#fullName').val(),
        educationLevel: $('#educationLevel').val(),
        gender: $('#gender').val(),
        birthDate: $('#birthDate').val(),
        birthPlace: $('#birthPlace').val(),
        address: $('#address').val(),
        nationality: $('#nationality').val(),
        idNumber: $('#idNumber').val(),
        occupation: $('#occupation').val(),
        maritalStatus: $('#maritalStatus').val(),
        phone: $('#phone').val(),
        email: $('#email').val() || '',
        additionalNotes: $('#additionalNotes').val() || '',
        submissionDate: $('#submissionDate').val(),
        status: $('#status').val()
    };
    
    // إرسال البيانات إلى الخادم
    $.ajax({
        url: 'membership_form_handler.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إعادة تعيين النموذج وإغلاق النافذة المنبثقة
                $('#addMembershipForm')[0].reset();
                $('#submissionDate').val(new Date().toISOString().split('T')[0]);
                $('#addMembershipModal').modal('hide');
                
                // إعادة تحميل بيانات استمارات الانخراط
                loadMembershipForms();
                
                // عرض رسالة نجاح
                Swal.fire({
                    icon: 'success',
                    title: 'نجاح',
                    text: 'تم إضافة استمارة الانخراط بنجاح',
                    timer: 1500,
                    showConfirmButton: false
                });
            } else {
                // عرض رسالة خطأ
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: response.message || 'حدث خطأ أثناء حفظ استمارة الانخراط'
                });
            }
        },
        error: function(xhr, status, error) {
            // عرض رسالة خطأ
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ أثناء الاتصال بالخادم: ' + error
            });
            console.error('Error saving membership form:', error);
        }
    });
}

/**
 * دالة عرض تفاصيل استمارة انخراط
 * 
 * @param {number} membershipId معرف استمارة الانخراط
 */
function viewMembershipForm(membershipId) {
    $.ajax({
        url: 'membership_form_handler.php',
        type: 'POST',
        data: { 
            action: 'get',
            membershipId: membershipId
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success' && response.data) {
                const member = response.data;
                
                // ملء النافذة المنبثقة بتفاصيل الاستمارة
                $('#viewFullName').text(member.full_name);
                $('#viewEducationLevel').text(member.education_level);
                $('#viewGender').text(member.gender);
                $('#viewBirthDate').text(member.birth_date);
                $('#viewBirthPlace').text(member.birth_place);
                $('#viewAddress').text(member.address);
                $('#viewNationality').text(member.nationality);
                $('#viewIdNumber').text(member.id_number);
                $('#viewOccupation').text(member.occupation);
                $('#viewMaritalStatus').text(member.marital_status);
                $('#viewPhone').text(member.phone);
                $('#viewEmail').text(member.email || '-');
                $('#viewAdditionalNotes').text(member.additional_notes || 'لا توجد إضافات');
                $('#viewSubmissionDate').text(member.submission_date);
                $('#viewStatus').text(member.status);
            } else {
                // عرض رسالة خطأ
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: response.message || 'حدث خطأ أثناء عرض تفاصيل الاستمارة'
                });
                $('#viewMembershipModal').modal('hide');
            }
        },
        error: function(xhr, status, error) {
            // عرض رسالة خطأ
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ أثناء الاتصال بالخادم: ' + error
            });
            console.error('Error viewing membership form:', error);
            $('#viewMembershipModal').modal('hide');
        }
    });
}

/**
 * دالة تحميل بيانات استمارة انخراط للتعديل
 * 
 * @param {number} membershipId معرف استمارة الانخراط
 */
function editMembershipForm(membershipId) {
    $.ajax({
        url: 'membership_form_handler.php',
        type: 'POST',
        data: { 
            action: 'get',
            membershipId: membershipId
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success' && response.data) {
                const member = response.data;
                
                // ملء نموذج التعديل بالبيانات
                $('#editMembershipId').val(member.id);
                $('#editFullName').val(member.full_name);
                $('#editEducationLevel').val(member.education_level);
                $('#editGender').val(member.gender);
                $('#editBirthDate').val(member.birth_date);
                $('#editBirthPlace').val(member.birth_place);
                $('#editAddress').val(member.address);
                $('#editNationality').val(member.nationality);
                $('#editIdNumber').val(member.id_number);
                $('#editOccupation').val(member.occupation);
                $('#editMaritalStatus').val(member.marital_status);
                $('#editPhone').val(member.phone);
                $('#editEmail').val(member.email || '');
                $('#editAdditionalNotes').val(member.additional_notes || '');
                $('#editSubmissionDate').val(member.submission_date);
                $('#editStatus').val(member.status);
            } else {
                // عرض رسالة خطأ
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: response.message || 'حدث خطأ أثناء تحميل بيانات الاستمارة'
                });
                $('#editMembershipModal').modal('hide');
            }
        },
        error: function(xhr, status, error) {
            // عرض رسالة خطأ
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ أثناء الاتصال بالخادم: ' + error
            });
            console.error('Error loading membership form for edit:', error);
            $('#editMembershipModal').modal('hide');
        }
    });
}

/**
 * دالة تحديث بيانات استمارة انخراط
 */
function updateMembershipForm() {
    // التحقق من صحة النموذج
    if (!$('#editMembershipForm')[0].checkValidity()) {
        $('#editMembershipForm')[0].reportValidity();
        return;
    }
    
    // الحصول على قيم النموذج
    const formData = {
        action: 'update',
        membershipId: $('#editMembershipId').val(),
        fullName: $('#editFullName').val(),
        educationLevel: $('#editEducationLevel').val(),
        gender: $('#editGender').val(),
        birthDate: $('#editBirthDate').val(),
        birthPlace: $('#editBirthPlace').val(),
        address: $('#editAddress').val(),
        nationality: $('#editNationality').val(),
        idNumber: $('#editIdNumber').val(),
        occupation: $('#editOccupation').val(),
        maritalStatus: $('#editMaritalStatus').val(),
        phone: $('#editPhone').val(),
        email: $('#editEmail').val() || '',
        additionalNotes: $('#editAdditionalNotes').val() || '',
        submissionDate: $('#editSubmissionDate').val(),
        status: $('#editStatus').val()
    };
    
    // إرسال البيانات إلى الخادم
    $.ajax({
        url: 'membership_form_handler.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إغلاق النافذة المنبثقة
                $('#editMembershipModal').modal('hide');
                
                // إعادة تحميل بيانات استمارات الانخراط
                loadMembershipForms();
                
                // عرض رسالة نجاح
                Swal.fire({
                    icon: 'success',
                    title: 'نجاح',
                    text: 'تم تحديث استمارة الانخراط بنجاح',
                    timer: 1500,
                    showConfirmButton: false
                });
            } else {
                // عرض رسالة خطأ
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: response.message || 'حدث خطأ أثناء تحديث استمارة الانخراط'
                });
            }
        },
        error: function(xhr, status, error) {
            // عرض رسالة خطأ
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ أثناء الاتصال بالخادم: ' + error
            });
            console.error('Error updating membership form:', error);
        }
    });
}

/**
 * دالة عرض تأكيد حذف استمارة انخراط
 * 
 * @param {number} membershipId معرف استمارة الانخراط
 */
function showDeleteConfirmation(membershipId) {
    // إظهار تأكيد الحذف باستخدام SweetAlert2
    Swal.fire({
        title: 'تأكيد الحذف',
        text: 'هل أنت متأكد من حذف استمارة الانخراط هذه؟ لا يمكن التراجع عن هذا الإجراء.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، قم بالحذف',
        cancelButtonText: 'إلغاء'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteMembershipForm(membershipId);
        }
    });
}

/**
 * دالة حذف استمارة انخراط
 * 
 * @param {number} membershipId معرف استمارة الانخراط
 */
function deleteMembershipForm(membershipId) {
    $.ajax({
        url: 'membership_form_handler.php',
        type: 'POST',
        data: { 
            action: 'delete',
            membershipId: membershipId
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إعادة تحميل بيانات استمارات الانخراط
                loadMembershipForms();
                
                // عرض رسالة نجاح
                Swal.fire({
                    icon: 'success',
                    title: 'نجاح',
                    text: 'تم حذف استمارة الانخراط بنجاح',
                    timer: 1500,
                    showConfirmButton: false
                });
            } else {
                // عرض رسالة خطأ
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: response.message || 'حدث خطأ أثناء حذف استمارة الانخراط'
                });
            }
        },
        error: function(xhr, status, error) {
            // عرض رسالة خطأ
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ أثناء الاتصال بالخادم: ' + error
            });
            console.error('Error deleting membership form:', error);
        }
    });
}

/**
 * دالة تصدير بيانات الجدول إلى ملف Excel
 */
function exportToExcel() {
    // إنشاء مصنف جديد
    const wb = XLSX.utils.book_new();
    
    // تحويل الجدول إلى ورقة عمل
    const table = document.getElementById('membershipFormsTable');
    const ws = XLSX.utils.table_to_sheet(table, {raw: true});
    
    // إضافة ورقة العمل إلى المصنف
    XLSX.utils.book_append_sheet(wb, ws, 'استمارات الانخراط');
    
    // إنشاء ملف Excel وتنزيله
    XLSX.writeFile(wb, 'استمارات_الانخراط.xlsx');
    
    // عرض رسالة نجاح
    Swal.fire({
        icon: 'success',
        title: 'نجاح',
        text: 'تم تصدير البيانات إلى ملف Excel بنجاح',
        timer: 1500,
        showConfirmButton: false
    });
}

/**
 * دالة تحميل قيم حالات الطلب المتاحة
 */
function loadStatusValues() {
    $.ajax({
        url: 'membership_form_handler.php',
        type: 'POST',
        data: { action: 'getStatusValues' },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success' && response.data && response.data.length > 0) {
                // إفراغ القائمة المنسدلة
                const statusSelect = $('#pdfStatus');
                statusSelect.empty();
                
                // إضافة خيار "جميع الحالات"
                statusSelect.append($('<option>', {
                    value: 'all',
                    text: 'جميع الحالات',
                    selected: true
                }));
                
                // إضافة حالات الطلب
                response.data.forEach(function(status) {
                    statusSelect.append($('<option>', {
                        value: status,
                        text: status
                    }));
                });
            } else {
                // إذا فشل تحميل البيانات، إضافة القيم الافتراضية
                const statusSelect = $('#pdfStatus');
                statusSelect.empty();
                statusSelect.append($('<option>', {
                    value: 'all',
                    text: 'جميع الحالات',
                    selected: true
                }));
                statusSelect.append($('<option>', { value: 'مقبول', text: 'مقبول' }));
                statusSelect.append($('<option>', { value: 'مقيد', text: 'مقيد' }));
                statusSelect.append($('<option>', { value: 'غير مقبول', text: 'غير مقبول' }));
                statusSelect.append($('<option>', { value: 'في طور المعالجة', text: 'في طور المعالجة' }));
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading status values:', error);
            
            // في حالة الخطأ، إضافة القيم الافتراضية
            const statusSelect = $('#pdfStatus');
            statusSelect.empty();
            statusSelect.append($('<option>', {
                value: 'all',
                text: 'جميع الحالات',
                selected: true
            }));
            statusSelect.append($('<option>', { value: 'مقبول', text: 'مقبول' }));
            statusSelect.append($('<option>', { value: 'مقيد', text: 'مقيد' }));
            statusSelect.append($('<option>', { value: 'غير مقبول', text: 'غير مقبول' }));
            statusSelect.append($('<option>', { value: 'في طور المعالجة', text: 'في طور المعالجة' }));
        }
    });
}

/**
 * دالة تهيئة حقول التاريخ بالقيم الافتراضية
 */
function initializeDateFields() {
    // الحصول على التاريخ الحالي
    const today = new Date();
    const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    
    // تنسيق التاريخ بصيغة YYYY-MM-DD
    const formatDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };
    
    // تعيين اليوم الأول من الشهر الحالي كتاريخ بداية
    $('#pdfStartDate').val(formatDate(firstDayOfMonth));
    
    // تعيين التاريخ الحالي كتاريخ نهاية
    $('#pdfEndDate').val(formatDate(today));
}

/**
 * دالة توليد وتنزيل ملف PDF
 */
function generatePDF() {
    // التحقق من صحة التواريخ
    const startDate = $('#pdfStartDate').val();
    const endDate = $('#pdfEndDate').val();
    
    if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
        Swal.fire({
            icon: 'error',
            title: 'خطأ',
            text: 'تاريخ البداية يجب أن يكون قبل تاريخ النهاية'
        });
        return;
    }
    
    // إرسال النموذج
    $('#pdfExportForm').submit();
    
    // إغلاق النافذة المنبثقة
    $('#pdfExportModal').modal('hide');
    
    // عرض رسالة نجاح
    Swal.fire({
        icon: 'success',
        title: 'جاري التحميل',
        text: 'تم إرسال طلب تحميل ملف PDF بنجاح',
        timer: 1500,
        showConfirmButton: false
    });
}
</script>

    <!-- مكتبة Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- ملف إحصائيات استمارات الانخراط -->
    <script src="membership_charts.js"></script>

</body>
</html> 