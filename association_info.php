<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معلومات حول الجمعية - نظام إدارة الجمعية</title>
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

        .info-section {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        .info-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1a5f7a;
            padding-bottom: 10px;
        }
        
        .info-title {
            font-size: 1.25rem;
            font-weight: bold;
            color: #1a5f7a;
            margin: 0;
        }
        
        .info-item {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .info-value {
            background-color: #f8f9fa;
            padding: 8px 12px;
            border-radius: 5px;
            border: 1px solid #e9ecef;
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
                        <a class="nav-link dropdown-toggle active" href="#" id="associationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-building"></i>
                            المكتب
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="associationDropdown">
                            <li>
                                <a class="dropdown-item active" href="association_info.php">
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
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>معلومات حول الجمعية</h2>
                <div>
                    <button class="btn btn-success me-2" id="downloadPDF">
                        <i class="fas fa-file-pdf me-1"></i> تحميل PDF
                    </button>
                    
                </div>
            </div>
            
            <!-- Association Information -->
            <div class="row">
                <div class="col-md-6">
                    <div class="info-section">
                        <div class="info-header">
                            <h3 class="info-title"><i class="fas fa-info-circle me-2"></i>المعلومات الأساسية</h3>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editBasicInfoModal">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        <div class="info-item text-center">
                            <div class="info-label">شعار الجمعية</div>
                            <div class="info-value" id="logoValue">
                                <img src="images/logo.png" alt="شعار الجمعية" style="max-width: 150px; margin: 0 auto;">
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">اسم الجمعية</div>
                            <div class="info-value" id="associationNameValue">جمعيتي للتنمية والتعاون</div>
                        </div>

                        
                        
                        <div class="info-item">
                            <div class="info-label">تاريخ التأسيس</div>
                            <div class="info-value" id="foundingDateValue">01/01/2020</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">الهاتف</div>
                            <div class="info-value" id="phoneValue">0600000000</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">البريد الإلكتروني</div>
                            <div class="info-value" id="emailValue">info@association.org</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">العنوان</div>
                            <div class="info-value" id="addressValue">شارع محمد الخامس، حي الرياض، الرباط</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">المقر</div>
                            <div class="info-value" id="headquartersValue">الرباط</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">الموقع الإلكتروني</div>
                            <div class="info-value" id="websiteValue">www.association.org</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">مواقع التواصل الاجتماعي</div>
                            <div class="info-value" id="socialMediaValue">
                                <a href="#" class="me-2"><i class="fab fa-facebook"></i></a>
                                <a href="#" class="me-2"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="me-2"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="info-section">
                        <div class="info-header">
                            <h3 class="info-title"><i class="fas fa-info-circle me-2"></i>معلومات حول الجمعية</h3>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editAssociationInfoModal">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">فئة الجمعية</div>
                            <div class="info-value" id="associationTypeValue">جمعية تنموية</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">صفة المنفعة العامة</div>
                            <div class="info-value" id="publicBenefitValue">نعم</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">الإنتماء إلى الجامعة الوطنية للتخييم</div>
                            <div class="info-value" id="nationalCampingValue">نعم</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">آخر جمع عام</div>
                            <div class="info-value" id="lastGeneralAssemblyValue">01/01/2023</div>
                        </div>

                       

                        <div class="info-item">
                            <div class="info-label">صلاحية المكتب</div>
                            <div class="info-value" id="officeValidityValue">2023-2025</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">رقم الحساب البنكي (RIB)</div>
                            <div class="info-value" id="ribValue">123456789012345678901234</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">رقم الإنخراط في ص.و.ض.ج (C.N.S.S)</div>
                            <div class="info-value" id="cnssValue">12345678</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">التعريف الضريبي</div>
                            <div class="info-value" id="taxIdValue">123456789</div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">إعتماد وزارة الشباب والثقافة والتواصل</div>
                            <div class="info-value">
                                <div class="mb-2">
                                    <label for="approvalNumberDisplay" class="form-label">الرقم:</label>
                                    <div class="form-control-plaintext" id="approvalNumberDisplay">غير محدد</div>
                                </div>
                                <div>
                                    <label for="approvalDateDisplay" class="form-label">التاريخ:</label>
                                    <div class="form-control-plaintext" id="approvalDateDisplay">غير محدد</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- قسم الجموع العامة -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="info-section">
                        <div class="info-header">
                            <h3 class="info-title"><i class="fas fa-users me-2"></i>قائمة الجموع العامة</h3>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editGeneralAssemblyModal">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="generalAssembliesTable">
                                <thead>
                                    <tr>
                                        <th>نوع الجمع العام</th>
                                        <th>تاريخ الإنعقاد</th>
                                        <th>مكان الجمع العام</th>
                                        <th>موضوع الجمع العام</th>
                                        <th>الاجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- سيتم ملء البيانات ديناميكياً -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="info-section">
                        <div class="info-header">
                            <h3 class="info-title"><i class="fas fa-bullseye me-2"></i>معلومات الجمعية</h3>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editVisionObjectivesModal">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">تقديم الجمعية</div>
                            <div class="info-value" id="introValue">
                                تأسست الجمعية لخدمة المجتمع المحلي وتحقيق التنمية المستدامة من خلال العمل التطوعي والمبادرات المجتمعية.
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">أهداف الجمعية</div>
                            <div class="info-value" id="objectivesValue">
                                تقديم المساعدات الاجتماعية للفئات المحتاجة / تنظيم أنشطة ثقافية وتعليمية / دعم المبادرات المحلية للشباب / تعزيز قيم التطوع والعمل الاجتماعي / المساهمة في التنمية المحلية المستدامة
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="info-section">
                        <div class="info-header">
                            <h3 class="info-title"><i class="fas fa-file-alt me-2"></i>وثائق الجمعية</h3>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editDocumentsModal">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-striped" id="documentsTable">
                                <thead>
                                    <tr>
                                        <th>اسم الوثيقة</th>
                                        <th>تاريخ الإضافة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- سيتم تحميل البيانات هنا عن طريق JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- نافذة إضافة وثائق الجمعية -->
            <div class="modal fade" id="editDocumentsModal" tabindex="-1" aria-labelledby="editDocumentsModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editDocumentsModalLabel">إضافة وثيقة جديدة</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="documentsForm">
                                <!-- اسم الوثيقة -->
                                <div class="mb-3">
                                    <label for="documentName" class="form-label">اسم الوثيقة</label>
                                    <input type="text" class="form-control" id="documentName" required>
                                </div>

                                <!-- ملف الوثيقة -->
                                <div class="mb-3">
                                    <label for="documentFile" class="form-label">ملف الوثيقة</label>
                                    <input type="file" class="form-control" id="documentFile" accept=".pdf,.doc,.docx" required>
                                    <small class="text-muted">يمكنك رفع الملف بصيغة PDF أو Word</small>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="button" class="btn btn-primary" id="saveDocument">حفظ</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   

    <!-- نافذة تعديل المعلومات الأساسية -->
    <div class="modal fade" id="editBasicInfoModal" tabindex="-1" aria-labelledby="editBasicInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editBasicInfoModalLabel">تعديل المعلومات الأساسية</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="basicInfoForm">
                        <!-- اسم الجمعية -->
                        <div class="mb-3">
                            <label for="associationName" class="form-label">اسم الجمعية</label>
                            <input type="text" class="form-control" id="associationName" required>
                        </div>

                        <!-- شعار الجمعية -->
                        <div class="mb-3">
                            <label for="logo" class="form-label">شعار الجمعية</label>
                            <input type="file" class="form-control" id="logo" accept="image/*">
                        </div>

                        <!-- تاريخ التأسيس -->
                        <div class="mb-3">
                            <label for="foundingDate" class="form-label">تاريخ التأسيس</label>
                            <input type="date" class="form-control" id="foundingDate" required>
                        </div>

                        <!-- الهاتف -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">الهاتف</label>
                            <input type="tel" class="form-control" id="phone" required>
                        </div>

                        <!-- البريد الإلكتروني -->
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>

                        <!-- العنوان -->
                        <div class="mb-3">
                            <label for="address" class="form-label">العنوان</label>
                            <input type="text" class="form-control" id="address" required>
                        </div>

                        <!-- المقر -->
                        <div class="mb-3">
                            <label for="headquarters" class="form-label">المقر</label>
                            <input type="text" class="form-control" id="headquarters" required>
                        </div>

                        <!-- الموقع الإلكتروني -->
                        <div class="mb-3">
                            <label for="website" class="form-label">الموقع الإلكتروني</label>
                            <input type="url" class="form-control" id="website">
                        </div>

                        <!-- روابط التواصل الاجتماعي -->
                        <div class="mb-3">
                            <label class="form-label">روابط التواصل الاجتماعي</label>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <input type="url" class="form-control" id="facebook" placeholder="فيسبوك">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="url" class="form-control" id="twitter" placeholder="تويتر">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="url" class="form-control" id="instagram" placeholder="انستغرام">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="url" class="form-control" id="linkedin" placeholder="لينكد إن">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveBasicInfo">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- نافذة تعديل معلومات الجمعية -->
    <div class="modal fade" id="editAssociationInfoModal" tabindex="-1" aria-labelledby="editAssociationInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAssociationInfoModalLabel">تعديل معلومات الجمعية</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="associationInfoForm">
                        <!-- فئة الجمعية -->
                        <div class="mb-3">
                            <label for="associationType" class="form-label">فئة الجمعية</label>
                            <select class="form-select" id="associationType" required>
                                <option value="جمعية تنموية">جمعية تنموية</option>
                                <option value="جمعية ثقافية">جمعية ثقافية</option>
                                <option value="جمعية رياضية">جمعية رياضية</option>
                                <option value="جمعية اجتماعية">جمعية اجتماعية</option>
                            </select>
                        </div>

                        <!-- صفة المنفعة العامة -->
                        <div class="mb-3">
                            <label for="publicBenefit" class="form-label">صفة المنفعة العامة</label>
                            <select class="form-select" id="publicBenefit" required>
                                <option value="نعم">نعم</option>
                                <option value="لا">لا</option>
                            </select>
                        </div>

                        <!-- الإنتماء إلى الجامعة الوطنية للتخييم -->
                        <div class="mb-3">
                            <label for="nationalCamping" class="form-label">الإنتماء إلى الجامعة الوطنية للتخييم</label>
                            <select class="form-select" id="nationalCamping" required>
                                <option value="نعم">نعم</option>
                                <option value="لا">لا</option>
                            </select>
                        </div>

                        <!-- آخر جمع عام -->
                        <div class="mb-3">
                            <label for="lastGeneralAssembly" class="form-label">آخر جمع عام</label>
                            <input type="date" class="form-control" id="lastGeneralAssembly" required>
                        </div>

                        <!-- صلاحية المكتب -->
                        <div class="mb-3">
                            <label for="officeValidity" class="form-label">صلاحية المكتب</label>
                            <input type="text" class="form-control" id="officeValidity" placeholder="مثال: 2023-2025" required>
                        </div>

                        <!-- رقم الحساب البنكي -->
                        <div class="mb-3">
                            <label for="rib" class="form-label">رقم الحساب البنكي (RIB)</label>
                            <input type="text" class="form-control" id="rib" maxlength="24" required>
                        </div>

                        <!-- رقم الإنخراط في CNSS -->
                        <div class="mb-3">
                            <label for="cnss" class="form-label">رقم الإنخراط في ص.و.ض.ج (C.N.S.S)</label>
                            <input type="text" class="form-control" id="cnss" required>
                        </div>

                        <!-- التعريف الضريبي -->
                        <div class="mb-3">
                            <label for="taxId" class="form-label">التعريف الضريبي</label>
                            <input type="text" class="form-control" id="taxId" required>
                        </div>

                        <!-- إعتماد وزارة الشباب والثقافة والتواصل -->
                        <div class="mb-3">
                            <label class="form-label">إعتماد وزارة الشباب والثقافة والتواصل</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="approvalNumber" class="form-label">الرقم:</label>
                                    <input type="text" class="form-control" id="approvalNumber" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="approvalDate" class="form-label">التاريخ:</label>
                                    <input type="date" class="form-control" id="approvalDate" required>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveAssociationInfo">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- نافذة إضافة/تعديل الجمع العام -->
    <div class="modal fade" id="editGeneralAssemblyModal" tabindex="-1" aria-labelledby="editGeneralAssemblyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editGeneralAssemblyModalLabel">إضافة جمع عام جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="generalAssemblyForm">
                        <!-- نوع الجمع العام -->
                        <div class="mb-3">
                            <label for="assemblyType" class="form-label">نوع الجمع العام</label>
                            <select class="form-select" id="assemblyType" required>
                                <option value="عادي">عادي</option>
                                <option value="استثنائي">استثنائي</option>
                                <option value="تأسيسي">تأسيسي</option>
                            </select>
                        </div>

                        <!-- تاريخ الإنعقاد -->
                        <div class="mb-3">
                            <label for="assemblyDate" class="form-label">تاريخ الإنعقاد</label>
                            <input type="date" class="form-control" id="assemblyDate" required>
                        </div>
                        
                        <!-- مكان الجمع العام -->
                        <div class="mb-3">
                            <label for="assemblyLocation" class="form-label">مكان الجمع العام</label>
                            <input type="text" class="form-control" id="assemblyLocation" required>
                        </div>
                        
                        <!-- موضوع الجمع العام -->
                        <div class="mb-3">
                            <label for="assemblySubject" class="form-label">موضوع الجمع العام</label>
                            <textarea class="form-control" id="assemblySubject" rows="2" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveGeneralAssembly">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- نافذة تعديل الأهداف والرؤية -->
    <div class="modal fade" id="editVisionObjectivesModal" tabindex="-1" aria-labelledby="editVisionObjectivesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editVisionObjectivesModalLabel">تعديل معلومات الجمعية</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="visionObjectivesForm">
                        <!-- تقديم بسيط حول الجمعية -->
                        <div class="mb-3">
                            <label for="associationIntro" class="form-label">تقديم بسيط حول الجمعية</label>
                            <textarea class="form-control" id="associationIntro" rows="4" required></textarea>
                            <small class="text-muted">اكتب تقديم بسيط للتعريف بالجمعية</small>
                        </div>

                        <!-- أهداف الجمعية -->
                        <div class="mb-4">
                            <label class="form-label">أهداف الجمعية</label>
                            <textarea class="form-control" id="associationObjectives" rows="4" placeholder="أدخل أهداف الجمعية مفصولة بعوارض مثال: هدف 1 / هدف 2 / هدف 3" required></textarea>
                            <small class="text-muted">قم بفصل كل هدف عن الآخر بعلامة الشرطة المائلة (/)</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveVisionObjectives">حفظ</button>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assoc_informations.js"></script>
    <script src="basic_informations.js"></script>
    <script src="general_assemblies.js"></script>
    <script src="documents.js"></script>
    <script src="objectifs.js"></script>
</body>
</html> 