<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دليل المستخدم - نظام إدارة جمعيتي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        
        body {
            font-family: 'Cairo', sans-serif;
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

        .guide-header {
            background: linear-gradient(135deg, #1a5f7a 0%, #2c3e50 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
        }

        .guide-nav {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 2rem;
        }

        .guide-nav .nav-link {
            color: #1a5f7a !important;
            padding: 0.5rem 1rem;
            margin: 0.25rem 0;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .guide-nav .nav-link:hover,
        .guide-nav .nav-link.active {
            background-color: #1a5f7a;
            color: white !important;
        }

        .guide-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .guide-section h3 {
            color: #1a5f7a;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .guide-section img {
            max-width: 100%;
            border-radius: 8px;
            margin: 1rem 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .step-box {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .step-number {
            background: #1a5f7a;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: 1rem;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            margin: 1rem 0;
        }

        .video-container img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tip-box {
            background-color: #e8f4f8;
            border-right: 4px solid #1a5f7a;
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 4px;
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

    <!-- Guide Header -->
    <header class="guide-header text-center">
        <div class="container">
            <h1 class="display-4 mb-4">دليل المستخدم</h1>
            <p class="lead">دليل شامل لاستخدام نظام إدارة جمعيتي بكفاءة</p>
        </div>
    </header>

    <!-- Guide Content -->
    <div class="container">
        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3">
                <div class="guide-nav">
                    <h5 class="mb-3">محتويات الدليل</h5>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="#getting-started">البداية مع النظام</a>
                        <a class="nav-link" href="#member-management">إدارة الأعضاء</a>
                        <a class="nav-link" href="#financial-management">الإدارة المالية</a>
                        <a class="nav-link" href="#reports">التقارير والإحصائيات</a>
                        <a class="nav-link" href="#meetings">إدارة الاجتماعات</a>
                        <a class="nav-link" href="#documents">إدارة المستندات</a>
                        <a class="nav-link" href="#settings">إعدادات النظام</a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Getting Started Section -->
                <section id="getting-started" class="guide-section">
                    <h3>البداية مع النظام</h3>
                    <div class="step-box">
                        <span class="step-number">1</span>
                        <h5 class="d-inline-block">تسجيل الجمعية</h5>
                        <p>قم بتسجيل جمعيتك من خلال النموذج المخصص وتقديم المستندات المطلوبة:</p>
                        <ul>
                            <li>الترخيص الرسمي للجمعية</li>
                            <li>بيانات المسؤول الرئيسي</li>
                            <li>معلومات التواصل</li>
                        </ul>
                    </div>

                    <div class="step-box">
                        <span class="step-number">2</span>
                        <h5 class="d-inline-block">إعداد الحساب</h5>
                        <p>بعد الموافقة على طلب التسجيل:</p>
                        <ul>
                            <li>تعيين كلمة مرور قوية</li>
                            <li>إكمال بيانات الملف التعريفي</li>
                            <li>تحديد الصلاحيات للمستخدمين</li>
                        </ul>
                    </div>

                    <div class="tip-box">
                        <i class="fas fa-lightbulb text-primary me-2"></i>
                        <strong>نصيحة:</strong> احرص على حفظ بيانات الدخول في مكان آمن وعدم مشاركتها مع أي شخص غير مصرح له.
                    </div>
                </section>

                <!-- Member Management Section -->
                <section id="member-management" class="guide-section">
                    <h3>إدارة الأعضاء</h3>
                    <h5>إضافة عضو جديد</h5>
                    <div class="step-box">
                        <ol>
                            <li>انتقل إلى قائمة "الأعضاء"</li>
                            <li>انقر على زر "إضافة عضو جديد"</li>
                            <li>أدخل البيانات الأساسية للعضو</li>
                            <li>حدد نوع العضوية والصلاحيات</li>
                            <li>احفظ البيانات</li>
                        </ol>
                    </div>

                    <h5>إدارة العضويات</h5>
                    <ul>
                        <li>تجديد العضويات</li>
                        <li>تعديل بيانات الأعضاء</li>
                        <li>متابعة حالة العضوية</li>
                        <li>إدارة الاشتراكات</li>
                    </ul>
                </section>

                <!-- Financial Management Section -->
                <section id="financial-management" class="guide-section">
                    <h3>الإدارة المالية</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <h5>تسجيل المعاملات المالية</h5>
                            <ul>
                                <li>إضافة المداخيل</li>
                                <li>تسجيل المصروفات</li>
                                <li>إدارة الميزانية</li>
                                <li>متابعة الاشتراكات</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5>التقارير المالية</h5>
                            <ul>
                                <li>تقارير الإيرادات</li>
                                <li>تقارير المصروفات</li>
                                <li>الميزانية العمومية</li>
                                <li>تقارير الاشتراكات</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- Reports Section -->
                <section id="reports" class="guide-section">
                    <h3>التقارير والإحصائيات</h3>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>تقارير الأعضاء</h5>
                            <ul>
                                <li>إحصائيات العضوية</li>
                                <li>تقارير النشاط</li>
                                <li>سجل الحضور</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5>تقارير الأداء</h5>
                            <ul>
                                <li>مؤشرات الأداء</li>
                                <li>تحليل البيانات</li>
                                <li>التقارير الدورية</li>
                            </ul>
                        </div>
                    </div>
                    <div class="tip-box">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        <strong>ميزة:</strong> يمكنك تصدير جميع التقارير بصيغة PDF أو Excel للمشاركة أو الحفظ.
                    </div>
                </section>

                <!-- Meetings Section -->
                <section id="meetings" class="guide-section">
                    <h3>إدارة الاجتماعات</h3>
                    <h5>تنظيم اجتماع جديد</h5>
                    <div class="step-box">
                        <ol>
                            <li>حدد موعد الاجتماع</li>
                            <li>أضف جدول الأعمال</li>
                            <li>حدد المشاركين</li>
                            <li>أرسل الدعوات</li>
                            <li>سجل محضر الاجتماع</li>
                        </ol>
                    </div>
                    <div class="tip-box">
                        <i class="fas fa-calendar-check text-primary me-2"></i>
                        <strong>تذكير:</strong> يمكنك إعداد تذكيرات تلقائية للمشاركين قبل موعد الاجتماع.
                    </div>
                </section>

                <!-- Documents Section -->
                <section id="documents" class="guide-section">
                    <h3>إدارة المستندات</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <h5>تنظيم المستندات</h5>
                            <ul>
                                <li>إنشاء المجلدات</li>
                                <li>رفع المستندات</li>
                                <li>تصنيف الملفات</li>
                                <li>إدارة الصلاحيات</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5>أنواع المستندات</h5>
                            <ul>
                                <li>محاضر الاجتماعات</li>
                                <li>التقارير الدورية</li>
                                <li>المستندات الرسمية</li>
                                <li>الوثائق القانونية</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- Settings Section -->
                <section id="settings" class="guide-section">
                    <h3>إعدادات النظام</h3>
                    <h5>الإعدادات العامة</h5>
                    <ul>
                        <li>تخصيص الملف التعريفي</li>
                        <li>إدارة المستخدمين والصلاحيات</li>
                        <li>إعدادات الإشعارات</li>
                        <li>تخصيص التقارير</li>
                    </ul>
                    <div class="tip-box">
                        <i class="fas fa-shield-alt text-primary me-2"></i>
                        <strong>أمان:</strong> قم بتغيير كلمة المرور بشكل دوري وتفعيل المصادقة الثنائية لحماية حسابك.
                    </div>
                </section>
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
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const section = document.querySelector(this.getAttribute('href'));
                const headerOffset = 100;
                const elementPosition = section.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth"
                });

                // Update active state in navigation
                document.querySelectorAll('.guide-nav .nav-link').forEach(link => {
                    link.classList.remove('active');
                });
                this.classList.add('active');
            });
        });

        // Update active nav item on scroll
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('.guide-section');
            const navLinks = document.querySelectorAll('.guide-nav .nav-link');
            
            let current = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= sectionTop - 150) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').substring(1) === current) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html> 