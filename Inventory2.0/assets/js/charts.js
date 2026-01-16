// Charts.js - Chart configurations for CSS Inventory System

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all charts
    initInventoryCharts();
    initComponentCharts();
    initPerformanceCharts();
});

// Inventory Charts
function initInventoryCharts() {
    // Component Distribution Chart
    const componentCtx = document.getElementById('componentDistributionChart');
    if (componentCtx) {
        new Chart(componentCtx, {
            type: 'doughnut',
            data: {
                labels: ['CPU', 'RAM', 'Mouse', 'Keyboard', 'Monitor', 'LED', 'Storage', 'Network'],
                datasets: [{
                    data: [45, 128, 62, 35, 24, 24, 42, 18],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(6, 182, 212, 0.8)'
                    ],
                    borderColor: [
                        '#3b82f6',
                        '#8b5cf6',
                        '#f59e0b',
                        '#ef4444',
                        '#10b981',
                        '#ec4899',
                        '#6366f1',
                        '#06b6d4'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    title: {
                        display: true,
                        text: 'Component Distribution',
                        color: '#065f46',
                        font: {
                            size: 16,
                            weight: '600'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} units (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    }

    // Stock Trend Chart
    const trendCtx = document.getElementById('stockTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'CPU',
                        data: [30, 35, 38, 40, 42, 45, 43, 45, 44, 45, 46, 45],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'RAM',
                        data: [80, 85, 90, 95, 100, 110, 115, 120, 125, 128, 127, 128],
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Mouse',
                        data: [40, 42, 45, 48, 50, 52, 55, 58, 60, 62, 61, 62],
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'LED',
                        data: [10, 12, 15, 18, 20, 22, 24, 23, 24, 24, 23, 24],
                        borderColor: '#ec4899',
                        backgroundColor: 'rgba(236, 72, 153, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    title: {
                        display: true,
                        text: 'Stock Trend (Last 12 Months)',
                        color: '#065f46',
                        font: {
                            size: 16,
                            weight: '600'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' units';
                            }
                        },
                        title: {
                            display: true,
                            text: 'Quantity',
                            color: '#6b7280'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        title: {
                            display: true,
                            text: 'Month',
                            color: '#6b7280'
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }
}

// Component Performance Charts
function initComponentCharts() {
    // CPU Performance Chart
    const cpuCtx = document.getElementById('cpuPerformanceChart');
    if (cpuCtx) {
        new Chart(cpuCtx, {
            type: 'radar',
            data: {
                labels: ['Speed', 'Cores', 'Cache', 'Power', 'Temperature', 'Stability'],
                datasets: [{
                    label: 'Intel i7-12700K',
                    data: [85, 90, 88, 75, 82, 92],
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    borderColor: '#3b82f6',
                    borderWidth: 2,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: '#3b82f6'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    r: {
                        angleLines: {
                            display: true,
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        suggestedMin: 0,
                        suggestedMax: 100,
                        ticks: {
                            display: false
                        },
                        pointLabels: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#111827',
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });
    }

    // RAM Usage Chart
    const ramCtx = document.getElementById('ramUsageChart');
    if (ramCtx) {
        new Chart(ramCtx, {
            type: 'bar',
            data: {
                labels: ['Lab 1', 'Lab 2', 'Lab 3', 'Server Room', 'Storage', 'Repair'],
                datasets: [{
                    label: 'RAM Usage (%)',
                    data: [65, 72, 58, 85, 45, 62],
                    backgroundColor: [
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(139, 92, 246, 0.8)'
                    ],
                    borderColor: '#8b5cf6',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
}

// Performance Monitoring Charts
function initPerformanceCharts() {
    // System Performance Chart
    const performanceCtx = document.getElementById('systemPerformanceChart');
    if (performanceCtx) {
        new Chart(performanceCtx, {
            type: 'line',
            data: {
                labels: Array.from({length: 24}, (_, i) => i + ':00'),
                datasets: [
                    {
                        label: 'CPU Usage',
                        data: [45, 48, 52, 55, 60, 65, 70, 75, 78, 75, 70, 65, 60, 55, 50, 48, 52, 58, 65, 70, 68, 62, 55, 50],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'RAM Usage',
                        data: [55, 58, 60, 62, 65, 68, 72, 75, 78, 75, 72, 68, 65, 62, 60, 58, 60, 65, 70, 72, 70, 65, 60, 55],
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    title: {
                        display: true,
                        text: 'System Performance (24 Hours)',
                        color: '#065f46',
                        font: {
                            size: 14
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            maxTicksLimit: 12
                        }
                    }
                }
            }
        });
    }

    // Component Health Chart
    const healthCtx = document.getElementById('componentHealthChart');
    if (healthCtx) {
        new Chart(healthCtx, {
            type: 'polarArea',
            data: {
                labels: ['CPU', 'RAM', 'Storage', 'Network', 'Cooling', 'Power'],
                datasets: [{
                    data: [88, 92, 85, 90, 78, 82],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(6, 182, 212, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderColor: [
                        '#3b82f6',
                        '#8b5cf6',
                        '#10b981',
                        '#06b6d4',
                        '#f59e0b',
                        '#ef4444'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right'
                    },
                    title: {
                        display: true,
                        text: 'Component Health Score',
                        color: '#065f46',
                        font: {
                            size: 14
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.label}: ${context.raw}%`;
                            }
                        }
                    }
                },
                scales: {
                    r: {
                        ticks: {
                            display: false
                        },
                        pointLabels: {
                            display: false
                        }
                    }
                }
            }
        });
    }
}

// LED Status Chart
function initLEDStatusChart() {
    const ledCtx = document.getElementById('ledStatusChart');
    if (ledCtx) {
        new Chart(ledCtx, {
            type: 'pie',
            data: {
                labels: ['Online', 'Dimmed', 'Offline', 'Faulty'],
                datasets: [{
                    data: [65, 20, 10, 5],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(107, 114, 128, 0.8)'
                    ],
                    borderColor: [
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                        '#6b7280'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
}

// Initialize all charts when page loads
window.addEventListener('load', function() {
    initInventoryCharts();
    initComponentCharts();
    initPerformanceCharts();
    initLEDStatusChart();
});

// Update charts dynamically (for demo purposes)
setInterval(function() {
    // This would normally fetch new data from server
    // For demo, we'll just update existing charts with random data
    const charts = Chart.instances;
    charts.forEach(chart => {
        if (chart.config.type === 'line') {
            const newData = chart.data.datasets[0].data.map(value => {
                const change = Math.random() * 10 - 5; // Random change between -5 and +5
                return Math.max(0, Math.min(100, value + change));
            });
            chart.data.datasets[0].data = newData;
            chart.update('none');
        }
    });
}, 30000); // Update every 30 seconds