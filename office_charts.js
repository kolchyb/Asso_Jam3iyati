// متغيرات للمخططات البيانية
let officesByProfessionChart;
let officesByEducationChart;

// دالة تهيئة المخططات البيانية
function initializeOfficeCharts() {
    // تهيئة مخطط عدد الأعضاء حسب المهنة (مخطط دائري)
    const officesByProfessionCtx = document.getElementById('officesByProfessionChart').getContext('2d');
    officesByProfessionChart = new Chart(officesByProfessionCtx, {
        type: 'pie',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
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
                    position: 'right',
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
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((acc, data) => acc + data, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'توزيع أعضاء المكتب حسب المهنة',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                }
            }
        }
    });

    // تهيئة مخطط عدد الأعضاء حسب المستوى الدراسي (مخطط أعمدة)
    const officesByEducationCtx = document.getElementById('officesByEducationChart').getContext('2d');
    officesByEducationChart = new Chart(officesByEducationCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'عدد الأعضاء',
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
                    text: 'عدد أعضاء المكتب حسب المستوى الدراسي',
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
                        text: 'المستوى الدراسي',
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
    loadOfficeChartsData();
}

// دالة لتحميل بيانات المخططات
function loadOfficeChartsData() {
    // تحميل بيانات عدد الأعضاء حسب المهنة
    $.ajax({
        url: 'office_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getOfficesByProfession'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateOfficesByProfessionChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد الأعضاء حسب المهنة:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد الأعضاء حسب المهنة:', error);
        }
    });

    // تحميل بيانات عدد الأعضاء حسب المستوى الدراسي
    $.ajax({
        url: 'office_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getOfficesByEducation'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateOfficesByEducationChart(response.data);
            } else {
                console.error('خطأ في تحميل بيانات عدد الأعضاء حسب المستوى الدراسي:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لعدد الأعضاء حسب المستوى الدراسي:', error);
        }
    });
}

// دالة لتحديث مخطط عدد الأعضاء حسب المهنة
function updateOfficesByProfessionChart(data) {
    if (!officesByProfessionChart || !data || data.length === 0) return;

    const labels = data.map(item => item.profession);
    const counts = data.map(item => parseInt(item.count));

    officesByProfessionChart.data.labels = labels;
    officesByProfessionChart.data.datasets[0].data = counts;
    officesByProfessionChart.update();
}

// دالة لتحديث مخطط عدد الأعضاء حسب المستوى الدراسي
function updateOfficesByEducationChart(data) {
    if (!officesByEducationChart || !data || data.length === 0) return;

    const labels = data.map(item => item.education_level);
    const counts = data.map(item => parseInt(item.count));

    officesByEducationChart.data.labels = labels;
    officesByEducationChart.data.datasets[0].data = counts;
    officesByEducationChart.update();
}

// متغير لتتبع حالة ظهور المخططات البيانية
let officeChartsVisible = true;

// دالة لتبديل حالة عرض/إخفاء المخططات البيانية
function toggleOfficeStatisticsBody() {
    // عكس حالة الرؤية
    officeChartsVisible = !officeChartsVisible;
    
    // تطبيق التأثير الحركي للطي/الفتح
    $('#officeStatisticsBody').slideToggle(400);
    
    // تحديث أيقونة الزر فوراً
    if (officeChartsVisible) {
        // إذا كانت المخططات ستكون مرئية بعد التبديل، عرض سهم لأسفل (لطي المحتوى عند النقر)
        $('#toggleOfficeCharts i').removeClass('fa-chevron-up').addClass('fa-chevron-down');
    } else {
        // إذا كانت المخططات ستكون مخفية بعد التبديل، عرض سهم لأعلى (لفتح المحتوى عند النقر)
        $('#toggleOfficeCharts i').removeClass('fa-chevron-down').addClass('fa-chevron-up');
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // إضافة وظيفة طي وفتح قسم الإحصائيات
    $('#toggleOfficeCharts').on('click', function(e) {
        e.stopPropagation(); // منع انتشار الحدث للعناصر الأب
        toggleOfficeStatisticsBody();
    });
    
    // عند النقر على الهيدر فقط (وليس على الزر)
    $('#officeStatisticsHeader').on('click', function(e) {
        // تأكد من أن النقر ليس على الزر نفسه
        if (!$(e.target).closest('#toggleOfficeCharts').length) {
            toggleOfficeStatisticsBody();
        }
    });
    
    // تحديث المخططات البيانية عند النقر على زر الإضافة أو التعديل في النماذج
    $(document).on('click', '#saveNewOffice, #updateOffice, #saveOfficeButton', function() {
        // استدعاء دالة تحديث المخططات بعد النجاح في العملية
        setTimeout(function() {
            loadOfficeChartsData();
        }, 1000);
    });

    // تحديث المخططات عند نجاح عملية الإضافة
    $(document).on('officeMemberAdded', function() {
        loadOfficeChartsData();
    });
    
    // تحديث المخططات عند نجاح عملية التعديل
    $(document).on('officeMemberUpdated', function() {
        loadOfficeChartsData();
    });
    
    // تحديث المخططات عند نجاح عملية الحذف
    $(document).on('officeMemberDeleted', function() {
        loadOfficeChartsData();
    });

    // تحديث المخططات عند النقر على زر حذف
    $(document).on('click', '.delete-btn', function() {
        // سيتم تنفيذ هذا بعد تأكيد الحذف
        setTimeout(function() {
            loadOfficeChartsData();
        }, 1000);
    });
    
    // الاستماع لأحداث إغلاق النوافذ المنبثقة لتحديث المخططات
    $('#addMemberModal, #editMemberModal').on('hidden.bs.modal', function () {
        // تحقق مما إذا كان قد تم تنفيذ عملية إضافة أو تعديل
        setTimeout(function() {
            loadOfficeChartsData();
        }, 1000);
    });
    
    // تحديث المخططات كل 2 دقيقة للتأكد من أنها تعكس أحدث البيانات
    setInterval(function() {
        loadOfficeChartsData();
    }, 120000); // 2 دقيقة بالمللي ثانية
    
    // تهيئة المخططات البيانية
    if (typeof Chart !== 'undefined') {
        initializeOfficeCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        chartScript.onload = function() {
            initializeOfficeCharts();
        };
    }
}); 