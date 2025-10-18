<?php
// Include database connection and authentication
require_once 'config.php';
requireLogin();

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        $associationId = $_SESSION['association_id'];
        
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'add':
                    $memberName = trim($_POST['member_name']);
                    $email = trim($_POST['email']);
                    $passwordVisible = trim($_POST['password_visible']);
                    $passwordEncrypted = password_hash($passwordVisible, PASSWORD_DEFAULT);
                    
                    // Check if email already exists for this association
                    $checkSql = "SELECT id FROM manage_members WHERE association_id = :association_id AND email = :email";
                    $checkStmt = $pdo->prepare($checkSql);
                    $checkStmt->execute([
                        'association_id' => $associationId,
                        'email' => $email
                    ]);
                    
                    if ($checkStmt->fetch()) {
                        echo json_encode(['status' => 'error', 'message' => 'البريد الإلكتروني موجود مسبقاً']);
                        exit();
                    }
                    
                    $sql = "INSERT INTO manage_members (association_id, member_name, email, password_visible, password_encrypted) 
                            VALUES (:association_id, :member_name, :email, :password_visible, :password_encrypted)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'association_id' => $associationId,
                        'member_name' => $memberName,
                        'email' => $email,
                        'password_visible' => $passwordVisible,
                        'password_encrypted' => $passwordEncrypted
                    ]);
                    
                    echo json_encode(['status' => 'success', 'message' => 'تم إضافة المنخرط بنجاح']);
                    break;
                    
                case 'edit':
                    $id = intval($_POST['id']);
                    $memberName = trim($_POST['member_name']);
                    $email = trim($_POST['email']);
                    $passwordVisible = trim($_POST['password_visible']);
                    $passwordEncrypted = password_hash($passwordVisible, PASSWORD_DEFAULT);
                    
                    // Check if email already exists for this association (excluding current record)
                    $checkSql = "SELECT id FROM manage_members WHERE association_id = :association_id AND email = :email AND id != :id";
                    $checkStmt = $pdo->prepare($checkSql);
                    $checkStmt->execute([
                        'association_id' => $associationId,
                        'email' => $email,
                        'id' => $id
                    ]);
                    
                    if ($checkStmt->fetch()) {
                        echo json_encode(['status' => 'error', 'message' => 'البريد الإلكتروني موجود مسبقاً']);
                        exit();
                    }
                    
                    $sql = "UPDATE manage_members SET member_name = :member_name, email = :email, 
                            password_visible = :password_visible, password_encrypted = :password_encrypted 
                            WHERE id = :id AND association_id = :association_id";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'member_name' => $memberName,
                        'email' => $email,
                        'password_visible' => $passwordVisible,
                        'password_encrypted' => $passwordEncrypted,
                        'id' => $id,
                        'association_id' => $associationId
                    ]);
                    
                    echo json_encode(['status' => 'success', 'message' => 'تم تحديث المنخرط بنجاح']);
                    break;
                    
                case 'delete':
                    $id = intval($_POST['id']);
                    
                    $sql = "DELETE FROM manage_members WHERE id = :id AND association_id = :association_id";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'id' => $id,
                        'association_id' => $associationId
                    ]);
                    
                    echo json_encode(['status' => 'success', 'message' => 'تم حذف المنخرط بنجاح']);
                    break;
                    
                case 'get':
                    $id = intval($_POST['id']);
                    
                    $sql = "SELECT * FROM manage_members WHERE id = :id AND association_id = :association_id";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'id' => $id,
                        'association_id' => $associationId
                    ]);
                    
                    $member = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($member) {
                        echo json_encode(['status' => 'success', 'data' => $member]);
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'المنخرط غير موجود']);
                    }
                    break;
            }
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ في قاعدة البيانات']);
        error_log("Database error: " . $e->getMessage());
    }
    exit();
}

