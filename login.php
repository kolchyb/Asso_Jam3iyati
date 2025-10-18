<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $association_name = $_POST['association_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Here you would typically validate credentials against database
    // For now, we'll just show a success message
    if (!empty($association_name) && !empty($email) && !empty($password)) {
        $_SESSION['login_success'] = true;
        $_SESSION['association_id'] = $association['id'];
        $_SESSION['association_name'] = $association['association_name'];
        $_SESSION['logged_in'] = true;
        header("Location: dashboard.php"); // Redirect to dashboard after successful login
        exit();
    } else {
        $error = "الرجاء إدخال جميع البيانات المطلوبة";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة جمعيتي</title>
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
            margin: 0 1rem;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: white !important;
        }

        .social-icons {
            display: flex;
            gap: 1rem;
        }

        .social-icons a {
            color: rgba(255,255,255,0.8);
            font-size: 1.2rem;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            color: white;
            transform: translateY(-3px);
        }

        .login-section {
            padding: 5rem 0;
            min-height: calc(100vh - 180px);
            display: flex;
            align-items: center;
        }

        .login-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-icon {
            font-size: 3rem;
            color: #1a5f7a;
            margin-bottom: 1rem;
        }

        .form-control {
            padding: 0.75rem;
            margin-bottom: 1rem;
        }

        .btn-primary {
            background-color: #1a5f7a;
            border-color: #1a5f7a;
            padding: 0.75rem 2rem;
            width: 100%;
            margin-top: 1rem;
        }

        .btn-primary:hover {
            background-color: #164d63;
            border-color: #164d63;
        }

        .forgot-password {
            text-align: center;
            margin-top: 1rem;
        }

        .forgot-password a {
            color: #1a5f7a;
            text-decoration: none;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            padding: 2rem 0;
        }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
        }

        .register-link a {
            color: #1a5f7a;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">نظام إدارة جمعيتي</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">الرئيسية</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">تسجيل جمعية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">تسجيل الدخول</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">اتصل بنا</a>
                    </li>
                </ul>
                <div class="social-icons">
                    <a href="#" target="_blank" title="تويتر"><i class="fab fa-twitter"></i></a>
                    <a href="#" target="_blank" title="فيسبوك"><i class="fab fa-facebook"></i></a>
                    <a href="#" target="_blank" title="انستغرام"><i class="fab fa-instagram"></i></a>
                    <a href="#" target="_blank" title="لينكد إن"><i class="fab fa-linkedin"></i></a>
                    <a href="#" target="_blank" title="يوتيوب"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="login-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mx-auto">
                    <div class="login-card">
                        <div class="login-header">
                            <i class="fas fa-user-circle login-icon"></i>
                            <h2>تسجيل الدخول</h2>
                            <p class="text-muted">أدخل بيانات الجمعية للوصول إلى لوحة التحكم</p>
                        </div>

                        <?php if (isset($_SESSION['success_message']) && !isset($_GET['logout'])): ?>
                        <div class="alert alert-<?php echo $_SESSION['alert_type']; ?> alert-dismissible fade show text-center mb-4" role="alert">
                            <?php 
                            echo $_SESSION['success_message'];
                            unset($_SESSION['success_message']);
                            unset($_SESSION['alert_type']);
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php if (isset($error) && !isset($_GET['logout'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show text-center mb-4" role="alert">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <?php
                        // Display error message if it exists and not logging out
                        if (isset($_SESSION['login_error']) && !isset($_GET['logout'])) {
                            echo '<div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">' . 
                                 $_SESSION['login_error'] . 
                                 '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' .
                                 '</div>';
                            unset($_SESSION['login_error']);
                        }
                        ?>

                        <form method="POST" action="config.php">
                            <div class="mb-3">
                                <label for="association_name" class="form-label">اسم الجمعية</label>
                                <input type="text" class="form-control" id="association_name" name="association_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email2" class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" id="email2" name="email2" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">كلمة المرور</label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <i class="fas fa-eye position-absolute top-50 translate-middle-y" 
                                       id="togglePasswordIcon" 
                                       style="left: 10px; cursor: pointer;"></i>
                                </div>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">تذكرني</label>
                            </div>
                            <button type="submit" class="btn btn-primary" style="font-weight: bold; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">تسجيل الدخول</button>
                        </form>

                        <div class="forgot-password text-center mt-3">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">نسيت كلمة المرور؟</a>
                        </div>

                        <!-- نافذة استرجاع كلمة المرور -->
                        <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="forgotPasswordModalLabel">لا تستطيع الدخول؟</h5>
                                        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>إليك هذه المعلومات لتحصل على العودة إلى حسابك في أسرع وقت ممكن.</p>
                                        
                                        <div class="alert alert-info">
                                            <strong>نصيحة:</strong> أولا، حاول أبسط شيء - إذا كنت تتذكر كلمة المرور الخاصة بك ولكن لا تعمل، تأكد من أن البريد الإلكتروني الخاص بك مكتوب بشكل صحيح وحاول مرة أخرى.
                                        </div>

                                        <p>إذا كانت كلمة المرور لا تعمل، يمكنك إعادة تعيين كلمة المرور:</p>
                                        
                                        <form id="resetPasswordForm">
                                            <div class="mb-3">
                                                <label for="resetEmail" class="form-label">البريد الإلكتروني المسجل</label>
                                                <input type="email" class="form-control" id="resetEmail" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary w-100" style="font-weight: bold; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">إرسال رابط إعادة التعيين</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="register-link">
                            ليس لديك حساب؟ <a href="register.php">سجل جمعيتك الآن</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> نظام إدارة جمعيتي. جميع الحقوق محفوظة</p>
        </div>
        <button onclick="topFunction()" id="scrollTopBtn" class="btn btn-outline-primary rounded-circle shadow" style="position: fixed; bottom: 20px; right: 20px; display: none; width: 45px; height: 45px; padding: 10px; transition: all 0.3s ease;">
            <i class="fas fa-chevron-up"></i>
        </button>
    </footer>
    <script>
        // When the user scrolls down 20px from the top of the document, show the button
        window.onscroll = function() {scrollFunction()};
        
        function scrollFunction() {
            if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
                document.getElementById("scrollTopBtn").style.display = "block";
            } else {
                document.getElementById("scrollTopBtn").style.display = "none";
            }
        }
        
        // When the user clicks on the button, scroll to the top of the document
        function topFunction() {
            document.body.scrollTop = 0; // For Safari
            document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
        }

        document.getElementById('togglePasswordIcon').addEventListener('click', function() {
            const password = document.getElementById('password');
            if (password.type === 'password') {
                password.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 