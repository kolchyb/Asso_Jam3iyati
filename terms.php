<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شروط الاستخدام - نظام إدارة جمعيتي</title>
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

        .terms-header {
            background: linear-gradient(135deg, #1a5f7a 0%, #2c3e50 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
        }

        .terms-content {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }

        .terms-section {
            margin-bottom: 2rem;
        }

        .terms-section h3 {
            color: #1a5f7a;
            margin-bottom: 1rem;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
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
                        <a class="nav-link" href="homes.php">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">اتصل بنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">تسجيل جمعية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">تسجيل الدخول</a>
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

    <!-- Terms Header -->
    <header class="terms-header text-center">
        <div class="container">
            <h1 class="display-4 mb-4">شروط الاستخدام</h1>
            <p class="lead">يرجى قراءة شروط الاستخدام بعناية قبل استخدام النظام</p>
        </div>
    </header>

    <!-- Terms Content -->
    <div class="container">
        <div class="terms-content">
            <div class="terms-section">
                <h3>مقدمة</h3>
                <p>تحدد هذه الشروط والأحكام القواعد والضوابط لاستخدام نظام إدارة جمعيتي. باستخدامك للنظام، فإنك توافق على الالتزام بهذه الشروط.</p>
            </div>

            <div class="terms-section">
                <h3>شروط التسجيل</h3>
                <ul>
                    <li>يجب أن تكون الجمعية مسجلة رسمياً لدى الجهات المختصة</li>
                    <li>تقديم جميع المستندات والوثائق المطلوبة</li>
                    <li>تعيين مسؤول للحساب يكون مخولاً بإدارة النظام</li>
                    <li>الالتزام بدفع رسوم الاشتراك المحددة</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>استخدام النظام</h3>
                <ul>
                    <li>استخدام النظام للأغراض المشروعة فقط</li>
                    <li>عدم محاولة اختراق أو تعطيل النظام</li>
                    <li>الحفاظ على سرية بيانات الدخول</li>
                    <li>عدم مشاركة الحساب مع أطراف غير مصرح لها</li>
                    <li>الالتزام بالقوانين واللوائح المحلية</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>حقوق الملكية الفكرية</h3>
                <ul>
                    <li>جميع حقوق الملكية الفكرية للنظام محفوظة</li>
                    <li>عدم نسخ أو تعديل أو توزيع محتوى النظام</li>
                    <li>عدم استخدام العلامات التجارية دون إذن</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>المسؤولية والضمانات</h3>
                <ul>
                    <li>النظام مقدم "كما هو" دون أي ضمانات</li>
                    <li>لا نتحمل مسؤولية أي أضرار ناتجة عن استخدام النظام</li>
                    <li>المستخدم مسؤول عن صحة البيانات المدخلة</li>
                    <li>نحتفظ بحق تعليق أو إنهاء الخدمة عند مخالفة الشروط</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>الدفع والاشتراكات</h3>
                <ul>
                    <li>يتم دفع رسوم الاشتراك حسب الباقة المختارة</li>
                    <li>لا يتم رد المبالغ المدفوعة عند إلغاء الاشتراك</li>
                    <li>يمكن تغيير الباقة في أي وقت</li>
                    <li>قد يتم تغيير الأسعار مع إشعار مسبق</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>إنهاء الخدمة</h3>
                <ul>
                    <li>يمكن إنهاء الاشتراك في أي وقت</li>
                    <li>نحتفظ بحق إنهاء الخدمة في حال مخالفة الشروط</li>
                    <li>يتم حفظ البيانات لمدة 30 يوماً بعد إنهاء الخدمة</li>
                </ul>
            </div>

            <div class="terms-section">
                <h3>تعديل الشروط</h3>
                <p>نحتفظ بحق تعديل هذه الشروط في أي وقت. سيتم إخطار المستخدمين بالتغييرات الجوهرية قبل تطبيقها.</p>
            </div>

            <div class="terms-section">
                <h3>التواصل</h3>
                <p>لأي استفسارات حول شروط الاستخدام، يرجى التواصل معنا عبر صفحة اتصل بنا.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p>&copy; <?php require_once 'config.php';\necho date('Y'); ?> نظام إدارة جمعيتي. جميع الحقوق محفوظة</p>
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