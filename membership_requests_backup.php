<?php
require_once 'config.php';\nif (session_status() === PHP_SESSION_NONE) {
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
    <title>طلبات الانخراط - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        
        body {
            font-family: 'Cairo', sans-serif;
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

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-left: 0.5rem;
        }

        .user-name {
            color: white;
            margin-bottom: 0;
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
                        <a class="nav-link" href="members.php">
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
                            <i class="fas fa-users-rectangle"></i>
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
                                <a class="dropdown-item active" href="membership_requests.php">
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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-cog"></i>
                            الإعدادات
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="settingsDropdown">
                        <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">
                                    <i class="fas fa-user me-2"></i>
                                    الملف الشخصي
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                    <i class="fas fa-key me-2"></i>
                                    تغيير كلمة المرور
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#backupModal">
                                    <i class="fas fa-database me-2"></i>
                                    النسخ الاحتياطي
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#deleteDataModal">
                                    <i class="fas fa-trash-alt me-2"></i>
                                    حذف البيانات
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex">
                    <div class="user-info me-3">
                        <span class="user-name">مرحباً، <?php echo $_SESSION['username']; ?></span>
                        <img src="https://placehold.co/40x40" alt="صورة المستخدم" class="user-avatar">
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
                <h2>طلبات الانخراط</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRequestModal">
                        <i class="fas fa-plus me-1"></i> إضافة طلب انخراط جديد
                    </button>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus me-2"></i>
                    قائمة طلبات الانخراط
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="requestsTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم الطلب</th>
                                    <th>اسم المتقدم</th>
                                    <th>تاريخ التقديم</th>
                                    <th>نوع العضوية</th>
                                    <th>المهنة</th>
                                    <th>المستوى الدراسي</th>
                                    <th>الهاتف</th>
                                    <th>تاريخ الميلاد</th>
                                    <th>حالة الطلب</th>
                                    <th>الفترة الانتدابية</th>
                                    <th>ملاحظات اضافية</th>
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

    <!-- Add Request Modal -->
    <div class="modal fade" id="addRequestModal" tabindex="-1" aria-labelledby="addRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRequestModalLabel">إضافة طلب انخراط جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addRequestForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="applicantName" class="form-label">اسم المتقدم</label>
                                <input type="text" class="form-control" id="applicantName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="applicationDate" class="form-label">تاريخ التقديم</label>
                                <input type="date" class="form-control" id="applicationDate" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="membershipType" class="form-label">نوع العضوية</label>
                                <select class="form-select" id="membershipType" required>
                                    <option value="" selected disabled>اختر نوع العضوية</option>
                                    <option value="عضوية كاملة">عضوية كاملة</option>
                                    <option value="عضوية مؤقتة">عضوية مؤقتة</option>
                                    <option value="عضوية شرفية">عضوية شرفية</option>
                                    <option value="عضوية داعم">عضوية داعم</option>
                                    <option value="عضوية متطوع">عضوية متطوع</option>
                                    <option value="عضوية اخرى">عضوية اخرى</option>
                                    
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="profession" class="form-label">المهنة</label>
                                <input type="text" class="form-control" id="profession" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="educationLevel" class="form-label">المستوى الدراسي</label>
                                <select class="form-select" id="educationLevel" required>
                                    <option value="" selected disabled>اختر المستوى الدراسي</option>
                                    <option value="ابتدائي">ابتدائي</option>
                                    <option value="اعدادي">اعدادي</option>
                                    <option value="ثانوي">ثانوي</option>
                                    <option value="جامعي">جامعي</option>
                                    <option value="بدون">بدون</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phoneNumber" class="form-label">الهاتف</label>
                                <input type="tel" class="form-control" id="phoneNumber" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="birthDate" class="form-label">تاريخ الميلاد</label>
                                <input type="date" class="form-control" id="birthDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="requestStatus" class="form-label">حالة الطلب</label>
                                <select class="form-select" id="requestStatus" required>
                                    <option value="" selected disabled>اختر حالة الطلب</option>
                                    <option value="مقبول">مقبول</option>
                                    <option value="مقيد">مقيد</option>
                                    <option value="غير مقبول">غير مقبول</option>
                                    <option value="في طور المعالجة">في طور المعالجة</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="electionPeriod" class="form-label">الفترة الانتدابية</label>
                            <select class="form-select" id="electionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="additionalNotes" class="form-label">ملاحظات إضافية</label>
                            <textarea class="form-control" id="additionalNotes" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="saveNewRequest">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Request Modal -->
    <div class="modal fade" id="editRequestModal" tabindex="-1" aria-labelledby="editRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editRequestModalLabel">تعديل طلب الانخراط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editRequestForm">
                        <input type="hidden" id="editRequestId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editApplicantName" class="form-label">اسم المتقدم</label>
                                <input type="text" class="form-control" id="editApplicantName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editApplicationDate" class="form-label">تاريخ التقديم</label>
                                <input type="date" class="form-control" id="editApplicationDate" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editMembershipType" class="form-label">نوع العضوية</label>
                                <select class="form-select" id="editMembershipType" required>
                                    <option value="" selected disabled>اختر نوع العضوية</option>
                                    <option value="عضوية كاملة">عضوية كاملة</option>
                                    <option value="عضوية مؤقتة">عضوية مؤقتة</option>
                                    <option value="عضوية شرفية">عضوية شرفية</option>
                                    <option value="عضوية داعم">عضوية داعم</option>
                                    <option value="عضوية متطوع">عضوية متطوع</option>
                                    <option value="عضوية اخرى">عضوية اخرى</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editProfession" class="form-label">المهنة</label>
                                <input type="text" class="form-control" id="editProfession" required>
                            </div>
                        </div>
                        <div class="row">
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
                            <div class="col-md-6 mb-3">
                                <label for="editPhoneNumber" class="form-label">الهاتف</label>
                                <input type="tel" class="form-control" id="editPhoneNumber" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editBirthDate" class="form-label">تاريخ الميلاد</label>
                                <input type="date" class="form-control" id="editBirthDate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editRequestStatus" class="form-label">حالة الطلب</label>
                                <select class="form-select" id="editRequestStatus" required>
                                    <option value="" selected disabled>اختر حالة الطلب</option>
                                    <option value="مقبول">مقبول</option>
                                    <option value="مقيد">مقيد</option>
                                    <option value="غير مقبول">غير مقبول</option>
                                    <option value="في طور المعالجة">في طور المعالجة</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editElectionPeriod" class="form-label">الفترة الانتدابية</label>
                            <select class="form-select" id="editElectionPeriod" required>
                                <option value="" selected disabled>-- اختر الفترة الانتدابية --</option>
                                <!-- سيتم تحميل الفترات الانتدابية هنا بواسطة JavaScript -->
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editAdditionalNotes" class="form-label">ملاحظات إضافية</label>
                            <textarea class="form-control" id="editAdditionalNotes" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateRequest">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Request Modal -->
    <div class="modal fade" id="viewRequestModal" tabindex="-1" aria-labelledby="viewRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewRequestModalLabel">تفاصيل طلب الانخراط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>اسم المتقدم:</strong>
                            <p id="viewApplicantName"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>تاريخ التقديم:</strong>
                            <p id="viewApplicationDate"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>نوع العضوية:</strong>
                            <p id="viewMembershipType"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>المهنة:</strong>
                            <p id="viewProfession"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>المستوى الدراسي:</strong>
                            <p id="viewEducationLevel"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>الهاتف:</strong>
                            <p id="viewPhoneNumber"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>تاريخ الميلاد:</strong>
                            <p id="viewBirthDate"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>حالة الطلب:</strong>
                            <p id="viewRequestStatus"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>الفترة الانتدابية:</strong>
                        <p id="viewElectionPeriod"></p>
                    </div>
                    <div class="mb-3">
                        <strong>ملاحظات إضافية:</strong>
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
                    هل أنت متأكد من رغبتك في حذف هذا الطلب؟
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">تأكيد الحذف</button>
                </div>
            </div>
        </div>
    </div>
<!-- Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="profileModalLabel">معلومات الجمعية</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="profileForm">
                        <div class="mb-3">
                            <label for="associationId" class="form-label">رقم الجمعية</label>
                            <input type="text" class="form-control" id="associationId" value="12345" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="associationName" class="form-label">اسم الجمعية</label>
                            <input type="text" class="form-control" id="associationName" value="جمعيتي للتنمية والتعاون" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">اسم المستخدم</label>
                            <input type="text" class="form-control" id="username" value="<?php echo $_SESSION['username']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="email" value="info@association.org" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updateProfile">تحديث المعلومات</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordModalLabel">تغيير كلمة المرور</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="changePasswordForm">
                    <div class="mb-3">
                            <label for="currentPassword" class="form-label">كلمة المرور الحالية</label>
                            <input type="password" class="form-control" id="currentPassword" required>
                            <div id="currentPasswordError" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="newPassword" class="form-label">كلمة المرور الجديدة</label>
                            <input type="password" class="form-control" id="newPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">تأكيد كلمة المرور الجديدة</label>
                            <input type="password" class="form-control" id="confirmPassword" required>
                            <div id="confirmPasswordError" class="invalid-feedback"></div>
                        </div>
                        <div id="passwordSuccessMessage" class="alert alert-success d-none" role="alert">
                            تم تغيير كلمة المرور بنجاح
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-primary" id="updatePassword">تحديث كلمة المرور</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Backup Modal -->
    <div class="modal fade" id="backupModal" tabindex="-1" aria-labelledby="backupModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="backupModalLabel">النسخ الاحتياطي</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-database fa-3x text-primary mb-3"></i>
                        <h5>إنشاء نسخة احتياطية من قاعدة البيانات</h5>
                        <p class="text-muted">يمكنك إنشاء نسخة احتياطية كاملة من قاعدة البيانات الخاصة بالنظام</p>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" id="createBackup">
                            <i class="fas fa-download me-2"></i>
                            إنشاء نسخة احتياطية
                        </button>
                    </div>
                    <hr>
                    <div class="text-center mb-4 mt-4">
                        <i class="fas fa-upload fa-3x text-warning mb-3"></i>
                        <h5>استعادة نسخة احتياطية</h5>
                        <p class="text-muted">يمكنك استعادة نسخة احتياطية سابقة من قاعدة البيانات</p>
                    </div>
                    <div class="mb-3">
                        <label for="backupFile" class="form-label">اختر ملف النسخة الاحتياطية</label>
                        <input class="form-control" type="file" id="backupFile">
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning" id="restoreBackup">
                            <i class="fas fa-upload me-2"></i>
                            استعادة النسخة الاحتياطية
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete Data Modal -->
    <div class="modal fade" id="deleteDataModal" tabindex="-1" aria-labelledby="deleteDataModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteDataModalLabel">حذف جميع البيانات</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                        <h5>تحذير: هذه العملية لا يمكن التراجع عنها</h5>
                        <p class="text-danger fw-bold">سيتم حذف جميع بيانات الجمعية من قاعدة البيانات بصفة نهائية</p>
                        <p class="text-muted">يُنصح بإنشاء نسخة احتياطية قبل القيام بعملية الحذف</p>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        لتأكيد الحذف، اكتب "حذف" في الحقل أدناه
                    </div>
                    
                    <div class="mb-3">
                        <label for="deleteConfirmation" class="form-label">كلمة التأكيد</label>
                        <input type="text" class="form-control" id="deleteConfirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDataDelete" disabled>
                        <i class="fas fa-trash-alt me-2"></i>
                        حذف جميع البيانات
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
$(document).ready(function() {
    // تهيئة جدول البيانات
    $('#requestsTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
            "emptyTable": "لا توجد بيانات متاحة في الجدول",
            "info": "عرض _START_ إلى _END_ من _TOTAL_ طلبات",
            "infoEmpty": "عرض 0 إلى 0 من 0 طلبات",
            "infoFiltered": "(تمت تصفيته من _MAX_ طلبات إجمالية)",
            "lengthMenu": "عرض _MENU_ طلبات",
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
        }
    });

    // تعيين التاريخ الحالي كقيمة افتراضية لحقول التاريخ
    const today = new Date().toISOString().split('T')[0];
    $('#applicationDate').val(today);

    // تحميل الفترات الانتدابية عند تحميل الصفحة
    loadElectionPeriods();
    
    // تحميل بيانات طلبات الانخراط
    loadMembershipRequests();

    // حدث النقر على زر حفظ طلب انخراط جديد
    $('#saveNewRequest').click(function() {
        saveMembershipRequest();
    });

    // حدث النقر على زر تحديث طلب انخراط
    $('#updateRequest').click(function() {
        updateMembershipRequest();
    });

    // حدث النقر على زر حذف طلب انخراط
    $(document).on('click', '.delete-btn', function() {
        const requestId = $(this).data('id');
        showDeleteConfirmation(requestId);
    });

    // حدث النقر على زر عرض تفاصيل طلب انخراط
    $(document).on('click', '.view-btn', function() {
        const requestId = $(this).data('id');
        viewMembershipRequest(requestId);
    });

    // حدث النقر على زر تعديل طلب انخراط
    $(document).on('click', '.edit-btn', function() {
        const requestId = $(this).data('id');
        editMembershipRequest(requestId);
    });

    // تحديث قائمة طلبات الانخراط عند تغيير الفترة الانتدابية
    $('#filterElectionPeriod').change(function() {
        loadMembershipRequests();
    });

    // حدث النقر على زر تصدير البيانات إلى Excel
    $('#exportExcel').click(function() {
        exportToExcel();
    });
});

