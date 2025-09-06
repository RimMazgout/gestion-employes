@extends('layouts.app')

@section('title', 'Rapport Global')
@section('page-title', 'Tous les Pointages')

@section('content')
<!-- Barre d'en-tête avec filtre -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Tous les Employés</h3>
        <form method="GET" action="{{ route('rapports.index') }}" class="flex items-center gap-4">
            <input type="date" name="date_debut" value="{{ $dateDebut }}" class="border border-gray-300 rounded-md px-3 py-2">
            <input type="date" name="date_fin" value="{{ $dateFin }}" class="border border-gray-300 rounded-md px-3 py-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                <i data-lucide="filter" class="h-4 w-4 inline mr-1"></i> Filtrer
            </button>
        </form>
    </div>

    <!-- Tableau des employés -->
    <div class="overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Nom</th>
                    <th class="px-4 py-2 text-left">Prénom</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Rôle</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($allEmployees as $emp)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-4 py-2">{{ $emp->nom ?? $emp->first_name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $emp->prenom ?? $emp->last_name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $emp->email }}</td>
                        <td class="px-4 py-2">
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full
                                {{ $emp->role === 'admin' ? 'bg-red-100 text-red-800' :
                                   ($emp->role === 'responsable_rh' ? 'bg-purple-100 text-purple-800' :
                                   ($emp->role === 'user' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ ucfirst($emp->role) }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <a href="{{ route('rapports.employee', $emp->id_user ?? $emp->id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                                <i data-lucide="eye" class="h-4 w-4"></i> Voir le rapport
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Section des pointages -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Pointages ({{ $dateDebut }} au {{ $dateFin }})</h3>

    @if($pointages && $pointages->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Date/Heure</th>
                        <th class="px-4 py-2 text-left">Employé</th>
                        <th class="px-4 py-2 text-left">Type</th>
                        <th class="px-4 py-2 text-left">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($pointages as $p)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($p->horaire)->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-2">{{ $p->nom ?? $p->email }}</td>
                            <td class="px-4 py-2">
                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full
                                    {{ $p->type_evenement === 'entrée' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst($p->type_evenement) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full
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
@endsection