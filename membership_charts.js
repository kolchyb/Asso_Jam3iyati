// متغيرات للمخططات البيانية
let membershipFormsByGenderChart;
let membershipFormsByStatusChart;
let membershipFormsByMonthChart;

// دالة تهيئة المخططات البيانية
function initializeMembershipCharts() {
    // تهيئة مخطط عدد استمارات الانخراط حسب الجنس (مخطط أعمدة)
    const membershipFormsByGenderCtx = document.getElementById('membershipFormsByGenderChart').getContext('2d');
    membershipFormsByGenderChart = new Chart(membershipFormsByGenderCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'عدد الاستمارات',
                data: [],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(255, 206, 86, 0.7)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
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
                            return `العدد: ${parseInt(context.raw)}`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'عدد استمارات الانخراط حسب الجنس',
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
                        stepSize: 1,
                        callback: function(value) {
                            return parseInt(value);
                        }
                    },
                    title: {
                        display: true,
                        text: 'عدد الاستمارات',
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
                        text: 'الجنس',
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

    // تهيئة مخطط نسبة استمارات الانخراط حسب حالة الطلب (مخطط دائري)
    const membershipFormsByStatusCtx = document.getElementById('membershipFormsByStatusChart').getContext('2d');
    membershipFormsByStatusChart = new Chart(membershipFormsByStatusCtx, {
        type: 'doughnut',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: {
                    // سيتم تحديث الألوان حسب حالة الطلب
                },
                borderColor: {
                    // سيتم تحديث الألوان حسب حالة الطلب
                },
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
                            const value = parseInt(context.raw) || 0;
                            const total = context.dataset.data.reduce((acc, val) => acc + parseInt(val), 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'نسبة استمارات الانخراط حسب حالة الطلب',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            }
        }
    });

    // تهيئة مخطط عدد استمارات الانخراط حسب الشهر (مخطط خطي)
    const membershipFormsByMonthCtx = document.getElementById('membershipFormsByMonthChart').getContext('2d');
    membershipFormsByMonthChart = new Chart(membershipFormsByMonthCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'عدد الاستمارات',
                data: [],
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 3,
                tension: 0.1,
                fill: true,
                pointRadius: 6,
                pointHoverRadius: 8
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
                            return `العدد: ${parseInt(context.raw)}`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'عدد استمارات الانخراط حسب أشهر التقديم',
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
                        stepSize: 1,
                        callback: function(value) {
                            return parseInt(value);
                        }
                    },
                    title: {
                        display: true,
                        text: 'عدد الاستمارات',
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
                        text: 'الشهر',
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
    loadMembershipChartsData();
}

// دالة لتحميل بيانات المخططات
function loadMembershipChartsData() {
    // تحميل بيانات عدد استمارات الانخراط حسب الجنس
    $.ajax({
        url: 'membership_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getMembershipFormsByGender'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateMembershipFormsByGenderChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد استمارات الانخراط حسب الجنس:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد استمارات الانخراط حسب الجنس:', error);
        }
    });

    // تحميل بيانات نسبة استمارات الانخراط حسب حالة الطلب
    $.ajax({
        url: 'membership_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getMembershipFormsByStatus'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateMembershipFormsByStatusChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات نسبة استمارات الانخراط حسب حالة الطلب:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لنسبة استمارات الانخراط حسب حالة الطلب:', error);
        }
    });

    // تحميل بيانات عدد استمارات الانخراط حسب الشهر
    $.ajax({
        url: 'membership_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getMembershipFormsByMonth'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateMembershipFormsByMonthChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد استمارات الانخراط حسب الشهر:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد استمارات الانخراط حسب الشهر:', error);
        }
    });
}

// دالة لتحديث مخطط عدد استمارات الانخراط حسب الجنس
function updateMembershipFormsByGenderChart(data) {
    if (!membershipFormsByGenderChart || !data || data.length === 0) return;

    const labels = data.map(item => item.gender);
    const counts = data.map(item => parseInt(item.count));

    membershipFormsByGenderChart.data.labels = labels;
    membershipFormsByGenderChart.data.datasets[0].data = counts;
    membershipFormsByGenderChart.update();
}

