<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
require_once 'config.php';
requireLogin();

require_once 'config.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $association_id = $_SESSION['association_id']; // Get association ID from session
        
        switch ($_POST['action']) {
            case 'add':
                $member_name = trim($_POST['member_name']);
                $email = trim($_POST['email']);
                $password = $_POST['password'];
                
                if (!empty($member_name) && !empty($email) && !empty($password)) {
                    try {
                        // Check if email already exists for this association
                        $checkSql = "SELECT id FROM manage_members WHERE association_id = :association_id AND email = :email";
                        $checkStmt = $pdo->prepare($checkSql);
                        $checkStmt->execute(['association_id' => $association_id, 'email' => $email]);
                        
                        if ($checkStmt->rowCount() > 0) {
                            $_SESSION['error_message'] = "البريد الإلكتروني موجود بالفعل لهذه الجمعية";
                        } else {
                            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                            $sql = "INSERT INTO manage_members (association_id, member_name, email, password_visible, password_encrypted, created_at, updated_at) VALUES (:association_id, :member_name, :email, :password_visible, :password_encrypted, NOW(), NOW())";
                            $stmt = $pdo->prepare($sql);
                            $stmt->execute([
                                'association_id' => $association_id,
                                'member_name' => $member_name,
                                'email' => $email,
                                'password_visible' => $password,
                                'password_encrypted' => $hashedPassword
                            ]);
                            $_SESSION['success_message'] = "تم إضافة المنخرط بنجاح";
                        }
                    } catch (PDOException $e) {
                        $_SESSION['error_message'] = "حدث خطأ أثناء إضافة المنخرط: " . $e->getMessage();
                    }
                }
                break;
                
            case 'edit':
                $id = $_POST['id'];
                $member_name = trim($_POST['member_name']);
                $email = trim($_POST['email']);
                $password = $_POST['password'];
                
                if (!empty($member_name) && !empty($email)) {
                    try {
                        // Check if email already exists for this association (excluding current record)
                        $checkSql = "SELECT id FROM manage_members WHERE association_id = :association_id AND email = :email AND id != :id";
                        $checkStmt = $pdo->prepare($checkSql);
                        $checkStmt->execute(['association_id' => $association_id, 'email' => $email, 'id' => $id]);
                        
                        if ($checkStmt->rowCount() > 0) {
                            $_SESSION['error_message'] = "البريد الإلكتروني موجود بالفعل لمنخرط آخر في هذه الجمعية";
                        } else {
                            if (!empty($password)) {
                                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                                $sql = "UPDATE manage_members SET member_name = :member_name, email = :email, password_visible = :password_visible, password_encrypted = :password_encrypted, updated_at = NOW() WHERE id = :id AND association_id = :association_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute([
                                    'member_name' => $member_name,
                                    'email' => $email,
                                    'password_visible' => $password,
                                    'password_encrypted' => $hashedPassword,
                                    'id' => $id,
                                    'association_id' => $association_id
                                ]);
                            } else {
                                $sql = "UPDATE manage_members SET member_name = :member_name, email = :email, updated_at = NOW() WHERE id = :id AND association_id = :association_id";
                                $stmt = $pdo->prepare($sql);
                                $stmt->execute([
                                    'member_name' => $member_name,
                                    'email' => $email,
                                    'id' => $id,
                                    'association_id' => $association_id
                                ]);
                            }
                            $_SESSION['success_message'] = "تم تحديث بيانات المنخرط بنجاح";
                        }
                    } catch (PDOException $e) {
                        $_SESSION['error_message'] = "حدث خطأ أثناء تحديث المنخرط: " . $e->getMessage();
                    }
                }
                break;
                
            case 'delete':
                $id = $_POST['id'];
                try {
                    $sql = "DELETE FROM manage_members WHERE id = :id AND association_id = :association_id";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(['id' => $id, 'association_id' => $association_id]);
                    $_SESSION['success_message'] = "تم حذف المنخرط بنجاح";
                } catch (PDOException $e) {
                    $_SESSION['error_message'] = "حدث خطأ أثناء حذف المنخرط: " . $e->getMessage();
                }
                break;
        }
    }
    header("Location: manage_members.php");
    exit();
}

