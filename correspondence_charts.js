// متغيرات للمخططات البيانية
let correspondencesByRecipientChart;
let correspondencesByElectionPeriodChart;
let correspondencesBySubjectChart;

// دالة تهيئة المخططات البيانية
function initializeCorrespondenceCharts() {
    // تهيئة مخطط عدد المراسلات حسب المرسل إليه (مخطط أعمدة)
    const correspondencesByRecipientCtx = document.getElementById('correspondencesByRecipientChart').getContext('2d');
    correspondencesByRecipientChart = new Chart(correspondencesByRecipientCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'عدد المراسلات',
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
                            return `العدد: ${context.raw}`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'عدد المراسلات حسب المرسل إليه',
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
                        // التأكد من عرض الأرقام كأعداد صحيحة
                        precision: 0,
                        stepSize: 1
                    },
                    title: {
                        display: true,
                        text: 'عدد المراسلات',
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
                        text: 'المرسل إليه',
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

    

    // تهيئة مخطط نسبة المراسلات حسب الموضوع (مخطط دائري)
    const correspondencesBySubjectCtx = document.getElementById('correspondencesBySubjectChart').getContext('2d');
    correspondencesBySubjectChart = new Chart(correspondencesBySubjectCtx, {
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
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'نسبة المراسلات حسب الموضوع',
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
    loadCorrespondenceChartsData();
}

// دالة لتحميل بيانات المخططات
function loadCorrespondenceChartsData() {
    // تحميل بيانات عدد المراسلات حسب المرسل إليه
    $.ajax({
        url: 'correspondence_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getCorrespondencesByRecipient'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateCorrespondencesByRecipientChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد المراسلات حسب المرسل إليه:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد المراسلات حسب المرسل إليه:', error);
        }
    });



    // تحميل بيانات نسبة المراسلات حسب الموضوع
    $.ajax({
        url: 'correspondence_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getCorrespondencesBySubject'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateCorrespondencesBySubjectChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات نسبة المراسلات حسب الموضوع:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لنسبة المراسلات حسب الموضوع:', error);
        }
    });
}

// دالة لتحديث مخطط عدد المراسلات حسب المرسل إليه
function updateCorrespondencesByRecipientChart(data) {
    if (!correspondencesByRecipientChart || !data || data.length === 0) return;

    const labels = data.map(item => item.recipient);
    const counts = data.map(item => parseInt(item.count));

    correspondencesByRecipientChart.data.labels = labels;
    correspondencesByRecipientChart.data.datasets[0].data = counts;
    correspondencesByRecipientChart.update();
}



// دالة لتحديث مخطط نسبة المراسلات حسب الموضوع
function updateCorrespondencesBySubjectChart(data) {
    if (!correspondencesBySubjectChart || !data || data.length === 0) return;

    const labels = data.map(item => item.subject);
    const counts = data.map(item => parseInt(item.count));

    correspondencesBySubjectChart.data.labels = labels;
    correspondencesBySubjectChart.data.datasets[0].data = counts;
    correspondencesBySubjectChart.update();
}

// متغير لتتبع حالة ظهور المخططات البيانية
let correspondenceChartsVisible = true;

// دالة لتبديل حالة عرض/إخفاء المخططات البيانية
function toggleCorrespondenceStatisticsBody() {
    // عكس حالة الرؤية
    correspondenceChartsVisible = !correspondenceChartsVisible;
    
    // تطبيق التأثير الحركي للطي/الفتح
    $('#correspondenceStatisticsBody').slideToggle(400);
    
    // تحديث أيقونة الزر فوراً
    if (correspondenceChartsVisible) {
        // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
        $('#toggleCorrespondenceCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
        $('#toggleCorrespondenceCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // إضافة وظيفة طي وفتح قسم الإحصائيات
    $('#toggleCorrespondenceCharts').on('click', function(e) {
        e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
        toggleCorrespondenceStatisticsBody();
    });
    
    // عند النقر على الهيدر فقط (وليس على الزر)
    $('#correspondenceStatisticsHeader').on('click', function(e) {
        // تأكد من أن النقر ليس على الزر نفسه
        if (!$(e.target).closest('#toggleCorrespondenceCharts').length) {
            toggleCorrespondenceStatisticsBody();
        }
    });
    
    // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل أو الحذف
    $('#saveNewCorrespondence, #updateCorrespondence').on('click', function() {
        // استدعاء دالة تحديث المخططات بعد النجاح في العملية
        setTimeout(function() {
            loadCorrespondenceChartsData();
        }, 1000);
    });

    // تحديث المخططات عند حذف مراسلة
    $(document).on('click', '.delete-correspondence-btn', function() {
        // سيتم تنفيذ هذا بعد تأكيد الحذف
        setTimeout(function() {
            loadCorrespondenceChartsData();
        }, 1000);
    });
    
    // إضافة مستمع للحدث للتحديث التلقائي عند الحذف
    $(document).on('correspondenceDeleted', function() {
        loadCorrespondenceChartsData();
    });
    
    // إضافة مستمع للحدث للتحديث التلقائي عند الإضافة أو التعديل
    $(document).on('correspondenceUpdated', function() {
        loadCorrespondenceChartsData();
    });
    
    // تهيئة المخططات البيانية
    if (typeof Chart !== 'undefined') {
        initializeCorrespondenceCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        chartScript.onload = function() {
            initializeCorrespondenceCharts();
        };
    }
    
    // تحديث المخططات كل 5 دقائق
    setInterval(function() {
        loadCorrespondenceChartsData();
    }, 5 * 60 * 1000);
});