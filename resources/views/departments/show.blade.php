@extends('layouts.app')

@section('title', 'Departement - ' . $departement->nom)
@section('page-title', 'Departement - ' . $departement->nom)

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- En-tete du departement -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                    <span class="text-blue-600 font-bold text-2xl">
                        {{ substr($departement->nom, 0, 2) }}
                    </span>
                </div>
                <div>
                    <h2 class="text-2xl font-semibold">{{ $departement->nom }}</h2>
                    <div class="text-gray-600">ID: {{ $departement->id_departement }}</div>
                    @if($departement->manager_nom)
                        <div class="text-sm text-gray-500 mt-1">
                            👤 Manager: {{ $departement->manager_prenom }} {{ $departement->manager_nom }}
                        </div>
                    @else
                        <div class="text-sm text-gray-400 mt-1">
                            👤 Aucun manager assigne
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="flex gap-2">
                <a href="{{ route('departments.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm">
                    ← Retour
                </a>
                <button onclick="modifierDepartement()" 
                        class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded text-sm">
                    ✏️ Modifier
                </button>
            </div>
        </div>
    </div>

    <!-- Statistiques du departement -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-blue-600">{{ $stats['total_employes'] }}</div>
            <div class="text-sm text-gray-600">Total Employes</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-green-600">{{ $stats['presents_today'] }}</div>
            <div class="text-sm text-gray-600">Presents Aujourd'hui</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-red-600">{{ $stats['absences_mois'] }}</div>
            <div class="text-sm text-gray-600">Absences ce Mois</div>
        </div>
    </div>

    <!-- Liste des employes -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold">👥 Employes du Departement ({{ $employes->count() }})</h3>
                <button onclick="assignerEmploye()" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                    ➕ Assigner Employe
                </button>
            </div>
        </div>
        <div class="p-4">
            @if($employes->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($employes as $employe)
                    <div class="border rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-gray-600 font-semibold">
                                        {{ substr($employe->prenom, 0, 1) }}{{ substr($employe->nom, 0, 1) }}
                                    </span>
                                </div>
                                <div>
                                    <div class="font-medium">{{ $employe->prenom }} {{ $employe->nom }}</div>
                                    <div class="text-sm text-gray-500">{{ $employe->email }}</div>
                                </div>
                            </div>
                            <div class="flex gap-1">
                                <button onclick="voirEmploye({{ $employe->id_user }})"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs">
                                    👁️
                                </button>
                                <button onclick="retirerEmploye({{ $employe->id_user }}, '{{ $employe->prenom }} {{ $employe->nom }}')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                                    ❌
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-sm text-gray-600">
                            <div>📧 {{ $employe->email }}</div>
                            @if($employe->tel)
                                <div>📞 {{ $employe->tel }}</div>
                            @endif
                            <div>👤 {{ ucfirst($employe->role) }}</div>
                        </div>
                        
                        <!-- Statut presence aujourd'hui -->
                        @php
                            $presentAujourdhui = DB::table('pointages')
                                ->where('id_user', $employe->id_user)
                                ->whereDate('horaire', now()->toDateString())
                                ->where('type_evenement', 'entree')
                                ->exists();
                        @endphp
                        
                        <div class="mt-3 text-center">
                            @if($presentAujourdhui)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">
                                    ✅ Present
                                </span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">
                                    ❌ Absent
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <div class="text-6xl mb-4">👥</div>
                    <div class="text-xl mb-2">Aucun employe assigne</div>
                    <div class="text-sm mb-4">Ce departement n'a pas encore d'employes</div>
                    <button onclick="assignerEmploye()" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                        ➕ Assigner un Employe
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Graphique de presence (simple) -->
    @if($employes->count() > 0)
    <div class="mt-6 bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold">📊 Apercu de la Presence</h3>
        </div>
        <div class="p-4">
            <div class="flex items-center justify-center h-32">
                @php
                    $tauxPresence = $stats['total_employes'] > 0 ? 
                        round(($stats['presents_today'] / $stats['total_employes']) * 100) : 0;
                @endphp
                
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">{{ $tauxPresence }}%</div>
                    <div class="text-gray-600">Taux de presence aujourd'hui</div>
                    <div class="text-sm text-gray-500 mt-1">
                        {{ $stats['presents_today'] }} / {{ $stats['total_employes'] }} employes
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal pour assigner employe -->
<div id="modalAssigner" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">Assigner un Employe</h3>
            <form id="formAssigner">
                <div class="mb-4">
                    <label for="employe_id" class="block text-sm font-medium mb-2">Selectionner un employe:</label>
                    <select id="employe_id" name="employe_id" 
                            class="w-full border rounded px-3 py-2 text-sm" required>
                        <option value="">-- Choisir un employe --</option>
                        <!-- Options seront chargees via JavaScript -->
                    </select>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                        Assigner
                    </button>
                    <button type="button" onclick="fermerModalAssigner()" 
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Modifier departement
function modifierDepartement() {
    // Rediriger vers la page d'edition ou ouvrir un modal
    window.location.href = `/departments/{{ $departement->id_departement }}/edit`;
}

// Voir employe
function voirEmploye(id) {
    window.location.href = `/employees/${id}`;
}

// Retirer employe du departement
function retirerEmploye(id, nom) {
    if (confirm(`Retirer "${nom}" de ce departement ?`)) {
        // Mettre id_departement a null pour cet employe
        const formData = new FormData();
        formData.append('id_departement', '');
        formData.append('_method', 'PUT');
        
        fetch(`/employees/${id}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Employe retire du departement');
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

// Assigner employe
function assignerEmploye() {
    // Charger la liste des employes sans departement
    fetch('/api/employees-without-department')
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('employe_id');
            select.innerHTML = '<option value="">-- Choisir un employe --</option>';
            
            data.forEach(employe => {
                const option = document.createElement('option');
                option.value = employe.id_user;
                option.textContent = `${employe.prenom} ${employe.nom} (${employe.email})`;
                select.appendChild(option);
            });
            
            document.getElementById('modalAssigner').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement des employes');
        });
}

// Fermer modal assigner
function fermerModalAssigner() {
    document.getElementById('modalAssigner').classList.add('hidden');
}

// Soumission formulaire assigner
document.getElementById('formAssigner').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const employeId = document.getElementById('employe_id').value;
    
    if (!employeId) {
        alert('Veuillez selectionner un employe');
        return;
    }
    
    const formData = new FormData();
    formData.append('id_departement', '{{ $departement->id_departement }}');
    formData.append('_method', 'PUT');
    
    fetch(`/employees/${employeId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Employe assigne au departement');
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
</script>
@endsection
