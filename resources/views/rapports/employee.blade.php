@extends('layouts.app')

@section('title', 'Rapport Employé')
@section('page-title', 'Rapport de ' . ($utilisateur->prenom ?? $utilisateur->first_name) . ' ' . ($utilisateur->nom ?? $utilisateur->name))

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Infos employé -->
    <div class="bg-white p-6 rounded-xl shadow-lg mb-8 border border-gray-100">
        <h2 class="text-xl font-semibold mb-2">Informations</h2>
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-2xl font-bold text-white">
                {{ substr($utilisateur->prenom ?? $utilisateur->first_name, 0, 1) }}{{ substr($utilisateur->nom ?? $utilisateur->name, 0, 1) }}
            </div>
            <div>
                <div class="font-medium text-lg">
                    {{ $utilisateur->prenom ?? $utilisateur->first_name }} {{ $utilisateur->nom ?? $utilisateur->name }}
                </div>
                <div class="text-gray-500">{{ $utilisateur->email }}</div>
                <div class="text-xs text-gray-400 mt-1">ID: {{ $utilisateur->id_user ?? $utilisateur->id }}</div>
            </div>
        </div>
    </div>

    <!-- Pointages -->
 
    <div class="bg-white p-6 rounded-xl shadow-lg mb-8 border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Pointages ({{ $dateDebut }} au {{ $dateFin }})</h3>
            <button class="px-3 py-1 text-sm bg-indigo-100 text-indigo-700 rounded-lg hover:bg-indigo-200transition">
                Exporter
            </button>
        </div>
        
        @if($pointages && $pointages->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Date/Heure</th>
                            <th class="px-4 py-2 text-left">Type</th>
                            <th class="px-4 py-2 text-left">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($pointages as $p)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($p->horaire)->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2">
                                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full
                                        {{ $p->type_evenement === 'entrée' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($p->type_evenement) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2">
                                    <span class="inline-flex items-center px-2 py-1 text-xs font-mediumrounded-full
                                        {{ $p->statut === 'à temps' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($p->statut) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center text-gray-500 py-6">
                <i data-lucide="calendar" class="h-6 w-6 mx-auto text-gray-400"></i>
                <p class="mt-2">Aucun pointage pour cette période.</p>
            </div>
        @endif
    </div>

    <!-- Absences --> 
    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
        <div class="flex items-centerjustify-between mb-4">
            <h3 class="text-lgfont-semibold">Absences ({{ $dateDebut }} au {{ $dateFin }})</h3>
            <button class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded-lghover:bg-red-200transition">
                Exporter
            </button>
        </div>
        
        @if($absences && $absences->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left">Date</th>
                            <th class="px-4 py-2 text-left">Motif</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($absences as $a)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($a->date_absence)->format('d/m/Y') }}</td>
                                <td class="px-4 py-2">{{ $a->motif ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center text-gray-500 py-6">
                <i data-lucide="x-circle" class="h-6 w-6 mx-auto text-gray-400"></i>
                <p class="mt-2">Aucune absence pour cette période.</p>
            </div>
        @endif
    </div>
</div>
@endsection