<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة الجمعية</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="blogDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            مدونة الجمعيات
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="blogDropdown">
                            <li><a class="dropdown-item" href="blog-today.php">تدوينة اليوم</a></li>
                            <li><a class="dropdown-item" href="blog-news.php">أخبار الجمعيات</a></li>
                            <li><a class="dropdown-item" href="blog-projects.php">عروض ومشاريع</a></li>
                            <li><a class="dropdown-item" href="blog-activities.php">مواعيد وأنشطة</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="associationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            يهم جمعيتك
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="associationDropdown">
                            <li><a class="dropdown-item" href="documents.php">وثائق ومستندات</a></li>
                            <li><a class="dropdown-item" href="laws.php">قوانين</a></li>
                        </ul>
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

    <!-- Hero Section -->
    <section class="hero-section" style="background-image: url('https://cdn.pixabay.com/photo/2017/11/10/05/24/add-2935429_960_720.jpg');">
        <div class="container">
            <h1 class="display-4 mb-4">نظام إدارة جمعيتي المتكامل</h1>
            <p class="lead mb-4">حل متكامل لإدارة الجمعيات بكفاءة وفعالية</p>
            <a href="register.php" class="btn btn-light btn-lg" style="font-weight: bold; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">ابدأ الآن</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section fade-in">
        <div class="container">
            <h2 class="text-center mb-5">مميزات النظام</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-users feature-icon"></i>
                        <h3>إدارة الأعضاء</h3>
                        <p>إدارة شاملة لبيانات الأعضاء وحساباتهم وتتبع مدفوعاتهم</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-chart-line feature-icon"></i>
                        <h3>التقارير والإحصائيات</h3>
                        <p>تقارير تفصيلية ولوحة تحكم متكاملة لمتابعة أداء الجمعية</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-money-bill-wave feature-icon"></i>
                        <h3>إدارة المداخيل والمصاريف</h3>
                        <p>نظام متكامل لإدارة وتتبع جميع المداخيل والمصاريف للجمعية</p>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-tasks feature-icon"></i>
                        <h3>إدارة الأنشطة</h3>
                        <p>تنظيم وإدارة أنشطة الجمعية بشكل فعال ومتكامل</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-calendar-alt feature-icon"></i>
                        <h3>إدارة الاجتماعات واللقاءات</h3>
                        <p>تنظيم وإدارة الاجتماعات واللقاءات بكفاءة عالية</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <i class="fas fa-user-friends feature-icon"></i>
                        <h3>إدارة المنخرطين</h3>
                        <p>إدارة شاملة لبيانات وأنشطة المنخرطين في الجمعية</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Our System Section -->
    <section class="why-section py-5 fade-in">
        <div class="container">
            <h2 class="text-center mb-5">لماذا نظام ادارة جمعيتي؟</h2>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="images/image1.png" alt="لماذا نظام جمعيتي" class="img-fluid rounded shadow">
                </div>
                <div class="col-md-6">
                    <div class="why-points">
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-success fs-4 me-3"></i>
                            </div>
                            <div>
                                <h4>سهولة الاستخدام</h4>
                                <p>واجهة مستخدم بسيطة وسهلة الاستخدام تناسب جميع المستخدمين</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-shield-alt text-success fs-4 me-3"></i>
                            </div>
                            <div>
                                <h4>أمان وخصوصية</h4>
                                <p>حماية كاملة لبيانات الجمعية وأعضائها مع نظام صلاحيات متكامل</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-headset text-success fs-4 me-3"></i>
                            </div>
                            <div>
                                <h4>دعم فني متواصل</h4>
                                <p>فريق دعم فني متخصص متواجد على مدار الساعة لمساعدتك</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-sync text-success fs-4 me-3"></i>
                            </div>
                            <div>
                                <h4>تحديثات مستمرة</h4>
                                <p>تطوير مستمر للنظام وإضافة مميزات جديدة بشكل دوري</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trusted Associations Section -->
    <section class="trusted-section py-5 bg-light fade-in">
        <div class="container">
            <h2 class="text-center mb-5">جمعيات وضعوا ثقتهم فينا</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card text-center p-4 bg-white rounded shadow-sm">
                        <img src="images/image2 (1).jpg"" alt="جمعية 1" class="rounded-circle mb-3" width="80">
                        <h5>جمعية الإسكان التعاوني</h5>
                        <p class="text-muted mb-3">الرياض</p>
                        <p class="testimonial-text">"نظام متكامل ساعدنا في تنظيم وإدارة جميع أعمال الجمعية بكفاءة عالية"</p>
                        <div class="text-warning mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card text-center p-4 bg-white rounded shadow-sm">
                        <img src="images/image2 (2).jpg" alt="جمعية 2" class="rounded-circle mb-3" width="80">
                        <h5>جمعية البناء التعاوني</h5>
                        <p class="text-muted mb-3">جدة</p>
                        <p class="testimonial-text">"سهولة الاستخدام والدعم الفني المتميز كان له أثر كبير في نجاح أعمالنا"</p>
                        <div class="text-warning mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card text-center p-4 bg-white rounded shadow-sm">
                        <img src="images/image2 (3).png" alt="جمعية 3" class="rounded-circle mb-3" width="80">
                        <h5>جمعية المساكن الأهلية</h5>
                        <p class="text-muted mb-3">الدمام</p>
                        <p class="testimonial-text">"التقارير والإحصائيات ساعدتنا في اتخاذ قرارات أفضل لتطوير الجمعية"</p>
                        <div class="text-warning mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <div class="trusted-stats d-flex justify-content-center gap-5">
                    <div class="stat-item text-center">
                        <h3 class="display-4 fw-bold text-primary">+50</h3>
                        <p class="text-muted">جمعية مسجلة</p>
                    </div>
                    <div class="stat-item text-center">
                        <h3 class="display-4 fw-bold text-primary">+1000</h3>
                        <p class="text-muted">عضو مستفيد</p>
                    </div>
                    <div class="stat-item text-center">
                        <h3 class="display-4 fw-bold text-primary">+5</h3>
                        <p class="text-muted">سنوات خبرة</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section py-5 fade-in" id="faq-section">
        <div class="container">
            <h2 class="text-center mb-5">الأسئلة المتكررة</h2>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    كيف يمكنني تسجيل جمعيتي في النظام؟
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    يمكنك تسجيل جمعيتك بسهولة من خلال النقر على زر "تسجيل جمعية" في القائمة الرئيسية، ثم ملء النموذج بالمعلومات المطلوبة. سيقوم فريقنا بمراجعة الطلب والتواصل معكم خلال 24 ساعة.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    هل النظام آمن لحفظ بيانات الجمعية؟
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    نعم، نظامنا يستخدم أحدث تقنيات الأمان لحماية بيانات الجمعيات. جميع البيانات مشفرة ومخزنة في خوادم آمنة، مع نسخ احتياطية منتظمة لضمان سلامة المعلومات.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    هل يمكنني تجربة النظام قبل الاشتراك؟
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    نعم، نوفر نسخة تجريبية مجانية لمدة 14 يوماً تتيح لك تجربة جميع مميزات النظام. يمكنك طلب النسخة التجريبية عند التسجيل.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    هل يوفر النظام تقارير شاملة عن نشاطات الجمعية؟
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    نعم، يوفر النظام مجموعة متنوعة من التقارير التفصيلية عن جميع جوانب نشاط الجمعية، بما في ذلك التقارير المالية، تقارير الأعضاء، تقارير المشاريع، والإحصائيات المختلفة.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                    كيف يمكنني الحصول على الدعم الفني؟
                                </button>
                            </h3>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    نوفر دعماً فنياً على مدار الساعة من خلال عدة قنوات: البريد الإلكتروني، الهاتف، والدردشة المباشرة. كما نوفر قاعدة معرفية شاملة تحتوي على إرشادات وفيديوهات توضيحية.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section fade-in">
        <div class="container">
            <h2 class="mb-4">ابدأ في استخدام النظام اليوم</h2>
            <p class="mb-4">سجل جمعيتك الآن واستفد من جميع المميزات المتقدمة</p>
            <a href="register.php" class="btn btn-primary btn-lg mb-5" style="font-weight: bold; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 8px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">سجل الآن</a>

            <hr class="my-5">

            <!-- About System & Useful Links -->
            <div class="row mt-5">
                <div class="col-lg-6 mb-4">
                    <h3 class="mb-4">عن النظام</h3>
                    <div class="about-content">
                        <p class="mb-3">نظام إدارة جمعيتي هو حل متكامل يهدف إلى تسهيل وأتمتة العمليات الإدارية والمالية للجمعيات. يوفر النظام مجموعة شاملة من الأدوات والميزات التي تساعد في:</p>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                تنظيم وإدارة شؤون الأعضاء والمنخرطين
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                متابعة المعاملات المالية وإصدار التقارير
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                تنظيم الاجتماعات والفعاليات
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                إدارة المشاريع والأنشطة
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                حفظ وتنظيم المستندات والوثائق
                            </li>
                        </ul>
                        <p class="mt-3">نحن نسعى دائماً لتطوير النظام وإضافة ميزات جديدة تلبي احتياجات الجمعيات المتنوعة.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h3 class="mb-4">روابط مفيدة</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">معلومات النظام</h5>
                            <ul class="list-unstyled useful-links">
                                <li class="mb-2">
                                    <a href="user-guide.php"><i class="fas fa-angle-left me-2"></i>دليل المستخدم</a>
                                </li>
                                <li class="mb-2">
                                    <a href="#faq-section"><i class="fas fa-angle-left me-2"></i>الأسئلة الشائعة</a>
                                </li>
                                <li class="mb-2">
                                    <a href="privacy-policy.php"><i class="fas fa-angle-left me-2"></i>سياسة الخصوصية</a>
                                </li>
                                <li class="mb-2">
                                    <a href="terms.php"><i class="fas fa-angle-left me-2"></i>شروط الاستخدام</a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">روابط سريعة</h5>
                            <ul class="list-unstyled useful-links">
                                <li class="mb-2">
                                    <a href="register.php"><i class="fas fa-angle-left me-2"></i>تسجيل جمعية</a>
                                </li>
                                <li class="mb-2">
                                    <a href="login.php"><i class="fas fa-angle-left me-2"></i>تسجيل الدخول</a>
                                </li>
                                <li class="mb-2">
                                    <a href="contact.php"><i class="fas fa-angle-left me-2"></i>اتصل بنا</a>
                                </li>
                                <li class="mb-2">
                                    <a href="#"><i class="fas fa-angle-left me-2"></i>المدونة</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Fade-in animation
        const fadeInSections = document.querySelectorAll('.fade-in');

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        });

        fadeInSections.forEach(section => {
            observer.observe(section);
        });
    </script>
</body>
</html> 