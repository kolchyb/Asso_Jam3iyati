/**
 * ملف جافاسكريبت للتعامل مع أهداف وتقديم الجمعية
 */
$(document).ready(function() {
    // تحميل بيانات الجمعية عند تحميل الصفحة
    loadObjectifsData();
    
    // إضافة مستمع حدث لزر حفظ أهداف ورؤية الجمعية
    $('#saveVisionObjectives').on('click', function() {
        saveVisionObjectives();
    });
});

/**
 * دالة لتحميل بيانات أهداف وتقديم الجمعية
 */
function loadObjectifsData() {
    $.ajax({
        url: 'objectifs_handler.php',
        type: 'POST',
        data: {
            action: 'load'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success' || response.status === 'not_found') {
                // عرض البيانات في النموذج
                $('#associationIntro').val(response.data.introduction);
                $('#associationObjectives').val(response.data.objectives);
                
                // عرض البيانات في القسم الرئيسي
                $('#introValue').text(response.data.introduction);
                $('#objectivesValue').html(formatObjectives(response.data.objectives));
            } else {
                // عرض رسالة خطأ
                showErrorAlert(response.message || 'حدث خطأ أثناء تحميل البيانات');
            }
        },
        error: function(xhr, status, error) {
            // عرض رسالة خطأ
            showErrorAlert('حدث خطأ أثناء الاتصال بالخادم');
            console.error(error);
        }
    });
}

/**
 * دالة لحفظ أهداف ورؤية الجمعية
 */
function saveVisionObjectives() {
    // التحقق من صحة النموذج
    const form = document.getElementById('visionObjectivesForm');
    if (!form.checkValidity()) {
        form.reportValidity();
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
    
    // جمع البيانات
    const introduction = $('#associationIntro').val();
    const objectives = $('#associationObjectives').val();
    
    // إرسال البيانات إلى الخادم
    $.ajax({
        url: 'objectifs_handler.php',
        type: 'POST',
        data: {
            action: 'save',
            introduction: introduction,
            objectives: objectives
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إغلاق النافذة المنبثقة
                $('#editVisionObjectivesModal').modal('hide');
                
                // عرض رسالة نجاح
                showSuccessAlert(response.message || 'تم حفظ أهداف وتقديم الجمعية بنجاح');
                
                // إعادة تحميل الصفحة بالكامل
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            } else {
                // عرض رسالة خطأ
                showErrorAlert(response.message || 'حدث خطأ أثناء حفظ البيانات');
            }
        },
        error: function(xhr, status, error) {
            // عرض رسالة خطأ
            showErrorAlert('حدث خطأ أثناء الاتصال بالخادم');
            console.error(error);
        }
    });
}

/**
 * دالة لتنسيق أهداف الجمعية
 * @param {string} objectives نص الأهداف مفصولة بعلامة "/"
 * @returns {string} الأهداف كقائمة HTML
 */
function formatObjectives(objectives) {
    if (!objectives) return '';
    
    // تقسيم الأهداف بناء على علامة "/"
    const objectivesArray = objectives.split('/').map(item => item.trim()).filter(item => item !== '');
    
    // إرجاع الأهداف كقائمة HTML
    if (objectivesArray.length === 0) {
        return objectives;
    } else {
        return objectivesArray.join(' / ');
    }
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