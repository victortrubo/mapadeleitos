@extends('layouts.app')

@section('title', 'Relatório Executivo')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Relatório Executivo</h2>
                <p class="text-gray-600 mt-1">Visão consolidada dos principais indicadores hospitalares</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="exportExecutiveReport()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                    Exportar PDF
                </button>
                <button onclick="scheduleReport()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    Agendar Envio
                </button>
            </div>
        </div>
    </div>

    <!-- Period Selector -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Período</label>
                <select id="period-selector" class="w-full px-3 py-2 border border-gray-300 rounded-md" onchange="loadExecutiveReport()">
                    <option value="week">Última Semana</option>
                    <option value="month" selected>Último Mês</option>
                    <option value="quarter">Último Trimestre</option>
                    <option value="year">Último Ano</option>
                    <option value="custom">Período Personalizado</option>
                </select>
            </div>
            <div id="custom-dates" class="hidden col-span-2">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data Inicial</label>
                        <input type="date" id="custom-start" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data Final</label>
                        <input type="date" id="custom-end" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Performance Indicators -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="executive-kpis">
        <!-- KPI cards will be loaded here -->
    </div>

    <!-- Main Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Occupancy Trend -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4">Tendência de Ocupação</h3>
            <div class="h-64">
                <canvas id="executive-occupancy-chart"></canvas>
            </div>
        </div>

        <!-- Financial Impact -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4">Impacto Financeiro</h3>
            <div class="h-64">
                <canvas id="financial-impact-chart"></canvas>
            </div>
        </div>
    </div>

    <!-- Department Performance -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold mb-4">Performance por Departamento</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto" id="department-performance-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Setor</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ocupação Média</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tempo Médio</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rotatividade</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Receita Estimada</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Eficiência</th>
                    </tr>
                </thead>
                <tbody id="department-tbody">
                    <!-- Table rows will be populated by JavaScript -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Alerts and Recommendations -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Critical Alerts -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4 text-red-600">Alertas Críticos</h3>
            <div id="critical-alerts" class="space-y-3">
                <!-- Alerts will be populated by JavaScript -->
            </div>
        </div>

        <!-- Recommendations -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4 text-blue-600">Recomendações</h3>
            <div id="recommendations" class="space-y-3">
                <!-- Recommendations will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Summary Report -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold mb-4">Resumo Executivo</h3>
        <div id="executive-summary" class="prose max-w-none">
            <!-- Summary will be populated by JavaScript -->
        </div>
    </div>
</div>

<script>
let executiveCharts = {};
let executiveData = {};

// Load executive report
function loadExecutiveReport() {
    const period = document.getElementById('period-selector').value;
    let startDate, endDate;
    
    if (period === 'custom') {
        startDate = document.getElementById('custom-start').value;
        endDate = document.getElementById('custom-end').value;
        document.getElementById('custom-dates').classList.remove('hidden');
        
        if (!startDate || !endDate) {
            return;
        }
    } else {
        document.getElementById('custom-dates').classList.add('hidden');
        
        const now = new Date();
        endDate = now.toISOString().split('T')[0];
        
        switch (period) {
            case 'week':
                startDate = new Date(now.setDate(now.getDate() - 7)).toISOString().split('T')[0];
                break;
            case 'month':
                startDate = new Date(now.setMonth(now.getMonth() - 1)).toISOString().split('T')[0];
                break;
            case 'quarter':
                startDate = new Date(now.setMonth(now.getMonth() - 3)).toISOString().split('T')[0];
                break;
            case 'year':
                startDate = new Date(now.setFullYear(now.getFullYear() - 1)).toISOString().split('T')[0];
                break;
        }
    }
    
    // Load all report data
    Promise.all([
        fetch(`/api/reports/occupancy?start_date=${startDate}&end_date=${endDate}`).then(r => r.json()),
        fetch(`/api/reports/performance?start_date=${startDate}&end_date=${endDate}`).then(r => r.json()),
        fetch(`/api/reports/epidemiological?start_date=${startDate}&end_date=${endDate}`).then(r => r.json()),
        fetch(`/api/reports/patient_stay?start_date=${startDate}&end_date=${endDate}`).then(r => r.json())
    ]).then(([occupancy, performance, epidemiological, patientStay]) => {
        executiveData = { occupancy, performance, epidemiological, patientStay };
        renderExecutiveReport();
    }).catch(error => {
        console.error('Error loading executive report:', error);
        alert('Erro ao carregar relatório executivo');
    });
}

