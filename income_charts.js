// متغيرات للمخططات البيانية
let incomesByTypeChart;
let incomesByMonthChart;
let incomesByAccountChart;

// دالة تهيئة المخططات البيانية
function initializeIncomeCharts() {
    // تهيئة مخطط نسبة المداخيل حسب الأنواع (مخطط دائري)
    const incomesByTypeCtx = document.getElementById('incomesByTypeChart').getContext('2d');
    incomesByTypeChart = new Chart(incomesByTypeCtx, {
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
                    text: 'نسبة المداخيل حسب الأنواع',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            }
        }
    });

    // تهيئة مخطط المداخيل حسب الأشهر (مخطط خطي)
    const incomesByMonthCtx = document.getElementById('incomesByMonthChart').getContext('2d');
    incomesByMonthChart = new Chart(incomesByMonthCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'مبلغ المداخيل',
                data: [],
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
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
                    text: 'مبلغ المداخيل حسب الأشهر',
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
                        text: 'الأشهر',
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

    // تهيئة مخطط مبلغ المداخيل حسب نوع الحساب (مخطط أعمدة)
    const incomesByAccountCtx = document.getElementById('incomesByAccountChart').getContext('2d');
    incomesByAccountChart = new Chart(incomesByAccountCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'مبلغ المداخيل',
                data: [],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',  // لون للحساب البنكي
                    'rgba(153, 102, 255, 0.7)'   // لون لصندوق الجمعية
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(153, 102, 255, 1)'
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
                    text: 'مبلغ المداخيل حسب نوع الحساب',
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
                        },
                        callback: function(value) {
                            return value.toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) + ' درهم';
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
                        text: 'نوع الحساب',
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
    loadIncomeChartsData();
}

// دالة لتحميل بيانات المخططات
function loadIncomeChartsData() {
    // تحميل بيانات نسبة المداخيل حسب الأنواع
    $.ajax({
        url: 'income_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getIncomesByType'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateIncomesByTypeChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات نسبة المداخيل حسب الأنواع:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لنسبة المداخيل حسب الأنواع:', error);
        }
    });

    // تحميل بيانات المداخيل حسب الأشهر
    $.ajax({
        url: 'income_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getIncomesByMonth'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateIncomesByMonthChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات المداخيل حسب الأشهر:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX للمداخيل حسب الأشهر:', error);
        }
    });

    // تحميل بيانات مبلغ المداخيل حسب نوع الحساب
    $.ajax({
        url: 'income_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getIncomesByAccount'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateIncomesByAccountChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات المداخيل حسب نوع الحساب:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX للمداخيل حسب نوع الحساب:', error);
        }
    });
}

// دالة لتحديث مخطط نسبة المداخيل حسب الأنواع
function updateIncomesByTypeChart(data) {
    if (!incomesByTypeChart || !data || data.length === 0) return;

    const labels = data.map(item => item.income_type);
    const amounts = data.map(item => parseFloat(item.total_amount));

    incomesByTypeChart.data.labels = labels;
    incomesByTypeChart.data.datasets[0].data = amounts;
    incomesByTypeChart.update();
}

// دالة لتحديث مخطط المداخيل حسب الأشهر
function updateIncomesByMonthChart(data) {
    if (!incomesByMonthChart || !data || !data.labels || data.labels.length === 0) return;

    // تحويل أسماء الأشهر الإنجليزية إلى العربية
    const arabicMonthLabels = data.labels.map(function(monthLabel) {
        // تقسيم نص الشهر إلى اسم الشهر والسنة
        let parts = monthLabel.split(' ');
        let month = parts[0]; // اسم الشهر بالإنجليزية
        let year = parts[1]; // السنة
        
        // ترجمة أسماء الأشهر الإنجليزية إلى العربية
        const monthsMap = {
            'January': 'يناير',
            'February': 'فبراير',
            'March': 'مارس',
            'April': 'أبريل',
            'May': 'مايو',
            'June': 'يونيو',
            'July': 'يوليو',
            'August': 'أغسطس',
            'September': 'سبتمبر',
            'October': 'أكتوبر',
            'November': 'نوفمبر',
            'December': 'ديسمبر'
        };
        
        // استخدام الترجمة العربية إذا كانت متاحة، وإلا الإبقاء على الاسم الإنجليزي
        let arabicMonth = monthsMap[month] || month;
        
        // إعادة الشهر باللغة العربية مع السنة
        return arabicMonth + ' ' + year;
    });
    
    // تعيين الأشهر المترجمة كمحور سيني
    incomesByMonthChart.data.labels = arabicMonthLabels;

    // إنشاء مجموعة بيانات لمبالغ المداخيل
    incomesByMonthChart.data.datasets = [{
        label: 'مبلغ المداخيل',
        data: data.amounts,
        borderColor: 'rgba(75, 192, 192, 1)',
        backgroundColor: 'rgba(75, 192, 192, 0.2)',
        borderWidth: 2,
        tension: 0.1,
        fill: true
    }];

    incomesByMonthChart.update();
}

// دالة لتحديث مخطط مبلغ المداخيل حسب نوع الحساب
function updateIncomesByAccountChart(data) {
    if (!incomesByAccountChart || !data || data.length === 0) return;

    const labels = data.map(item => item.account);
    const amounts = data.map(item => parseFloat(item.total_amount));

    incomesByAccountChart.data.labels = labels;
    incomesByAccountChart.data.datasets[0].data = amounts;
    incomesByAccountChart.update();
}

// متغير لتتبع حالة ظهور المخططات البيانية
let chartsVisible = true;

// دالة لتبديل حالة عرض/إخفاء المخططات البيانية
function toggleIncomeStatisticsBody() {
    // عكس حالة الرؤية
    chartsVisible = !chartsVisible;
    
    // تطبيق التأثير الحركي للطي/الفتح
    $('#incomeStatisticsBody').slideToggle(400);
    
    // تحديث أيقونة الزر فوراً
    if (chartsVisible) {
        // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
        $('#toggleIncomeCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
        $('#toggleIncomeCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // إضافة وظيفة طي وفتح قسم الإحصائيات
    $('#toggleIncomeCharts').on('click', function(e) {
        e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
        toggleIncomeStatisticsBody();
    });
    
    // عند النقر على الهيدر فقط (وليس على الزر)
    $('#incomeStatisticsHeader').on('click', function(e) {
        // تأكد من أن النقر ليس على الزر نفسه
        if (!$(e.target).closest('#toggleIncomeCharts').length) {
            toggleIncomeStatisticsBody();
        }
    });
    
    // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل أو الحذف
    $('#saveNewIncome, #updateIncome').on('click', function() {
        // استدعاء دالة تحديث المخططات بعد النجاح في العملية
        setTimeout(function() {
            loadIncomeChartsData();
        }, 1000);
    });

    // تحديث المخططات عند حذف مدخول
    $(document).on('click', '.delete-btn', function() {
        // سيتم تنفيذ هذا بعد تأكيد الحذف
        setTimeout(function() {
            loadIncomeChartsData();
        }, 1000);
    });
    
    // تهيئة المخططات البيانية
    if (typeof Chart !== 'undefined') {
        initializeIncomeCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        chartScript.onload = function() {
            initializeIncomeCharts();
        };
    }
}); 