@extends('layouts.app')

@section('title', 'Gestion des Employés')

@push('styles')
<style>
    /* === ANIMATIONS PERSONNALISÉES === */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* === EFFETS VISUELS === */
    .glass {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .card-hover {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    /* === ÉTAT DES ROWS === */
    .table-row:hover {
        background: rgba(99, 102, 241, 0.02);
        transform: translateX(4px);
        transition: all 0.2s ease;
    }
    
    /* === FOCUS SEARCH === */
    .search-input:focus {
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        border-color: #6366f1;
    }
</style>
@endpush

@section('content')
<!-- =================================================================== -->
<!-- CONTAINER PRINCIPAL -->
<!-- =================================================================== -->
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50">

    <!-- =================================================================== -->
    <!-- HEADER / NAVIGATION -->
    <!-- =================================================================== -->
    <header class="glass sticky top-0 z-40 border-b border-gray-200/50">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                
                <!-- LOGO & TITLE -->
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i data-lucide="users" class="h-6 w-6 text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Gestion des Employés</h1>
                        <p class="text-sm text-gray-500">Ressources Humaines</p>
                    </div>
                </div>

                <!-- NAVIGATION & ACTIONS -->
                <div class="flex items-center space-x-6">
                    
                    <!-- Navigation Menu -->
                    <nav class="hidden md:flex items-center space-x-2">
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition">
                            Dashboard
                        </a>
                        <a href="#" class="px-3 py-2 text-sm text-indigo-600 bg-indigo-50 rounded-lg">
                            Employés
                        </a>
                        <a href="{{ route('pointages.index') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition">
                            Pointages
                        </a>
                        <a href="{{ route('rapports.index') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition">
                            Rapports
                        </a>
                    </nav>

                    <!-- Search Bar -->
                    <div class="relative">
                        <input type="text" 
                               id="searchInput"
                               placeholder="Rechercher..." 
                               class="search-input w-64 pl-10 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none bg-white/70">
                        <i data-lucide="search" class="absolute left-3 top-2.5 h-4 w-4 text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- =================================================================== -->
    <!-- CONTENU PRINCIPAL -->
    <!-- =================================================================== -->
    <main class="max-w-7xl mx-auto px-6 py-8 space-y-8">

        <!-- =================================================================== -->
        <!-- SECTION STATISTIQUES -->
        <!-- =================================================================== -->
        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <!-- Stat 1: Total Employés -->
            <div class="glass rounded-xl p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Employés</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalEmployees }}</p>
                        <p class="text-xs text-green-600 mt-1">+5% ce mois</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i data-lucide="users" class="h-5 w-5 text-blue-600"></i>
                    </div>
                </div>
            </div>

            <!-- Stat 2: Présents -->
            <div class="glass rounded-xl p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Présents</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $activeCount }}</p>
                        <p class="text-xs text-green-600 mt-1">Aujourd'hui</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <i data-lucide="check-circle" class="h-5 w-5 text-green-600"></i>
                    </div>
                </div>
            </div>

            <!-- Stat 3: En Congé -->
            <div class="glass rounded-xl p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">En Congé</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $leaveCount }}</p>
                        <p class="text-xs text-orange-600 mt-1">Cette semaine</p>
                    </div>
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i data-lucide="calendar" class="h-5 w-5 text-orange-600"></i>
                    </div>
                </div>
            </div>

            <!-- Stat 4: Responsables -->
            <div class="glass rounded-xl p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Responsables</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $responsableCount }}</p>
                        <p class="text-xs text-purple-600 mt-1">Management</p>
                    </div>
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i data-lucide="crown" class="h-5 w-5 text-purple-600"></i>
                    </div>
                </div>
            </div>

        </section>

        <!-- =================================================================== -->
        <!-- SECTION TABLEAU -->
        <!-- =================================================================== -->
        <section class="glass rounded-xl overflow-hidden shadow-xl">
            
            <!-- En-tête du tableau -->
            <div class="px-6 py-4 border-b border-gray-200/50 bg-white/30">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Liste des Employés</h2>
                        <p class="text-sm text-gray-500">Gérez vos employés</p>
                    </div>
                    
                    <!-- Filtres -->
                    <div class="flex items-center space-x-3">
                        <select class="px-3 py-2 text-sm border border-gray-200 rounded-lg bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option>Tous les rôles</option>
                            <option>Admin</option>
                            <option>Manager</option>
                            <option>User</option>
                        </select>
                        
                        <button class="p-2 text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition">
                            <i data-lucide="filter" class="h-4 w-4"></i>
                        </button>
                        
                        <button class="p-2 text-gray-500 hover:text-green-600 hover:bg-green-50 rounded-lg transition">
                            <i data-lucide="download" class="h-4 w-4"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Contenu du tableau -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rôle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200/50" id="employeeTableBody">
                        @foreach ($allEmployees as $emp)
                            <tr class="table-row hover:bg-gray-50/50 transition-all duration-200">
                                
                                <!-- EMPLOYÉ -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white font-medium text-sm">
                                            {{ strtoupper(substr($emp->first_name ?? $emp->nom, 0, 1)) }}{{ strtoupper(substr($emp->last_name ?? $emp->prenom, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $emp->first_name ?? $emp->nom }} {{ $emp->last_name ?? $emp->prenom }}
                                            </p>
                                            <p class="text-xs text-gray-500">ID: {{ $emp->id }}</p>
                                        </div>
                                    </div>
                                </td>

                                <!-- CONTACT -->
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="text-sm text-gray-900">{{ $emp->email }}</p>
                                        @if($emp->tel)
                                            <p class="text-xs text-gray-500">{{ $emp->tel }}</p>
                                        @endif
                                    </div>
                                </td>

                                <!-- RÔLE -->
                                <td class="px-6 py-4">
                                    @php
                                        $roleColors = [
                                            'admin' => 'bg-red-100 text-red-800',
                                            'manager' => 'bg-purple-100 text-purple-800',
                                            'user' => 'bg-blue-100 text-blue-800',
                                            'gate' => 'bg-yellow-100 text-yellow-800',
                                            'responsable_rh' => 'bg-indigo-100 text-indigo-800'
                                        ];
                                        $color = $roleColors[$emp->role] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                                        {{ ucfirst($emp->role) }}
                                    </span>
                                </td>

                                <!-- STATUT -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if($emp->status === 'online')
                                            <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                                            <span class="text-sm text-green-800">En ligne</span>
                                        @else
                                            <div class="w-2 h-2 bg-gray-400 rounded-full mr-2"></div>
                                            <span class="text-sm text-gray-600">Hors ligne</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- ACTIONS -->
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <button class="p-1 text-gray-400 hover:text-blue-600 transition">
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </button>
                                        <a href="#" class="p-1 text-gray-400 hover:text-indigo-600 transition">
                                            <i data-lucide="edit" class="h-4 w-4"></i>
                                        </a>
                                        <button class="p-1 text-gray-400 hover:text-red-600 transition">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pied du tableau -->
            <div class="px-6 py-4 border-t border-gray-200/50 bg-white/30">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        Affichage de {{ $allEmployees->count() }} employés
                    </div>
                    
                    <!-- Pagination simple -->
                    <div class="flex items-center space-x-2">
                        <button class="p-2 text-gray-400 hover:text-gray-600 rounded-lg transition">
                            <i data-lucide="chevron-left" class="h-4 w-4"></i>
                        </button>
                        <button class="px-3 py-1 bg-indigo-600 text-white text-sm rounded-lg">1</button>
                        <button class="px-3 py-1 text-gray-600 hover:bg-gray-100 text-sm rounded-lg transition">2</button>
                        <button class="p-2 text-gray-400 hover:text-gray-600 rounded-lg transition">
                            <i data-lucide="chevron-right" class="h-4 w-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- =================================================================== -->
        <!-- SECTION ACTIONS RAPIDES -->
        <!-- =================================================================== -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Actions Rapides -->
            <div class="glass rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions Rapides</h3>
                <div class="flex justify-center gap-6">
                    <button class="flex flex-col items-center p-4 bg-green-50 hover:bg-green-100 rounded-lg transition card-hover">
                        <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mb-2">
                            <i data-lucide="download" class="h-5 w-5 text-white"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Exporter</span>
                    </button>
                    
                    <button class="flex flex-col items-center p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition card-hover">
                        <div class="w-10 h-10 bg-gray-500 rounded-lg flex items-center justify-center mb-2">
                            <i data-lucide="settings" class="h-5 w-5 text-white"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700">Paramètres</span>
                    </button>
                </div>
            </div>

            <!-- Activités Récentes -->
            <div class="glass rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Activités Récentes</h3>
                <div class="space-y-3">
                    @if(isset($recentActivities) && $recentActivities->isNotEmpty())
                        @foreach($recentActivities as $activity)
                            <div class="flex items-center space-x-3 p-3 bg-white/50 rounded-lg">
                                <div class="w-8 h-8 {{ 
                                    $activity['status'] === 'à temps' ? 'bg-green-100' : 
                                    ($activity['status'] === 'retard' ? 'bg-yellow-100' : 'bg-blue-100') 
                                }} rounded-full flex items-center justify-center">
                                    <i data-lucide="user-check" class="h-4 w-4 text-white"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $activity['user'] }} a pointé</p>
                                    <p class="text-xs text-gray-500">{{ $activity['time'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-gray-500 py-4">Aucune activité récente</div>
                    @endif
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-200/50">
                    <button class="w-full text-sm text-indigo-600 hover:text-indigo-700 font-medium transition">
                        Voir tout
                    </button>
                </div>
            </div>

        </section>

    </main>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Recherche en temps réel
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('#employeeTableBody tr');
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                tableRows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

        // Animation au chargement
        const cards = document.querySelectorAll('.card-hover');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });

        // Initialiser Lucide
        lucide.createIcons();
    });
</script>
@endpush