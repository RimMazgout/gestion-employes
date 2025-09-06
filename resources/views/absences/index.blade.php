@extends('layouts.app')

@section('title', 'Gestion des Absences')
@section('page-title', 'Gestion des Absences')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- En-tete avec statistiques -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-blue-600">{{ $stats['total_employes'] }}</div>
            <div class="text-sm text-gray-600">Total Employes</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-green-600">{{ $stats['presents'] }}</div>
            <div class="text-sm text-gray-600">Presents</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-orange-600">{{ $stats['absents_non_justifies'] }}</div>
            <div class="text-sm text-gray-600">Absents Non Justifies</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-red-600">{{ $stats['absents_justifies'] }}</div>
            <div class="text-sm text-gray-600">Absents Justifies</div>
        </div>
    </div>

    <!-- Controles -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <h2 class="text-xl font-semibold">Absences du {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</h2>
                
                <!-- Selecteur de date -->
                <form method="GET" class="flex items-center gap-2">
                    <input type="date" name="date" value="{{ $date }}" 
                           class="border rounded px-3 py-2 text-sm"
                           onchange="this.form.submit()">
                </form>
            </div>
            
            <div class="flex gap-2">
                <button onclick="detecterAbsences()" 
                        class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded text-sm">
                    🔍 Detecter Absences
                </button>
                <a href="{{ route('absences.rapport') }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                    📊 Rapport
                </a>
                <a href="{{ route('absences.export') }}?date_debut={{ $date }}&date_fin={{ $date }}" 
                   class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                    📥 Exporter
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Employes Absents Non Justifies -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold text-orange-600">
                    🚫 Absents Non Justifies ({{ $absents->count() }})
                </h3>
            </div>
            <div class="p-4">
                @if($absents->count() > 0)
                    <div class="space-y-3">
                        @foreach($absents as $absent)
                        <div class="flex items-center justify-between p-3 border rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-orange-600 font-semibold">
                                        {{ substr($absent->prenom, 0, 1) }}{{ substr($absent->nom, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <div class="font-medium">{{ $absent->prenom }} {{ $absent->nom }}</div>
                                    <div class="text-sm text-gray-500">{{ $absent->email }}</div>
                                </div>
                            </div>
                            <button onclick="marquerAbsent({{ $absent->id_user }}, '{{ $absent->prenom }} {{ $absent->nom }}')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                Marquer Absent
                            </button>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <div class="text-4xl mb-2">✅</div>
                        <div>Tous les employes sont presents !</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Absences Justifiees -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold text-red-600">
                    📝 Absences Justifiees ({{ $absences->count() }})
                </h3>
            </div>
            <div class="p-4">
                @if($absences->count() > 0)
                    <div class="space-y-3">
                        @foreach($absences as $absence)
                        <div class="p-3 border rounded-lg">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                        <span class="text-red-600 font-semibold">
                                            {{ substr($absence->prenom, 0, 1) }}{{ substr($absence->nom, 0, 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ $absence->prenom }} {{ $absence->nom }}</div>
                                        <div class="text-sm text-gray-500">{{ $absence->email }}</div>
                                    </div>
                                </div>
                                <div class="flex gap-1">
                                    <button onclick="modifierAbsence({{ $absence->id_absence }}, '{{ addslashes($absence->motif) }}')"
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs">
                                        ✏️
                                    </button>
                                    <button onclick="supprimerAbsence({{ $absence->id_absence }})"
                                            class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                                        🗑️
                                    </button>
                                </div>
                            </div>
                            <div class="text-sm text-gray-600 bg-gray-50 p-2 rounded">
                                <strong>Motif:</strong> {{ $absence->motif }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <div class="text-4xl mb-2">📝</div>
                        <div>Aucune absence justifiee aujourd'hui</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal pour marquer absent -->
<div id="modalAbsent" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Marquer comme absent</h3>
            <form id="formAbsent">
                <input type="hidden" id="userId" name="id_user">
                <input type="hidden" name="date_absence" value="{{ $date }}">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Employe:</label>
                    <div id="employeNom" class="text-gray-700"></div>
                </div>
                
                <div class="mb-4">
                    <label for="motif" class="block text-sm font-medium mb-2">Motif de l'absence:</label>
                    <textarea id="motif" name="motif" rows="3" 
                              class="w-full border rounded px-3 py-2 text-sm"
                              placeholder="Saisissez le motif de l'absence..." required></textarea>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                        Confirmer
                    </button>
                    <button type="button" onclick="fermerModal()" 
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm">
                        Annuler
                    </button>
                </div>
            </form>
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
// Fonctions JavaScript pour la gestion des absences
function marquerAbsent(userId, nom) {
    document.getElementById('userId').value = userId;
    document.getElementById('employeNom').textContent = nom;
    document.getElementById('modalAbsent').classList.remove('hidden');
}

function fermerModal() {
    document.getElementById('modalAbsent').classList.add('hidden');
    document.getElementById('formAbsent').reset();
}

function modifierAbsence(absenceId, motif) {
    document.getElementById('absenceId').value = absenceId;
    document.getElementById('motifModifier').value = motif;
    document.getElementById('modalModifier').classList.remove('hidden');
}

function fermerModalModifier() {
    document.getElementById('modalModifier').classList.add('hidden');
    document.getElementById('formModifier').reset();
}

// Soumission du formulaire d'absence
document.getElementById('formAbsent').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('{{ route("absences.store") }}', {
        method: 'POST',
        body: formData,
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
});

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

// Detecter automatiquement les absences
function detecterAbsences() {
    if (confirm('Detecter automatiquement les absences pour cette date ?')) {
        fetch('{{ route("absences.detecter") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                date: '{{ $date }}'
            })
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
