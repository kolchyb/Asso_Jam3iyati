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
    <title>ممتلكات الجمعية - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                        <a class="nav-link dropdown-toggle active" href="#" id="otherDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-h"></i>
                            أخرى
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="otherDropdown">
                            <li>
                                <a class="dropdown-item active" href="association_properties.php">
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
                <h2>ممتلكات الجمعية</h2>
                <div>
                    <button class="btn btn-success me-2" id="exportExcel">
                        <i class="fas fa-file-excel me-1"></i> تحميل Excel
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPropertyModal">
                        <i class="fas fa-plus me-1"></i> إضافة ممتلكات جديدة
                    </button>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-box me-2"></i>
                    قائمة ممتلكات الجمعية
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="propertiesTable">
                            <thead>
                                <tr class="table-primary">
                                    <th>رقم الممتلكات</th>
                                    <th>النوع</th>
                                    <th>العدد</th>
                                    <th>ثمن الوحدة (درهم)</th>
                                    <th>الثمن الاجمالي (درهم)</th>
                                    <th>التعليق</th>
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

    <!-- Add Property Modal -->
    <div class="modal fade" id="addPropertyModal" tabindex="-1" aria-labelledby="addPropertyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPropertyModalLabel">إضافة ممتلكات جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addPropertyForm">
                        <div class="mb-3">
                            <label for="propertyType" class="form-label">النوع</label>
                            <input type="text" class="form-control" id="propertyType" required>
                        </div>
                        <div class="mb-3">
                            <label for="propertyQuantity" class="form-label">العدد</label>
                            <input type="number" class="form-control" id="propertyQuantity" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="unitPrice" class="form-label">ثمن الوحدة (درهم)</label>
                            <input type="number" class="form-control" id="unitPrice" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="totalPrice" class="form-label">الثمن الاجمالي (درهم)</label>
                            <input type="number" class="form-control" id="totalPrice" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="propertyComment" class="form-label">التعليق</label>
                            <textarea class="form-control" id="propertyComment" rows="3"></textarea>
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
                    <button type="button" class="btn btn-primary" id="saveNewProperty">حفظ</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Property Modal -->
    <div class="modal fade" id="editPropertyModal" tabindex="-1" aria-labelledby="editPropertyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPropertyModalLabel">تعديل الممتلكات</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editPropertyForm">
                        <input type="hidden" id="editPropertyId">
                        <div class="mb-3">
                            <label for="editPropertyType" class="form-label">النوع</label>
                            <input type="text" class="form-control" id="editPropertyType" required>
                        </div>
                        <div class="mb-3">
                            <label for="editPropertyQuantity" class="form-label">العدد</label>
                            <input type="number" class="form-control" id="editPropertyQuantity" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="editUnitPrice" class="form-label">ثمن الوحدة (درهم)</label>
                            <input type="number" class="form-control" id="editUnitPrice" min="0" required>
                        </div>
                        <div class="mb-3">
                            <label for="editTotalPrice" class="form-label">الثمن الاجمالي (درهم)</label>
                            <input type="number" class="form-control" id="editTotalPrice" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="editPropertyComment" class="form-label">التعليق</label>
                            <textarea class="form-control" id="editPropertyComment" rows="3"></textarea>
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
                    <button type="button" class="btn btn-primary" id="updateProperty">تحديث</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Property Modal -->
    <div class="modal fade" id="viewPropertyModal" tabindex="-1" aria-labelledby="viewPropertyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewPropertyModalLabel">تفاصيل الممتلكات</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>النوع:</strong>
                            <p id="viewPropertyType"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>العدد:</strong>
                            <p id="viewPropertyQuantity"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>ثمن الوحدة (درهم):</strong>
                            <p id="viewUnitPrice"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>الثمن الاجمالي (درهم):</strong>
                            <p id="viewTotalPrice"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>التعليق:</strong>
                        <p id="viewPropertyComment"></p>
                    </div>
                    <div class="mb-3">
                        <strong>الفترة الانتدابية:</strong>
                        <p id="viewPropertyPeriod"></p>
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
                    هل أنت متأكد من رغبتك في حذف هذه الممتلكات؟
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
    <script>
        $(document).ready(function() {
            // تهيئة جدول البيانات DataTable مع إعدادات اللغة العربية
            let propertiesTable = $('#propertiesTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json",
                    "emptyTable": "لا توجد بيانات متاحة في الجدول",
                    "info": "عرض _START_ إلى _END_ من _TOTAL_ ممتلكات",
                    "infoEmpty": "عرض 0 إلى 0 من 0 ممتلكات",
                    "infoFiltered": "(تمت تصفيته من _MAX_ ممتلكات إجمالية)",
                    "lengthMenu": "عرض _MENU_ ممتلكات",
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

            // دالة لعرض الإشعارات باستخدام SweetAlert2
            function showNotification(message, type = 'info') {
                const icons = {
                    success: 'success',
                    error: 'error',
                    warning: 'warning',
                    info: 'info'
                };

                Swal.fire({
                    title: '',
                    text: message,
                    icon: icons[type],
                    toast: true,
                    position: 'top-start',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });
            }

            // دوال الإشعارات المختلفة
            function showSuccess(message) {
                showNotification(message, 'success');
            }

            function showError(message) {
                showNotification(message, 'error');
            }

            function showWarning(message) {
                showNotification(message, 'warning');
            }

            function showInfo(message) {
                showNotification(message, 'info');
            }

            // دالة تحميل الفترات الانتدابية
            function loadElectionPeriods() {
                $.ajax({
                    url: 'property_handler.php',
                    type: 'POST',
                    data: { action: 'getElectionPeriods' },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success' && response.data.length > 0) {
                            // مسح الخيارات الموجودة باستثناء الخيار الأول
                            $('#electionPeriod option:not(:first)').remove();
                            $('#editElectionPeriod option:not(:first)').remove();
                            
                            // إضافة خيارات جديدة لكلا القائمتين المنسدلتين
                            response.data.forEach(function(period) {
                                const option = `<option value="${period.period_display}">${period.period_display}</option>`;
                                $('#electionPeriod').append(option);
                                $('#editElectionPeriod').append(option);
                            });
                            
                            // تحميل بيانات الممتلكات بعد تحميل الفترات
                            loadProperties();
                        } else {
                            console.error('لم يتم العثور على فترات انتدابية أو حدث خطأ');
                            showError('لم يتم العثور على فترات انتدابية');
                            // إضافة خيار افتراضي إذا لم يتم العثور على فترات
                            const defaultOption = '<option value="غير محدد">غير محدد</option>';
                            $('#electionPeriod').append(defaultOption);
                            $('#editElectionPeriod').append(defaultOption);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في تحميل الفترات الانتدابية:', error);
                        showError('خطأ في تحميل الفترات الانتدابية: ' + error);
                        // إضافة خيار افتراضي في حالة حدوث خطأ
                        const defaultOption = '<option value="غير محدد">غير محدد</option>';
                        $('#electionPeriod').append(defaultOption);
                        $('#editElectionPeriod').append(defaultOption);
                    }
                });
            }

            // دالة تحميل وعرض بيانات الممتلكات
            function loadProperties(electionPeriod = null) {
                // إظهار مؤشر التحميل
                $('#propertiesTable tbody').html('<tr><td colspan="8" class="text-center">جاري تحميل البيانات...</td></tr>');
                
                $.ajax({
                    url: 'property_handler.php',
                    type: 'POST',
                    data: { 
                        action: 'load',
                        electionPeriod: electionPeriod 
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إزالة بيانات الجدول السابقة
                            propertiesTable.clear();
                            
                            if (response.data.length > 0) {
                                // إضافة البيانات الجديدة للجدول
                                response.data.forEach(function(property) {
                                    propertiesTable.row.add([
                                        property.id,
                                        property.property_type,
                                        property.quantity,
                                        property.unit_price,
                                        property.total_price,
                                        property.comment || '',
                                        property.election_period,
                                        `<div class="table-actions">
                                            <button class="btn btn-sm btn-info view-btn" data-id="${property.id}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                            <button class="btn btn-sm btn-warning edit-btn" data-id="${property.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                            <button class="btn btn-sm btn-danger delete-btn" data-id="${property.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                                        </div>`
                                    ]);
                                });
                            }
                            
                            // تحديث الجدول
                            propertiesTable.draw();
                            
                            if (response.data.length === 0) {
                                showInfo('لا توجد ممتلكات مسجلة');
                            }
                        } else {
                            showError(response.message || 'حدث خطأ أثناء تحميل البيانات');
                            $('#propertiesTable tbody').html('<tr><td colspan="8" class="text-center text-danger">فشل تحميل البيانات</td></tr>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في تحميل بيانات الممتلكات:', error);
                        showError('فشل الاتصال بالخادم: ' + error);
                        $('#propertiesTable tbody').html('<tr><td colspan="8" class="text-center text-danger">فشل الاتصال بالخادم</td></tr>');
                    }
                });
            }

            // دالة حفظ بيانات ممتلكات جديدة
            function saveProperty(data) {
                $.ajax({
                    url: 'property_handler.php',
                    type: 'POST',
                    data: Object.assign({ action: 'save' }, data),
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إغلاق النافذة المنبثقة وإعادة تعيين النموذج
                            $('#addPropertyModal').modal('hide');
                            $('#addPropertyForm')[0].reset();
                            
                            // إظهار إشعار نجاح باستخدام SweetAlert2
                            Swal.fire({
                                icon: 'success',
                                title: 'تمت الإضافة',
                                text: response.message || 'تم إضافة الممتلكات بنجاح'
                            });
                            
                            // تحديث الجدول
                            loadProperties();
                        } else {
                            // إظهار إشعار خطأ باستخدام SweetAlert2
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'فشل حفظ الممتلكات'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في حفظ الممتلكات:', error);
                        showError('فشل الاتصال بالخادم: ' + error);
                    }
                });
            }

            // دالة الحصول على بيانات ممتلكات محددة بواسطة المعرف
            function getPropertyById(propertyId) {
                $.ajax({
                    url: 'property_handler.php',
                    type: 'POST',
                    data: { 
                        action: 'get',
                        propertyId: propertyId 
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const property = response.data;
                            
                            // ملء نموذج التعديل بالبيانات
                            $('#editPropertyId').val(property.id);
                            $('#editPropertyType').val(property.property_type);
                            $('#editPropertyQuantity').val(property.quantity);
                            $('#editUnitPrice').val(property.unit_price);
                            $('#editTotalPrice').val(property.total_price);
                            $('#editPropertyComment').val(property.comment);
                            $('#editElectionPeriod').val(property.election_period);
                            
                            // فتح النافذة المنبثقة للتعديل
                            $('#editPropertyModal').modal('show');
                        } else {
                            showError(response.message || 'فشل جلب بيانات الممتلكات');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في جلب بيانات الممتلكات:', error);
                        showError('فشل الاتصال بالخادم: ' + error);
                    }
                });
            }

            // دالة الحصول على بيانات ممتلكات للعرض
            function viewProperty(propertyId) {
                $.ajax({
                    url: 'property_handler.php',
                    type: 'POST',
                    data: { 
                        action: 'get',
                        propertyId: propertyId 
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            const property = response.data;
                            
                            // ملء نموذج العرض بالبيانات
                            $('#viewPropertyType').text(property.property_type);
                            $('#viewPropertyQuantity').text(property.quantity);
                            $('#viewUnitPrice').text(property.unit_price);
                            $('#viewTotalPrice').text(property.total_price);
                            $('#viewPropertyComment').text(property.comment || 'لا يوجد تعليق');
                            $('#viewPropertyPeriod').text(property.election_period);
                            
                            // فتح النافذة المنبثقة للعرض
                            $('#viewPropertyModal').modal('show');
                        } else {
                            showError(response.message || 'فشل جلب بيانات الممتلكات');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في جلب بيانات الممتلكات:', error);
                        showError('فشل الاتصال بالخادم: ' + error);
                    }
                });
            }

            // دالة تحديث بيانات ممتلكات
            function updateProperty(propertyId, data) {
                $.ajax({
                    url: 'property_handler.php',
                    type: 'POST',
                    data: Object.assign({ 
                        action: 'update',
                        propertyId: propertyId 
                    }, data),
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إغلاق النافذة المنبثقة
                            $('#editPropertyModal').modal('hide');
                            
                            // إظهار إشعار نجاح باستخدام SweetAlert2
                            Swal.fire({
                                icon: 'success',
                                title: 'تم التحديث',
                                text: response.message || 'تم تحديث الممتلكات بنجاح'
                            });
                            
                            // تحديث الجدول
                            loadProperties();
                        } else {
                            // إظهار إشعار خطأ باستخدام SweetAlert2
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: response.message || 'فشل تحديث الممتلكات'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في تحديث الممتلكات:', error);
                        showError('فشل الاتصال بالخادم: ' + error);
                    }
                });
            }

            // دالة حذف ممتلكات
            function deleteProperty(propertyId) {
                $.ajax({
                    url: 'property_handler.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        propertyId: propertyId 
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // إغلاق نافذة التأكيد
                            $('#confirmDeleteModal').modal('hide');
                            
                            // إظهار إشعار نجاح
                            showSuccess(response.message || 'تم حذف الممتلكات بنجاح');
                            
                            // تحديث الجدول
                            loadProperties();
                        } else {
                            showError(response.message || 'فشل حذف الممتلكات');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('خطأ في حذف الممتلكات:', error);
                        showError('فشل الاتصال بالخادم: ' + error);
                    }
                });
            }

            // حساب السعر الإجمالي تلقائيًا
            function updateTotalPrice(quantityId, unitPriceId, totalPriceId) {
                $(quantityId + ', ' + unitPriceId).on('input', function() {
                    const quantity = $(quantityId).val();
                    const unitPrice = $(unitPriceId).val();
                    
                    if (quantity && unitPrice) {
                        $(totalPriceId).val(quantity * unitPrice);
                    } else {
                        $(totalPriceId).val('');
                    }
                });
            }

            // تطبيق حساب السعر الإجمالي على نماذج الإضافة والتعديل
            updateTotalPrice('#propertyQuantity', '#unitPrice', '#totalPrice');
            updateTotalPrice('#editPropertyQuantity', '#editUnitPrice', '#editTotalPrice');

            // معالجة النقر على زر حفظ ممتلكات جديدة
            $('#saveNewProperty').click(function() {
                // التحقق من صحة النموذج
                if (!$('#addPropertyForm')[0].checkValidity()) {
                    $('#addPropertyForm')[0].reportValidity();
                    return;
                }
                
                // جمع بيانات النموذج
                const data = {
                    propertyType: $('#propertyType').val(),
                    propertyQuantity: $('#propertyQuantity').val(),
                    unitPrice: $('#unitPrice').val(),
                    totalPrice: $('#totalPrice').val(),
                    propertyComment: $('#propertyComment').val(),
                    electionPeriod: $('#electionPeriod').val()
                };
                
                // حفظ الممتلكات
                saveProperty(data);
            });

            // معالجة النقر على زر عرض الممتلكات
            $(document).on('click', '.view-btn', function() {
                const propertyId = $(this).data('id');
                viewProperty(propertyId);
            });

            // معالجة النقر على زر تعديل الممتلكات
            $(document).on('click', '.edit-btn', function() {
                const propertyId = $(this).data('id');
                getPropertyById(propertyId);
            });

            // معالجة النقر على زر حذف الممتلكات
            $(document).on('click', '.delete-btn', function() {
                const propertyId = $(this).data('id');
                
                // عرض مربع حوار التأكيد باستخدام SweetAlert2
                Swal.fire({
                    title: 'تأكيد الحذف',
                    text: 'هل أنت متأكد من رغبتك في حذف هذه الممتلكات؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'نعم، احذف',
                    cancelButtonText: 'إلغاء',
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6'
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteProperty(propertyId);
                    }
                });
            });

            // معالجة النقر على زر تحديث الممتلكات
            $('#updateProperty').click(function() {
                // التحقق من صحة النموذج
                if (!$('#editPropertyForm')[0].checkValidity()) {
                    $('#editPropertyForm')[0].reportValidity();
                    return;
                }
                
                // جمع بيانات النموذج
                const propertyId = $('#editPropertyId').val();
                const data = {
                    propertyType: $('#editPropertyType').val(),
                    propertyQuantity: $('#editPropertyQuantity').val(),
                    unitPrice: $('#editUnitPrice').val(),
                    totalPrice: $('#editTotalPrice').val(),
                    propertyComment: $('#editPropertyComment').val(),
                    electionPeriod: $('#editElectionPeriod').val()
                };
                
                // تحديث الممتلكات
                updateProperty(propertyId, data);
            });

            // معالجة تصدير إلى Excel
            $('#exportExcel').click(function() {
                // إنشاء كتاب عمل جديد
                const wb = XLSX.utils.book_new();
                
                // تحويل الجدول إلى ورقة عمل
                const table = document.getElementById('propertiesTable');
                const ws = XLSX.utils.table_to_sheet(table, {raw: true});
                
                // إضافة ورقة العمل إلى كتاب العمل
                XLSX.utils.book_append_sheet(wb, ws, 'ممتلكات الجمعية');
                
                // إنشاء ملف Excel وتنزيله
                XLSX.writeFile(wb, 'ممتلكات_الجمعية.xlsx');
                
                // إظهار إشعار نجاح باستخدام SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: 'تم التصدير',
                    text: 'تم تصدير البيانات بنجاح'
                });
            });

            // تحميل الفترات الانتدابية عند تحميل الصفحة
            loadElectionPeriods();
        });
    </script>
</body>
</html> 