/**
 * دالة تحميل الفترات الانتدابية
 */
function loadElectionPeriods() {
    $.ajax({
        url: 'membership_requests_handler.php',
        type: 'POST',
        data: { action: 'getElectionPeriods' },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success' && response.data.length > 0) {
                // إفراغ القوائم المنسدلة للفترات الانتدابية
                $('#electionPeriod option:not(:first)').remove();
                $('#editElectionPeriod option:not(:first)').remove();
                $('#filterElectionPeriod option:not(:first)').remove();
                
                // إضافة الفترات الانتدابية إلى القوائم المنسدلة
                response.data.forEach(function(period) {
                    const option = `<option value="${period.id}">${period.period_display}</option>`;
                    $('#electionPeriod').append(option);
                    $('#editElectionPeriod').append(option);
                    $('#filterElectionPeriod').append(option);
                });
            } else {
                showNotification('تنبيه', 'لم يتم العثور على فترات انتدابية', 'warning');
            }
        },
        error: function(xhr, status, error) {
            showNotification('خطأ', 'حدث خطأ أثناء تحميل الفترات الانتدابية', 'error');
            console.error('Error loading election periods:', error);
        }
    });
}

/**
 * دالة تحميل وعرض بيانات طلبات الانخراط
 */
function loadMembershipRequests() {
    // الحصول على قيمة فلتر الفترة الانتدابية إذا تم اختياره
    const electionPeriodId = $('#filterElectionPeriod').val() || '';
    
    $.ajax({
        url: 'membership_requests_handler.php',
        type: 'POST',
        data: { 
            action: 'load',
            electionPeriodId: electionPeriodId
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إعادة تهيئة جدول البيانات
                const dataTable = $('#requestsTable').DataTable();
                dataTable.clear();
                
                // إضافة البيانات إلى الجدول
                if (response.data && response.data.length > 0) {
                    response.data.forEach(function(request) {
                        // إنشاء شارة الحالة بناءً على حالة الطلب
                        let statusBadge;
                        switch(request.request_status) {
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
                            case "pending":
                                statusBadge = '<span class="badge bg-info">في طور المعالجة</span>';
                                break;
                            default:
                                statusBadge = '<span class="badge bg-secondary">غير محدد</span>';
                        }
                        
                        // إنشاء أزرار الإجراءات
                        const actions = `
                            <div class="table-actions">
                                <button class="btn btn-sm btn-info view-btn" data-id="${request.id}" data-bs-toggle="modal" data-bs-target="#viewRequestModal">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning edit-btn" data-id="${request.id}" data-bs-toggle="modal" data-bs-target="#editRequestModal">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger delete-btn" data-id="${request.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        `;
                        
                        // إضافة صف جديد إلى الجدول
                        dataTable.row.add([
                            request.id,
                            request.applicant_name,
                            request.submission_date,
                            request.membership_type,
                            request.occupation,
                            request.education_level,
                            request.phone,
                            request.birth_date,
                            statusBadge,
                            request.period_display,
                            request.additional_notes || '',
                            actions
                        ]);
                    });
                    
                    dataTable.draw();
                    showNotification('نجاح', 'تم تحميل بيانات طلبات الانخراط بنجاح', 'success');
                } else {
                    dataTable.draw();
                    showNotification('تنبيه', 'لا توجد طلبات انخراط مسجلة', 'info');
                }
            } else {
                showNotification('خطأ', response.message || 'حدث خطأ أثناء تحميل البيانات', 'error');
            }
        },
        error: function(xhr, status, error) {
            showNotification('خطأ', 'حدث خطأ أثناء الاتصال بالخادم', 'error');
            console.error('Error loading membership requests:', error);
        }
    });
}

