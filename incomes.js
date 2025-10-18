/**
 * مكتبة جافاسكريبت للتعامل مع صفحة المداخيل وتصدير PDF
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
        
        // تحميل أنواع المداخيل
        loadIncomeTypes();
        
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
                    option.value = period.period_display;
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
 * تحميل أنواع المداخيل من قاعدة البيانات
 */
function loadIncomeTypes() {
    // إرسال طلب AJAX لجلب أنواع المداخيل
    $.ajax({
        url: 'get_income_types.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            const incomeTypeSelect = document.getElementById('pdfIncomeType');
            
            // الاحتفاظ بخيار "جميع أنواع المداخيل"
            incomeTypeSelect.innerHTML = '<option value="all" selected>جميع أنواع المداخيل</option>';
            
            // إضافة أنواع المداخيل إلى القائمة المنسدلة
            if (data && data.length > 0) {
                data.forEach(function(type) {
                    const option = document.createElement('option');
                    option.value = type.income_type;
                    option.textContent = type.income_type;
                    incomeTypeSelect.appendChild(option);
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في تحميل أنواع المداخيل:', error);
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