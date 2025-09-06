@extends('layouts.app')

@section('title', 'Historique des Absences')
@section('page-title', 'Historique des Absences')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- En-tete avec informations employe -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                    <span class="text-blue-600 font-bold text-xl">
                        {{ substr($utilisateur->prenom, 0, 1) }}{{ substr($utilisateur->nom, 0, 1) }}
                    </span>
                </div>
                <div>
                    <h2 class="text-xl font-semibold">{{ $utilisateur->prenom }} {{ $utilisateur->nom }}</h2>
                    <div class="text-gray-600">{{ $utilisateur->email }}</div>
                    <div class="text-sm text-gray-500">Role: {{ ucfirst($utilisateur->role) }}</div>
                </div>
            </div>
            
            <div class="flex gap-2">
                <a href="{{ route('absences.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm">
                    ← Retour aux Absences
                </a>
                <a href="{{ route('pointages.employee-history', $utilisateur->id_user) }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                    📊 Voir Pointages
                </a>
            </div>
        </div>
    </div>

    <!-- Statistiques de l'employe -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-red-600">{{ $absences->total() }}</div>
            <div class="text-sm text-gray-600">Total Absences</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-orange-600">
                {{ $absences->where('created_at', '>=', \Carbon\Carbon::now()->startOfMonth())->count() }}
            </div>
            <div class="text-sm text-gray-600">Ce Mois</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-blue-600">
                {{ $absences->where('created_at', '>=', \Carbon\Carbon::now()->startOfYear())->count() }}
            </div>
            <div class="text-sm text-gray-600">Cette Annee</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-green-600">
                @if($absences->count() > 0)
                    {{ number_format($absences->count() / max(1, \Carbon\Carbon::now()->diffInMonths(\Carbon\Carbon::parse($absences->first()->date_absence))), 1) }}
                @else
                    0
                @endif
            </div>
            <div class="text-sm text-gray-600">Moyenne/Mois</div>
        </div>
    </div>

    <!-- Liste des absences -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold">📝 Historique des Absences</h3>
        </div>
        <div class="p-4">
            @if($absences->count() > 0)
                <div class="space-y-4">
                    @foreach($absences as $absence)
                    <div class="border rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                                    <span class="text-red-600 font-semibold">
                                        {{ \Carbon\Carbon::parse($absence->date_absence)->format('d') }}
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <h4 class="font-medium">
                                            {{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }}
                                        </h4>
                                        <span class="text-sm text-gray-500">
                                            ({{ \Carbon\Carbon::parse($absence->date_absence)->locale('fr')->isoFormat('dddd') }})
                                        </span>
                                    </div>
                                    <div class="text-sm text-gray-600 bg-gray-50 p-3 rounded">
                                        <strong>Motif:</strong> {{ $absence->motif }}
                                    </div>
                                    <div class="text-xs text-gray-400 mt-2">
                                        Enregistre le {{ \Carbon\Carbon::parse($absence->created_at)->format('d/m/Y à H:i') }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-1 ml-4">
                                <button onclick="modifierAbsence({{ $absence->id_absence }}, '{{ addslashes($absence->motif) }}')"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs">
                                    ✏️ Modifier
                                </button>
                                <button onclick="supprimerAbsence({{ $absence->id_absence }})"
                                        class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                                    🗑️ Supprimer
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $absences->links() }}
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <div class="text-6xl mb-4">📝</div>
                    <div class="text-xl mb-2">Aucune absence enregistree</div>
                    <div class="text-sm">Cet employe n'a aucune absence dans son historique.</div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal pour modifier absence -->
<div id="modalModifier" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Modifier l'absence</h3>
            <form id="formModifier">
                <input type="hidden" id="absenceId" name="absence_id">
                
                <div class="mb-4">
                    <label for="motifModifier" class="block text-sm font-medium mb-2">Motif de l'absence:</label>
                    <textarea id="motifModifier" name="motif" rows="3" 
                              class="w-full border rounded px-3 py-2 text-sm"
                              placeholder="Saisissez le motif de l'absence..." required></textarea>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                        Modifier
                    </button>
                    <button type="button" onclick="fermerModalModifier()" 
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function modifierAbsence(absenceId, motif) {
    document.getElementById('absenceId').value = absenceId;
    document.getElementById('motifModifier').value = motif;
    document.getElementById('modalModifier').classList.remove('hidden');
}

function fermerModalModifier() {
    document.getElementById('modalModifier').classList.add('hidden');
    document.getElementById('formModifier').reset();
}

// Soumission du formulaire de modification
document.getElementById('formModifier').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const absenceId = document.getElementById('absenceId').value;
    
    fetch(`/absences/${absenceId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-HTTP-Method-Override': 'PUT'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Erreur: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue');
    });
});

// Supprimer une absence
function supprimerAbsence(absenceId) {
    if (confirm('Etes-vous sur de vouloir supprimer cette absence ?')) {
        fetch(`/absences/${absenceId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue');
        });
    }
}
</script>
@endsection
