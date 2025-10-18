$(document).ready(function() {
    // تحميل المعلومات الأساسية عند تحميل الصفحة
    loadBasicInfo();
    
    // حدث النقر على زر حفظ المعلومات الأساسية
    $('#saveBasicInfo').click(function() {
        saveBasicInfo();
    });
    
    // حدث تحميل الملف للمعاينة
    $('#logo').change(function() {
        previewLogo(this);
    });
});

/**
 * دالة لتحميل المعلومات الأساسية
 */
function loadBasicInfo() {
    $.ajax({
        url: 'basic_info_handler.php',
        type: 'POST',
        data: {
            action: 'load'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // عرض البيانات في الصفحة
                displayBasicInfo(response.data);
                // تعبئة نموذج التعديل بالبيانات
                fillBasicInfoForm(response.data);
            } else if (response.status === 'not_found') {
                // عرض قيم افتراضية إذا لم تكن هناك بيانات
                displayBasicInfo(response.data);
            } else {
                // عرض رسالة الخطأ باستخدام SweetAlert2
                showErrorAlert(response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في تحميل البيانات:', error);
            showErrorAlert('حدث خطأ أثناء تحميل البيانات');
        }
    });
}

/**
 * دالة لعرض المعلومات الأساسية في الصفحة
 * 
 * @param {Object} data بيانات المعلومات الأساسية
 */
function displayBasicInfo(data) {
    // عرض شعار الجمعية
    $('#logoValue').html('<img src="' + data.logo + '" alt="شعار الجمعية" style="max-width: 150px; margin: 0 auto;">');
    
    // عرض بقية المعلومات
    $('#associationNameValue').text(data.association_name || 'غير محدد');
    $('#foundingDateValue').text(formatDate(data.founding_date) || 'غير محدد');
    $('#phoneValue').text(data.phone || 'غير محدد');
    $('#emailValue').text(data.email || 'غير محدد');
    $('#addressValue').text(data.address || 'غير محدد');
    $('#headquartersValue').text(data.headquarters || 'غير محدد');
    $('#websiteValue').text(data.website || 'غير محدد');
    
    // عرض روابط التواصل الاجتماعي
    let socialMediaHtml = '';
    if (data.facebook) {
        socialMediaHtml += '<a href="' + data.facebook + '" target="_blank" class="me-2"><i class="fab fa-facebook"></i></a>';
    }
    if (data.twitter) {
        socialMediaHtml += '<a href="' + data.twitter + '" target="_blank" class="me-2"><i class="fab fa-twitter"></i></a>';
    }
    if (data.instagram) {
        socialMediaHtml += '<a href="' + data.instagram + '" target="_blank" class="me-2"><i class="fab fa-instagram"></i></a>';
    }
    if (data.linkedin) {
        socialMediaHtml += '<a href="' + data.linkedin + '" target="_blank"><i class="fab fa-linkedin"></i></a>';
    }
    
    if (socialMediaHtml === '') {
        socialMediaHtml = 'غير محدد';
    }
    
    $('#socialMediaValue').html(socialMediaHtml);
}

/**
 * دالة لتعبئة نموذج تعديل المعلومات الأساسية
 * 
 * @param {Object} data بيانات المعلومات الأساسية
 */
function fillBasicInfoForm(data) {
    $('#associationName').val(data.association_name || '');
    $('#foundingDate').val(data.founding_date || '');
    $('#phone').val(data.phone || '');
    $('#email').val(data.email || '');
    $('#address').val(data.address || '');
    $('#headquarters').val(data.headquarters || '');
    $('#website').val(data.website || '');
    $('#facebook').val(data.facebook || '');
    $('#twitter').val(data.twitter || '');
    $('#instagram').val(data.instagram || '');
    $('#linkedin').val(data.linkedin || '');
}

/**
 * دالة لحفظ المعلومات الأساسية
 */
function saveBasicInfo() {
    // التحقق من صحة النموذج
    if (!validateBasicInfoForm()) {
        return;
    }
    
    // إظهار مؤشر التحميل
    Swal.fire({
        title: 'جاري الحفظ',
        text: 'يرجى الانتظار...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // إنشاء كائن FormData لإرسال الملفات والبيانات
    const formData = new FormData();
    formData.append('action', 'save');
    formData.append('association_name', $('#associationName').val());
    formData.append('founding_date', $('#foundingDate').val());
    formData.append('phone', $('#phone').val());
    formData.append('email', $('#email').val());
    formData.append('address', $('#address').val());
    formData.append('headquarters', $('#headquarters').val());
    formData.append('website', $('#website').val());
    formData.append('facebook', $('#facebook').val());
    formData.append('twitter', $('#twitter').val());
    formData.append('instagram', $('#instagram').val());
    formData.append('linkedin', $('#linkedin').val());
    
    // إضافة ملف الشعار إذا تم اختياره
    const logoInput = document.getElementById('logo');
    if (logoInput.files.length > 0) {
        formData.append('logo', logoInput.files[0]);
    }
    
    // إرسال البيانات إلى الخادم
    $.ajax({
        url: 'basic_info_handler.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إغلاق النافذة المنبثقة
                $('#editBasicInfoModal').modal('hide');
                
                // عرض رسالة نجاح باستخدام SweetAlert2
                showSuccessAlert(response.message);
                
                // إعادة تحميل الصفحة بالكامل
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            } else {
                // عرض رسالة الخطأ باستخدام SweetAlert2
                showErrorAlert(response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في حفظ البيانات:', error);
            showErrorAlert('حدث خطأ أثناء حفظ البيانات');
        }
    });
}

/**
 * دالة للتحقق من صحة نموذج المعلومات الأساسية
 * 
 * @returns {boolean} صحة النموذج
 */
function validateBasicInfoForm() {
    // التحقق من حقول مطلوبة
    const requiredFields = [
        { id: 'associationName', name: 'اسم الجمعية' },
        { id: 'foundingDate', name: 'تاريخ التأسيس' },
        { id: 'phone', name: 'الهاتف' },
        { id: 'email', name: 'البريد الإلكتروني' },
        { id: 'address', name: 'العنوان' },
        { id: 'headquarters', name: 'المقر' }
    ];
    
    let isValid = true;
    let errorMessage = '<ul class="text-right list-unstyled">';
    
    for (const field of requiredFields) {
        if (!$('#' + field.id).val().trim()) {
            errorMessage += '<li>- ' + field.name + '</li>';
            isValid = false;
        }
    }
    
    // التحقق من صحة البريد الإلكتروني
    const email = $('#email').val().trim();
    if (email && !isValidEmail(email)) {
        errorMessage += '<li>- البريد الإلكتروني غير صحيح</li>';
        isValid = false;
    }
    
    // التحقق من صحة رقم الهاتف
    const phone = $('#phone').val().trim();
    if (phone && !isValidPhone(phone)) {
        errorMessage += '<li>- رقم الهاتف غير صحيح</li>';
        isValid = false;
    }
    
    errorMessage += '</ul>';
    
    // عرض رسالة الخطأ إذا كان النموذج غير صحيح
    if (!isValid) {
        Swal.fire({
            icon: 'error',
            title: 'خطأ في البيانات',
            html: 'الرجاء ملء الحقول التالية:' + errorMessage,
            confirmButtonText: 'حسناً',
            confirmButtonColor: '#3085d6',
            timer: 5000
        });
    }
    
    return isValid;
}

/**
 * دالة للتحقق من صحة البريد الإلكتروني
 * 
 * @param {string} email البريد الإلكتروني
 * @returns {boolean} صحة البريد الإلكتروني
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * دالة للتحقق من صحة رقم الهاتف
 * 
 * @param {string} phone رقم الهاتف
 * @returns {boolean} صحة رقم الهاتف
 */
function isValidPhone(phone) {
    // تحقق بسيط للتأكد من أن رقم الهاتف يحتوي على أرقام فقط
    const phoneRegex = /^\d{10,14}$/;
    return phoneRegex.test(phone.replace(/[\s-]/g, ''));
}

/**
 * دالة لمعاينة صورة الشعار قبل الرفع
 * 
 * @param {HTMLInputElement} input عنصر إدخال الملف
 */
function previewLogo(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const previewHtml = '<img src="' + e.target.result + '" alt="معاينة الشعار" style="max-width: 150px; margin: 10px 0;">';
            
            // عرض المعاينة بعد حقل إدخال الملف
            $(input).next('.logo-preview').remove(); // إزالة المعاينة السابقة إن وجدت
            $(input).after('<div class="logo-preview">' + previewHtml + '</div>');
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

/**
 * دالة لتنسيق التاريخ
 * 
 * @param {string} dateString سلسلة التاريخ
 * @returns {string} التاريخ المنسق
 */
function formatDate(dateString) {
    if (!dateString) return '';
    
    const date = new Date(dateString);
    if (isNaN(date.getTime())) return dateString; // إرجاع السلسلة الأصلية إذا كان التاريخ غير صالح
    
    return date.toLocaleDateString('ar-MA');
}

/**
 * دالة لحذف المعلومات الأساسية
 * 
 * @param {number} id معرف السجل
 */
function deleteBasicInfo(id) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: 'هل أنت متأكد من أنك تريد حذف هذه المعلومات الأساسية؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، قم بالحذف!',
        cancelButtonText: 'إلغاء'
    }).then((result) => {
        if (result.isConfirmed) {
            // إظهار مؤشر التحميل
            Swal.fire({
                title: 'جاري الحذف',
                text: 'يرجى الانتظار...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: 'basic_info_handler.php',
                type: 'POST',
                data: {
                    action: 'delete',
                    id: id
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // عرض رسالة نجاح باستخدام SweetAlert2
                        showSuccessAlert(response.message);
                        
                        // إعادة تحميل الصفحة بالكامل
                        setTimeout(function() {
                            window.location.reload();
                        }, 1500);
                    } else {
                        // عرض رسالة الخطأ باستخدام SweetAlert2
                        showErrorAlert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('خطأ في حذف البيانات:', error);
                    showErrorAlert('حدث خطأ أثناء حذف البيانات');
                }
            });
        }
    });
}

/**
 * دالة لعرض رسالة نجاح باستخدام SweetAlert2
 * 
 * @param {string} message رسالة النجاح
 */
function showSuccessAlert(message) {
    Swal.fire({
        icon: 'success',
        title: 'تمت العملية بنجاح',
        text: message,
        confirmButtonText: 'حسناً',
        confirmButtonColor: '#28a745',
        timer: 3000
    });
}

/**
 * دالة لعرض رسالة خطأ باستخدام SweetAlert2
 * 
 * @param {string} message رسالة الخطأ
 */
function showErrorAlert(message) {
    Swal.fire({
        icon: 'error',
        title: 'خطأ!',
        text: message,
        confirmButtonText: 'حسناً',
        confirmButtonColor: '#dc3545',
        timer: 5000
    });
}

/**
 * دالة لعرض رسالة تحذير باستخدام SweetAlert2
 * 
 * @param {string} message رسالة التحذير
 */
function showWarningAlert(message) {
    Swal.fire({
        icon: 'warning',
        title: 'تحذير!',
        text: message,
        confirmButtonText: 'حسناً',
        confirmButtonColor: '#ffc107',
        timer: 4000
    });
} 