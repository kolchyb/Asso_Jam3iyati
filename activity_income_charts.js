 // متغيرات للمخططات البيانية
let activityIncomeByTypeChart;
let activityIncomeByActivityChart;
let activityIncomePercentageChart;

// دالة تهيئة المخططات البيانية
function initializeActivityIncomeCharts() {
    // تهيئة مخطط نسبة مداخيل الأنشطة حسب الأنواع (مخطط دائري)
    const incomeByTypeCtx = document.getElementById('activityIncomeByTypeChart').getContext('2d');
    activityIncomeByTypeChart = new Chart(incomeByTypeCtx, {
        type: 'doughnut',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(201, 203, 207, 0.7)',
                    'rgba(94, 233, 133, 0.7)',
                    'rgba(242, 140, 40, 0.7)',
                    'rgba(166, 85, 215, 0.7)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(201, 203, 207, 1)',
                    'rgba(94, 233, 133, 1)',
                    'rgba(242, 140, 40, 1)',
                    'rgba(166, 85, 215, 1)'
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
                    position: 'right',
                    labels: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        },
                        padding: 15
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
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} درهم (${percentage}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'نسبة مداخيل الأنشطة حسب الأنواع',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            }
        }
    });

    // تهيئة مخطط مداخيل حسب اسم النشاط (مخطط أعمدة)
    const incomeByActivityCtx = document.getElementById('activityIncomeByActivityChart').getContext('2d');
    activityIncomeByActivityChart = new Chart(incomeByActivityCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'مبلغ المداخيل',
                data: [],
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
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
                            const value = parseFloat(context.raw).toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            return `المبلغ: ${value} درهم`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'مبلغ مداخيل حسب اسم النشاط',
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
                        text: 'اسم النشاط',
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

    // تهيئة مخطط نسبة كل نشاط من إجمالي مداخيل الأنشطة (مخطط دائري)
    const incomePercentageCtx = document.getElementById('activityIncomePercentageChart').getContext('2d');
    activityIncomePercentageChart = new Chart(incomePercentageCtx, {
        type: 'doughnut',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(201, 203, 207, 0.7)',
                    'rgba(94, 233, 133, 0.7)',
                    'rgba(242, 140, 40, 0.7)',
                    'rgba(166, 85, 215, 0.7)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(201, 203, 207, 1)',
                    'rgba(94, 233, 133, 1)',
                    'rgba(242, 140, 40, 1)',
                    'rgba(166, 85, 215, 1)'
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
                    position: 'right',
                    labels: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        },
                        padding: 15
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
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} درهم (${percentage}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'نسبة كل نشاط من إجمالي المداخيل',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            }
        }
    });

    // تحميل بيانات المخططات
    loadActivityIncomeChartsData();
}

// دالة لتحميل بيانات المخططات
function loadActivityIncomeChartsData() {
    // تحميل بيانات نسبة مداخيل الأنشطة حسب الأنواع
    $.ajax({
        url: 'activity_income_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getActivityIncomeByType'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateActivityIncomeByTypeChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات نسبة مداخيل الأنشطة حسب الأنواع:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لنسبة مداخيل الأنشطة حسب الأنواع:', error);
        }
    });

    // تحميل بيانات مداخيل حسب اسم النشاط
    $.ajax({
        url: 'activity_income_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getActivityIncomeByActivity'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateActivityIncomeByActivityChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات مداخيل حسب اسم النشاط:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لمداخيل حسب اسم النشاط:', error);
        }
    });

    // تحميل بيانات نسبة كل نشاط من إجمالي مداخيل الأنشطة
    $.ajax({
        url: 'activity_income_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getActivityIncomePercentage'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateActivityIncomePercentageChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات نسبة كل نشاط من إجمالي مداخيل الأنشطة:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لنسبة كل نشاط من إجمالي مداخيل الأنشطة:', error);
        }
    });
}

// دالة لتحديث مخطط نسبة مداخيل الأنشطة حسب الأنواع
function updateActivityIncomeByTypeChart(data) {
    if (!activityIncomeByTypeChart || !data || data.length === 0) return;

    const labels = data.map(item => item.income_type);
    const amounts = data.map(item => parseFloat(item.total_amount));

    activityIncomeByTypeChart.data.labels = labels;
    activityIncomeByTypeChart.data.datasets[0].data = amounts;
    activityIncomeByTypeChart.update();
}

// دالة لتحديث مخطط مداخيل حسب اسم النشاط
function updateActivityIncomeByActivityChart(data) {
    if (!activityIncomeByActivityChart || !data || data.length === 0) return;

    const labels = data.map(item => item.activity_name);
    const amounts = data.map(item => parseFloat(item.total_amount));

    activityIncomeByActivityChart.data.labels = labels;
    activityIncomeByActivityChart.data.datasets[0].data = amounts;
    activityIncomeByActivityChart.update();
}

// دالة لتحديث مخطط نسبة كل نشاط من إجمالي مداخيل الأنشطة
function updateActivityIncomePercentageChart(data) {
    if (!activityIncomePercentageChart || !data || data.length === 0) return;

    const labels = data.map(item => item.activity_name);
    const amounts = data.map(item => parseFloat(item.total_amount));

    activityIncomePercentageChart.data.labels = labels;
    activityIncomePercentageChart.data.datasets[0].data = amounts;
    activityIncomePercentageChart.update();
}

// متغير لتتبع حالة ظهور المخططات البيانية
let activityChartsVisible = true;

// دالة لتبديل حالة عرض/إخفاء المخططات البيانية
function toggleActivityIncomeStatisticsBody() {
    // عكس حالة الرؤية
    activityChartsVisible = !activityChartsVisible;
    
    // تطبيق التأثير الحركي للطي/الفتح
    $('#activityIncomeStatisticsBody').slideToggle(400);
    
    // تحديث أيقونة الزر فوراً
    if (activityChartsVisible) {
        // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
        $('#toggleActivityIncomeCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
        $('#toggleActivityIncomeCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // إضافة وظيفة طي وفتح قسم الإحصائيات
    $('#toggleActivityIncomeCharts').on('click', function(e) {
        e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
        toggleActivityIncomeStatisticsBody();
    });
    
    // عند النقر على الهيدر فقط (وليس على الزر)
    $('#activityIncomeStatisticsHeader').on('click', function(e) {
        // تأكد من أن النقر ليس على الزر نفسه
        if (!$(e.target).closest('#toggleActivityIncomeCharts').length) {
            toggleActivityIncomeStatisticsBody();
        }
    });
    
    // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل أو الحذف
    $('#saveIncome, #updateIncome').on('click', function() {
        // استدعاء دالة تحديث المخططات بعد النجاح في العملية
        setTimeout(function() {
            loadActivityIncomeChartsData();
        }, 1000);
    });

    // تحديث المخططات عند حذف مدخول
    $(document).on('click', '.delete-btn', function() {
        // سيتم تنفيذ هذا بعد تأكيد الحذف
        setTimeout(function() {
            loadActivityIncomeChartsData();
        }, 1000);
    });
    
    // تهيئة المخططات البيانية
    if (typeof Chart !== 'undefined') {
        initializeActivityIncomeCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        chartScript.onload = function() {
            initializeActivityIncomeCharts();
        };
    }
});