/**
 * دالة حفظ طلب انخراط جديد
 */
function saveMembershipRequest() {
    // التحقق من صحة النموذج
    if (!$('#addRequestForm')[0].checkValidity()) {
        $('#addRequestForm')[0].reportValidity();
        return;
    }
    
    // الحصول على قيم النموذج
    const formData = {
        action: 'save',
        applicantName: $('#applicantName').val(),
        submissionDate: $('#applicationDate').val(),
        membershipType: $('#membershipType').val(),
        occupation: $('#profession').val(),
        educationLevel: $('#educationLevel').val(),
        phone: $('#phoneNumber').val(),
        birthDate: $('#birthDate').val(),
        requestStatus: $('#requestStatus').val(),
        electionPeriodId: $('#electionPeriod').val(),
        additionalNotes: $('#additionalNotes').val() || ''
    };
    
    // إرسال البيانات إلى الخادم
    $.ajax({
        url: 'membership_requests_handler.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إعادة تعيين النموذج وإغلاق النافذة المنبثقة
                $('#addRequestForm')[0].reset();
                $('#applicationDate').val(new Date().toISOString().split('T')[0]);
                $('#addRequestModal').modal('hide');
                
                // إعادة تحميل بيانات طلبات الانخراط
                loadMembershipRequests();
                
                // عرض رسالة نجاح
                showNotification('نجاح', 'تم إضافة طلب الانخراط بنجاح', 'success');
            } else {
                showNotification('خطأ', response.message || 'حدث خطأ أثناء حفظ طلب الانخراط', 'error');
            }
        },
        error: function(xhr, status, error) {
            showNotification('خطأ', 'حدث خطأ أثناء الاتصال بالخادم', 'error');
            console.error('Error saving membership request:', error);
        }
    });
}

