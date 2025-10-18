// متغيرات للمخططات البيانية
let meetingTypeChart;
let meetingCountByTypeChart;
let targetGroupChart;

// دالة تهيئة المخططات البيانية
function initializeMeetingDetailsCharts() {
    // تهيئة مخطط نسبة أنواع الاجتماعات (مخطط دائري)
    const meetingTypeCtx = document.getElementById('meetingTypeChart').getContext('2d');
    meetingTypeChart = new Chart(meetingTypeCtx, {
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
                            return `${label}: ${value} اجتماع (${percentage}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'نسبة أنواع الاجتماعات',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            }
        }
    });

    // تهيئة مخطط عدد الاجتماعات حسب النوع (مخطط أعمدة)
    const meetingCountByTypeCtx = document.getElementById('meetingCountByTypeChart').getContext('2d');
    meetingCountByTypeChart = new Chart(meetingCountByTypeCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'عدد الاجتماعات',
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
                            return `العدد: ${context.raw} اجتماع`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'عدد الاجتماعات حسب النوع',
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
                        stepSize: 1
                    },
                    title: {
                        display: true,
                        text: 'عدد الاجتماعات',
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
                        text: 'نوع الاجتماع',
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

    // تهيئة مخطط نسبة الفئات المستهدفة (مخطط دائري)
    const targetGroupCtx = document.getElementById('targetGroupChart').getContext('2d');
    targetGroupChart = new Chart(targetGroupCtx, {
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
                            return `${label}: ${value} اجتماع (${percentage}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'نسبة الفئات المستهدفة',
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
    loadMeetingDetailsChartsData();
}

// دالة لتحميل بيانات المخططات
function loadMeetingDetailsChartsData() {
    // تحميل بيانات نسبة أنواع الاجتماعات
    $.ajax({
        url: 'meetingsdetails_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getMeetingTypeStats'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateMeetingTypeChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات نسبة أنواع الاجتماعات:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لنسبة أنواع الاجتماعات:', error);
        }
    });

    // تحميل بيانات عدد الاجتماعات حسب النوع
    $.ajax({
        url: 'meetingsdetails_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getMeetingCountByType'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateMeetingCountByTypeChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد الاجتماعات حسب النوع:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد الاجتماعات حسب النوع:', error);
        }
    });

    // تحميل بيانات نسبة الفئات المستهدفة
    $.ajax({
        url: 'meetingsdetails_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getTargetGroupStats'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateTargetGroupChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات نسبة الفئات المستهدفة:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لنسبة الفئات المستهدفة:', error);
        }
    });
}

// دالة لتحديث مخطط نسبة أنواع الاجتماعات
function updateMeetingTypeChart(data) {
    if (!meetingTypeChart || !data || data.length === 0) return;

    const labels = data.map(item => item.meeting_type);
    const counts = data.map(item => parseInt(item.meeting_count));

    meetingTypeChart.data.labels = labels;
    meetingTypeChart.data.datasets[0].data = counts;
    meetingTypeChart.update();
}

// دالة لتحديث مخطط عدد الاجتماعات حسب النوع
function updateMeetingCountByTypeChart(data) {
    if (!meetingCountByTypeChart || !data || !data.labels || data.labels.length === 0) return;

    // تعيين أنواع الاجتماعات كمحور سيني
    meetingCountByTypeChart.data.labels = data.labels;

    // إنشاء مجموعة بيانات لعدد الاجتماعات
    meetingCountByTypeChart.data.datasets = [{
        label: 'عدد الاجتماعات',
        data: data.counts,
        backgroundColor: 'rgba(54, 162, 235, 0.7)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
    }];

    meetingCountByTypeChart.update();
}

// دالة لتحديث مخطط نسبة الفئات المستهدفة
function updateTargetGroupChart(data) {
    if (!targetGroupChart || !data || data.length === 0) return;

    const labels = data.map(item => item.target_group);
    const counts = data.map(item => parseInt(item.group_count));

    targetGroupChart.data.labels = labels;
    targetGroupChart.data.datasets[0].data = counts;
    targetGroupChart.update();
}

// متغير لتتبع حالة ظهور المخططات البيانية
let meetingDetailsChartsVisible = true;

// دالة لتبديل حالة عرض/إخفاء المخططات البيانية
function toggleMeetingDetailsStatisticsBody() {
    // عكس حالة الرؤية
    meetingDetailsChartsVisible = !meetingDetailsChartsVisible;
    
    // تطبيق التأثير الحركي للطي/الفتح
    $('#meetingDetailsStatisticsBody').slideToggle(400);
    
    // تحديث أيقونة الزر فوراً
    if (meetingDetailsChartsVisible) {
        // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
        $('#toggleMeetingDetailsCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
        $('#toggleMeetingDetailsCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // إضافة وظيفة طي وفتح قسم الإحصائيات
    $('#toggleMeetingDetailsCharts').on('click', function(e) {
        e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
        toggleMeetingDetailsStatisticsBody();
    });
    
    // عند النقر على الهيدر فقط (وليس على الزر)
    $('#meetingDetailsStatisticsHeader').on('click', function(e) {
        // تأكد من أن النقر ليس على الزر نفسه
        if (!$(e.target).closest('#toggleMeetingDetailsCharts').length) {
            toggleMeetingDetailsStatisticsBody();
        }
    });
    
    // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل
    $('#saveMeetingDetails, #updateMeetingDetails').on('click', function() {
        // استدعاء دالة تحديث المخططات بعد النجاح في العملية
        setTimeout(function() {
            loadMeetingDetailsChartsData();
        }, 1000);
    });

    // تحديث المخططات عند حذف تفاصيل اجتماع
    $(document).on('click', '.delete-btn', function() {
        // سيتم تنفيذ هذا بعد تأكيد الحذف
        setTimeout(function() {
            loadMeetingDetailsChartsData();
        }, 1000);
    });
    
    // تهيئة المخططات البيانية
    if (typeof Chart !== 'undefined') {
        initializeMeetingDetailsCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        chartScript.onload = function() {
            initializeMeetingDetailsCharts();
        };
    }
}); 