<?php
require_once 'config.php';\nif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // Here you would typically add code to send the email or save to database
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا - نظام إدارة جمعيتي</title>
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
            background-color: #eef2f5;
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
            background-color: #1e4d6b;
            padding: 1.2rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-size: 1.7rem;
            font-weight: 700;
            color: white !important;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            margin: 0 1.2rem;
            transition: all 0.3s ease;
            font-weight: 600;
            position: relative;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: white;
            transition: width 0.3s ease;
        }

        .nav-link:hover:after {
            width: 100%;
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

        .contact-section {
            padding: 6rem 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .contact-info-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            height: 100%;
            transition: transform 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .contact-info-card:hover {
            transform: translateY(-5px);
        }

        .contact-icon {
            font-size: 2.5rem;
            color: #1e4d6b;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .contact-info-card:hover .contact-icon {
            transform: scale(1.1);
        }

        .form-control {
            padding: 1rem;
            margin-bottom: 1.2rem;
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #1e4d6b;
            box-shadow: 0 0 0 0.2rem rgba(30,77,107,0.1);
        }

        .btn-primary {
            background-color: #1e4d6b;
            border: none;
            padding: 1rem 3rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30,77,107,0.2);
        }

        .btn-primary:hover {
            background-color: #173d56;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30,77,107,0.3);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .card-body {
            padding: 3rem;
        }

        footer {
            background-color: #1e4d6b;
            color: white;
            padding: 2.5rem 0;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border-radius: 10px;
            padding: 1rem 1.5rem;
        }

        h2, h3 {
            color: #1e4d6b;
            font-weight: 700;
        }

        .form-label {
            color: #1e4d6b;
            font-weight: 600;
            margin-bottom: 0.5rem;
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

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <?php if (isset($success)): ?>
            <div class="alert alert-success text-center mb-4">
                تم إرسال رسالتك بنجاح! سنقوم بالرد عليك في أقرب وقت ممكن.
            </div>
            <?php endif; ?>

            <h2 class="text-center mb-5">تواصل معنا</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="contact-info-card text-center">
                        <i class="fas fa-phone contact-icon"></i>
                        <h3>الهاتف</h3>
                        <p class="text-muted">+966 XX XXX XXXX</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="contact-info-card text-center">
                        <i class="fas fa-envelope contact-icon"></i>
                        <h3>البريد الإلكتروني</h3>
                        <p class="text-muted">info@example.com</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="contact-info-card text-center">
                        <i class="fas fa-location-dot contact-icon"></i>
                        <h3>العنوان</h3>
                        <p class="text-muted">المملكة العربية السعودية</p>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title text-center mb-4">أرسل لنا رسالة</h3>
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="name" class="form-label">الاسم</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label">الموضوع</label>
                                    <input type="text" class="form-control" id="subject" name="subject" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label">الرسالة</label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary" style="font-weight: bold; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">إرسال الرسالة</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p>&copy; 2025 نظام إدارة جمعيتي. جميع الحقوق محفوظة</p>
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
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>