/**
 * دالة عرض تفاصيل طلب انخراط
 * 
 * @param {number} requestId معرف طلب الانخراط
 */
function viewMembershipRequest(requestId) {
    $.ajax({
        url: 'membership_requests_handler.php',
        type: 'POST',
        data: { 
            action: 'get',
            requestId: requestId
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success' && response.data) {
                const request = response.data;
                
                // ملء النافذة المنبثقة بتفاصيل الطلب
                $('#viewApplicantName').text(request.applicant_name);
                $('#viewApplicationDate').text(request.submission_date);
                $('#viewMembershipType').text(request.membership_type);
                $('#viewProfession').text(request.occupation);
                $('#viewEducationLevel').text(request.education_level);
                $('#viewPhoneNumber').text(request.phone);
                $('#viewBirthDate').text(request.birth_date);
                $('#viewRequestStatus').text(request.request_status);
                $('#viewElectionPeriod').text(request.period_display);
                $('#viewAdditionalNotes').text(request.additional_notes || 'لا توجد ملاحظات');
            } else {
                showNotification('خطأ', response.message || 'حدث خطأ أثناء عرض تفاصيل الطلب', 'error');
                $('#viewRequestModal').modal('hide');
            }
        },
        error: function(xhr, status, error) {
            showNotification('خطأ', 'حدث خطأ أثناء الاتصال بالخادم', 'error');
            console.error('Error viewing membership request:', error);
            $('#viewRequestModal').modal('hide');
        }
    });
}

