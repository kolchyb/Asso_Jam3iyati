// متغيرات للمخططات البيانية
let membersByStatusChart;
let feesByPeriodChart;
let membersByPeriodChart;

// دالة تهيئة المخططات البيانية
function initializeMemberCharts() {
    // تهيئة مخطط عدد المنخرطين حسب حالة الانخراط (مخطط أعمدة)
    const membersByStatusCtx = document.getElementById('membersByStatusChart').getContext('2d');
    membersByStatusChart = new Chart(membersByStatusCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'عدد المنخرطين',
                data: [],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.7)',  // نشط
                    'rgba(255, 99, 132, 0.7)',  // غير نشط
                    'rgba(255, 206, 86, 0.7)'   // في طور المعالجة
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 206, 86, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    callbacks: {
                        label: function(context) {
                            return `العدد: ${context.raw}`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'عدد المنخرطين حسب حالة الانخراط',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    title: {
                        display: true,
                        text: 'العدد',
                        font: {
                            family: 'Cairo',
                            size: 16,
                            weight: 'bold'
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    title: {
                        display: true,
                        text: 'حالة الانخراط',
                        font: {
                            family: 'Cairo',
                            size: 16,
                            weight: 'bold'
                        }
                    }
                }
            }
        }
    });

    // تهيئة مخطط مجموع الانخراطات حسب الفترات الانتدابية (مخطط خطي)
    const feesByPeriodCtx = document.getElementById('feesByPeriodChart').getContext('2d');
    feesByPeriodChart = new Chart(feesByPeriodCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'مجموع الانخراطات',
                data: [],
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderWidth: 3,
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    callbacks: {
                        label: function(context) {
                            return `المبلغ: ${context.raw} درهم`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'مجموع الانخراطات حسب الفترات الانتدابية',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    title: {
                        display: true,
                        text: 'المبلغ (درهم)',
                        font: {
                            family: 'Cairo',
                            size: 16,
                            weight: 'bold'
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    title: {
                        display: true,
                        text: 'الفترات الانتدابية',
                        font: {
                            family: 'Cairo',
                            size: 16,
                            weight: 'bold'
                        }
                    }
                }
            }
        }
    });

    // تهيئة مخطط عدد المنخرطين حسب الفترات الانتدابية (مخطط أعمدة)
    const membersByPeriodCtx = document.getElementById('membersByPeriodChart').getContext('2d');
    membersByPeriodChart = new Chart(membersByPeriodCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'عدد المنخرطين',
                data: [],
                backgroundColor: 'rgba(153, 102, 255, 0.7)',
                borderColor: 'rgba(153, 102, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    callbacks: {
                        label: function(context) {
                            return `العدد: ${context.raw}`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'عدد المنخرطين حسب الفترات الانتدابية',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    title: {
                        display: true,
                        text: 'العدد',
                        font: {
                            family: 'Cairo',
                            size: 16,
                            weight: 'bold'
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    },
                    title: {
                        display: true,
                        text: 'الفترات الانتدابية',
                        font: {
                            family: 'Cairo',
                            size: 16,
                            weight: 'bold'
                        }
                    }
                }
            }
        }
    });

    // تحميل بيانات المخططات
    loadMemberChartsData();
}

// دالة لتحميل بيانات المخططات
function loadMemberChartsData() {
    // تحميل بيانات عدد المنخرطين حسب حالة الانخراط
    $.ajax({
        url: 'member_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getMembersByStatus'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateMembersByStatusChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد المنخرطين حسب حالة الانخراط:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد المنخرطين حسب حالة الانخراط:', error);
        }
    });

    // تحميل بيانات مجموع الانخراطات حسب الفترات الانتدابية
    $.ajax({
        url: 'member_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getFeesByPeriod'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateFeesByPeriodChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات مجموع الانخراطات حسب الفترات الانتدابية:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لمجموع الانخراطات حسب الفترات الانتدابية:', error);
        }
    });

    // تحميل بيانات عدد المنخرطين حسب الفترات الانتدابية
    $.ajax({
        url: 'member_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getMembersByPeriod'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateMembersByPeriodChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد المنخرطين حسب الفترات الانتدابية:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد المنخرطين حسب الفترات الانتدابية:', error);
        }
    });
}

// دالة لتحديث مخطط عدد المنخرطين حسب حالة الانخراط
function updateMembersByStatusChart(data) {
    if (!membersByStatusChart || !data || data.length === 0) return;

    const labels = data.map(item => item.membership_status);
    const counts = data.map(item => parseInt(item.count));

    membersByStatusChart.data.labels = labels;
    membersByStatusChart.data.datasets[0].data = counts;
    membersByStatusChart.update();
}

// دالة لتحديث مخطط مجموع الانخراطات حسب الفترات الانتدابية
function updateFeesByPeriodChart(data) {
    if (!feesByPeriodChart || !data || !data.labels || data.labels.length === 0) return;

    // تعيين الفترات كمحور سيني
    feesByPeriodChart.data.labels = data.labels;

    // إنشاء مجموعة بيانات لمبالغ الانخراطات
    feesByPeriodChart.data.datasets = [{
        label: 'مجموع الانخراطات',
        data: data.amounts,
        borderColor: 'rgba(54, 162, 235, 1)',
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        borderWidth: 2,
        tension: 0.1,
        fill: true
    }];

    feesByPeriodChart.update();
}

