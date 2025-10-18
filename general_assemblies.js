/**
 * ملف جافا سكريبت للتعامل مع الجموع العامة
 */

// عند اكتمال تحميل الصفحة
$(document).ready(function() {
    // تحميل بيانات الجموع العامة عند تحميل الصفحة
    loadGeneralAssemblies();
    
    // استدعاء وظيفة حفظ الجمع العام عند النقر على زر الحفظ
    $('#saveGeneralAssembly').click(function() {
        saveGeneralAssembly();
    });
    
    // استماع لحدث إخفاء النافذة المنبثقة لإعادة تعيين النموذج
    $('#editGeneralAssemblyModal').on('hidden.bs.modal', function() {
        resetGeneralAssemblyForm();
    });
});

/**
 * دالة لتحميل بيانات الجموع العامة من قاعدة البيانات
 */
function loadGeneralAssemblies() {
    $.ajax({
        url: 'general_handler.php',
        type: 'POST',
        data: {
            action: 'load'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                displayGeneralAssemblies(response.data);
            } else {
                // عرض رسالة خطأ إذا فشل تحميل البيانات
                showErrorAlert('فشل تحميل بيانات الجموع العامة: ' + response.message);
            }
        },
        error: function(xhr, status, error) {
            showErrorAlert('حدث خطأ أثناء الاتصال بالخادم: ' + error);
        }
    });
}

/**
 * دالة لعرض بيانات الجموع العامة في الجدول
 * 
 * @param {Array} assemblies قائمة الجموع العامة
 */
