@extends('layouts.app')

@section('title', 'Bienvenue sur RH System')
@section('page-title', 'Bienvenue sur RH System')
@section('page-description', 'Gérez efficacement les pointages, présences et rapports de votre personnel avec notre solution complète et intuitive.')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-6 py-12 space-y-12">
        <!-- Hero Section -->
        <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 rounded-3xl p-10 text-white shadow-xl">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute -top-4 -right-4 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-4 -left-4 w-48 h-48 bg-white/5 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h1 class="text-4xl md:text-6xl font-bold mb-4">Système de <span class="text-yellow-300">Gestion RH</span> Moderne</h1>
                <p class="text-xl text-indigo-100 mb-8">Gérez efficacement les pointages, présences et rapports de votre personnel avec notre solution complète et intuitive.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-white text-indigo-700 px-8 py-4 rounded-lg font-semibold hover:bg-indigo-50 transition-colors flex items-center justify-center">
                            <i data-lucide="layout-dashboard" class="w-5 h-5 mr-2"></i>
                            Accéder au Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-white text-indigo-700 px-8 py-4 rounded-lg font-semibold hover:bg-indigo-50 transition-colors flex items-center justify-center">
                            <i data-lucide="user" class="w-5 h-5 mr-2"></i>
                            Se connecter
                        </a>
                    @endauth
                    <a href="https://employee_portal.youmrabti.com/#/login" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 16h4m-4 0v4m-4-4h2m2-6V4a1 1 0 00-1-1H9a1 1 0 00-1 1v2M7 7h10"></path>
                        </svg>
                        Scanner QR
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>
                </div>
                <div class="flex items-center space-x-6 text-sm mt-8">
                    <div class="flex items-center space-x-2">
                        <i data-lucide="check-circle" class="w-5 h-5 text-yellow-300"></i>
                        <span>Installation rapide</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i data-lucide="shield-check" class="w-5 h-5 text-yellow-300"></i>
                        <span>Sécurisé</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i data-lucide="headphones" class="w-5 h-5 text-yellow-300"></i>
                        <span>Support 24/7</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl p-10 shadow-xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Fonctionnalités Complètes</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Notre système RH offre tous les outils nécessaires pour une gestion efficace de votre personnel</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-xl border border-gray-200 text-center shadow card-hover">
                    <div class="w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="clock" class="w-8 h-8 text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Gestion des Pointages</h3>
                    <p class="text-gray-600 leading-relaxed">Suivi en temps réel des entrées et sorties avec gestion automatique des retards et absences.</p>
                </div>
                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-xl border border-gray-200 text-center shadow card-hover">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="bar-chart-3" class="w-8 h-8 text-yellow-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Dashboards Interactifs</h3>
                    <p class="text-gray-600 leading-relaxed">Visualisez vos données RH avec des graphiques dynamiques et des statistiques en temps réel.</p>
                </div>
                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-xl border border-gray-200 text-center shadow card-hover">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="file-text" class="w-8 h-8 text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Rapports PDF</h3>
                    <p class="text-gray-600 leading-relaxed">Générez automatiquement des rapports détaillés exportables en PDF pour vos analyses.</p>
                </div>
                <!-- Feature 4 -->
                <div class="bg-white p-8 rounded-xl border border-gray-200 text-center shadow card-hover">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="users" class="w-8 h-8 text-yellow-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Gestion Employés</h3>
                    <p class="text-gray-600 leading-relaxed">Base de données complète avec fiches personnelles et historique des présences.</p>
                </div>
                <!-- Feature 5 -->
                <div class="bg-white p-8 rounded-xl border border-gray-200 text-center shadow card-hover">
                    <div class="w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="shield-check" class="w-8 h-8 text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Sécurité Avancée</h3>
                    <p class="text-gray-600 leading-relaxed">Protection des données avec authentification sécurisée et contrôle d'accès par rôles.</p>
                </div>
                <!-- Feature 6 -->
                <div class="bg-white p-8 rounded-xl border border-gray-200 text-center shadow card-hover">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="smartphone" class="w-8 h-8 text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Interface Mobile</h3>
                    <p class="text-gray-600 leading-relaxed">Application responsive accessible sur tous les appareils pour un pointage nomade.</p>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 rounded-3xl p-10 text-white shadow-xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Performances en Chiffres</h2>
                <p class="text-xl text-indigo-100">Des résultats concrets pour votre gestion RH</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold mb-2">99.9%</div>
                    <div class="text-indigo-200">Disponibilité</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold mb-2">500+</div>
                    <div class="text-indigo-200">Entreprises</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold mb-2">50K+</div>
                    <div class="text-indigo-200">Employés Gérés</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold mb-2">24/7</div>
                    <div class="text-indigo-200">Support</div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-indigo-900 rounded-3xl p-10 text-white shadow-xl text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Prêt à Moderniser Votre Gestion RH ?</h2>
            <p class="text-xl text-indigo-200 mb-8">Rejoignez des centaines d'entreprises qui font confiance à notre solution</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-white text-indigo-700 px-8 py-4 rounded-lg font-semibold hover:bg-indigo-50 transition-colors flex items-center justify-center">
                        <i data-lucide="layout-dashboard" class="w-5 h-5 mr-2"></i>
                        Accéder au Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-white text-indigo-700 px-8 py-4 rounded-lg font-semibold hover:bg-indigo-50 transition-colors flex items-center justify-center">
                        <i data-lucide="user" class="w-5 h-5 mr-2"></i>
                        Se connecter
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>
    lucide.createIcons();
</script>
@endpush
@endsection