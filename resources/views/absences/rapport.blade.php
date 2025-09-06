@extends('layouts.app')

@section('title', 'Rapport des Absences')
@section('page-title', 'Rapport des Absences')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- En-tete avec controles -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">Rapport des Absences</h2>
            
            <!-- Filtres de date -->
            <form method="GET" class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium">Du:</label>
                    <input type="date" name="date_debut" value="{{ $dateDebut }}" 
                           class="border rounded px-3 py-2 text-sm">
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium">Au:</label>
                    <input type="date" name="date_fin" value="{{ $dateFin }}" 
                           class="border rounded px-3 py-2 text-sm">
                </div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                    Filtrer
                </button>
            </form>
            
            <div class="flex gap-2">
                <a href="{{ route('absences.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm">
                    ← Retour
                </a>
                <a href="{{ route('absences.export') }}?date_debut={{ $dateDebut }}&date_fin={{ $dateFin }}" 
                   class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                    📥 Exporter CSV
                </a>
            </div>
        </div>
    </div>

    <!-- Statistiques generales -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-red-600">{{ $stats['total_absences'] }}</div>
            <div class="text-sm text-gray-600">Total Absences</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-orange-600">{{ $stats['employes_avec_absences'] }}</div>
            <div class="text-sm text-gray-600">Employes Concernes</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['moyenne_par_jour'] ?? 0, 1) }}</div>
            <div class="text-sm text-gray-600">Moyenne par Jour</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Absences par employe -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold">📊 Absences par Employe</h3>
            </div>
            <div class="p-4">
                @if($absencesParEmploye->count() > 0)
                    <div class="space-y-3">
                        @foreach($absencesParEmploye as $employe)
                        <div class="flex items-center justify-between p-3 border rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-red-600 font-semibold">
                                        {{ substr($employe->prenom, 0, 1) }}{{ substr($employe->nom, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <div class="font-medium">{{ $employe->prenom }} {{ $employe->nom }}</div>
                                    <div class="text-sm text-gray-500">{{ $employe->email }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-bold text-red-600">{{ $employe->total_absences }}</div>
                                <div class="text-xs text-gray-500">absences</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <div class="text-4xl mb-2">📊</div>
                        <div>Aucune absence dans cette periode</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Absences par jour -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold">📅 Absences par Jour</h3>
            </div>
            <div class="p-4">
                @if($absencesParJour->count() > 0)
                    <div class="space-y-3">
                        @foreach($absencesParJour as $jour)
                        <div class="flex items-center justify-between p-3 border rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-blue-600 font-semibold">
                                        {{ \Carbon\Carbon::parse($jour->date_absence)->format('d') }}
                                    </span>
                                </div>
                                <div>
                                    <div class="font-medium">{{ \Carbon\Carbon::parse($jour->date_absence)->format('d/m/Y') }}</div>
                                    <div class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($jour->date_absence)->locale('fr')->isoFormat('dddd') }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-bold text-blue-600">{{ $jour->total }}</div>
                                <div class="text-xs text-gray-500">absences</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <div class="text-4xl mb-2">📅</div>
                        <div>Aucune absence dans cette periode</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Graphique simple (optionnel) -->
    @if($absencesParJour->count() > 0)
    <div class="mt-6 bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold">📈 Evolution des Absences</h3>
        </div>
        <div class="p-4">
            <div class="flex items-end justify-between h-32 space-x-2">
                @php
                    $maxAbsences = $absencesParJour->max('total');
                @endphp
                @foreach($absencesParJour->take(10) as $jour)
                    @php
                        $hauteur = $maxAbsences > 0 ? ($jour->total / $maxAbsences) * 100 : 0;
                    @endphp
                    <div class="flex flex-col items-center">
                        <div class="bg-red-500 rounded-t" 
                             style="height: {{ $hauteur }}%; width: 20px; min-height: 4px;"
                             title="{{ $jour->total }} absences le {{ \Carbon\Carbon::parse($jour->date_absence)->format('d/m') }}">
                        </div>
                        <div class="text-xs text-gray-500 mt-1 transform -rotate-45 origin-left">
                            {{ \Carbon\Carbon::parse($jour->date_absence)->format('d/m') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Periode affichee -->
    <div class="mt-6 text-center text-sm text-gray-500">
        Rapport genere pour la periode du {{ \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') }} 
        au {{ \Carbon\Carbon::parse($dateFin)->format('d/m/Y') }}
    </div>
</div>
@endsection