function displayGeneralAssemblies(assemblies) {
    const tableBody = $('#generalAssembliesTable tbody');
    tableBody.empty();
    
    if (assemblies.length === 0) {
        // إذا لم توجد بيانات، عرض رسالة
        tableBody.append('<tr><td colspan="5" class="text-center">لا توجد جموع عامة مسجلة</td></tr>');
        return;
    }
    
    // إضافة كل جمع عام إلى الجدول
    assemblies.forEach(function(assembly) {
        const row = `
            <tr>
                <td>${assembly.assembly_type}</td>
                <td>${formatDate(assembly.assembly_date)}</td>
                <td>${assembly.assembly_location}</td>
                <td>${assembly.assembly_subject}</td>
                <td>
                    <button class="btn btn-sm btn-primary edit-assembly" data-id="${assembly.id}">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger delete-assembly" data-id="${assembly.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tableBody.append(row);
    });
    
    // إضافة مستمعي الأحداث لأزرار التعديل والحذف
    $('.edit-assembly').click(function() {
        const assemblyId = $(this).data('id');
        loadGeneralAssemblyForEdit(assemblyId);
    });
    
    $('.delete-assembly').click(function() {
        const assemblyId = $(this).data('id');
        confirmDeleteGeneralAssembly(assemblyId);
    });
}

/**
 * دالة لتنسيق التاريخ بتنسيق مناسب للعرض
 * 
 * @param {string} dateString سلسلة التاريخ من قاعدة البيانات
 * @return {string} التاريخ بتنسيق dd/mm/yyyy
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    const day = date.getDate().toString().padStart(2, '0');
    const month = (date.getMonth() + 1).toString().padStart(2, '0');
    const year = date.getFullYear();
    return `${day}/${month}/${year}`;
}

/**
 * دالة لحفظ بيانات الجمع العام الجديد أو المعدل
 */
function saveGeneralAssembly() {
    // التحقق من صحة النموذج
    if (!validateGeneralAssemblyForm()) {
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
    
    // جمع بيانات النموذج
    const assemblyId = $('#generalAssemblyForm').data('assembly-id') || '';
    const data = {
        action: assemblyId ? 'update' : 'save',
        assembly_type: $('#assemblyType').val(),
        assembly_date: $('#assemblyDate').val(),
        assembly_location: $('#assemblyLocation').val(),
        assembly_subject: $('#assemblySubject').val()
    };
    
    // إضافة معرف الجمع العام إذا كنا نقوم بالتحديث
    if (assemblyId) {
        data.id = assemblyId;
    }
    
    // إرسال البيانات إلى الخادم
    $.ajax({
        url: 'general_handler.php',
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إغلاق النافذة المنبثقة وعرض رسالة نجاح
                $('#editGeneralAssemblyModal').modal('hide');
                showSuccessAlert(response.message);
                
                // إعادة تحميل الصفحة بالكامل
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            } else {
                // عرض رسالة خطأ
                showErrorAlert(response.message);
            }
        },
        error: function(xhr, status, error) {
            showErrorAlert('حدث خطأ أثناء الاتصال بالخادم: ' + error);
        }
    });
}

/**
 * دالة للتحقق من صحة بيانات نموذج الجمع العام
 * 
 * @return {boolean} صحيح إذا كانت البيانات صالحة، خطأ خلاف ذلك
 */
function validateGeneralAssemblyForm() {
    let errorMessages = [];
    
    // التحقق من إدخال جميع الحقول المطلوبة
    if (!$('#assemblyType').val()) {
        errorMessages.push('الرجاء اختيار نوع الجمع العام');
    }
    
    if (!$('#assemblyDate').val()) {
        errorMessages.push('الرجاء إدخال تاريخ الجمع العام');
    }
    
    if (!$('#assemblyLocation').val()) {
        errorMessages.push('الرجاء إدخال مكان الجمع العام');
    }
    
    if (!$('#assemblySubject').val()) {
        errorMessages.push('الرجاء إدخال موضوع الجمع العام');
    }
    
    if (errorMessages.length > 0) {
        let errorHtml = '<ul class="text-right list-unstyled">';
        errorMessages.forEach(message => {
            errorHtml += `<li>- ${message}</li>`;
        });
        errorHtml += '</ul>';
        
        Swal.fire({
            icon: 'warning',
            title: 'خطأ في البيانات',
            html: errorHtml,
            confirmButtonText: 'حسناً',
            confirmButtonColor: '#3085d6',
            timer: 5000
        });
        
        return false;
    }
    
    return true;
}

/**
 * دالة لتحميل بيانات جمع عام محدد للتعديل
 * 
 * @param {number} assemblyId معرف الجمع العام
 */
function loadGeneralAssemblyForEdit(assemblyId) {
    // عرض مؤشر التحميل
    Swal.fire({
        title: 'جاري التحميل',
        text: 'يرجى الانتظار...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: 'general_handler.php',
        type: 'POST',
        data: {
            action: 'get',
            id: assemblyId
        },
        dataType: 'json',
        success: function(response) {
            // إغلاق مؤشر التحميل
            Swal.close();
            
            if (response.status === 'success') {
                // ملء النموذج ببيانات الجمع العام
                const assembly = response.data;
                $('#assemblyType').val(assembly.assembly_type);
                $('#assemblyDate').val(assembly.assembly_date);
                $('#assemblyLocation').val(assembly.assembly_location);
                $('#assemblySubject').val(assembly.assembly_subject);
                
                // تعيين معرف الجمع العام في النموذج
                $('#generalAssemblyForm').data('assembly-id', assembly.id);
                
                // تغيير عنوان النافذة المنبثقة
                $('#editGeneralAssemblyModalLabel').text('تعديل بيانات الجمع العام');
                
                // فتح النافذة المنبثقة
                $('#editGeneralAssemblyModal').modal('show');
            } else {
                // عرض رسالة خطأ
                showErrorAlert(response.message);
            }
        },
        error: function(xhr, status, error) {
            showErrorAlert('حدث خطأ أثناء الاتصال بالخادم: ' + error);
        }
    });
}

/**
 * دالة لطلب تأكيد حذف جمع عام
 * 
 * @param {number} assemblyId معرف الجمع العام
 */
function confirmDeleteGeneralAssembly(assemblyId) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: 'هل أنت متأكد من رغبتك في حذف هذا الجمع العام؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'نعم، قم بالحذف!',
        cancelButtonText: 'إلغاء'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteGeneralAssembly(assemblyId);
        }
    });
}

/**
 * دالة لحذف جمع عام
 * 
 * @param {number} assemblyId معرف الجمع العام
 */
function deleteGeneralAssembly(assemblyId) {
    // عرض مؤشر التحميل
    Swal.fire({
        title: 'جاري الحذف',
        text: 'يرجى الانتظار...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: 'general_handler.php',
        type: 'POST',
        data: {
            action: 'delete',
            id: assemblyId
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // عرض رسالة نجاح وإعادة تحميل البيانات
                showSuccessAlert(response.message);
                
                // إعادة تحميل الصفحة بالكامل
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            } else {
                // عرض رسالة خطأ
                showErrorAlert(response.message);
            }
        },
        error: function(xhr, status, error) {
            showErrorAlert('حدث خطأ أثناء الاتصال بالخادم: ' + error);
        }
    });
}

/**
 * دالة لإعادة تعيين نموذج الجمع العام
 */
function resetGeneralAssemblyForm() {
    // إعادة تعيين حقول النموذج
    $('#generalAssemblyForm')[0].reset();
    
    // إزالة معرف الجمع العام من النموذج
    $('#generalAssemblyForm').removeData('assembly-id');
    
    // إعادة تعيين عنوان النافذة المنبثقة
    $('#editGeneralAssemblyModalLabel').text('إضافة جمع عام جديد');
}

/**
 * دالة لعرض رسالة نجاح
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
 * دالة لعرض رسالة خطأ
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
 * دالة لعرض رسالة تحذير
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