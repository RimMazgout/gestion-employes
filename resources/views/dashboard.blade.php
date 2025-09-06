@extends('layouts.app')

@section('title', 'Dashboard RH')
@section('page-title', 'Tableau de bord RH')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <!-- En-tête avec navigation -->
    <div class="bg-white/80 backdrop-blur-sm border-b border-gray-200/50 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="users" class="h-6 w-6 text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-transparent">
                                RH Dashboard
                            </h1>
                            <p class="text-sm text-gray-500">Gestion des Ressources Humaines</p>
                        </div>
                    </div>
                </div>
                
                <!-- Navigation principale -->
                <nav class="hidden md:flex items-center space-x-2">
                    <a href="{{ route('employees.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-200">
                        Employés
                    </a>
                    <a href="{{ route('pointages.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-200">
                        Pointages
                    </a>
                    <a href="{{ route('rapports.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all duration-200">
                        Rapports
                    </a>
                    <div class="w-px h-6 bg-gray-300 mx-2"></div>
                    <div class="relative">
                        <input type="text" placeholder="Rechercher..." class="pl-10 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white/50 backdrop-blur-sm">
                        <i data-lucide="search" class="absolute left-3 top-2.5 h-4 w-4 text-gray-400"></i>
                    </div>
                </nav>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="max-w-7xl mx-auto px-6 py-8 space-y-8">
        
        <!-- Message de bienvenue -->
        <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 rounded-3xl p-8 text-white">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute -top-4 -right-4 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-4 -left-4 w-48 h-48 bg-white/5 rounded-full blur-3xl"></div>
            <div class="relative">
                <h2 class="text-3xl font-bold mb-2">Bonjour ! 👋</h2>
                <p class="text-indigo-100 text-lg">Bienvenue dans votre espace de gestion RH</p>
                <div class="mt-4 text-sm text-indigo-200">
                    {{ now()->format('l j F Y') }} • {{ now()->format('H:i') }}
                </div>
            </div>
        </div>

        <!-- Statistiques principales -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <!-- Total Employés -->
            <div class="group bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all duration-300">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                            <p class="text-sm font-medium text-gray-600">Total Employés</p>
                        </div>
                        <p class="text-4xl font-bold text-gray-900 mt-3">{{ $totalEmployees }}</p>
                        <div class="flex items-center mt-3">
                            <div class="flex items-center px-2 py-1 bg-green-50 rounded-full">
                                <i data-lucide="trending-up" class="h-3 w-3 text-green-600 mr-1"></i>
                                <span class="text-xs font-medium text-green-600">+2</span>
                            </div>
                            <span class="text-xs text-gray-500 ml-2">vs hier</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-blue-500/25 transition-all duration-300">
                        <i data-lucide="users" class="h-7 w-7 text-white"></i>
                    </div>
                </div>
            </div>

            <!-- Présents Aujourd'hui -->
            <div class="group bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all duration-300">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            <p class="text-sm font-medium text-gray-600">Présents Aujourd'hui</p>
                        </div>
                        <p class="text-4xl font-bold text-gray-900 mt-3">{{ $todayPresent }}</p>
                        <div class="flex items-center mt-3">
                            <div class="flex items-center px-2 py-1 bg-green-50 rounded-full">
                                <span class="text-xs font-medium text-green-600">{{ $attendanceRate }}%</span>
                            </div>
                            <span class="text-xs text-gray-500 ml-2">taux de présence</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-green-500/25 transition-all duration-300">
                        <i data-lucide="check-circle" class="h-7 w-7 text-white"></i>
                    </div>
                </div>
            </div>

            <!-- En Retard -->
            <div class="group bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all duration-300">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full animate-pulse"></div>
                            <p class="text-sm font-medium text-gray-600">En Retard</p>
                        </div>
                        <p class="text-4xl font-bold text-gray-900 mt-3">{{ $todayLate }}</p>
                        <div class="flex items-center mt-3">
                            <div class="flex items-center px-2 py-1 bg-yellow-50 rounded-full">
                                <i data-lucide="trending-down" class="h-3 w-3 text-yellow-600 mr-1"></i>
                                <span class="text-xs font-medium text-yellow-600">-1</span>
                            </div>
                            <span class="text-xs text-gray-500 ml-2">vs hier</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-yellow-500/25 transition-all duration-300">
                        <i data-lucide="clock" class="h-7 w-7 text-white"></i>
                    </div>
                </div>
            </div>

            <!-- Absents -->
            <div class="group bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl hover:shadow-2xl hover:scale-[1.02] transition-all duration-300">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>
                            <p class="text-sm font-medium text-gray-600">Absents</p>
                        </div>
                        <p class="text-4xl font-bold text-gray-900 mt-3">{{ $todayAbsent }}</p>
                        <div class="flex items-center mt-3">
                            <div class="flex items-center px-2 py-1 bg-red-50 rounded-full">
                                <i data-lucide="trending-up" class="h-3 w-3 text-red-600 mr-1"></i>
                                <span class="text-xs font-medium text-red-600">+1</span>
                            </div>
                            <span class="text-xs text-gray-500 ml-2">vs hier</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 bg-gradient-to-r from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-red-500/25 transition-all duration-300">
                        <i data-lucide="x-circle" class="h-7 w-7 text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <i data-lucide="zap" class="h-5 w-5 text-indigo-600 mr-2"></i>
                Actions rapides
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('employees.create') }}" class="group flex flex-col items-center justify-center p-6 bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 rounded-2xl border border-blue-100 hover:border-blue-200 transition-all duration-300 hover:scale-105">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mb-3 group-hover:shadow-lg transition-all duration-300">
                        <i data-lucide="user-plus" class="h-6 w-6 text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">Nouvel Employé</span>
                </a>
                
                <a href="{{ route('pointages.index') }}" class="group flex flex-col items-center justify-center p-6 bg-gradient-to-r from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 rounded-2xl border border-green-100 hover:border-green-200 transition-all duration-300 hover:scale-105">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mb-3 group-hover:shadow-lg transition-all duration-300">
                        <i data-lucide="clock" class="h-6 w-6 text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">Pointages</span>
                </a>
                
                <a href="{{ route('rapports.index') }}" class="group flex flex-col items-center justify-center p-6 bg-gradient-to-r from-purple-50 to-violet-50 hover:from-purple-100 hover:to-violet-100 rounded-2xl border border-purple-100 hover:border-purple-200 transition-all duration-300 hover:scale-105">
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-violet-600 rounded-xl flex items-center justify-center mb-3 group-hover:shadow-lg transition-all duration-300">
                        <i data-lucide="file-text" class="h-6 w-6 text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">Rapports</span>
                </a>
                
                <a href="{{ route('settings.index') }}" class="group flex flex-col items-center justify-center p-6 bg-gradient-to-r from-gray-50 to-slate-50 hover:from-gray-100 hover:to-slate-100 rounded-2xl border border-gray-100 hover:border-gray-200 transition-all duration-300 hover:scale-105">
                    <div class="w-12 h-12 bg-gradient-to-r from-gray-500 to-slate-600 rounded-xl flex items-center justify-center mb-3 group-hover:shadow-lg transition-all duration-300">
                        <i data-lucide="settings" class="h-6 w-6 text-white"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-700 text-center">Paramètres</span>
                </a>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Présences hebdomadaires -->
            <div class="xl:col-span-2 bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i data-lucide="bar-chart-3" class="h-5 w-5 text-indigo-600 mr-2"></i>
                        Présences de la semaine
                    </h3>
                    <div class="flex items-center space-x-2 text-sm text-gray-500">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span>Présents</span>
                        <div class="w-3 h-3 bg-yellow-500 rounded-full ml-3"></div>
                        <span>Retards</span>
                        <div class="w-3 h-3 bg-red-500 rounded-full ml-3"></div>
                        <span>Absents</span>
                    </div>
                </div>
                <div class="relative h-80">
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>

            <!-- Activités récentes -->
            <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i data-lucide="activity" class="h-5 w-5 text-indigo-600 mr-2"></i>
                    Activités récentes
                </h3>
                <div class="space-y-4">
                    @foreach($recentActivities as $activity)
                        <div class="flex items-start space-x-4 p-3 bg-white/50 rounded-xl border border-white/30 hover:bg-white/70 transition-all duration-200">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center {{ 
                                $activity['status'] === 'à_temps' ? 'bg-green-100' :
                                ($activity['status'] === 'retard' ? 'bg-yellow-100' : 'bg-blue-100')
                            }}">
                                <div class="w-3 h-3 rounded-full {{ 
                                    $activity['status'] === 'à_temps' ? 'bg-green-500' :
                                    ($activity['status'] === 'retard' ? 'bg-yellow-500' : 'bg-blue-500')
                                }}"></div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900">{{ $activity['user'] }}</p>
                                <p class="text-sm text-gray-600">{{ $activity['action'] }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $activity['time'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="w-full mt-6 py-3 text-sm font-medium text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-all duration-200 border border-indigo-100">
                    Voir toutes les activités
                </button>
            </div>
        </div>

        <!-- Graphiques supplémentaires -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
            <!-- Répartition par département -->
            <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i data-lucide="pie-chart" class="h-5 w-5 text-indigo-600 mr-2"></i>
                    Répartition par département
                </h3>
                <div class="relative h-80">
                    <canvas id="departmentChart"></canvas>
                </div>
            </div>

            <!-- Taux de présence mensuel -->
            <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i data-lucide="trending-up" class="h-5 w-5 text-indigo-600 mr-2"></i>
                    Taux de présence mensuel
                </h3>
                <div class="relative h-80">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js  "></script>
<script>
    // Configuration globale des graphiques
    Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
    Chart.defaults.color = '#64748B';
    Chart.defaults.borderColor = '#E2E8F0';
    Chart.defaults.backgroundColor = 'rgba(99, 102, 241, 0.1)';

    // Données pour les graphiques
    const weeklyData = @json($weeklyAttendance);
    const departmentData = @json($departmentStats);
    const monthlyData = @json($monthlyTrend);

    // Graphique hebdomadaire
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(weeklyCtx, {
        type: 'bar',
        data: {
            labels: weeklyData.map(d => d.day),
            datasets: [
                {
                    label: 'Présents',
                    data: weeklyData.map(d => d.present),
                    backgroundColor: 'rgba(34, 197, 94, 0.8)',
                    borderColor: 'rgb(34, 197, 94)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                },
                {
                    label: 'Retards',
                    data: weeklyData.map(d => d.late),
                    backgroundColor: 'rgba(245, 158, 11, 0.8)',
                    borderColor: 'rgb(245, 158, 11)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                },
                {
                    label: 'Absents',
                    data: weeklyData.map(d => d.absent),
                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                    borderColor: 'rgb(239, 68, 68)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    border: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(148, 163, 184, 0.1)'
                    },
                    border: {
                        display: false
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });

    // Graphique départements
    const departmentCtx = document.getElementById('departmentChart').getContext('2d');
    new Chart(departmentCtx, {
        type: 'doughnut',
        data: {
            labels: departmentData.map(d => d.name),
            datasets: [{
                data: departmentData.map(d => d.count),
                backgroundColor: [
                    'rgba(99, 102, 241, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(139, 92, 246, 0.8)',
                    'rgba(236, 72, 153, 0.8)'
                ],
                borderColor: [
                    'rgb(99, 102, 241)',
                    'rgb(34, 197, 94)',
                    'rgb(245, 158, 11)',
                    'rgb(239, 68, 68)',
                    'rgb(139, 92, 246)',
                    'rgb(236, 72, 153)'
                ],
                borderWidth: 2,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                }
            },
            cutout: '60%'
        }
    });

    // Graphique mensuel
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: monthlyData.map(d => d.month),
            datasets: [{
                label: 'Taux de présence (%)',
                data: monthlyData.map(d => d.rate),
                borderColor: 'rgb(99, 102, 241)',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgb(99, 102, 241)',
                pointBorderColor: 'rgb(255, 255, 255)',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    border: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: false,
                    min: 85,
                    max: 100,
                    grid: {
                        color: 'rgba(148, 163, 184, 0.1)'
                    },
                    border: {
                        display: false
                    },
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });

    // Animation au chargement
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.group');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endpush
@endsection                              