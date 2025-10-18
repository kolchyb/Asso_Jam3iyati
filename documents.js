/**
 * وثائق الجمعية
 * ملف جافاسكريبت للتعامل مع وظائف وثائق الجمعية
 */

$(document).ready(function() {
    // تحميل قائمة الوثائق عند تحميل الصفحة
    loadDocuments();
    
    // حدث النقر على زر حفظ وثيقة جديدة
    $('#saveDocument').on('click', function() {
        saveDocument();
    });
    
    // استدعاء دالة حذف الوثيقة عند النقر على زر الحذف
    $(document).on('click', '.delete-document', function() {
        const documentId = $(this).data('id');
        
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: 'هل أنت متأكد من حذف هذه الوثيقة؟',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'نعم، قم بالحذف!',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                deleteDocument(documentId);
            }
        });
    });
    
    // استدعاء دالة عرض الوثيقة عند النقر على زر العرض
    $(document).on('click', '.view-document', function() {
        const documentId = $(this).data('id');
        viewDocument(documentId);
    });
});

/**
 * تحميل قائمة وثائق الجمعية
 */
function loadDocuments() {
    $.ajax({
        url: 'documents_handler.php',
        type: 'POST',
        data: {
            action: 'getDocuments'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                displayDocuments(response.data);
            } else {
                showErrorAlert(response.message);
            }
        },
        error: function(xhr, status, error) {
            showErrorAlert('حدث خطأ أثناء تحميل الوثائق: ' + error);
        }
    });
}

/**
 * عرض قائمة الوثائق في الجدول
 * 
 * @param {Array} documents قائمة الوثائق
 */
function displayDocuments(documents) {
    const tableBody = $('#documentsTable tbody');
    tableBody.empty();
    
    if (documents.length === 0) {
        tableBody.append('<tr><td colspan="3" class="text-center">لا توجد وثائق</td></tr>');
        return;
    }
    
    documents.forEach(function(document) {
        // تنسيق تاريخ الإضافة
        const uploadDate = new Date(document.upload_date);
        const formattedDate = uploadDate.getFullYear() + '/' + 
                             padZero(uploadDate.getMonth() + 1) + '/' + 
                             padZero(uploadDate.getDate());
        
        // إنشاء صف جديد لكل وثيقة
        const row = $('<tr></tr>');
        
        // إضافة اسم الوثيقة
        row.append('<td>' + document.document_name + '</td>');
        
        // إضافة تاريخ الإضافة
        row.append('<td>' + formattedDate + '</td>');
        
        // إضافة أزرار الإجراءات
        const actionsCell = $('<td></td>');
        
        // زر عرض الوثيقة
        const viewButton = $('<button class="btn btn-sm btn-info view-document me-1"><i class="fas fa-eye"></i></button>');
        viewButton.attr('data-id', document.id);
        actionsCell.append(viewButton);
        
        // زر حذف الوثيقة
        const deleteButton = $('<button class="btn btn-sm btn-danger delete-document"><i class="fas fa-trash"></i></button>');
        deleteButton.attr('data-id', document.id);
        actionsCell.append(deleteButton);
        
        row.append(actionsCell);
        
        // إضافة الصف إلى الجدول
        tableBody.append(row);
    });
}

/**
 * حفظ وثيقة جديدة
 */
function saveDocument() {
    // التحقق من صحة النموذج
    const documentName = $('#documentName').val();
    const documentFile = $('#documentFile')[0].files[0];
    
    if (!documentName) {
        showWarningAlert('يرجى إدخال اسم الوثيقة');
        return;
    }
    
    if (!documentFile) {
        showWarningAlert('يرجى اختيار ملف الوثيقة');
        return;
    }
    
    // إظهار مؤشر التحميل
    Swal.fire({
        title: 'جاري رفع الوثيقة',
        text: 'يرجى الانتظار...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // إنشاء نموذج بيانات لإرسال الملف
    const formData = new FormData();
    formData.append('action', 'save');
    formData.append('document_name', documentName);
    formData.append('document_file', documentFile);
    
    $.ajax({
        url: 'documents_handler.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إغلاق النافذة المنبثقة
                $('#editDocumentsModal').modal('hide');
                
                // إعادة تعيين النموذج
                $('#documentsForm')[0].reset();
                
                // إظهار رسالة نجاح
                showSuccessAlert(response.message);
                
                // إعادة تحميل الصفحة بالكامل
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            } else {
                showErrorAlert(response.message);
            }
        },
        error: function(xhr, status, error) {
            showErrorAlert('حدث خطأ أثناء حفظ الوثيقة: ' + error);
        }
    });
}

/**
 * حذف وثيقة
 * 
 * @param {number} documentId معرف الوثيقة
 */
function deleteDocument(documentId) {
    // إظهار مؤشر التحميل
    Swal.fire({
        title: 'جاري حذف الوثيقة',
        text: 'يرجى الانتظار...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: 'documents_handler.php',
        type: 'POST',
        data: {
            action: 'delete',
            document_id: documentId
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                // إظهار رسالة نجاح
                showSuccessAlert(response.message);
                
                // إعادة تحميل الصفحة بالكامل
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            } else {
                showErrorAlert(response.message);
            }
        },
        error: function(xhr, status, error) {
            showErrorAlert('حدث خطأ أثناء حذف الوثيقة: ' + error);
        }
    });
}

/**
 * عرض الوثيقة
 * 
 * @param {number} documentId معرف الوثيقة
 */
function viewDocument(documentId) {
    // فتح الوثيقة في نافذة جديدة
    window.open('documents_handler.php?action=view&id=' + documentId, '_blank');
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

/**
 * إضافة صفر في بداية الرقم إذا كان أقل من 10
 * 
 * @param {number} number الرقم المراد تنسيقه
 * @return {string} الرقم بعد التنسيق
 */
function padZero(number) {
    return (number < 10) ? '0' + number : number;
} 