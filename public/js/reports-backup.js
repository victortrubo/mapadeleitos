// Reports JavaScript Functions

// Chart configurations
const chartColors = {
    primary: '#3b82f6',
    secondary: '#10b981',
    warning: '#f59e0b',
    danger: '#ef4444',
    info: '#06b6d4',
    gray: '#6b7280'
};

// Render occupancy charts
function renderOccupancyCharts(data) {
    // Destroy existing charts
    if (charts.occupancyTrend) charts.occupancyTrend.destroy();
    if (charts.sectorOccupancy) charts.sectorOccupancy.destroy();
    
    // Occupancy trend chart - check if daily_occupancy exists and has data
    const trendCtx = document.getElementById('occupancy-trend-chart').getContext('2d');
    const dailyOccupancyData = data.daily_occupancy || [];
    
    charts.occupancyTrend = new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: dailyOccupancyData.map(d => d.date),
            datasets: [{
                label: 'Taxa de Ocupação (%)',
                data: dailyOccupancyData.map(d => d.occupancy_rate),
                borderColor: chartColors.primary,
                backgroundColor: chartColors.primary + '20',
                fill: true,
                tension: 0.4
            }, {
                label: 'Admissões',
                data: dailyOccupancyData.map(d => d.admissions),
                borderColor: chartColors.secondary,
                backgroundColor: chartColors.secondary + '20',
                fill: false,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Taxa de Ocupação (%)'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Admissões'
                    },
                    grid: {
                        drawOnChartArea: false,
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
    
    // Sector occupancy chart
    const sectorCtx = document.getElementById('sector-occupancy-chart').getContext('2d');
    
    // Check if sector_data exists and has items
    if (data.sector_data && data.sector_data.length > 0) {
        charts.sectorOccupancy = new Chart(sectorCtx, {
            type: 'doughnut',
            data: {
                labels: data.sector_data.map(s => s.name),
                datasets: [{
                    data: data.sector_data.map(s => s.occupied_beds),
                    backgroundColor: data.sector_data.map(s => s.color || chartColors.primary),
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const sector = data.sector_data[context.dataIndex];
                                return `${context.label}: ${context.parsed} leitos (${sector.occupancy_rate}%)`;
                            }
                        }
                    }
                }
            }
        });
    } else {
        // Display "No data" message when sector_data is empty
        charts.sectorOccupancy = new Chart(sectorCtx, {
            type: 'doughnut',
            data: {
                labels: ['Sem dados'],
                datasets: [{
                    data: [1],
                    backgroundColor: ['#e5e7eb'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        enabled: false
                    }
                }
            }
        });
    }
}

// Render occupancy table
function renderOccupancyTable(dailyData) {
    const tbody = document.querySelector('#occupancy-table tbody');
    const safeData = dailyData || [];
    
    if (safeData.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="px-4 py-2 text-center text-gray-500">Nenhum dado disponível para o período selecionado</td></tr>';
        return;
    }
    
    tbody.innerHTML = safeData.map(day => `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-2">${day.date || 'N/A'}</td>
            <td class="px-4 py-2">${day.total_beds || 0}</td>
            <td class="px-4 py-2">${day.occupied_beds || 0}</td>
            <td class="px-4 py-2">${day.available_beds || 0}</td>
            <td class="px-4 py-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getOccupancyColorClass(day.occupancy_rate || 0)}">
                    ${day.occupancy_rate || 0}%
                </span>
            </td>
            <td class="px-4 py-2">${day.admissions || 0}</td>
            <td class="px-4 py-2">${day.discharges || 0}</td>
        </tr>
    `).join('');
}

// Get color class based on occupancy rate
function getOccupancyColorClass(rate) {
    if (rate >= 90) return 'bg-red-100 text-red-800';
    if (rate >= 75) return 'bg-yellow-100 text-yellow-800';
    if (rate >= 50) return 'bg-green-100 text-green-800';
    return 'bg-blue-100 text-blue-800';
}

// Render patient stay report
function renderPatientStayReport(data) {
    const stats = data.statistics;
    
    // Statistics cards
    document.getElementById('stay-statistics').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${stats.total_patients || 0}</div>
            <div class="text-sm text-gray-600">Total Pacientes</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-green-600">${stats.average_stay_formatted || ((stats.average_stay || 0).toFixed(1) + ' dias')}</div>
            <div class="text-sm text-gray-600">Permanência Média</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-yellow-600">${stats.median_stay_formatted || ((stats.median_stay || 0).toFixed(1) + ' dias')}</div>
            <div class="text-sm text-gray-600">Mediana</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-red-600">${stats.max_stay_formatted || (stats.max_stay || 0) + ' dias'}</div>
            <div class="text-sm text-gray-600">Maior Permanência</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-orange-600">${stats.prolonged_stays || 0}</div>
            <div class="text-sm text-gray-600">Internações > 10 dias</div>
        </div>
    `;
    
    // Stay distribution chart
    if (charts.stayDistribution) charts.stayDistribution.destroy();
    
    const stayCtx = document.getElementById('stay-distribution-chart').getContext('2d');
    charts.stayDistribution = new Chart(stayCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(data.stay_distribution),
            datasets: [{
                label: 'Número de Pacientes',
                data: Object.values(data.stay_distribution),
                backgroundColor: chartColors.primary,
                borderColor: chartColors.primary,
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Número de Pacientes'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Tempo de Permanência'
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
    
    // Prolonged stays list
    const prolongedStays = data.patients.filter(p => p.stay_days > 10)
        .sort((a, b) => b.stay_days - a.stay_days)
        .slice(0, 10);
    
    document.getElementById('prolonged-stays-list').innerHTML = prolongedStays.length > 0 ? 
        prolongedStays.map(patient => `
            <div class="mb-3 p-3 bg-white rounded border">
                <div class="font-medium text-gray-900">${patient.patient_name}</div>
                <div class="text-sm text-gray-600">${patient.age} anos • ${patient.stay_duration || patient.stay_days + ' dias'}</div>
                <div class="text-xs text-gray-500">${patient.diagnosis || 'Sem diagnóstico'}</div>
            </div>
        `).join('') : 
        '<div class="flex items-center justify-center h-full text-gray-500">Nenhuma internação prolongada</div>';
}

// Note: renderEpidemiologicalReport function moved to blade template to avoid conflicts
    
    const summary = data.summary;
    
    // Summary cards - check if element exists
    const epiSummaryElement = document.getElementById('epi-summary');
    if (epiSummaryElement) {
        epiSummaryElement.innerHTML = `
            <div class="bg-white p-4 rounded-lg border">
                <div class="text-2xl font-bold text-blue-600">${summary.total_patients || 0}</div>
                <div class="text-sm text-gray-600">Total Pacientes</div>
            </div>
            <div class="bg-white p-4 rounded-lg border">
                <div class="text-2xl font-bold text-red-600">${(summary.mortality_rate || 0).toFixed(1)}%</div>
                <div class="text-sm text-gray-600">Taxa de Mortalidade</div>
            </div>
            <div class="bg-white p-4 rounded-lg border">
                <div class="text-2xl font-bold text-green-600">${(summary.average_age || 0).toFixed(1)}</div>
                <div class="text-sm text-gray-600">Idade Média</div>
            </div>
        `;
    }
    
    // Age distribution chart
    if (charts.ageDistribution) charts.ageDistribution.destroy();
    
    const ageChartElement = document.getElementById('age-distribution-chart');
    if (!ageChartElement) {
        console.error('Element age-distribution-chart not found');
        return;
    }
    const ageCtx = ageChartElement.getContext('2d');
    const ageValues = Object.values(data.age_groups);
    const ageTotal = ageValues.reduce((sum, value) => sum + value, 0);
    
    charts.ageDistribution = new Chart(ageCtx, {
        type: 'bar',
        data: {
            labels: Object.keys(data.age_groups),
            datasets: [{
                data: ageValues,
                backgroundColor: [
                    '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed.y;
                            const percentage = ageTotal > 0 ? ((value / ageTotal) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
    
    // Gender distribution chart
    if (charts.genderDistribution) charts.genderDistribution.destroy();
    
    const genderChartElement = document.getElementById('gender-distribution-chart');
    if (!genderChartElement) {
        console.error('Element gender-distribution-chart not found');
        return;
    }
    const genderCtx = genderChartElement.getContext('2d');
    const genderData = [
        data.gender_data?.masculino || 0,
        data.gender_data?.feminino || 0,
        data.gender_data?.outro || 0
    ];
    const genderTotal = genderData.reduce((sum, value) => sum + value, 0);
    
    console.log('Gender data:', data.gender_data);
    console.log('Gender chart data:', genderData);
    
    charts.genderDistribution = new Chart(genderCtx, {
        type: 'pie',
        data: {
            labels: ['Masculino', 'Feminino', 'Outro'],
            datasets: [{
                data: genderData,
                backgroundColor: [chartColors.primary, chartColors.secondary, chartColors.warning]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        generateLabels: function(chart) {
                            const data = chart.data;
                            return data.labels.map((label, i) => {
                                const value = data.datasets[0].data[i];
                                const percentage = genderTotal > 0 ? ((value / genderTotal) * 100).toFixed(1) : 0;
                                return {
                                    text: `${label}: ${value} (${percentage}%)`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const percentage = genderTotal > 0 ? ((value / genderTotal) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    
    // Outcomes chart
    if (charts.outcomes) charts.outcomes.destroy();
    
    const outcomesChartElement = document.getElementById('outcomes-chart');
    if (!outcomesChartElement) {
        console.error('Element outcomes-chart not found');
        return;
    }
    const outcomesCtx = outcomesChartElement.getContext('2d');
    const outcomesData = [
        data.outcomes.alta || 0,
        data.outcomes.obito || 0,
        data.outcomes.transferido || 0,
        data.outcomes.evasao || 0,
        data.outcomes.internado || 0
    ];
    const outcomesTotal = outcomesData.reduce((sum, value) => sum + value, 0);
    
    charts.outcomes = new Chart(outcomesCtx, {
        type: 'doughnut',
        data: {
            labels: ['Alta', 'Óbito', 'Transferido', 'Evasão', 'Internado'],
            datasets: [{
                data: outcomesData,
                backgroundColor: [
                    chartColors.secondary,
                    chartColors.danger,
                    chartColors.warning,
                    chartColors.info,
                    chartColors.primary
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        generateLabels: function(chart) {
                            const data = chart.data;
                            return data.labels.map((label, i) => {
                                const value = data.datasets[0].data[i];
                                const percentage = outcomesTotal > 0 ? ((value / outcomesTotal) * 100).toFixed(1) : 0;
                                return {
                                    text: `${label}: ${value} (${percentage}%)`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const percentage = outcomesTotal > 0 ? ((value / outcomesTotal) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    
    // Top diagnoses table - Note: this is now handled by populateCidTable function
    // The epidemiological report CID table is populated in renderEpidemiologicalReport
    // keeping this for backward compatibility with top_diagnoses data
    if (data.top_diagnoses && data.top_diagnoses.length > 0) {
        // This is legacy code for the old diagnoses-table, now handled by CID table
    }
}

// Render performance report
function renderPerformanceReport(data) {
    const kpis = data.kpis;
    
    // KPI cards
    document.getElementById('performance-kpis').innerHTML = `
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-blue-600">${(kpis.bed_turnover_rate || 0).toFixed(1)}</div>
            <div class="text-sm text-gray-600">Taxa Rotatividade</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-green-600">${(kpis.average_length_of_stay || 0).toFixed(1)}</div>
            <div class="text-sm text-gray-600">Tempo Médio (dias)</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-yellow-600">${(kpis.readmission_rate || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Taxa Readmissão</div>
        </div>
        <div class="bg-white p-4 rounded-lg border">
            <div class="text-2xl font-bold text-red-600">${(kpis.emergency_ratio || 0).toFixed(1)}%</div>
            <div class="text-sm text-gray-600">Emergências</div>
        </div>
    `;
    
    // Sector performance table
    const sectorTable = document.querySelector('#sector-performance-table tbody');
    sectorTable.innerHTML = data.sector_performance.map(sector => `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-2 font-medium">${sector.sector_name}</td>
            <td class="px-4 py-2">${sector.total_beds}</td>
            <td class="px-4 py-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getOccupancyColorClass(sector.current_occupancy)}">
                    ${sector.current_occupancy}%
                </span>
            </td>
            <td class="px-4 py-2">${sector.avg_length_of_stay}</td>
            <td class="px-4 py-2">${sector.turnover_rate}</td>
        </tr>
    `).join('');
    
    // Admission types chart
    if (charts.admissionTypes) charts.admissionTypes.destroy();
    
    const admissionCtx = document.getElementById('admission-types-chart').getContext('2d');
    const admissionData = [
        data.admission_types.emergency || 0,
        data.admission_types.planned || 0
    ];
    const admissionTotal = admissionData.reduce((sum, value) => sum + value, 0);
    
    charts.admissionTypes = new Chart(admissionCtx, {
        type: 'pie',
        data: {
            labels: ['Emergência', 'Planejada'],
            datasets: [{
                data: admissionData,
                backgroundColor: [chartColors.danger, chartColors.secondary]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        generateLabels: function(chart) {
                            const data = chart.data;
                            return data.labels.map((label, i) => {
                                const value = data.datasets[0].data[i];
                                const percentage = admissionTotal > 0 ? ((value / admissionTotal) * 100).toFixed(1) : 0;
                                return {
                                    text: `${label}: ${value} (${percentage}%)`,
                                    fillStyle: data.datasets[0].backgroundColor[i],
                                    index: i
                                };
                            });
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const percentage = admissionTotal > 0 ? ((value / admissionTotal) * 100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

// Format numbers
function formatNumber(num, decimals = 0) {
    return num ? Number(num).toLocaleString('pt-BR', { 
        minimumFractionDigits: decimals, 
        maximumFractionDigits: decimals 
    }) : '0';
}

// Format percentage
function formatPercentage(num) {
    return formatNumber(num, 1) + '%';
}

// Export functionality
function exportToExcel(data, filename) {
    // This would require a library like SheetJS
    console.log('Export to Excel:', data);
    alert('Funcionalidade de exportação será implementada');
}

function exportToPDF(data, filename) {
    // This would require a library like jsPDF
    console.log('Export to PDF:', data);
    alert('Funcionalidade de exportação PDF será implementada');
}

// Print report
function printReport() {
    window.print();
}

// Initialize tooltips and other UI elements
document.addEventListener('DOMContentLoaded', function() {
    // Add any initialization code here
    console.log('Reports module loaded');
});

// Utility functions for data processing
function calculateGrowthRate(current, previous) {
    if (!previous || previous === 0) return 0;
    return ((current - previous) / previous) * 100;
}

function calculateAverage(array) {
    if (!array || array.length === 0) return 0;
    return array.reduce((sum, value) => sum + value, 0) / array.length;
}

function calculateMedian(array) {
    if (!array || array.length === 0) return 0;
    const sorted = [...array].sort((a, b) => a - b);
    const middle = Math.floor(sorted.length / 2);
    return sorted.length % 2 !== 0 ? sorted[middle] : (sorted[middle - 1] + sorted[middle]) / 2;
}