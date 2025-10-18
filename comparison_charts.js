// متغيرات للمخططات البيانية المقارنة
let incomeExpenseBarChart;
let incomeExpensePieChart;
let accountBalanceHeatmap;

// دالة تهيئة المخططات البيانية المقارنة
function initializeComparisonCharts() {
    // تهيئة مخطط شريطي أفقي (مقارنة المداخيل والمصاريف)
    const incomeExpenseBarCtx = document.getElementById('incomeExpenseBarChart').getContext('2d');
    incomeExpenseBarChart = new Chart(incomeExpenseBarCtx, {
        type: 'bar',
        data: {
            labels: ['المداخيل', 'المصاريف'],
            datasets: [{
                label: 'المبلغ بالدرهم',
                data: [0, 0], // سيتم تحديثها لاحقاً
                backgroundColor: [
                    'rgba(40, 167, 69, 0.7)', // أخضر للمداخيل
                    'rgba(220, 53, 69, 0.7)'  // أحمر للمصاريف
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y', // لجعل المخطط أفقياً
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'مقارنة بين مجموع المداخيل والمصاريف',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = parseFloat(context.raw).toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            return `${context.label}: ${value} درهم`;
                        }
                    }
                },
                datalabels: {
                    anchor: 'end',
                    align: 'end',
                    formatter: function(value) {
                        return value.toLocaleString('ar-MA', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }) + ' درهم';
                    },
                    font: {
                        family: 'Cairo',
                        weight: 'bold',
                        size: 14
                    },
                    color: function(context) {
                        return context.dataIndex === 0 ? '#28a745' : '#dc3545';
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        },
                        callback: function(value) {
                            return value.toLocaleString('ar-MA', {
                                minimumFractionDigits: 0,
                                maximumFractionDigits: 0
                            }) + ' درهم';
                        }
                    }
                },
                y: {
                    ticks: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        }
                    }
                }
            }
        }
    });

    // تهيئة مخطط دائري (نسب المداخيل والمصاريف)
    const incomeExpensePieCtx = document.getElementById('incomeExpensePieChart').getContext('2d');
    incomeExpensePieChart = new Chart(incomeExpensePieCtx, {
        type: 'pie',
        data: {
            labels: ['المداخيل', 'المصاريف'],
            datasets: [{
                data: [0, 0], // سيتم تحديثها لاحقاً
                backgroundColor: [
                    'rgba(40, 167, 69, 0.7)', // أخضر للمداخيل
                    'rgba(220, 53, 69, 0.7)'  // أحمر للمصاريف
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(220, 53, 69, 1)'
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
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${percentage}%`;
                        }
                    }
                },
                title: {
                    display: true,
                    text: 'نسبة المداخيل مقابل المصاريف',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                },
                datalabels: {
                    formatter: function(value, context) {
                        const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                        const percentage = Math.round((value / total) * 100);
                        return percentage + '%';
                    },
                    font: {
                        family: 'Cairo',
                        weight: 'bold',
                        size: 14
                    },
                    color: '#fff'
                }
            }
        }
    });

    // تهيئة مخطط الخريطة الحرارية (الفروقات بين الحسابات)
    const accountBalanceHeatmapCtx = document.getElementById('accountBalanceHeatmap').getContext('2d');
    // ملاحظة: Chart.js لا يوفر مخطط خريطة حرارية بشكل مباشر، لذا سنستخدم مخطط الأعمدة مع تنسيق خاص
    accountBalanceHeatmap = new Chart(accountBalanceHeatmapCtx, {
        type: 'bar',
        data: {
            labels: ['الحساب البنكي', 'صندوق الجمعية'],
            datasets: [{
                label: 'الرصيد',
                data: [0, 0], // سيتم تحديثها لاحقاً
                backgroundColor: [
                    'rgba(0, 123, 255, 0.7)', // للحساب البنكي
                    'rgba(111, 66, 193, 0.7)'  // لصندوق الجمعية
                ],
                borderColor: [
                    'rgba(0, 123, 255, 1)',
                    'rgba(111, 66, 193, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'الفروقات بين الحسابات',
                    font: {
                        family: 'Cairo',
                        size: 16,
                        weight: 'bold'
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = parseFloat(context.raw);
                            let formattedValue = value.toLocaleString('ar-MA', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                            
                            let prefix = value >= 0 ? '+' : '';
                            return `${context.label}: ${prefix}${formattedValue} درهم`;
                        }
                    }
                },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    formatter: function(value) {
                        let formattedValue = value.toLocaleString('ar-MA', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                        
                        let prefix = value >= 0 ? '+' : '';
                        return `${prefix}${formattedValue} درهم`;
                    },
                    font: {
                        family: 'Cairo',
                        weight: 'bold',
                        size: 14
                    },
                    color: function(context) {
                        return context.raw >= 0 ? '#28a745' : '#dc3545';
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    ticks: {
                        font: {
                            family: 'Cairo',
                            size: 14,
                            weight: 'bold'
                        },
                        callback: function(value) {
                            return value.toLocaleString('ar-MA', {
                                minimumFractionDigits: 0,
                                maximumFractionDigits: 0
                            }) + ' درهم';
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
                    }
                }
            }
        }
    });

    // تحميل بيانات المخططات
    loadComparisonChartsData();
}

// دالة لتحميل بيانات المخططات المقارنة
function loadComparisonChartsData() {
    $.ajax({
        url: 'comparison_statistics_handler.php',
        type: 'POST',
        data: {
            action: 'getComparisonData'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                updateComparisonCharts(response.data);
            } else {
                console.error('خطأ في تحميل بيانات المقارنة:', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error('خطأ في طلب AJAX لبيانات المقارنة:', error);
        }
    });
}

// دالة لتحديث المخططات المقارنة
function updateComparisonCharts(data) {
    // تحديث مخطط المقارنة الشريطي
    if (incomeExpenseBarChart && data.total_income !== undefined && data.total_expenses !== undefined) {
        incomeExpenseBarChart.data.datasets[0].data = [
            parseFloat(data.total_income),
            parseFloat(data.total_expenses)
        ];
        incomeExpenseBarChart.update();
    }

    // تحديث مخطط المقارنة الدائري
    if (incomeExpensePieChart && data.total_income !== undefined && data.total_expenses !== undefined) {
        const totalIncome = parseFloat(data.total_income);
        const totalExpenses = parseFloat(data.total_expenses);

        // نستخدم القيم المطلقة للمقارنة في المخطط الدائري
        incomeExpensePieChart.data.datasets[0].data = [
            Math.abs(totalIncome),
            Math.abs(totalExpenses)
        ];
        incomeExpensePieChart.update();
    }

    // تحديث مخطط الخريطة الحرارية
    if (accountBalanceHeatmap && data.bank_balance !== undefined && data.cash_balance !== undefined) {
        accountBalanceHeatmap.data.datasets[0].data = [
            parseFloat(data.bank_balance),
            parseFloat(data.cash_balance)
        ];

        // تغيير لون الأعمدة بناءً على قيمتها (موجبة أو سالبة)
        accountBalanceHeatmap.data.datasets[0].backgroundColor = [
            parseFloat(data.bank_balance) >= 0 ? 'rgba(40, 167, 69, 0.7)' : 'rgba(220, 53, 69, 0.7)',
            parseFloat(data.cash_balance) >= 0 ? 'rgba(40, 167, 69, 0.7)' : 'rgba(220, 53, 69, 0.7)'
        ];
        
        accountBalanceHeatmap.data.datasets[0].borderColor = [
            parseFloat(data.bank_balance) >= 0 ? 'rgba(40, 167, 69, 1)' : 'rgba(220, 53, 69, 1)',
            parseFloat(data.cash_balance) >= 0 ? 'rgba(40, 167, 69, 1)' : 'rgba(220, 53, 69, 1)'
        ];
        
        accountBalanceHeatmap.update();
    }
}

// تنفيذ عند تحميل الصفحة
$(document).ready(function() {
    // تهيئة المخططات البيانية المقارنة
    if (typeof Chart !== 'undefined') {
        // تسجيل البلاجن اللازم لعرض النصوص على المخططات
        if (Chart.plugins && !Chart.plugins.getAll().find(p => p.id === 'datalabels')) {
            if (typeof ChartDataLabels !== 'undefined') {
                Chart.register(ChartDataLabels);
            } else {
                // إضافة مكتبة ChartDataLabels إذا لم تكن موجودة
                const chartDataLabelsScript = document.createElement('script');
                chartDataLabelsScript.src = 'https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0';
                document.head.appendChild(chartDataLabelsScript);
                
                chartDataLabelsScript.onload = function() {
                    Chart.register(ChartDataLabels);
                    initializeComparisonCharts();
                };
                return;
            }
        }
        
        initializeComparisonCharts();
    } else {
        // إضافة مكتبة Chart.js إذا لم تكن موجودة
        const chartScript = document.createElement('script');
        chartScript.src = 'https://cdn.jsdelivr.net/npm/chart.js';
        document.head.appendChild(chartScript);
        
        // إضافة مكتبة ChartDataLabels بعد تحميل Chart.js
        chartScript.onload = function() {
            const chartDataLabelsScript = document.createElement('script');
            chartDataLabelsScript.src = 'https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0';
            document.head.appendChild(chartDataLabelsScript);
            
            chartDataLabelsScript.onload = function() {
                Chart.register(ChartDataLabels);
                initializeComparisonCharts();
            };
        };
    }
    
    // تحديث المخططات عند إضافة/تعديل/حذف البيانات
    $('#saveNewIncome, #updateIncome').on('click', function() {
        setTimeout(function() {
            loadComparisonChartsData();
        }, 1000);
    });
    
    // تحديث المخططات عند حذف مدخول
    $(document).on('click', '.delete-btn', function() {
        setTimeout(function() {
            loadComparisonChartsData();
        }, 1000);
    });
}); 