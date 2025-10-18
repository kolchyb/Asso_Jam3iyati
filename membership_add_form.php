<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// منع التخزين المؤقت للصفحة بشكل كامل
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // تاريخ في الماضي


// Redirect if not logged in
requireLogin();

// استيراد ملف الإعدادات
require_once 'config.php';

// جلب معلومات الجمعية
function getAssociationInfo($pdo, $associationId) {
    try {
        // استعلام للحصول على المعلومات الأساسية
        $basicInfoSql = "SELECT * FROM basicInformation WHERE association_id = :association_id";
        $basicInfoStmt = $pdo->prepare($basicInfoSql);
        $basicInfoStmt->execute(['association_id' => $associationId]);
        $basicInfo = $basicInfoStmt->fetch(PDO::FETCH_ASSOC);
        
        // استعلام للحصول على أهداف الجمعية
        $objectivesSql = "SELECT * FROM objectifs WHERE association_id = :association_id";
        $objectivesStmt = $pdo->prepare($objectivesSql);
        $objectivesStmt->execute(['association_id' => $associationId]);
        $objectivesData = $objectivesStmt->fetch(PDO::FETCH_ASSOC);
        
        // دمج البيانات في مصفوفة واحدة
        $associationInfo = [
            'logo' => $basicInfo['logo'] ?? 'images/logo/default.png',
            'association_name' => $basicInfo['association_name'] ?? 'جمعيتي',
            'email' => $basicInfo['email'] ?? 'jam3iyati@gmail.com',
            'phone' => $basicInfo['phone'] ?? '+212 - 767 579 153',
            'address' => $basicInfo['address'] ?? 'المغرب',
            'website' => $basicInfo['website'] ?? '',
            'introduction' => $objectivesData['introduction'] ?? '',
            'objectives' => $objectivesData['objectives'] ?? ''
        ];
        
        return $associationInfo;
    } catch (Exception $e) {
        error_log("خطأ في جلب معلومات الجمعية: " . $e->getMessage());
        return [
            'logo' => 'images/logo/default.png',
            'association_name' => 'جمعيتي',
            'email' => 'jam3iyati@gmail.com',
            'phone' => '+212 - 767 579 153',
            'address' => 'المغرب',
            'website' => '',
            'introduction' => '',
            'objectives' => ''
        ];
    }
}

$associationInfo = getAssociationInfo($pdo, $_SESSION['association_id']);

// معالجة النموذج عند الإرسال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // التحقق من وجود البيانات المطلوبة
        $requiredFields = [
            'fullName', 'educationLevel', 'gender', 'birthDate', 'birthPlace', 
            'address', 'nationality', 'idNumber', 'occupation', 'maritalStatus', 
            'phone'
        ];
        
        $missingFields = [];
        foreach ($requiredFields as $field) {
            if (!isset($_POST[$field]) || empty($_POST[$field])) {
                $missingFields[] = $field;
            }
        }
        
        if (!empty($missingFields)) {
            $error = "الحقول التالية مطلوبة: " . implode(", ", $missingFields);
        } else {
            // الحصول على معرف الجمعية من الجلسة
            $associationId = $_SESSION['association_id'];
            
            // استخراج البيانات من النموذج
            $fullName = $_POST['fullName'];
            $educationLevel = $_POST['educationLevel'];
            $gender = $_POST['gender'];
            $birthDate = $_POST['birthDate'];
            $birthPlace = $_POST['birthPlace'];
            $address = $_POST['address'];
            $nationality = $_POST['nationality'];
            $idNumber = $_POST['idNumber'];
            $occupation = $_POST['occupation'];
            $maritalStatus = $_POST['maritalStatus'];
            $phone = $_POST['phone'];
            $email = $_POST['email'] ?? '';
            $additionalNotes = $_POST['additionalNotes'] ?? '';
            
            // تعيين تاريخ التقديم تلقائيًا إلى تاريخ اليوم الحالي
            $submissionDate = date('Y-m-d');
            
            // تعيين حالة الطلب تلقائيًا إلى "في طور المعالجة"
            $status = "في طور المعالجة";
            
            // إعداد استعلام SQL لإدخال البيانات
            $sql = "INSERT INTO membership_forms (
                        association_id, full_name, education_level, gender, birth_date, 
                        birth_place, address, nationality, id_number, occupation, 
                        marital_status, phone, email, additional_notes, submission_date, status
                    ) VALUES (
                        :association_id, :full_name, :education_level, :gender, :birth_date, 
                        :birth_place, :address, :nationality, :id_number, :occupation, 
                        :marital_status, :phone, :email, :additional_notes, :submission_date, :status
                    )";
                    
            $stmt = $pdo->prepare($sql);
            
            // ربط المعلمات
            $stmt->bindParam(':association_id', $associationId, PDO::PARAM_INT);
            $stmt->bindParam(':full_name', $fullName, PDO::PARAM_STR);
            $stmt->bindParam(':education_level', $educationLevel, PDO::PARAM_STR);
            $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
            $stmt->bindParam(':birth_date', $birthDate, PDO::PARAM_STR);
            $stmt->bindParam(':birth_place', $birthPlace, PDO::PARAM_STR);
            $stmt->bindParam(':address', $address, PDO::PARAM_STR);
            $stmt->bindParam(':nationality', $nationality, PDO::PARAM_STR);
            $stmt->bindParam(':id_number', $idNumber, PDO::PARAM_STR);
            $stmt->bindParam(':occupation', $occupation, PDO::PARAM_STR);
            $stmt->bindParam(':marital_status', $maritalStatus, PDO::PARAM_STR);
            $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':additional_notes', $additionalNotes, PDO::PARAM_STR);
            $stmt->bindParam(':submission_date', $submissionDate, PDO::PARAM_STR);
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            
            // تنفيذ الاستعلام
            $stmt->execute();
            
            // الحصول على معرف السجل المُدخل حديثًا
            $lastInsertId = $pdo->lastInsertId();
            
            // تعيين رسالة النجاح ليتم عرضها عبر JavaScript وإعادة التوجيه
            $showSuccessModal = true;
            
            // لن نقوم بإعادة التوجيه هنا، سنستخدم JavaScript للقيام بذلك بعد عرض رسالة النجاح
            // header("Location: form_member_pdf.php?id=" . $lastInsertId);
            // exit();
        }
    } catch (PDOException $e) {
        $error = "حدث خطأ أثناء حفظ البيانات: " . $e->getMessage();
    }
}