/**
 * دالة تحميل بيانات طلب انخراط للتعديل
 * 
 * @param {number} requestId معرف طلب الانخراط
 */
function editMembershipRequest(requestId) {
    $.ajax({
        url: 'membership_requests_handler.php',
        type: 'POST',
        data: { 
            action: 'get',
            requestId: requestId
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success' && response.data) {
                const request = response.data;
                
                // ملء نموذج التعديل بالبيانات
                $('#editRequestId').val(request.id);
                $('#editApplicantName').val(request.applicant_name);
                $('#editApplicationDate').val(request.submission_date);
                $('#editMembershipType').val(request.membership_type);
                $('#editProfession').val(request.occupation);
                $('#editEducationLevel').val(request.education_level);
                $('#editPhoneNumber').val(request.phone);
                $('#editBirthDate').val(request.birth_date);
                $('#editRequestStatus').val(request.request_status);
                $('#editElectionPeriod').val(request.election_period_id);
                $('#editAdditionalNotes').val(request.additional_notes || '');
            } else {
                showNotification('خطأ', response.message || 'حدث خطأ أثناء تحميل بيانات الطلب', 'error');
                $('#editRequestModal').modal('hide');
            }
        },
        error: function(xhr, status, error) {
            showNotification('خطأ', 'حدث خطأ أثناء الاتصال بالخادم', 'error');
            console.error('Error loading membership request for edit:', error);
            $('#editRequestModal').modal('hide');
        }
    });
}