// Get members for display
try {
    $associationId = $_SESSION['association_id'];
    $sql = "SELECT * FROM manage_members WHERE association_id = :association_id ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['association_id' => $associationId]);
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $members = [];
    error_log("Error fetching members: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنخرطين - نظام إدارة الجمعية</title>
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

        .password-toggle {
            cursor: pointer;
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
        }

        .password-field {
            position: relative;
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
                                <a class="dropdown-item active" href="manage_member.php">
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
                        <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-chart-bar"></i>
                            التقارير
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                            <li>
                                <a class="dropdown-item" href="reports.php">
                                    <i class="fas fa-file-alt me-2"></i>
                                    التقارير المالية
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="comparison_statistics.php">
                                    <i class="fas fa-chart-line me-2"></i>
                                    إحصائيات مقارنة
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="documentsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-folder"></i>
                            الوثائق
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="documentsDropdown">
                            <li>
                                <a class="dropdown-item" href="documents.php">
                                    <i class="fas fa-file me-2"></i>
                                    إدارة الوثائق
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="objectifs.php">
                                    <i class="fas fa-bullseye me-2"></i>
                                    أهداف الجمعية
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <div class="user-info">
                            <img src="images/user-avatar.png" alt="User Avatar" class="user-avatar">
                            <span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link logout-btn" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            تسجيل الخروج
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid content" id="mainContent">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2>إدارة المنخرطين</h2>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                            <i class="fas fa-plus"></i> إضافة منخرط
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="membersTable" class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>الرقم</th>
                                        <th>اسم المنخرط</th>
                                        <th>البريد الإلكتروني</th>
                                        <th>الرقم السري الظاهر</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($members as $member): ?>
                                    <tr>
                                        <td><?php echo $member['id']; ?></td>
                                        <td><?php echo htmlspecialchars($member['member_name']); ?></td>
                                        <td><?php echo htmlspecialchars($member['email']); ?></td>
                                        <td>
                                            <span class="password-display" data-password="<?php echo htmlspecialchars($member['password_visible']); ?>">
                                                ••••••••
                                            </span>
                                            <i class="fas fa-eye password-toggle ms-2" onclick="togglePassword(this)"></i>
                                        </td>
                                        <td><?php echo date('Y-m-d H:i', strtotime($member['created_at'])); ?></td>
                                        <td>
                                            <div class="table-actions">
                                                <button type="button" class="btn btn-primary btn-sm" onclick="editMember(<?php echo $member['id']; ?>)">
                                                    <i class="fas fa-edit"></i> تعديل
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteMember(<?php echo $member['id']; ?>)">
                                                    <i class="fas fa-trash"></i> حذف
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Member Modal -->
    <div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addMemberModalLabel">إضافة منخرط جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addMemberForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="addMemberName" class="form-label">اسم المنخرط</label>
                            <input type="text" class="form-control" id="addMemberName" name="member_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="addMemberEmail" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="addMemberEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="addMemberPassword" class="form-label">الرقم السري</label>
                            <div class="password-field">
                                <input type="password" class="form-control" id="addMemberPassword" name="password_visible" required>
                                <i class="fas fa-eye password-toggle" onclick="togglePasswordField('addMemberPassword')"></i>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success">إضافة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Member Modal -->
    <div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMemberModalLabel">تعديل المنخرط</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editMemberForm">
                    <input type="hidden" id="editMemberId" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editMemberName" class="form-label">اسم المنخرط</label>
                            <input type="text" class="form-control" id="editMemberName" name="member_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editMemberEmail" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="editMemberEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="editMemberPassword" class="form-label">الرقم السري</label>
                            <div class="password-field">
                                <input type="password" class="form-control" id="editMemberPassword" name="password_visible" required>
                                <i class="fas fa-eye password-toggle" onclick="togglePasswordField('editMemberPassword')"></i>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <p>&copy; 2024 نظام إدارة الجمعية. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            $('#membersTable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.11.5/i18n/ar.json'
                },
                order: [[0, 'desc']],
                pageLength: 25
            });

            // Add member form submission
            $('#addMemberForm').on('submit', function(e) {
                e.preventDefault();
                
                $.ajax({
                    url: 'manage_member.php',
                    type: 'POST',
                    data: $(this).serialize() + '&action=add',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'نجح!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'موافق'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'خطأ!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'موافق'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'خطأ!',
                            text: 'حدث خطأ في الاتصال',
                            icon: 'error',
                            confirmButtonText: 'موافق'
                        });
                    }
                });
            });

            // Edit member form submission
            $('#editMemberForm').on('submit', function(e) {
                e.preventDefault();
                
                $.ajax({
                    url: 'manage_member.php',
                    type: 'POST',
                    data: $(this).serialize() + '&action=edit',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'نجح!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'موافق'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'خطأ!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'موافق'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'خطأ!',
                            text: 'حدث خطأ في الاتصال',
                            icon: 'error',
                            confirmButtonText: 'موافق'
                        });
                    }
                });
            });

            // Modal blur effect
            $('.modal').on('show.bs.modal', function() {
                $('#mainContent').addClass('blur-effect');
            });

            $('.modal').on('hidden.bs.modal', function() {
                $('#mainContent').removeClass('blur-effect');
            });
        });

        // Toggle password visibility in table
        function togglePassword(element) {
            const passwordSpan = element.previousElementSibling;
            const actualPassword = passwordSpan.getAttribute('data-password');
            
            if (passwordSpan.textContent === '••••••••') {
                passwordSpan.textContent = actualPassword;
                element.classList.remove('fa-eye');
                element.classList.add('fa-eye-slash');
            } else {
                passwordSpan.textContent = '••••••••';
                element.classList.remove('fa-eye-slash');
                element.classList.add('fa-eye');
            }
        }

        // Toggle password visibility in forms
        function togglePasswordField(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling;
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Edit member function
        function editMember(id) {
            $.ajax({
                url: 'manage_member.php',
                type: 'POST',
                data: { action: 'get', id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        const member = response.data;
                        $('#editMemberId').val(member.id);
                        $('#editMemberName').val(member.member_name);
                        $('#editMemberEmail').val(member.email);
                        $('#editMemberPassword').val(member.password_visible);
                        $('#editMemberModal').modal('show');
                    } else {
                        Swal.fire({
                            title: 'خطأ!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'موافق'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'خطأ!',
                        text: 'حدث خطأ في الاتصال',
                        icon: 'error',
                        confirmButtonText: 'موافق'
                    });
                }
            });
        }

        // Delete member function
        function deleteMember(id) {
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: 'لن تتمكن من التراجع عن هذا الإجراء!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، احذف!',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'manage_member.php',
                        type: 'POST',
                        data: { action: 'delete', id: id },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    title: 'تم الحذف!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonText: 'موافق'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    title: 'خطأ!',
                                    text: response.message,
                                    icon: 'error',
                                    confirmButtonText: 'موافق'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'خطأ!',
                                text: 'حدث خطأ في الاتصال',
                                icon: 'error',
                                confirmButtonText: 'موافق'
                            });
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>