// Fetch all members for current association
try {
    $association_id = $_SESSION['association_id']; // Get association ID from session
    $sql = "SELECT id, member_name, email, password_visible, created_at, updated_at FROM manage_members WHERE association_id = :association_id ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['association_id' => $association_id]);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $users = [];
    $error = "حدث خطأ في جلب البيانات: " . $e->getMessage();
}

// Fetch members from members table for dropdown
try {
    $membersSql = "SELECT id, full_name, email FROM members WHERE association_id = :association_id ORDER BY full_name ASC";
    $membersStmt = $pdo->prepare($membersSql);
    $membersStmt->execute(['association_id' => $association_id]);
    $membersFromDB = $membersStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $membersFromDB = [];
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        .main-content {
            padding: 2rem 0;
            flex: 1;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
            border: none;
        }

        .card-header {
            background-color: #1a5f7a;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
            padding: 1rem 1.5rem;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background-color: #f8f9fa;
            border-top: none;
            font-weight: 600;
            color: #495057;
        }

        .btn-primary {
            background-color: #1a5f7a;
            border-color: #1a5f7a;
        }

        .btn-primary:hover {
            background-color: #164d63;
            border-color: #164d63;
        }

        .btn-sm {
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
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 1rem 0;
            width: 100%;
            margin-top: auto;
        }

        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .modal-header {
            background-color: #1a5f7a;
            color: white;
            border-radius: 15px 15px 0 0;
        }

        .password-display {
            font-family: monospace;
            background-color: #f8f9fa;
            padding: 0.5rem;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }

        .form-control:read-only {
            background-color: #f8f9fa;
            opacity: 1;
        }

        .member-select-info {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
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
                                <a class="dropdown-item active" href="manage_members.php">
                                    <i class="fas fa-users-cog me-2"></i>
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

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2><i class="fas fa-users-cog me-2"></i>إدارة المنخرطين</h2>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                            <i class="fas fa-plus me-2"></i>إضافة تسجيل دخول جديد
                        </button>
                    </div>
                </div>
            </div>



            <!-- Users Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-list me-2"></i>قائمة المنخرطين</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="membersTable" class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>الرقم</th>
                                            <th>اسم المنخرط</th>
                                            <th>البريد الإلكتروني</th>
                                            <th>الرقم السري</th>
                                            <th>تاريخ الإنشاء</th>
                                            <th>الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($users)): ?>
                                            <?php foreach ($users as $index => $user): ?>
                                                <tr>
                                                    <td><?php echo $index + 1; ?></td>
                                                    <td><?php echo htmlspecialchars($user['member_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                    <td>
                                                        <span class="password-display" style="cursor: pointer;" 
                                                              onclick="togglePassword(this, '<?php echo htmlspecialchars($user['password_visible']); ?>')" 
                                                              title="انقر لإظهار/إخفاء كلمة المرور">
                                                            ••••••••
                                                        </span>
                                                    </td>
                                                    <td><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></td>
                                                    <td>
                                                        <button type="button" class="btn btn-warning btn-sm me-1" 
                                                                onclick="editUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['member_name']); ?>', '<?php echo htmlspecialchars($user['email']); ?>')">
                                                            <i class="fas fa-edit"></i> تعديل
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-sm" 
                                                                onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['member_name']); ?>')">
                                                            <i class="fas fa-trash"></i> حذف
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted">لا توجد حسابات مسجلة حالياً</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">إضافة تسجيل دخول جديد</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label for="member_select" class="form-label required-field">اختر المنخرط</label>
                            <select class="form-control" id="member_select" onchange="fillMemberData()" required>
                                <option value="">-- اختر المنخرط --</option>
                                <?php if (!empty($membersFromDB)): ?>
                                    <?php foreach ($membersFromDB as $member): ?>
                                        <option value="<?php echo $member['id']; ?>" 
                                                data-name="<?php echo htmlspecialchars($member['full_name']); ?>"
                                                data-email="<?php echo htmlspecialchars($member['email'] ?? ''); ?>">
                                            <?php echo htmlspecialchars($member['full_name']); ?>
                                            <?php if (!empty($member['email'])): ?>
                                                - <?php echo htmlspecialchars($member['email']); ?>
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>لا توجد منخرطين مسجلين</option>
                                <?php endif; ?>
                            </select>
                            <div class="member-select-info">
                                <i class="fas fa-info-circle"></i>
                                يتم عرض المنخرطين المسجلين في قاعدة البيانات فقط
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="member_name" class="form-label required-field">اسم المنخرط</label>
                            <input type="text" class="form-control" id="member_name" name="member_name" required readonly placeholder="سيتم ملؤه تلقائياً عند اختيار المنخرط">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label required-field">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="email" name="email" required readonly placeholder="سيتم ملؤه تلقائياً من بيانات المنخرط">
                            <div class="member-select-info">
                                <i class="fas fa-info-circle"></i>
                                يتم جلب البريد الإلكتروني تلقائياً من بيانات المنخرط المسجل
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label required-field">الرقم السري</label>
                            <input type="text" class="form-control" id="password" name="password" required placeholder="أدخل الرقم السري (سيتم حفظه ظاهراً ومشفراً)">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">إضافة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">تعديل بيانات المنخرط</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" id="editUserId">
                        <div class="mb-3">
                            <label for="editMemberSelect" class="form-label">تغيير المنخرط (اختياري)</label>
                            <select class="form-control" id="editMemberSelect" onchange="fillEditMemberData()">
                                <option value="">-- اختر منخرط آخر --</option>
                                <?php if (!empty($membersFromDB)): ?>
                                    <?php foreach ($membersFromDB as $member): ?>
                                        <option value="<?php echo $member['id']; ?>" 
                                                data-name="<?php echo htmlspecialchars($member['full_name']); ?>"
                                                data-email="<?php echo htmlspecialchars($member['email'] ?? ''); ?>">
                                            <?php echo htmlspecialchars($member['full_name']); ?>
                                            <?php if (!empty($member['email'])): ?>
                                                - <?php echo htmlspecialchars($member['email']); ?>
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="" disabled>لا توجد منخرطين مسجلين</option>
                                <?php endif; ?>
                            </select>
                            <div class="member-select-info">
                                <i class="fas fa-info-circle"></i>
                                يمكنك تغيير المنخرط أو تعديل البيانات الحالية مباشرة
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editMemberName" class="form-label">اسم المنخرط</label>
                            <input type="text" class="form-control" id="editMemberName" name="member_name" required readonly>
                        </div>
                        <div class="mb-3">
                            <label for="editEmail" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="editEmail" name="email" required>
                            <div class="member-select-info">
                                <i class="fas fa-info-circle"></i>
                                يمكنك تعديل البريد الإلكتروني يدوياً أو اختيار منخرط آخر من القائمة أعلاه
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editPassword" class="form-label">الرقم السري الجديد (اتركه فارغاً إذا لم تريد تغييره)</label>
                            <input type="text" class="form-control" id="editPassword" name="password" placeholder="سيتم حفظ الرقم السري ظاهراً ومشفراً">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> نظام إدارة جمعيتي. جميع الحقوق محفوظة</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // عرض إشعارات SweetAlert2 للرسائل
            <?php if (isset($_SESSION['success_message'])): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'تم بنجاح!',
                    text: '<?php echo $_SESSION['success_message']; ?>',
                    confirmButtonText: 'موافق',
                    confirmButtonColor: '#28a745'
                });
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ!',
                    text: '<?php echo $_SESSION['error_message']; ?>',
                    confirmButtonText: 'موافق',
                    confirmButtonColor: '#dc3545'
                });
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>

            // تحديد العناصر التي سيتم تطبيق الضبابية عليها
            const contentElements = '.navbar, .main-content, footer';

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
        });

        function fillMemberData() {
            const select = document.getElementById('member_select');
            const selectedOption = select.options[select.selectedIndex];
            const emailField = document.getElementById('email');
            
            if (selectedOption.value) {
                const memberName = selectedOption.getAttribute('data-name');
                const memberEmail = selectedOption.getAttribute('data-email');
                
                document.getElementById('member_name').value = memberName || '';
                emailField.value = memberEmail || '';
                
                // If no email is found, allow manual input
                if (!memberEmail || memberEmail.trim() === '') {
                    emailField.removeAttribute('readonly');
                    emailField.placeholder = 'لا يوجد بريد إلكتروني مسجل - يرجى إدخاله يدوياً';
                    emailField.style.backgroundColor = '#fff';
                } else {
                    emailField.setAttribute('readonly', 'readonly');
                    emailField.placeholder = 'تم جلبه من بيانات المنخرط';
                    emailField.style.backgroundColor = '#f8f9fa';
                }
            } else {
                document.getElementById('member_name').value = '';
                emailField.value = '';
                emailField.removeAttribute('readonly');
                emailField.placeholder = 'سيتم ملؤه تلقائياً من بيانات المنخرط';
                emailField.style.backgroundColor = '#f8f9fa';
            }
        }

        function fillEditMemberData() {
            const select = document.getElementById('editMemberSelect');
            const selectedOption = select.options[select.selectedIndex];
            
            if (selectedOption.value) {
                const memberName = selectedOption.getAttribute('data-name');
                const memberEmail = selectedOption.getAttribute('data-email');
                
                document.getElementById('editMemberName').value = memberName || '';
                document.getElementById('editEmail').value = memberEmail || '';
            } else {
                // Don't clear the fields in edit mode if no selection is made
                // This allows users to keep existing data or manually edit
            }
        }

        function editUser(id, memberName, email) {
            document.getElementById('editUserId').value = id;
            document.getElementById('editMemberName').value = memberName;
            document.getElementById('editEmail').value = email;
            document.getElementById('editPassword').value = '';
            
            // Reset the select dropdown
            document.getElementById('editMemberSelect').value = '';
            
            var editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
            editModal.show();
        }

        function deleteUser(id, memberName) {
            Swal.fire({
                title: 'تأكيد الحذف',
                text: `هل أنت متأكد من حذف المنخرط "${memberName}"؟`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create a form and submit it
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.style.display = 'none';
                    
                    const actionInput = document.createElement('input');
                    actionInput.type = 'hidden';
                    actionInput.name = 'action';
                    actionInput.value = 'delete';
                    
                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = 'id';
                    idInput.value = id;
                    
                    form.appendChild(actionInput);
                    form.appendChild(idInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        function togglePassword(element, password) {
            if (element.textContent === '••••••••') {
                element.textContent = password;
                element.style.fontFamily = 'monospace';
                element.style.backgroundColor = '#fff3cd';
                element.style.color = '#856404';
                element.style.padding = '2px 6px';
                element.style.borderRadius = '3px';
                element.title = 'انقر لإخفاء كلمة المرور';
            } else {
                element.textContent = '••••••••';
                element.style.fontFamily = 'inherit';
                element.style.backgroundColor = '#f8f9fa';
                element.style.color = 'inherit';
                element.style.padding = '0.5rem';
                element.title = 'انقر لإظهار كلمة المرور';
            }
        }

        // Reset form when modal is closed
        document.getElementById('addUserModal').addEventListener('hidden.bs.modal', function () {
            const emailField = document.getElementById('email');
            
            document.getElementById('member_select').value = '';
            document.getElementById('member_name').value = '';
            emailField.value = '';
            document.getElementById('password').value = '';
            
            // Reset email field to readonly state
            emailField.setAttribute('readonly', 'readonly');
            emailField.placeholder = 'سيتم ملؤه تلقائياً من بيانات المنخرط';
            emailField.style.backgroundColor = '#f8f9fa';
        });

        document.getElementById('editUserModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('editMemberSelect').value = '';
            document.getElementById('editMemberName').value = '';
            document.getElementById('editEmail').value = '';
            document.getElementById('editPassword').value = '';
        });
    </script>
</body>
</html>