/**
 * دالة تحديث بيانات طلب انخراط
 */
function updateMembershipRequest() {
    // التحقق من صحة النموذج
    if (!$('#editRequestForm')[0].checkValidity()) {
        $('#editRequestForm')[0].reportValidity();
        return;
    }
    
    // الحصول على قيم النموذج
    const formData = {
        action: 'update',
        requestId: $('#editRequestId').val(),
        applicantName: $('#editApplicantName').val(),
        submissionDate: $('#editApplicationDate').val(),
        membershipType: $('#editMembershipType').val(),
        occupation: $('#editProfession').val(),
        educationLevel: $('#editEducationLevel').val(),
        phone: $('#editPhoneNumber').val(),
        birthDate: $('#editBirthDate').val(),
        requestStatus: $('#editRequestStatus').val(),
        electionPeriodId: $('#editElectionPeriod').val(),
        additionalNotes: $('#editAdditionalNotes').val() || ''
    };
    
    // إرسال البيانات إلى الخادم
    $.ajax({
        url: 'membership_requests_handler.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إغلاق النافذة المنبثقة
                $('#editRequestModal').modal('hide');
                
                // إعادة تحميل بيانات طلبات الانخراط
                loadMembershipRequests();
                
                // عرض رسالة نجاح
                showNotification('نجاح', 'تم تحديث طلب الانخراط بنجاح', 'success');
            } else {
                showNotification('خطأ', response.message || 'حدث خطأ أثناء تحديث طلب الانخراط', 'error');
            }
        },
        error: function(xhr, status, error) {
            showNotification('خطأ', 'حدث خطأ أثناء الاتصال بالخادم', 'error');
            console.error('Error updating membership request:', error);
        }
    });
}

