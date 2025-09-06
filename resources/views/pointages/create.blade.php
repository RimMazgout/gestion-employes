@extends('layouts.app')

@section('title', 'Ajouter un pointage')
@section('page-title', 'Ajouter un pointage')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <form action="{{ route('pointages.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700">Employé (ID)</label>
            <input type="number" name="id_user" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Type d'événement</label>
            <select name="type_evenement" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                <option value="entrée">Entrée</option>
                <option value="sortie">Sortie</option>
                <option value="pause_début">Pause Début</option>
                <option value="pause_fin">Pause Fin</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Horaire</label>
            <input type="datetime-local" name="horaire" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Statut</label>
            <select name="statut" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                <option value="à temps">À temps</option>
                <option value="retard">Retard</option>
            </select>
        </div>

        <div class="text-right">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
