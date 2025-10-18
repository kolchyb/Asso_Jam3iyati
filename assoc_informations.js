// وظيفة تنفذ عند اكتمال تحميل المستند
$(document).ready(function() {
    // تحميل بيانات الجمعية عند تحميل الصفحة
    loadAssociationInfo();
    
    // تعيين معالج النقر على زر حفظ معلومات الجمعية
    $('#saveAssociationInfo').on('click', function() {
        saveAssociationInfo();
    });
    
    // تعيين معالج النقر على زر تنزيل PDF
    $('#downloadPDF').on('click', function() {
        generatePDF();
    });
});

/**
 * دالة لتحميل معلومات الجمعية من الخادم
 */
function loadAssociationInfo() {
    $.ajax({
        url: 'assoc_info_handler.php',
        type: 'POST',
        dataType: 'json',
        data: {
            action: 'load'
        },
        success: function(response) {
            if (response.status === 'success' || response.status === 'not_found') {
                populateAssociationInfo(response.data);
            } else {
                showErrorAlert(response.message || 'حدث خطأ أثناء تحميل المعلومات');
            }
        },
        error: function() {
            showErrorAlert('حدث خطأ في الاتصال بالخادم');
        }
    });
}

/**
 * دالة لملء نموذج معلومات الجمعية بالبيانات المستلمة
 * 
 * @param {Object} data - بيانات الجمعية
 */
function populateAssociationInfo(data) {
    // تعبئة حقول العرض
    $('#associationTypeValue').text(data.association_type || 'غير محدد');
    $('#publicBenefitValue').text(data.public_benefit || 'لا');
    $('#nationalCampingValue').text(data.national_camping || 'لا');
    
    // تنسيق التاريخ إذا كان موجودًا
    if (data.last_general_assembly) {
        const date = new Date(data.last_general_assembly);
        const formattedDate = date.toLocaleDateString('ar-MA');
        $('#lastGeneralAssemblyValue').text(formattedDate);
    } else {
        $('#lastGeneralAssemblyValue').text('غير محدد');
    }
    
    $('#officeValidityValue').text(data.office_validity || 'غير محدد');
    $('#ribValue').text(data.bank_account || 'غير محدد');
    $('#cnssValue').text(data.cnss_number || 'غير محدد');
    $('#taxIdValue').text(data.tax_id || 'غير محدد');
    
    // تعبئة معلومات الاعتماد
    if (data.approval_number) {
        $('#approvalNumberDisplay').text(data.approval_number);
    } else {
        $('#approvalNumberDisplay').text('غير محدد');
    }
    
    if (data.approval_date) {
        const approvalDate = new Date(data.approval_date);
        const formattedApprovalDate = approvalDate.toLocaleDateString('ar-MA');
        $('#approvalDateDisplay').text(formattedApprovalDate);
    } else {
        $('#approvalDateDisplay').text('غير محدد');
    }
    
    // تعبئة حقول النموذج للتعديل
    $('#associationType').val(data.association_type || 'جمعية تنموية');
    $('#publicBenefit').val(data.public_benefit || 'لا');
    $('#nationalCamping').val(data.national_camping || 'لا');
    $('#lastGeneralAssembly').val(data.last_general_assembly || '');
    $('#officeValidity').val(data.office_validity || '');
    $('#rib').val(data.bank_account || '');
    $('#cnss').val(data.cnss_number || '');
    $('#taxId').val(data.tax_id || '');
    
    // تعبئة حقول نموذج التعديل للرقم والتاريخ بشكل صحيح
    $('input#approvalNumber').val(data.approval_number || '');
    $('input#approvalDate').val(data.approval_date || '');
}

/**
 * دالة لحفظ معلومات الجمعية إلى الخادم
 */
function saveAssociationInfo() {
    // التحقق من صحة الحقول
    if (!validateAssociationInfoForm()) {
        return;
    }
    
    // عرض مؤشر التحميل
    Swal.fire({
        title: 'جاري الحفظ',
        text: 'يرجى الانتظار...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // جمع البيانات من النموذج
    const formData = {
        action: 'save',
        association_type: $('#associationType').val(),
        public_benefit: $('#publicBenefit').val(),
        national_camping: $('#nationalCamping').val(),
        last_general_assembly: $('#lastGeneralAssembly').val(),
        office_validity: $('#officeValidity').val(),
        bank_account: $('#rib').val(),
        cnss_number: $('#cnss').val(),
        tax_id: $('#taxId').val(),
        approval_number: $('input#approvalNumber').val(),
        approval_date: $('input#approvalDate').val()
    };
    
    // إرسال البيانات إلى الخادم
    $.ajax({
        url: 'assoc_info_handler.php',
        type: 'POST',
        dataType: 'json',
        data: formData,
        success: function(response) {
            if (response.status === 'success') {
                // إغلاق النافذة المنبثقة وتحديث البيانات المعروضة
                $('#editAssociationInfoModal').modal('hide');
                showSuccessAlert(response.message || 'تم حفظ المعلومات بنجاح');
                
                // إعادة تحميل الصفحة بالكامل
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            } else {
                showErrorAlert(response.message || 'حدث خطأ أثناء حفظ المعلومات');
            }
        },
        error: function() {
            showErrorAlert('حدث خطأ في الاتصال بالخادم');
        }
    });
}

/**
 * دالة للتحقق من صحة نموذج معلومات الجمعية
 * 
 * @returns {boolean} - نتيجة التحقق
 */
function validateAssociationInfoForm() {
    let isValid = true;
    const form = document.getElementById('associationInfoForm');
    let errorMessage = '<ul class="text-right list-unstyled">';
    
    // تحقق من الحقول المطلوبة
    Array.from(form.elements).forEach(function(element) {
        if (element.hasAttribute('required') && element.value.trim() === '') {
            element.classList.add('is-invalid');
            if (element.id) {
                const label = $('label[for="' + element.id + '"]').text();
                errorMessage += '<li>- ' + label + '</li>';
            }
            isValid = false;
        } else {
            element.classList.remove('is-invalid');
        }
    });
    
    // تحقق من صحة رقم الحساب البنكي
    const rib = $('#rib').val().trim();
    if (rib && rib.length !== 24) {
        $('#rib').addClass('is-invalid');
        errorMessage += '<li>- رقم الحساب البنكي يجب أن يتكون من 24 رقماً</li>';
        isValid = false;
    }
    
    errorMessage += '</ul>';
    
    if (!isValid) {
        Swal.fire({
            icon: 'warning',
            title: 'خطأ في البيانات',
            html: 'يرجى ملء جميع الحقول المطلوبة بشكل صحيح:' + errorMessage,
            confirmButtonText: 'حسناً',
            confirmButtonColor: '#3085d6',
            timer: 5000
        });
    }
    
    return isValid;
}

/**
 * دالة لإنشاء وتنزيل ملف PDF
 */
function generatePDF() {
    // فتح صفحة PDF في نافذة جديدة
    window.open('association_informations_pdf.php', '_blank');
}

/**
 * دالة لعرض رسالة نجاح
 * 
 * @param {string} message - نص الرسالة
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
 * دالة لعرض رسالة خطأ
 * 
 * @param {string} message - نص الرسالة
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
 * دالة لعرض رسالة تحذير
 * 
 * @param {string} message - نص الرسالة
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

/**
 * دالة لعرض رسالة معلومات
 * 
 * @param {string} message - نص الرسالة
 */
function showInfoAlert(message) {
    Swal.fire({
        icon: 'info',
        title: 'معلومات',
        text: message,
        confirmButtonText: 'حسناً',
        confirmButtonColor: '#17a2b8',
        timer: 4000
    });
} 