// Render executive report
function renderExecutiveReport() {
    renderExecutiveKPIs();
    renderExecutiveCharts();
    renderDepartmentPerformance();
    renderAlertsAndRecommendations();
    renderExecutiveSummary();
}

// Render executive KPIs
function renderExecutiveKPIs() {
    const { occupancy, performance, epidemiological, patientStay } = executiveData;
    
    const kpis = [
        {
            title: 'Taxa de Ocupação',
            value: `${(occupancy.summary?.average_occupancy || 0).toFixed(1)}%`,
            change: calculateTrend(occupancy.daily_occupancy?.map(d => d.occupancy_rate)),
            color: 'blue',
            icon: '🏨'
        },
        {
            title: 'Tempo Médio Permanência',
            value: `${(patientStay.statistics?.average_stay || 0).toFixed(1)} dias`,
            change: 0, // Would need historical data
            color: 'green',
            icon: '⏱️'
        },
        {
            title: 'Taxa de Mortalidade',
            value: `${(epidemiological.summary?.mortality_rate || 0).toFixed(1)}%`,
            change: 0, // Would need historical data
            color: epidemiological.summary?.mortality_rate > 5 ? 'red' : 'yellow',
            icon: '📊'
        },
        {
            title: 'Rotatividade de Leitos',
            value: `${(performance.kpis?.bed_turnover_rate || 0).toFixed(1)}`,
            change: 0, // Would need historical data
            color: 'purple',
            icon: '🔄'
        }
    ];
    
    document.getElementById('executive-kpis').innerHTML = kpis.map(kpi => `
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-${kpi.color}-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">${kpi.title}</p>
                    <p class="text-2xl font-bold text-gray-900">${kpi.value}</p>
                    ${kpi.change !== 0 ? `
                        <p class="text-sm ${kpi.change > 0 ? 'text-green-600' : 'text-red-600'}">
                            ${kpi.change > 0 ? '↗' : '↘'} ${Math.abs(kpi.change).toFixed(1)}%
                        </p>
                    ` : ''}
                </div>
                <div class="text-3xl">${kpi.icon}</div>
            </div>
        </div>
    `).join('');
}

