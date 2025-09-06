@extends('layouts.app')

@section('title', 'Gestion des Departements')
@section('page-title', 'Gestion des Departements')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- En-tete avec statistiques -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-blue-600">{{ $stats['total_departements'] }}</div>
            <div class="text-sm text-gray-600">Total Departements</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-green-600">{{ $stats['total_employes'] }}</div>
            <div class="text-sm text-gray-600">Total Employes</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-orange-600">{{ $stats['departements_avec_manager'] }}</div>
            <div class="text-sm text-gray-600">Avec Manager</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow">
            <div class="text-2xl font-bold text-purple-600">{{ $stats['moyenne_employes_par_dept'] }}</div>
            <div class="text-sm text-gray-600">Moy. Employes/Dept</div>
        </div>
    </div>

    <!-- Controles -->
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">Liste des Departements</h2>
            
            <div class="flex gap-2">
                <button onclick="ouvrirModalCreation()" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                    ➕ Nouveau Departement
                </button>
                <button onclick="creerDepartementsParDefaut()" 
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                    🏢 Departements par Defaut
                </button>
            </div>
        </div>
    </div>

    <!-- Liste des departements -->
    <div class="bg-white rounded-lg shadow">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold">📋 Departements ({{ $departements->count() }})</h3>
        </div>
        <div class="p-4">
            @if($departements->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($departements as $departement)
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                        <!-- En-tete du departement -->
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <span class="text-blue-600 font-bold text-lg">
                                        {{ substr($departement->nom, 0, 2) }}
                                    </span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-lg">{{ $departement->nom }}</h4>
                                    <div class="text-sm text-gray-500">ID: {{ $departement->id_departement }}</div>
                                </div>
                            </div>
                            <div class="flex gap-1">
                                <button onclick="voirDepartement({{ $departement->id_departement }})"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs">
                                    👁️
                                </button>
                                <button onclick="modifierDepartement({{ $departement->id_departement }}, '{{ $departement->nom }}', {{ $departement->id_user_manager ?? 'null' }})"
                                        class="bg-orange-500 hover:bg-orange-600 text-white px-2 py-1 rounded text-xs">
                                    ✏️
                                </button>
                                <button onclick="supprimerDepartement({{ $departement->id_departement }}, '{{ $departement->nom }}')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                                    🗑️
                                </button>
                            </div>
                        </div>

                        <!-- Manager -->
                        <div class="mb-3">
                            @if($departement->manager_nom)
                                <div class="flex items-center text-sm">
                                    <span class="text-gray-600 mr-2">👤 Manager:</span>
                                    <span class="font-medium">{{ $departement->manager_prenom }} {{ $departement->manager_nom }}</span>
                                </div>
                                <div class="text-xs text-gray-500 ml-6">{{ $departement->manager_email }}</div>
                            @else
                                <div class="text-sm text-gray-400">
                                    <span class="mr-2">👤</span>Aucun manager assigne
                                </div>
                            @endif
                        </div>

                        <!-- Statistiques -->
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div class="bg-gray-50 rounded p-2">
                                <div class="text-lg font-bold text-blue-600">{{ $departement->nb_employes }}</div>
                                <div class="text-xs text-gray-600">Employes</div>
                            </div>
                            <div class="bg-gray-50 rounded p-2">
                                <div class="text-lg font-bold text-green-600">{{ $departement->presents_today }}</div>
                                <div class="text-xs text-gray-600">Presents</div>
                            </div>
                            <div class="bg-gray-50 rounded p-2">
                                <div class="text-lg font-bold text-red-600">{{ $departement->absents_today }}</div>
                                <div class="text-xs text-gray-600">Absents</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <div class="text-6xl mb-4">🏢</div>
                    <div class="text-xl mb-2">Aucun departement</div>
                    <div class="text-sm mb-4">Commencez par creer votre premier departement</div>
                    <button onclick="ouvrirModalCreation()" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                        ➕ Creer un Departement
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal pour creer/modifier departement -->
<div id="modalDepartement" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <h3 id="modalTitle" class="text-lg font-semibold mb-4">Nouveau Departement</h3>
            <form id="formDepartement">
                <input type="hidden" id="departementId" name="departement_id">
                
                <div class="mb-4">
                    <label for="nom" class="block text-sm font-medium mb-2">Nom du departement:</label>
                    <input type="text" id="nom" name="nom" 
                           class="w-full border rounded px-3 py-2 text-sm"
                           placeholder="Ex: Ressources Humaines" required>
                </div>
                
                <div class="mb-4">
                    <label for="id_user_manager" class="block text-sm font-medium mb-2">Manager (optionnel):</label>
                    <select id="id_user_manager" name="id_user_manager" 
                            class="w-full border rounded px-3 py-2 text-sm">
                        <option value="">-- Aucun manager --</option>
                        @foreach($utilisateurs as $utilisateur)
                            <option value="{{ $utilisateur->id_user }}">
                                {{ $utilisateur->prenom }} {{ $utilisateur->nom }} ({{ $utilisateur->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" id="btnSubmit" 
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                        Creer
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

<script>
let modeEdition = false;

// Ouvrir modal pour creation
function ouvrirModalCreation() {
    modeEdition = false;
    document.getElementById('modalTitle').textContent = 'Nouveau Departement';
    document.getElementById('btnSubmit').textContent = 'Creer';
    document.getElementById('formDepartement').reset();
    document.getElementById('departementId').value = '';
    document.getElementById('modalDepartement').classList.remove('hidden');
}

// Ouvrir modal pour modification
function modifierDepartement(id, nom, managerId) {
    modeEdition = true;
    document.getElementById('modalTitle').textContent = 'Modifier Departement';
    document.getElementById('btnSubmit').textContent = 'Modifier';
    document.getElementById('departementId').value = id;
    document.getElementById('nom').value = nom;
    document.getElementById('id_user_manager').value = managerId || '';
    document.getElementById('modalDepartement').classList.remove('hidden');
}

// Fermer modal
function fermerModal() {
    document.getElementById('modalDepartement').classList.add('hidden');
    document.getElementById('formDepartement').reset();
}

// Voir departement
function voirDepartement(id) {
    window.location.href = `/departments/${id}`;
}

// Soumission du formulaire
document.getElementById('formDepartement').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const departementId = document.getElementById('departementId').value;
    
    let url = '/departments';
    let method = 'POST';
    
    if (modeEdition) {
        url = `/departments/${departementId}`;
        formData.append('_method', 'PUT');
    }
    
    fetch(url, {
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

// Supprimer departement
function supprimerDepartement(id, nom) {
    if (confirm(`Etes-vous sur de vouloir supprimer le departement "${nom}" ?`)) {
        fetch(`/departments/${id}`, {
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

// Creer departements par defaut
function creerDepartementsParDefaut() {
    if (confirm('Creer les departements par defaut (RH, IT, Commercial, Production) ?')) {
        const departements = [
            'Ressources Humaines',
            'Informatique',
            'Commercial',
            'Production',
            'Comptabilite'
        ];
        
        let promises = departements.map(nom => {
            const formData = new FormData();
            formData.append('nom', nom);
            
            return fetch('/departments', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
        });
        
        Promise.all(promises)
            .then(() => {
                alert('Departements par defaut crees avec succes !');
                location.reload();
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de la creation des departements');
            });
    }
}
</script>
@endsection