// دالة لتحديث مخطط نسبة استمارات الانخراط حسب حالة الطلب
function updateMembershipFormsByStatusChart(data) {
    if (!membershipFormsByStatusChart || !data || data.length === 0) return;

    const labels = data.map(item => item.status);
    const counts = data.map(item => parseInt(item.count));
    const backgroundColors = [];
    const borderColors = [];

    // تعيين الألوان حسب حالة الطلب
    for (let i = 0; i < labels.length; i++) {
        const status = labels[i];
        
        // تحديد الألوان حسب حالة الطلب
        switch (status) {
            case 'مقبول':
                backgroundColors.push('rgba(75, 192, 192, 0.7)'); // أخضر فاتح
                borderColors.push('rgba(75, 192, 192, 1)');
                break;
            case 'غير مقبول':
                backgroundColors.push('rgba(255, 99, 132, 0.7)'); // أحمر فاتح
                borderColors.push('rgba(255, 99, 132, 1)');
                break;
            case 'مقيد':
                backgroundColors.push('rgba(255, 206, 86, 0.7)'); // أصفر فاتح
                borderColors.push('rgba(255, 206, 86, 1)');
                break;
            case 'في طور المعالجة':
                backgroundColors.push('rgba(54, 162, 235, 0.7)'); // أزرق فاتح
                borderColors.push('rgba(54, 162, 235, 1)');
                break;
            default:
                backgroundColors.push('rgba(201, 203, 207, 0.7)'); // رمادي فاتح
                borderColors.push('rgba(201, 203, 207, 1)');
                break;
        }
    }

    membershipFormsByStatusChart.data.labels = labels;
    membershipFormsByStatusChart.data.datasets[0].data = counts;
    membershipFormsByStatusChart.data.datasets[0].backgroundColor = backgroundColors;
    membershipFormsByStatusChart.data.datasets[0].borderColor = borderColors;
    membershipFormsByStatusChart.update();
}

// دالة لتحديث مخطط عدد استمارات الانخراط حسب الشهر
function updateMembershipFormsByMonthChart(data) {
    if (!membershipFormsByMonthChart || !data || data.length === 0) return;

    const labels = data.map(item => item.month_ar);
    const counts = data.map(item => parseInt(item.count));

    membershipFormsByMonthChart.data.labels = labels;
    membershipFormsByMonthChart.data.datasets[0].data = counts;
    membershipFormsByMonthChart.update();
}

// متغير لتتبع حالة ظهور المخططات البيانية
let membershipChartsVisible = true;

// دالة لتبديل حالة عرض/إخفاء المخططات البيانية
function toggleMembershipStatisticsBody() {
    // عكس حالة الرؤية
    membershipChartsVisible = !membershipChartsVisible;
    
    // تطبيق التأثير الحركي للطي/الفتح
    $('#membershipStatisticsBody').slideToggle(400);
    
    // تحديث أيقونة الزر فوراً
    if (membershipChartsVisible) {
        // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
        $('#toggleMembershipCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
        $('#toggleMembershipCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // إضافة وظيفة طي وفتح قسم الإحصائيات
    $('#toggleMembershipCharts').on('click', function(e) {
        e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
        toggleMembershipStatisticsBody();
    });
    
    // عند النقر على الهيدر فقط (وليس على الزر)
    $('#membershipStatisticsHeader').on('click', function(e) {
        // تأكد من أن النقر ليس على الزر نفسه
        if (!$(e.target).closest('#toggleMembershipCharts').length) {
            toggleMembershipStatisticsBody();
        }
    });
    
    // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل
    $('#saveNewMembershipForm, #updateMembershipForm').on('click', function() {
        // استدعاء دالة تحديث المخططات بعد النجاح في العملية
        setTimeout(function() {
            loadMembershipChartsData();
        }, 1000);
    });

    // تحديث المخططات عند حذف استمارة انخراط
    $(document).on('click', '.delete-membership-form-btn', function() {
        // سيتم تنفيذ هذا بعد تأكيد الحذف
        setTimeout(function() {
            loadMembershipChartsData();
        }, 1000);
    });
    
    // إضافة مستمعات لأحداث الاستمارات
    $(document).on('membershipFormAdded', function() {
        loadMembershipChartsData();
    });
    
    $(document).on('membershipFormUpdated', function() {
        loadMembershipChartsData();
    });
    
    $(document).on('membershipFormDeleted', function() {
        loadMembershipChartsData();
    });
    
    // تحديث المخططات بعد أي عملية AJAX ناجحة متعلقة بالاستمارات
    $(document).ajaxSuccess(function(event, xhr, settings) {
        if (settings.url && 
            settings.url.includes('membership') && 
            !settings.url.includes('statistics')) {
            setTimeout(function() {
                loadMembershipChartsData();
            }, 500);
        }
    });
    
    // تهيئة المخططات البيانية
    if (typeof Chart !== 'undefined') {
        initializeMembershipCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        chartScript.onload = function() {
            initializeMembershipCharts();
        };
    }
}); 