// Render executive charts
function renderExecutiveCharts() {
    const { occupancy, performance } = executiveData;
    
    // Occupancy trend chart
    if (executiveCharts.occupancy) executiveCharts.occupancy.destroy();
    
    const occupancyCtx = document.getElementById('executive-occupancy-chart').getContext('2d');
    executiveCharts.occupancy = new Chart(occupancyCtx, {
        type: 'line',
        data: {
            labels: occupancy.daily_occupancy?.map(d => d.date) || [],
            datasets: [{
                label: 'Taxa de Ocupação (%)',
                data: occupancy.daily_occupancy?.map(d => d.occupancy_rate) || [],
                borderColor: '#3b82f6',
                backgroundColor: '#3b82f620',
                fill: true,
                tension: 0.4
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
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
    
    // Financial impact chart (mock data for demonstration)
    if (executiveCharts.financial) executiveCharts.financial.destroy();
    
    const financialCtx = document.getElementById('financial-impact-chart').getContext('2d');
    const mockRevenue = occupancy.daily_occupancy?.map(d => d.occupied_beds * 350) || []; // R$ 350 per bed/day
    
    executiveCharts.financial = new Chart(financialCtx, {
        type: 'bar',
        data: {
            labels: occupancy.daily_occupancy?.map(d => d.date) || [],
            datasets: [{
                label: 'Receita Estimada (R$)',
                data: mockRevenue,
                backgroundColor: '#10b981',
                borderColor: '#10b981',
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
                        text: 'Receita (R$)'
                    },
                    ticks: {
                        callback: function(value) {
                            return 'R$ ' + value.toLocaleString('pt-BR');
                        }
                    }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
}

// Render department performance table
function renderDepartmentPerformance() {
    const { performance } = executiveData;
    
    const tbody = document.getElementById('department-tbody');
    tbody.innerHTML = performance.sector_performance?.map(sector => {
        const estimatedRevenue = sector.total_beds * sector.current_occupancy / 100 * 350 * 30; // Monthly estimate
        const efficiency = calculateEfficiency(sector);
        
        return `
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">${sector.sector_name}</td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getOccupancyColorClass(sector.current_occupancy)}">
                        ${sector.current_occupancy}%
                    </span>
                </td>
                <td class="px-4 py-3">${sector.avg_length_of_stay} dias</td>
                <td class="px-4 py-3">${sector.turnover_rate}</td>
                <td class="px-4 py-3">R$ ${estimatedRevenue.toLocaleString('pt-BR')}</td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getEfficiencyColorClass(efficiency)}">
                        ${efficiency}%
                    </span>
                </td>
            </tr>
        `;
    }).join('') || '<tr><td colspan="6" class="px-4 py-3 text-center text-gray-500">Dados não disponíveis</td></tr>';
}

// Render alerts and recommendations
function renderAlertsAndRecommendations() {
    const { occupancy, performance, epidemiological, patientStay } = executiveData;
    
    // Generate alerts
    const alerts = [];
    const recommendations = [];
    
    // Check occupancy alerts
    if (occupancy.summary?.max_occupancy > 95) {
        alerts.push({
            type: 'critical',
            message: `Taxa de ocupação crítica: ${occupancy.summary.max_occupancy.toFixed(1)}%`,
            action: 'Considere abertura de leitos adicionais'
        });
    }
    
    // Check prolonged stays
    if (patientStay.statistics?.prolonged_stays > patientStay.statistics?.total_patients * 0.2) {
        alerts.push({
            type: 'warning',
            message: `${patientStay.statistics.prolonged_stays} pacientes com internação prolongada`,
            action: 'Revisar protocolos de alta'
        });
    }
    
    // Check mortality rate
    if (epidemiological.summary?.mortality_rate > 5) {
        alerts.push({
            type: 'critical',
            message: `Taxa de mortalidade elevada: ${epidemiological.summary.mortality_rate.toFixed(1)}%`,
            action: 'Investigar causas e implementar melhorias'
        });
    }
    
    // Generate recommendations
    if (occupancy.summary?.average_occupancy < 70) {
        recommendations.push({
            type: 'optimization',
            message: 'Baixa ocupação média detectada',
            suggestion: 'Considere campanhas de captação ou remanejamento de leitos'
        });
    }
    
    if (performance.kpis?.bed_turnover_rate < 2) {
        recommendations.push({
            type: 'efficiency',
            message: 'Baixa rotatividade de leitos',
            suggestion: 'Otimize processos de alta e limpeza de leitos'
        });
    }
    
    // Render alerts
    document.getElementById('critical-alerts').innerHTML = alerts.length > 0 ? 
        alerts.map(alert => `
            <div class="flex items-start space-x-3 p-3 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-medium text-red-800">${alert.message}</h4>
                    <p class="text-sm text-red-600 mt-1">${alert.action}</p>
                </div>
            </div>
        `).join('') : 
        '<div class="text-center text-gray-500 py-4">Nenhum alerta crítico</div>';
    
    // Render recommendations
    document.getElementById('recommendations').innerHTML = recommendations.length > 0 ? 
        recommendations.map(rec => `
            <div class="flex items-start space-x-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-medium text-blue-800">${rec.message}</h4>
                    <p class="text-sm text-blue-600 mt-1">${rec.suggestion}</p>
                </div>
            </div>
        `).join('') : 
        '<div class="text-center text-gray-500 py-4">Nenhuma recomendação específica</div>';
}

// Render executive summary
function renderExecutiveSummary() {
    const { occupancy, performance, epidemiological, patientStay } = executiveData;
    
    const summary = `
        <h4 class="text-lg font-semibold mb-3">Resumo do Período</h4>
        <p class="mb-4">
            Durante o período analisado, o hospital apresentou uma taxa média de ocupação de 
            <strong>${(occupancy.summary?.average_occupancy || 0).toFixed(1)}%</strong>, 
            com pico de <strong>${(occupancy.summary?.max_occupancy || 0).toFixed(1)}%</strong>.
        </p>
        
        <p class="mb-4">
            O tempo médio de permanência foi de <strong>${(patientStay.statistics?.average_stay || 0).toFixed(1)} dias</strong>, 
            com <strong>${patientStay.statistics?.prolonged_stays || 0}</strong> casos de internação prolongada (>10 dias).
        </p>
        
        <p class="mb-4">
            A taxa de rotatividade de leitos foi de <strong>${(performance.kpis?.bed_turnover_rate || 0).toFixed(1)}</strong>, 
            indicando ${performance.kpis?.bed_turnover_rate > 3 ? 'alta' : performance.kpis?.bed_turnover_rate > 1.5 ? 'moderada' : 'baixa'} 
            rotatividade.
        </p>
        
        <p class="mb-4">
            Foram registrados <strong>${epidemiological.summary?.total_patients || 0}</strong> pacientes, 
            com idade média de <strong>${(epidemiological.summary?.average_age || 0).toFixed(1)} anos</strong> 
            e taxa de mortalidade de <strong>${(epidemiological.summary?.mortality_rate || 0).toFixed(1)}%</strong>.
        </p>
        
        <h5 class="font-semibold mb-2">Próximos Passos:</h5>
        <ul class="list-disc list-inside space-y-1 text-gray-700">
            <li>Monitorar continuamente a taxa de ocupação para otimizar uso de recursos</li>
            <li>Implementar protocolos para redução do tempo de permanência</li>
            <li>Revisar casos de internação prolongada para melhoria de processos</li>
            <li>Avaliar oportunidades de expansão ou otimização da capacidade</li>
        </ul>
    `;
    
    document.getElementById('executive-summary').innerHTML = summary;
}

// Utility functions
function calculateTrend(data) {
    if (!data || data.length < 2) return 0;
    const recent = data.slice(-7).reduce((a, b) => a + b, 0) / 7;
    const previous = data.slice(-14, -7).reduce((a, b) => a + b, 0) / 7;
    return previous ? ((recent - previous) / previous) * 100 : 0;
}

function calculateEfficiency(sector) {
    // Simple efficiency calculation based on occupancy and turnover
    return Math.min(100, (sector.current_occupancy * sector.turnover_rate * 10));
}

function getEfficiencyColorClass(efficiency) {
    if (efficiency >= 80) return 'bg-green-100 text-green-800';
    if (efficiency >= 60) return 'bg-yellow-100 text-yellow-800';
    return 'bg-red-100 text-red-800';
}

function getOccupancyColorClass(rate) {
    if (rate >= 90) return 'bg-red-100 text-red-800';
    if (rate >= 75) return 'bg-yellow-100 text-yellow-800';
    if (rate >= 50) return 'bg-green-100 text-green-800';
    return 'bg-blue-100 text-blue-800';
}

// Export functions
function exportExecutiveReport() {
    window.print(); // Simple print for now
}

function scheduleReport() {
    alert('Funcionalidade de agendamento será implementada');
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadExecutiveReport();
});
</script>
@endsection