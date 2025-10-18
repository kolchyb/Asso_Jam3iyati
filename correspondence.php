<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المراسلات - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="custom-modal.css">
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
                                <a class="dropdown-item active" href="correspondence.php">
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
                <h2>المراسلات</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-danger me-2" data-bs-toggle="modal" data-bs-target="#pdfExportModal">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCorrespondenceModal">
                        <i class="fas fa-plus me-1"></i> إضافة مراسلة جديدة
                    </button>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-envelope me-2"></i>
                    قائمة المراسلات
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="correspondenceTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم المراسلة</th>
                                    <th>نوع المراسلة</th>
                                    <th>موضوع المراسلة</th>
                                    <th>المرسل</th>
                                    <th>المرسل إليه</th>
                                    <th>المكان</th>
                                    <th>تاريخ الإضافة</th>
                                    <th>الفترة الانتدابية</th>
                                    <th>محتوى المراسلة</th>
                                    <th>المرفقات</th>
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

            <!-- إحصائيات المراسلات -->
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center" id="correspondenceStatisticsHeader">
                    <div>
                        <i class="fas fa-chart-pie me-2"></i>
                        إحصائيات المراسلات
                    </div>
                    <button type="button" class="btn btn-sm btn-link" id="toggleCorrespondenceCharts">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
                <div class="card-body" id="correspondenceStatisticsBody">
                    <div class="row">
                        <!-- مخطط عدد المراسلات حسب المرسل إليه -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-info text-white">
                                    عدد المراسلات حسب المرسل إليه
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="correspondencesByRecipientChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <!-- مخطط نسبة المراسلات حسب الموضوع -->
                        <div class="col-md-6 mb-4">
                            <div class="card h-100">
                                <div class="card-header text-center bg-primary text-white">
                                    نسبة المراسلات حسب الموضوع
                                </div>
                                <div class="card-body">
                                    <div style="height: 300px;">
                                        <canvas id="correspondencesBySubjectChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Correspondence Modal -->
    <div class="modal fade" id="addCorrespondenceModal" tabindex="-1" aria-labelledby="addCorrespondenceModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCorrespondenceModalLabel">إضافة مراسلة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addCorrespondenceForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="correspondenceType" class="form-label">نوع المراسلة</label>
                                <select class="form-select" id="correspondenceType" required>
                                    <option value="" selected disabled>اختر نوع المراسلة</option>
                                    <option value="صادرة">صادرة</option>
                                    <option value="واردة">واردة</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">تاريخ الإضافة</label>
                                <input type="date" class="form-control" id="date" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="sender" class="form-label">المرسل</label>
                                <input type="text" class="form-control" id="sender" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="recipient" class="form-label">المرسل إليه</label>
                                <input type="text" class="form-control" id="recipient" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">المكان</label>
                                <input type="text" class="form-control" id="location">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="electionPeriod" class="form-label">الفترة الانتدابية</label>
                                <select class="form-select" id="electionPeriod" required>
                                    <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                    <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">موضوع المراسلة</label>
                            <input type="text" class="form-control" id="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="details" class="form-label">محتوى المراسلة</label>
                            <textarea class="form-control" id="details" rows="4"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="attachments" class="form-label">المرفقات</label>
                            <textarea class="form-control" id="attachments" rows="2" placeholder="وصف المرفقات"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveNewCorrespondence">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Correspondence Modal -->
    <div class="modal fade" id="editCorrespondenceModal" tabindex="-1" aria-labelledby="editCorrespondenceModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCorrespondenceModalLabel">تعديل المراسلة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editCorrespondenceForm">
                        <input type="hidden" id="editCorrespondenceId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editCorrespondenceType" class="form-label">نوع المراسلة</label>
                                <select class="form-select" id="editCorrespondenceType" required>
                                    <option value="" selected disabled>اختر نوع المراسلة</option>
                                    <option value="صادرة">صادرة</option>
                                    <option value="واردة">واردة</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editDate" class="form-label">تاريخ الإضافة</label>
                                <input type="date" class="form-control" id="editDate" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editSender" class="form-label">المرسل</label>
                                <input type="text" class="form-control" id="editSender" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editRecipient" class="form-label">المرسل إليه</label>
                                <input type="text" class="form-control" id="editRecipient" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editLocation" class="form-label">المكان</label>
                                <input type="text" class="form-control" id="editLocation">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editElectionPeriod" class="form-label">الفترة الانتدابية</label>
                                <select class="form-select" id="editElectionPeriod" required>
                                    <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                    <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editSubject" class="form-label">موضوع المراسلة</label>
                            <input type="text" class="form-control" id="editSubject" required>
                        </div>
                        <div class="mb-3">
                            <label for="editDetails" class="form-label">محتوى المراسلة</label>
                            <textarea class="form-control" id="editDetails" rows="4"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editAttachments" class="form-label">المرفقات</label>
                            <textarea class="form-control" id="editAttachments" rows="2" placeholder="وصف المرفقات"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateCorrespondence">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Correspondence Modal -->
    <div class="modal fade" id="viewCorrespondenceModal" tabindex="-1" aria-labelledby="viewCorrespondenceModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewCorrespondenceModalLabel">تفاصيل المراسلة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>نوع المراسلة:</strong>
                            <p id="viewCorrespondenceType"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>تاريخ الإضافة:</strong>
                            <p id="viewDate"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>المرسل:</strong>
                            <p id="viewSender"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>المرسل إليه:</strong>
                            <p id="viewRecipient"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>المكان:</strong>
                            <p id="viewLocation"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>الفترة الانتدابية:</strong>
                            <p id="viewElectionPeriod"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>موضوع المراسلة:</strong>
                        <p id="viewSubject"></p>
                    </div>
                    <div class="mb-3">
                        <strong>محتوى المراسلة:</strong>
                        <p id="viewDetails"></p>
                    </div>
                    <div class="mb-3">
                        <strong>المرفقات:</strong>
                        <p id="viewAttachments"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    هل أنت متأكد من رغبتك في حذف هذه المراسلة؟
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                </div>
                <div class="modal-body">
                    <form id="pdfExportForm" method="post" target="_blank" action="correspondence_list_pdf.php">
                        <div class="mb-3">
                            <label for="pdfElectionPeriod" class="form-label">الفترة الانتدابية:</label>
                            <select class="form-select" id="pdfElectionPeriod" name="electionPeriod">
                                <option value="0" selected>جميع الفترات الانتدابية</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="pdfStartDate" class="form-label">تاريخ الإضافة من:</label>
                                <input type="date" class="form-control" id="pdfStartDate" name="startDate">
                            </div>
                            <div class="col-md-6">
                                <label for="pdfEndDate" class="form-label">إلى:</label>
                                <input type="date" class="form-control" id="pdfEndDate" name="endDate">
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                            </button>
                        </div>
                    </form>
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
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="correspondence_charts.js"></script>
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

            // تهيئة جدول المراسلات باستخدام DataTables
            const correspondenceTable = $("#correspondenceTable").DataTable({
                "language": {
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
                "order": [[0, "desc"]],
                "columnDefs": [
                    { "className": "text-center", "targets": "_all" }
                ]
            });

            // تعديل إعدادات SweetAlert2 للإشعارات
            const SwalCustom = Swal.mixin({
                customClass: {
                    popup: 'swal-custom-popup',
                    backdrop: 'swal-backdrop'
                },
                backdrop: true,
                allowOutsideClick: false,
                showConfirmButton: true,
                buttonsStyling: false,
                confirmButtonClass: 'btn btn-primary mx-2',
                cancelButtonClass: 'btn btn-secondary mx-2',
                confirmButtonText: 'حسناً'
            });
            
            // تهيئة جميع النوافذ المنبثقة لإضافة تأثيرات حركية
            $('.modal').on('show.bs.modal', function() {
                // إضافة فئة للجسم عند فتح النافذة
                $('body').addClass('modal-open-enhanced');
                
                // إذا كانت نافذة تصدير PDF، نضبط التواريخ الافتراضية
                if ($(this).attr('id') === 'pdfExportModal') {
                    // تعيين التاريخ الحالي وتاريخ قبل شهر في حقول التاريخ
                    const today = new Date().toISOString().split('T')[0];
                    const lastMonth = new Date();
                    lastMonth.setMonth(lastMonth.getMonth() - 1);
                    const lastMonthFormatted = lastMonth.toISOString().split('T')[0];
                    
                    // تعيين التواريخ الافتراضية
                    $("#pdfStartDate").val(lastMonthFormatted);
                    $("#pdfEndDate").val(today);
                }
            });
            
            $('.modal').on('hidden.bs.modal', function() {
                // إزالة الفئة من الجسم عند إغلاق النافذة
                $('body').removeClass('modal-open-enhanced');
            });
            
            // تحسين الأزرار داخل النوافذ المنبثقة
            $('.modal-footer .btn').addClass('px-4 py-2');
            
            // تحميل الفترات الانتدابية عند تحميل الصفحة
            loadElectionPeriods();
            
            // تحميل قائمة المراسلات عند تحميل الصفحة
            loadCorrespondenceList();

            // إضافة الأحداث للأزرار
            $("#saveNewCorrespondence").on("click", saveCorrespondence);
            $("#updateCorrespondence").on("click", updateCorrespondence);
            
            // حدث تصدير البيانات إلى ملف Excel
            $("#exportExcel").on("click", function() {
                // تحضير اسم الملف
                const date = new Date();
                const fileName = `المراسلات_${date.toISOString().split('T')[0]}.xlsx`;
                
                // إنشاء Workbook وإضافة Worksheet
                const wb = XLSX.utils.book_new();
                const ws = XLSX.utils.table_to_sheet(document.getElementById('correspondenceTable'));
                
                // إضافة ورقة العمل إلى كتاب العمل
                XLSX.utils.book_append_sheet(wb, ws, "المراسلات");
                
                // حفظ الملف
                XLSX.writeFile(wb, fileName);
            });

            // تعيين التاريخ الحالي وتاريخ قبل شهر في حقول التاريخ
            const today = new Date().toISOString().split('T')[0];
            const lastMonth = new Date();
            lastMonth.setMonth(lastMonth.getMonth() - 1);
            const lastMonthFormatted = lastMonth.toISOString().split('T')[0];
            
            // تعيين التواريخ الافتراضية
            $("#pdfStartDate").val(lastMonthFormatted);
            $("#pdfEndDate").val(today);

            /**
             * دالة لتحميل قائمة الفترات الانتدابية
             */
            function loadElectionPeriods() {
                $.ajax({
                    url: "correspondence_handler.php",
                    type: "POST",
                    data: {
                        action: "getElectionPeriods"
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status === "success") {
                            // إضافة الفترات الانتدابية إلى القوائم المنسدلة
                            let options = '<option value="" selected disabled>-- اختر الفترة الانتدابية --</option>';
                            let pdfOptions = '<option value="all" selected>جميع الفترات الانتدابية</option>';
                            
                            $.each(response.data, function(index, period) {
                                options += `<option value="${period.id}">${period.period_display}</option>`;
                                pdfOptions += `<option value="${period.id}">${period.period_display}</option>`;
                            });
                            
                            $("#electionPeriod").html(options);
                            $("#editElectionPeriod").html(options);
                            $("#pdfElectionPeriod").html(pdfOptions);
                        } else {
                            // عرض رسالة خطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: "خطأ في تحميل الفترات الانتدابية: " + response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // عرض رسالة خطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: "خطأ في الاتصال بالخادم: " + error
                        });
                    }
                });
            }
            
            /**
             * دالة لتحميل وعرض قائمة المراسلات
             * 
             * @param {number} periodId معرف الفترة الانتدابية (اختياري)
             */
            function loadCorrespondenceList(periodId = null) {
                $.ajax({
                    url: "correspondence_handler.php",
                    type: "POST",
                    data: {
                        action: "load",
                        periodId: periodId
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status === "success") {
                            // مسح كل البيانات من الجدول
                            correspondenceTable.clear();
                            
                            // إضافة البيانات الجديدة
                            $.each(response.data, function(index, correspondence) {
                                let actions = `
                                    <button class="btn btn-sm btn-primary view-correspondence" data-id="${correspondence.id}" title="عرض">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                    <button class="btn btn-sm btn-warning edit-correspondence" data-id="${correspondence.id}" title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                    <button class="btn btn-sm btn-danger delete-correspondence" data-id="${correspondence.id}" title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                `;
                                
                                // تقصير التفاصيل إذا كانت طويلة
                                let details = correspondence.details || "-";
                                if (details && details.length > 0) {
                                    // تقسيم التفاصيل إلى كلمات والاحتفاظ بـ 30 كلمة فقط
                                    const words = details.split(' ');
                                    if (words.length > 30) {
                                        details = words.slice(0, 30).join(' ') + '...';
                                    }
                                }

                                // تقصير المرفقات إذا كانت طويلة
                                let attachments = correspondence.attachments || "-";
                                if (attachments && attachments.length > 50) {
                                    attachments = attachments.substring(0, 50) + "...";
                                }
                                
                                correspondenceTable.row.add([
                                    correspondence.id,
                                    correspondence.correspondence_type,
                                    correspondence.subject,
                                    correspondence.sender || "-",
                                    correspondence.recipient,
                                    correspondence.location || "-",
                                    correspondence.correspondence_date,
                                    correspondence.period_display,
                                    details,
                                    attachments,
                                    actions
                                ]);
                            });
                            
                            // عرض البيانات
                            correspondenceTable.draw();
                                
                            // إضافة أحداث للأزرار
                            addButtonEvents();
                        } else {
                            // عرض رسالة خطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: "خطأ في تحميل المراسلات: " + response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // عرض رسالة خطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: "خطأ في الاتصال بالخادم: " + error
                        });
                    }
                });
            }
            
            /**
             * دالة لحفظ بيانات مراسلة جديدة
             */
            function saveCorrespondence() {
                // التحقق من صحة النموذج
                if (!validateForm("#addCorrespondenceForm")) {
                    return;
                }
                
                // جمع البيانات من النموذج
                const data = {
                    action: "save",
                    correspondenceType: $("#correspondenceType").val(),
                    subject: $("#subject").val(),
                    recipient: $("#recipient").val(),
                    date: $("#date").val(),
                    electionPeriodId: $("#electionPeriod").val(),
                    details: $("#details").val(),
                    sender: $("#sender").val(),
                    location: $("#location").val(),
                    attachments: $("#attachments").val()
                };
                
                // إرسال البيانات للخادم
                $.ajax({
                    url: "correspondence_handler.php",
                    type: "POST",
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        if (response.status === "success") {
                            // إغلاق النافذة المنبثقة
                            $("#addCorrespondenceModal").modal("hide");
                            
                            // إعادة تحميل البيانات
                            loadCorrespondenceList();
                            
                            // إطلاق حدث لتحديث المخططات البيانية
                            $(document).trigger('correspondenceUpdated');
                            
                            // إعادة تعيين النموذج
                            $("#addCorrespondenceForm")[0].reset();
                            
                            // عرض رسالة نجاح
                            SwalCustom.fire({
                                icon: 'success',
                                title: 'تمت الإضافة',
                                text: response.message
                            });
                        } else {
                            // عرض رسالة خطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // عرض رسالة خطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: "خطأ في الاتصال بالخادم: " + error
                        });
                    }
                });
            }
            
            /**
             * دالة لتحميل بيانات مراسلة محددة للتعديل
             * 
             * @param {number} id معرف المراسلة
             */
            function loadCorrespondenceForEdit(id) {
                $.ajax({
                    url: "correspondence_handler.php",
                    type: "POST",
                    data: {
                        action: "get",
                        correspondenceId: id
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status === "success") {
                            const correspondence = response.data;
                            
                            // ملء نموذج التعديل بالبيانات
                            $("#editCorrespondenceId").val(correspondence.id);
                            $("#editCorrespondenceType").val(correspondence.correspondence_type);
                            $("#editSubject").val(correspondence.subject);
                            $("#editRecipient").val(correspondence.recipient);
                            $("#editDate").val(correspondence.correspondence_date);
                            $("#editElectionPeriod").val(correspondence.election_period_id);
                            $("#editDetails").val(correspondence.details);
                            $("#editSender").val(correspondence.sender);
                            $("#editLocation").val(correspondence.location);
                            $("#editAttachments").val(correspondence.attachments || "");
                            
                            // عرض النافذة المنبثقة
                            $("#editCorrespondenceModal").modal("show");
                        } else {
                            // عرض رسالة خطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // عرض رسالة خطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: "خطأ في الاتصال بالخادم: " + error
                        });
                    }
                });
            }
            
            /**
             * دالة لتحميل بيانات مراسلة محددة للعرض
             * 
             * @param {number} id معرف المراسلة
             */
            function viewCorrespondence(id) {
                // فتح صفحة عرض المراسلة في نافذة جديدة
                window.open('correspondence_pdf_export.php?id=' + id, '_blank');
            }
            
            /**
             * دالة لتحديث بيانات مراسلة
             */
            function updateCorrespondence() {
                // التحقق من صحة النموذج
                if (!validateForm("#editCorrespondenceForm")) {
                    return;
                }
                
                // جمع البيانات من النموذج
                const data = {
                    action: "update",
                    correspondenceId: $("#editCorrespondenceId").val(),
                    correspondenceType: $("#editCorrespondenceType").val(),
                    subject: $("#editSubject").val(),
                    recipient: $("#editRecipient").val(),
                    date: $("#editDate").val(),
                    electionPeriodId: $("#editElectionPeriod").val(),
                    details: $("#editDetails").val(),
                    sender: $("#editSender").val(),
                    location: $("#editLocation").val(),
                    attachments: $("#editAttachments").val()
                };
                
                // إرسال البيانات للخادم
                $.ajax({
                    url: "correspondence_handler.php",
                    type: "POST",
                    data: data,
                    dataType: "json",
                    success: function(response) {
                        if (response.status === "success") {
                            // إغلاق النافذة المنبثقة
                            $("#editCorrespondenceModal").modal("hide");
                            
                            // إعادة تحميل البيانات
                            loadCorrespondenceList();
                            
                            // إطلاق حدث لتحديث المخططات البيانية
                            $(document).trigger('correspondenceUpdated');
                            
                            // عرض رسالة نجاح
                            SwalCustom.fire({
                                icon: 'success',
                                title: 'تم التحديث',
                                text: response.message
                            });
                        } else {
                            // عرض رسالة خطأ
                            SwalCustom.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        // عرض رسالة خطأ
                        SwalCustom.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: "خطأ في الاتصال بالخادم: " + error
                        });
                    }
                });
            }
            
            /**
             * دالة لحذف مراسلة
             * 
             * @param {number} id معرف المراسلة
             */
            function deleteCorrespondence(id) {
                // طلب تأكيد الحذف
                SwalCustom.fire({
                    title: 'تأكيد الحذف',
                    text: "هل أنت متأكد من رغبتك في حذف هذه المراسلة؟",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'نعم، قم بالحذف',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // إرسال طلب الحذف
                        $.ajax({
                            url: "correspondence_handler.php",
                            type: "POST",
                            data: {
                                action: "delete",
                                correspondenceId: id
                            },
                            dataType: "json",
                            success: function(response) {
                                if (response.status === "success") {
                                    // إعادة تحميل البيانات
                                    loadCorrespondenceList();
                                    
                                    // إطلاق حدث لتحديث المخططات البيانية
                                    $(document).trigger('correspondenceDeleted');
                                    
                                    // عرض رسالة نجاح
                                    SwalCustom.fire({
                                        icon: 'success',
                                        title: 'تم الحذف',
                                        text: response.message
                                    });
                                } else {
                                    // عرض رسالة خطأ
                                    SwalCustom.fire({
                                        icon: 'error',
                                        title: 'خطأ',
                                        text: response.message
                                    });
                                }
                            },
                            error: function(xhr, status, error) {
                                // عرض رسالة خطأ
                                SwalCustom.fire({
                                    icon: 'error',
                                    title: 'خطأ',
                                    text: "خطأ في الاتصال بالخادم: " + error
                                });
                            }
                        });
                    }
                });
            }
            
            /**
             * دالة لإضافة أحداث للأزرار
             */
            function addButtonEvents() {
                // حدث عرض المراسلة
                $(".view-correspondence").on("click", function() {
                    const id = $(this).data("id");
                    viewCorrespondence(id);
                });
                
                // حدث تعديل المراسلة
                $(".edit-correspondence").on("click", function() {
                    const id = $(this).data("id");
                    loadCorrespondenceForEdit(id);
                });
                
                // حدث حذف المراسلة
                $(".delete-correspondence").on("click", function() {
                    const id = $(this).data("id");
                    deleteCorrespondence(id);
                });
            }
            
            /**
             * دالة للتحقق من صحة النموذج
             * 
             * @param {string} formSelector محدد النموذج
             * @returns {boolean} صحة النموذج
             */
            function validateForm(formSelector) {
                let isValid = true;
                
                // التحقق من الحقول المطلوبة
                $(formSelector + " [required]").each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        $(this).addClass("is-invalid");
                        
                        // إضافة رسالة خطأ إذا لم تكن موجودة
                        if (!$(this).next(".invalid-feedback").length) {
                            $(this).after('<div class="invalid-feedback">هذا الحقل مطلوب</div>');
                        }
                    } else {
                        $(this).removeClass("is-invalid");
                        $(this).next(".invalid-feedback").remove();
                    }
                });
                
                return isValid;
            }

            
        });
    </script>
</body>
</html> 