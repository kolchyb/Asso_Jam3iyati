 // متغيرات للمخططات البيانية
let expensesByTypeChart;
let expensesByActivityChart;
let activitiesPercentageChart;

// دالة تهيئة المخططات البيانية
function initializeExpensesCharts() {
    // تهيئة مخطط نسبة المصاريف حسب الأنواع (مخطط دائري)
    const expensesByTypeCtx = document.getElementById('expensesByTypeChart').getContext('2d');
    expensesByTypeChart = new Chart(expensesByTypeCtx, {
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
                    text: 'نسبة المصاريف حسب الأنواع',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            }
        }
    });

    // تهيئة مخطط المصاريف حسب الأنشطة (مخطط أعمدة)
    const expensesByActivityCtx = document.getElementById('expensesByActivityChart').getContext('2d');
    expensesByActivityChart = new Chart(expensesByActivityCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'مبلغ المصاريف',
                data: [],
                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                borderColor: 'rgba(75, 192, 192, 1)',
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
                            return `المبلغ: ${context.raw} درهم`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'مبلغ المصاريف حسب الأنشطة',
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
                        text: 'النشاط',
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

    // تهيئة مخطط نسبة مصاريف كل نشاط من إجمالي المصاريف (مخطط دائري)
    const activitiesPercentageCtx = document.getElementById('activitiesPercentageChart').getContext('2d');
    activitiesPercentageChart = new Chart(activitiesPercentageCtx, {
        type: 'pie',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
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
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 99, 132, 1)',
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
                            return `${label}: ${value.toFixed(2)}%`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'نسبة مصاريف كل نشاط من إجمالي المصاريف',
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
    loadExpensesChartsData();
}

// دالة لتحميل بيانات المخططات
function loadExpensesChartsData() {
    // تحميل بيانات نسبة المصاريف حسب الأنواع
    $.ajax({
        url: 'activity_expenses_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getExpensesByType'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateExpensesByTypeChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات نسبة المصاريف حسب الأنواع:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لنسبة المصاريف حسب الأنواع:', error);
        }
    });

    // تحميل بيانات المصاريف حسب الأنشطة
    $.ajax({
        url: 'activity_expenses_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getExpensesByActivity'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateExpensesByActivityChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات المصاريف حسب الأنشطة:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX للمصاريف حسب الأنشطة:', error);
        }
    });

    // تحميل بيانات نسبة مصاريف كل نشاط من إجمالي المصاريف
    $.ajax({
        url: 'activity_expenses_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getActivitiesExpensesPercentage'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateActivitiesPercentageChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات نسبة مصاريف كل نشاط:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لنسبة مصاريف كل نشاط:', error);
        }
    });
}

// دالة لتحديث مخطط نسبة المصاريف حسب الأنواع
function updateExpensesByTypeChart(data) {
    if (!expensesByTypeChart || !data || data.length === 0) return;

    const labels = data.map(item => item.expense_type);
    const amounts = data.map(item => parseFloat(item.total_amount));

    expensesByTypeChart.data.labels = labels;
    expensesByTypeChart.data.datasets[0].data = amounts;
    expensesByTypeChart.update();
}

// دالة لتحديث مخطط المصاريف حسب الأنشطة
function updateExpensesByActivityChart(data) {
    if (!expensesByActivityChart || !data || data.length === 0) return;

    const labels = data.map(item => item.activity_name);
    const amounts = data.map(item => parseFloat(item.total_amount));

    expensesByActivityChart.data.labels = labels;
    expensesByActivityChart.data.datasets[0].data = amounts;
    expensesByActivityChart.update();
}

// دالة لتحديث مخطط نسبة مصاريف كل نشاط من إجمالي المصاريف
function updateActivitiesPercentageChart(data) {
    if (!activitiesPercentageChart || !data || data.length === 0) return;

    const labels = data.map(item => item.activity_name);
    const percentages = data.map(item => parseFloat(item.percentage));

    activitiesPercentageChart.data.labels = labels;
    activitiesPercentageChart.data.datasets[0].data = percentages;
    activitiesPercentageChart.update();
}

// متغير لتتبع حالة ظهور المخططات البيانية
let expenseChartsVisible = true;

// دالة لتبديل حالة عرض/إخفاء المخططات البيانية
function toggleExpensesStatisticsBody() {
    // عكس حالة الرؤية
    expenseChartsVisible = !expenseChartsVisible;
    
    // تطبيق التأثير الحركي للطي/الفتح
    $('#expensesStatisticsBody').slideToggle(400);
    
    // تحديث أيقونة الزر فوراً
    if (expenseChartsVisible) {
        // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
        $('#toggleExpensesCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
        $('#toggleExpensesCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // إضافة وظيفة طي وفتح قسم الإحصائيات
    $('#toggleExpensesCharts').on('click', function(e) {
        e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
        toggleExpensesStatisticsBody();
    });
    
    // عند النقر على الهيدر فقط (وليس على الزر)
    $('#expensesStatisticsHeader').on('click', function(e) {
        // تأكد من أن النقر ليس على الزر نفسه
        if (!$(e.target).closest('#toggleExpensesCharts').length) {
            toggleExpensesStatisticsBody();
        }
    });
    
    // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل أو الحذف
    $('#saveNewExpense, #updateExpense').on('click', function() {
        // استدعاء دالة تحديث المخططات بعد النجاح في العملية
        setTimeout(function() {
            loadExpensesChartsData();
        }, 1000);
    });

    // تحديث المخططات عند حذف مصروف
    $(document).on('click', '.delete-btn', function() {
        // سيتم تنفيذ هذا بعد تأكيد الحذف
        setTimeout(function() {
            loadExpensesChartsData();
        }, 1000);
    });
    
    // تهيئة المخططات البيانية
    if (typeof Chart !== 'undefined') {
        initializeExpensesCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        chartScript.onload = function() {
            initializeExpensesCharts();
        };
    }
});