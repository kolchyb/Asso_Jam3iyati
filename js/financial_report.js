/**
 * ملف لإدارة وظائف التقرير المالي
 */

// دالة لإرسال نموذج التقرير
function submitReportForm(reportType) {
    // إضافة حقل خفي لنوع التقرير
    let form = document.getElementById('financialReportForm');
    
    // تحديد عنوان الطلب حسب نوع التقرير
    if (reportType === 'partial') {
        form.action = 'financial_report.php';
    } else if (reportType === 'detailed') {
        form.action = 'financial_report_detailed.php';
    }
    
    // التحقق من وجود حقل نوع التقرير
    let reportTypeInput = document.getElementById('reportTypeInput');
    if (!reportTypeInput) {
        // إنشاء حقل نوع التقرير إذا لم يكن موجودًا
        reportTypeInput = document.createElement('input');
        reportTypeInput.type = 'hidden';
        reportTypeInput.id = 'reportTypeInput';
        reportTypeInput.name = 'reportType';
        form.appendChild(reportTypeInput);
    }
    
    // تعيين قيمة نوع التقرير
    reportTypeInput.value = reportType;
    
    // التحقق من تعبئة الحقول المطلوبة
    if (validateReportForm()) {
        // تقديم النموذج
        form.target = '_blank'; // فتح التقرير في نافذة جديدة
        form.submit();
    }
}

// دالة للتحقق من صحة النموذج
function validateReportForm() {
    let electionPeriod = document.getElementById('electionPeriod');
    let startDate = document.getElementById('startDate');
    let endDate = document.getElementById('endDate');
    
    // التحقق من اختيار الفترة الانتدابية
    if (electionPeriod.value === '') {
        alert('يرجى اختيار الفترة الانتدابية');
        electionPeriod.focus();
        return false;
    }
    
    // التحقق من تاريخ البداية
    if (startDate.value === '') {
        alert('يرجى تحديد تاريخ البداية');
        startDate.focus();
        return false;
    }
    
    // التحقق من تاريخ النهاية
    if (endDate.value === '') {
        alert('يرجى تحديد تاريخ النهاية');
        endDate.focus();
        return false;
    }
    
    // التحقق من أن تاريخ البداية يسبق تاريخ النهاية
    if (new Date(startDate.value) > new Date(endDate.value)) {
        alert('يجب أن يكون تاريخ البداية قبل تاريخ النهاية');
        startDate.focus();
        return false;
    }
    
    return true;
}

// إضافة مستمعي الأحداث عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    // يمكن إضافة أي مستمعي أحداث إضافية هنا
}); 