// تحديد ما إذا كان يجب عرض نافذة النجاح
$showSuccessModal = isset($showSuccessModal) && $showSuccessModal;
$lastInsertId = isset($lastInsertId) ? $lastInsertId : 0;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- منع التخزين المؤقت للصفحة -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>إضافة استمارة انخراط جديدة - نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        .form-section {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            height: 100%;
        }
        .form-title {
            color: #1a5f7a;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1a5f7a;
        }
        .form-control:focus {
            border-color: #1a5f7a;
            box-shadow: 0 0 0 0.2rem rgba(26, 95, 122, 0.25);
        }
        .form-label {
            font-weight: 600;
        }
        .required-field::after {
            content: "*";
            color: red;
            margin-right: 5px;
        }
        .association-sidebar {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            height: 100%;
        }
        .association-logo {
            max-width: 150px;
            margin: 0 auto 20px;
            display: block;
        }
        .association-title {
            color: #1a5f7a;
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
        }
        .association-info-item {
            margin-bottom: 15px;
        }
        .association-info-label {
            font-weight: bold;
            color: #1a5f7a;
            margin-bottom: 5px;
        }
        .association-info-value {
            color: #495057;
        }
        .association-divider {
            border-top: 1px solid #e9ecef;
            margin: 20px 0;
        }
        .objectives-section {
            margin-top: 20px;
        }
        .objectives-title {
            color: #1a5f7a;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        /* نافذة النجاح */
        .success-modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1050;
        }
        .success-modal-content {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background-color: #ebf9f1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .success-icon i {
            color: #28a745;
            font-size: 40px;
        }
        .success-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        .success-message {
            font-size: 16px;
            color: #666;
            margin-bottom: 20px;
        }
        .success-button {
            background-color: #6c63ff;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px 25px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .success-button:hover {
            background-color: #5a52d5;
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
            
        </div>
    </nav>

    <!-- Content -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- معلومات الجمعية (الجانب الأيمن) -->
                <div class="col-md-4 mb-4">
                    <div class="association-sidebar">
                        <img src="<?php echo htmlspecialchars($associationInfo['logo']); ?>" alt="شعار الجمعية" class="association-logo">
                        <h3 class="association-title"><?php echo htmlspecialchars($associationInfo['association_name']); ?></h3>
                        
                        <div class="association-info-item">
                            <div class="association-info-label"><i class="fas fa-envelope me-2"></i>البريد الإلكتروني:</div>
                            <div class="association-info-value"><?php echo htmlspecialchars($associationInfo['email']); ?></div>
                        </div>
                        
                        <div class="association-info-item">
                            <div class="association-info-label"><i class="fas fa-phone me-2"></i>الهاتف:</div>
                            <div class="association-info-value"><?php echo htmlspecialchars($associationInfo['phone']); ?></div>
                        </div>
                        
                        <div class="association-info-item">
                            <div class="association-info-label"><i class="fas fa-map-marker-alt me-2"></i>العنوان:</div>
                            <div class="association-info-value"><?php echo htmlspecialchars($associationInfo['address']); ?></div>
                        </div>
                        
                        <?php if (!empty($associationInfo['website'])): ?>
                        <div class="association-info-item">
                            <div class="association-info-label"><i class="fas fa-globe me-2"></i>الموقع الإلكتروني:</div>
                            <div class="association-info-value">
                                <a href="<?php echo htmlspecialchars($associationInfo['website']); ?>" target="_blank">
                                    <?php echo htmlspecialchars($associationInfo['website']); ?>
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="association-divider"></div>
                        
                        <?php if (!empty($associationInfo['introduction'])): ?>
                        <div class="objectives-section">
                            <h4 class="objectives-title">تقديم:</h4>
                            <p><?php echo nl2br(htmlspecialchars($associationInfo['introduction'])); ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($associationInfo['objectives'])): ?>
                        <div class="objectives-section">
                            <h4 class="objectives-title">أهداف الجمعية:</h4>
                            <p><?php echo nl2br(htmlspecialchars($associationInfo['objectives'])); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- استمارة الانخراط (الجانب الأيسر) -->
                <div class="col-md-8">
                    <div class="form-section">
                        <h3 class="form-title text-center">إستمارة طلب الإنخراط بالجمعية</h3>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" id="membershipForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="fullName" class="form-label required-field">الاسم الكامل</label>
                                    <input type="text" class="form-control" id="fullName" name="fullName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="educationLevel" class="form-label required-field">المستوى الدراسي</label>
                                    <select class="form-select" id="educationLevel" name="educationLevel" required>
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
                                    <label for="gender" class="form-label required-field">الجنس</label>
                                    <div class="d-flex">
                                        <div class="form-check me-4">
                                            <input class="form-check-input" type="radio" name="gender" id="genderMale" value="ذكر" required>
                                            <label class="form-check-label" for="genderMale">
                                                ذكر
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="أنثى">
                                            <label class="form-check-label" for="genderFemale">
                                                أنثى
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="birthDate" class="form-label required-field">تاريخ الازدياد</label>
                                    <input type="date" class="form-control" id="birthDate" name="birthDate" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="birthPlace" class="form-label required-field">مكان الازدياد</label>
                                    <input type="text" class="form-control" id="birthPlace" name="birthPlace" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="address" class="form-label required-field">عنوان السكن</label>
                                    <input type="text" class="form-control" id="address" name="address" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nationality" class="form-label required-field">الجنسية</label>
                                    <input type="text" class="form-control" id="nationality" name="nationality" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="idNumber" class="form-label required-field">رقم بطاقة التعريف</label>
                                    <input type="text" class="form-control" id="idNumber" name="idNumber" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="occupation" class="form-label required-field">المهنة</label>
                                    <input type="text" class="form-control" id="occupation" name="occupation" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="maritalStatus" class="form-label required-field">الحالة العائلية</label>
                                    <select class="form-select" id="maritalStatus" name="maritalStatus" required>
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
                                    <label for="phone" class="form-label required-field">الهاتف</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">البريد الالكتروني</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="additionalNotes" class="form-label">اضافات اخرى</label>
                                <textarea class="form-control" id="additionalNotes" name="additionalNotes" rows="3"></textarea>
                            </div>
                            
                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary">إرسال الطلب</button>
                                <a href="membership_form.php" class="btn btn-secondary ms-2">إلغاء</a>
                            </div>
                        </form>
                    </div>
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

    <!-- Success Modal -->
    <?php if ($showSuccessModal): ?>
    <div class="success-modal" id="successModal">
        <div class="success-modal-content">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h3 class="success-title">نجاح العملية</h3>
            <p class="success-message">تم ارسال طلب الانخراط بنجاح</p>
            <button type="button" class="success-button" id="okButton">OK</button>
        </div>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        // تعيين التاريخ الحالي كقيمة افتراضية لحقول التاريخ
        document.addEventListener('DOMContentLoaded', function() {
            // تم إزالة تعيين قيمة حقل تاريخ التقديم لأنه تم إزالته من النموذج
            
            // منع التخزين المؤقت للصفحة
            if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
                window.location.reload(true);
            }
        });
        
        // منع التخزين المؤقت عند تقديم النموذج
        document.getElementById('membershipForm').addEventListener('submit', function() {
            // إضافة معلمة عشوائية لمنع التخزين المؤقت
            this.action = this.action + '?nocache=' + new Date().getTime();
        });
        
        <?php if ($showSuccessModal): ?>
        // التعامل مع نافذة النجاح
        document.getElementById('okButton').addEventListener('click', function() {
            // إعادة توجيه المستخدم إلى صفحة عرض وتنزيل البيانات
            window.location.href = 'form_member_pdf.php?id=<?php echo $lastInsertId; ?>&nocache=' + new Date().getTime();
        });
        
        // إعادة توجيه تلقائي بعد 3 ثوان
        setTimeout(function() {
            window.location.href = 'form_member_pdf.php?id=<?php echo $lastInsertId; ?>&nocache=' + new Date().getTime();
        }, 3000);
        <?php endif; ?>
    </script>
</body>
</html>