/**
 * دالة عرض تأكيد حذف طلب انخراط
 * 
 * @param {number} requestId معرف طلب الانخراط
 */
function showDeleteConfirmation(requestId) {
    // إنشاء نافذة تأكيد الحذف إذا لم تكن موجودة
    if ($('#confirmDeleteModal').length === 0) {
        const confirmModal = `
            <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">تأكيد الحذف</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>هل أنت متأكد من حذف طلب الانخراط هذا؟ لا يمكن التراجع عن هذا الإجراء.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                            <button type="button" class="btn btn-danger" id="confirmDelete">حذف</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('body').append(confirmModal);
    }
    
    // عرض نافذة التأكيد وتعيين حدث النقر على زر التأكيد
    $('#confirmDeleteModal').modal('show');
    $('#confirmDelete').off('click').on('click', function() {
        deleteMembershipRequest(requestId);
    });
}

/**
 * دالة حذف طلب انخراط
 * 
 * @param {number} requestId معرف طلب الانخراط
 */
function deleteMembershipRequest(requestId) {
    $.ajax({
        url: 'membership_requests_handler.php',
        type: 'POST',
        data: { 
            action: 'delete',
            requestId: requestId
        },
        dataType: 'json',
        success: function(response) {
            // إغلاق نافذة التأكيد
            $('#confirmDeleteModal').modal('hide');
            
            if (response.status === 'success') {
                // إعادة تحميل بيانات طلبات الانخراط
                loadMembershipRequests();
                
                // عرض رسالة نجاح
                showNotification('نجاح', 'تم حذف طلب الانخراط بنجاح', 'success');
            } else {
                showNotification('خطأ', response.message || 'حدث خطأ أثناء حذف طلب الانخراط', 'error');
            }
        },
        error: function(xhr, status, error) {
            $('#confirmDeleteModal').modal('hide');
            showNotification('خطأ', 'حدث خطأ أثناء الاتصال بالخادم', 'error');
            console.error('Error deleting membership request:', error);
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
    const table = document.getElementById('requestsTable');
    const ws = XLSX.utils.table_to_sheet(table, {raw: true});
    
    // إضافة ورقة العمل إلى المصنف
    XLSX.utils.book_append_sheet(wb, ws, 'طلبات الانخراط');
    
    // إنشاء ملف Excel وتنزيله
    XLSX.writeFile(wb, 'طلبات_الانخراط.xlsx');
    
    // عرض رسالة نجاح
    showNotification('نجاح', 'تم تصدير البيانات إلى ملف Excel بنجاح', 'success');
}

/**
 * دالة عرض إشعار جانبي
 * 
 * @param {string} title عنوان الإشعار
 * @param {string} message نص الإشعار
 * @param {string} type نوع الإشعار (success, info, warning, error)
 */
function showNotification(title, message, type) {
    // التحقق من وجود مكتبة Toastr
    if (typeof toastr !== 'undefined') {
        // تكوين Toastr
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-left", // موضع في الجانب الأيسر العلوي بما يناسب تنسيق RTL
            timeOut: 5000,
            rtl: true // تفعيل اتجاه RTL
        };
        
        // عرض الإشعار المناسب
        switch(type) {
            case 'success':
                toastr.success(message, title);
                break;
            case 'info':
                toastr.info(message, title);
                break;
            case 'warning':
                toastr.warning(message, title);
                break;
            case 'error':
                toastr.error(message, title);
                break;
            default:
                toastr.info(message, title);
        }
    } else {
        // إذا لم تكن مكتبة Toastr متاحة، استخدم تنبيه بسيط
        alert(`${title}: ${message}`);
    }
}
</script>

<!-- تضمين مكتبة Toastr للإشعارات -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- تضمين مكتبة SheetJS لتصدير البيانات إلى Excel -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
</body>
</html> 