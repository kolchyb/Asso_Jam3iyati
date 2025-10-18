/**
 * مكتبة جافاسكريبت للتعامل مع صفحة المصاريف وتصدير PDF
 */
document.addEventListener('DOMContentLoaded', function() {
    // تهيئة النافذة المنبثقة لتصدير PDF
    initPDFExportModal();
    
    // معالجة زر تصدير PDF
    const generatePdfBtn = document.getElementById('generatePdf');
    if (generatePdfBtn) {
        generatePdfBtn.addEventListener('click', function() {
            document.getElementById('pdfExportForm').submit();
        });
    }
});

/**
 * تهيئة النافذة المنبثقة لتصدير PDF
 */
function initPDFExportModal() {
    // جلب الفترات الانتدابية من قاعدة البيانات عند فتح النافذة المنبثقة
    $('#pdfExportModal').on('show.bs.modal', function() {
        // تحميل الفترات الانتدابية
        loadElectionPeriods();
        
        // تحميل أنواع المصاريف
        loadExpenseTypes();
        
        // تعيين التواريخ الافتراضية (اليوم والشهر الماضي)
        const today = new Date();
        const lastMonth = new Date();
        lastMonth.setMonth(lastMonth.getMonth() - 1);
        
        // تنسيق التواريخ بتنسيق YYYY-MM-DD
        document.getElementById('pdfEndDate').value = formatDate(today);
        document.getElementById('pdfStartDate').value = formatDate(lastMonth);
    });
}

/**
 * تحميل الفترات الانتدابية من قاعدة البيانات
 */
function loadElectionPeriods() {
    // إرسال طلب AJAX لجلب الفترات الانتدابية
    $.ajax({
        url: 'get_election_periods.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            const electionPeriodSelect = document.getElementById('pdfElectionPeriod');
            
            // مسح القائمة الحالية
            electionPeriodSelect.innerHTML = '<option value="" selected disabled>-- اختر الفترة الانتدابية --</option>';
            
            // إضافة الفترات الانتدابية إلى القائمة المنسدلة
            if (data && data.length > 0) {
                data.forEach(function(period) {
                    const option = document.createElement('option');
                    option.value = period.id;
                    option.textContent = period.period_display;
                    electionPeriodSelect.appendChild(option);
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في تحميل الفترات الانتدابية:', error);
        }
    });
}

/**
 * تحميل أنواع المصاريف من قاعدة البيانات
 */
function loadExpenseTypes() {
    // إرسال طلب AJAX لجلب أنواع المصاريف
    $.ajax({
        url: 'get_expense_types.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            const expenseTypeSelect = document.getElementById('pdfExpenseType');
            
            // الاحتفاظ بخيار "جميع أنواع المصاريف"
            expenseTypeSelect.innerHTML = '<option value="all" selected>جميع أنواع المصاريف</option>';
            
            // إضافة أنواع المصاريف إلى القائمة المنسدلة
            if (data && data.length > 0) {
                data.forEach(function(type) {
                    const option = document.createElement('option');
                    option.value = type.expense_type;
                    option.textContent = type.expense_type;
                    expenseTypeSelect.appendChild(option);
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في تحميل أنواع المصاريف:', error);
        }
    });
}

/**
 * تنسيق التاريخ بتنسيق YYYY-MM-DD
 */
function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
} 