// دالة لتحديث مخطط عدد المنخرطين حسب الفترات الانتدابية
function updateMembersByPeriodChart(data) {
    if (!membersByPeriodChart || !data || data.length === 0) return;

    const labels = data.map(item => item.period_display);
    const counts = data.map(item => parseInt(item.count));

    membersByPeriodChart.data.labels = labels;
    membersByPeriodChart.data.datasets[0].data = counts;
    membersByPeriodChart.update();
}

// متغير لتتبع حالة ظهور المخططات البيانية
let memberChartsVisible = true;

// دالة لتبديل حالة عرض/إخفاء المخططات البيانية
function toggleMemberStatisticsBody() {
    // عكس حالة الرؤية
    memberChartsVisible = !memberChartsVisible;
    
    // تطبيق التأثير الحركي للطي/الفتح
    $('#memberStatisticsBody').slideToggle(400);
    
    // تحديث أيقونة الزر فوراً
    if (memberChartsVisible) {
        // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
        $('#toggleMemberCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
        $('#toggleMemberCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // إضافة وظيفة طي وفتح قسم الإحصائيات
    $('#toggleMemberCharts').on('click', function(e) {
        e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
        toggleMemberStatisticsBody();
    });
    
    // عند النقر على الهيدر فقط (وليس على الزر)
    $('#memberStatisticsHeader').on('click', function(e) {
        // تأكد من أن النقر ليس على الزر نفسه
        if (!$(e.target).closest('#toggleMemberCharts').length) {
            toggleMemberStatisticsBody();
        }
    });
    
    // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل أو الحذف
    $('#saveNewMember, #updateMember').on('click', function() {
        // استدعاء دالة تحديث المخططات بعد النجاح في العملية
        setTimeout(function() {
            loadMemberChartsData();
        }, 1000);
    });

    // تحديث المخططات عند حذف منخرط
    $(document).on('click', '.delete-btn', function() {
        // سيتم تنفيذ هذا بعد تأكيد الحذف
        setTimeout(function() {
            loadMemberChartsData();
        }, 1000);
    });
    
    // تهيئة المخططات البيانية
    if (typeof Chart !== 'undefined') {
        initializeMemberCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        chartScript.onload = function() {
            initializeMemberCharts();
        };
    }
});

// عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    // تحميل الفترات الانتدابية في نافذة تحميل PDF المنبثقة
    loadElectionPeriods();
    
    // إضافة وظيفة لزر تحميل PDF
    const generatePdfBtn = document.getElementById('generatePdf');
    if (generatePdfBtn) {
        generatePdfBtn.addEventListener('click', function() {
            document.getElementById('pdfExportForm').submit();
        });
    }
    
    // التحقق من تواريخ فلترة المنخرطين
    const startDateInput = document.getElementById('pdfStartDate');
    const endDateInput = document.getElementById('pdfEndDate');
    
    if (startDateInput && endDateInput) {
        startDateInput.addEventListener('change', function() {
            if (endDateInput.value && new Date(startDateInput.value) > new Date(endDateInput.value)) {
                alert('تاريخ البداية يجب أن يكون قبل تاريخ النهاية');
                startDateInput.value = '';
            }
        });
        
        endDateInput.addEventListener('change', function() {
            if (startDateInput.value && new Date(endDateInput.value) < new Date(startDateInput.value)) {
                alert('تاريخ النهاية يجب أن يكون بعد تاريخ البداية');
                endDateInput.value = '';
            }
        });
    }
});

// تحميل الفترات الانتدابية من قاعدة البيانات
function loadElectionPeriods() {
    // استدعاء Ajax لتحميل الفترات الانتدابية
    fetch('ajax/get_election_periods.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.periods) {
                const periodSelect = document.getElementById('pdfElectionPeriod');
                
                if (periodSelect) {
                    // الحفاظ على الخيار الافتراضي
                    const defaultOption = periodSelect.querySelector('option[value="all"]');
                    
                    // مسح الخيارات الأخرى
                    periodSelect.innerHTML = '';
                    
                    // إعادة إضافة الخيار الافتراضي
                    if (defaultOption) {
                        periodSelect.appendChild(defaultOption);
                    } else {
                        const allOption = document.createElement('option');
                        allOption.value = 'all';
                        allOption.textContent = 'جميع الفترات الانتدابية';
                        allOption.selected = true;
                        periodSelect.appendChild(allOption);
                    }
                    
                    // إضافة الفترات الانتدابية
                    data.periods.forEach(period => {
                        const option = document.createElement('option');
                        option.value = period.period_display;
                        option.textContent = period.period_display;
                        periodSelect.appendChild(option);
                    });
                }
            } else {
                console.error('خطأ في تحميل الفترات الانتدابية:', data.message || 'خطأ غير معروف');
            }
        })
        .catch(error => {
            console.error('خطأ في استدعاء Ajax:', error);
        });
}