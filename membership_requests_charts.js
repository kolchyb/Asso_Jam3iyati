 // متغيرات للمخططات البيانية
let requestsByStatusChart;
let requestsByPeriodChart;

// دالة تهيئة المخططات البيانية
function initializeRequestsCharts() {
    // تهيئة مخطط عدد طلبات الانخراط حسب حالة الطلب (مخطط أعمدة)
    const requestsByStatusCtx = document.getElementById('requestsByStatusChart').getContext('2d');
    requestsByStatusChart = new Chart(requestsByStatusCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'عدد الطلبات',
                data: [],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.7)',    // مقبول - أخضر
                    'rgba(220, 53, 69, 0.7)',    // غير مقبول - أحمر
                    'rgba(255, 193, 7, 0.7)',    // مقيد - أصفر
                    'rgba(23, 162, 184, 0.7)'    // في طور المعالجة - أزرق فاتح
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(220, 53, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(23, 162, 184, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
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
                            return `عدد الطلبات: ${context.raw}`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'عدد طلبات الانخراط حسب حالة الطلب',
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
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: 'عدد الطلبات',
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
                        text: 'حالة الطلب',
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

    // تهيئة مخطط عدد طلبات الانخراط حسب الفترات الانتدابية (مخطط خطي)
    const requestsByPeriodCtx = document.getElementById('requestsByPeriodChart').getContext('2d');
    requestsByPeriodChart = new Chart(requestsByPeriodCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'عدد الطلبات',
                data: [],
                borderColor: 'rgba(0, 123, 255, 1)',
                backgroundColor: 'rgba(0, 123, 255, 0.2)',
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
                            return `عدد الطلبات: ${context.raw}`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'عدد طلبات الانخراط حسب الفترات الانتدابية',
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
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: 'عدد الطلبات',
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
                        text: 'الفترة الانتدابية',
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
    loadRequestsChartsData();
}

// دالة لتحميل بيانات المخططات
function loadRequestsChartsData() {
    // تحميل بيانات عدد طلبات الانخراط حسب حالة الطلب
    $.ajax({
        url: 'membership_requests_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getRequestsByStatus'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateRequestsByStatusChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد طلبات الانخراط حسب حالة الطلب:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد طلبات الانخراط حسب حالة الطلب:', error);
        }
    });

    // تحميل بيانات عدد طلبات الانخراط حسب الفترات الانتدابية
    $.ajax({
        url: 'membership_requests_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getRequestsByPeriod'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateRequestsByPeriodChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد طلبات الانخراط حسب الفترات الانتدابية:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد طلبات الانخراط حسب الفترات الانتدابية:', error);
        }
    });
}

// دالة لتحديث مخطط عدد طلبات الانخراط حسب حالة الطلب
function updateRequestsByStatusChart(data) {
    if (!requestsByStatusChart || !data || data.length === 0) return;

    const labels = data.map(item => item.request_status);
    const counts = data.map(item => parseInt(item.count));

    requestsByStatusChart.data.labels = labels;
    requestsByStatusChart.data.datasets[0].data = counts;
    requestsByStatusChart.update();
}

// دالة لتحديث مخطط عدد طلبات الانخراط حسب الفترات الانتدابية
function updateRequestsByPeriodChart(data) {
    if (!requestsByPeriodChart || !data || data.length === 0) return;

    const labels = data.map(item => item.period_name);
    const counts = data.map(item => parseInt(item.count));

    requestsByPeriodChart.data.labels = labels;
    requestsByPeriodChart.data.datasets[0].data = counts;
    requestsByPeriodChart.update();
}

// متغير لتتبع حالة ظهور المخططات البيانية
let requestsChartsVisible = true;

// دالة لتبديل حالة عرض/إخفاء المخططات البيانية
function toggleRequestsStatisticsBody() {
    // عكس حالة الرؤية
    requestsChartsVisible = !requestsChartsVisible;
    
    // تطبيق التأثير الحركي للطي/الفتح
    $('#requestsStatisticsBody').slideToggle(400);
    
    // تحديث أيقونة الزر فوراً
    if (requestsChartsVisible) {
        // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
        $('#toggleRequestsCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
        $('#toggleRequestsCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // إضافة وظيفة طي وفتح قسم الإحصائيات
    $('#toggleRequestsCharts').on('click', function(e) {
        e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
        toggleRequestsStatisticsBody();
    });
    
    // عند النقر على الهيدر فقط (وليس على الزر)
    $('#requestsStatisticsHeader').on('click', function(e) {
        // تأكد من أن النقر ليس على الزر نفسه
        if (!$(e.target).closest('#toggleRequestsCharts').length) {
            toggleRequestsStatisticsBody();
        }
    });
    
    // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل أو الحذف
    $('#saveNewRequest, #updateRequest').on('click', function() {
        // استدعاء دالة تحديث المخططات بعد النجاح في العملية
        setTimeout(function() {
            loadRequestsChartsData();
        }, 1000);
    });

    // تحديث المخططات عند حذف طلب
    $(document).on('click', '.delete-request-btn', function() {
        // سيتم تنفيذ هذا بعد تأكيد الحذف
        setTimeout(function() {
            loadRequestsChartsData();
        }, 1000);
    });
    
    // تهيئة المخططات البيانية
    if (typeof Chart !== 'undefined') {
        initializeRequestsCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        chartScript.onload = function() {
            initializeRequestsCharts();
        };
    }
});