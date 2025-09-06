@extends('layouts.app')

@section('title', 'Scanner QR - Instructions')
@section('page-title', 'Comment utiliser le scanner QR')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <!-- Instructions principales -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center mb-4">
            <div class="p-3 bg-blue-100 rounded-lg">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 16h4m-4 0v4m-4-4h2m2-6V4a1 1 0 00-1-1H9a1 1 0 00-1 1v2M7 7h10"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h2 class="text-2xl font-bold text-gray-900">Scanner QR pour Pointage</h2>
                <p class="text-gray-600">Suivez ces étapes pour enregistrer votre pointage</p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Étapes -->
            <div>
                <h3 class="text-lg font-semibold mb-4 text-gray-800">📋 Étapes à suivre :</h3>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <span class="flex-shrink-0 w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-bold">1</span>
                        <div class="ml-3">
                            <p class="font-medium text-gray-900">Cliquez sur "Scanner QR"</p>
                            <p class="text-sm text-gray-600">Vous serez redirigé vers l'application de scan</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <span class="flex-shrink-0 w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-bold">2</span>
                        <div class="ml-3">
                            <p class="font-medium text-gray-900">Connectez-vous si nécessaire</p>
                            <p class="text-sm text-gray-600">Utilisez vos identifiants employé</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <span class="flex-shrink-0 w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm font-bold">3</span>
                        <div class="ml-3">
                            <p class="font-medium text-gray-900">Scannez le QR Code</p>
                            <p class="text-sm text-gray-600">Pointez votre caméra vers le code QR affiché</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <span class="flex-shrink-0 w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center text-sm font-bold">✓</span>
                        <div class="ml-3">
                            <p class="font-medium text-gray-900">Pointage enregistré</p>
                            <p class="text-sm text-gray-600">Votre pointage apparaîtra automatiquement ici</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div>
                <h3 class="text-lg font-semibold mb-4 text-gray-800">ℹ️ Informations importantes :</h3>
                <div class="space-y-3">
                    <div class="p-3 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-sm text-green-800">
                            <strong>Synchronisation automatique :</strong> Vos pointages sont synchronisés automatiquement entre l'app QR et ce système.
                        </p>
                    </div>
                    
                    <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-blue-800">
                            <strong>Types de pointage :</strong> Le système détecte automatiquement s'il s'agit d'une entrée, sortie, ou pause.
                        </p>
                    </div>
                    
                    <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-sm text-yellow-800">
                            <strong>Retards :</strong> Les pointages après 8h15 sont automatiquement marqués comme "retard".
                        </p>
                    </div>
                    
                    <div class="p-3 bg-purple-50 border border-purple-200 rounded-lg">
                        <p class="text-sm text-purple-800">
                            <strong>Historique :</strong> Consultez votre historique de pointages dans la section "Pointages".
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Boutons d'action -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="https://employee_portal.youmrabti.com/#/login" 
               target="_blank"
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg flex items-center justify-center font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 16h4m-4 0v4m-4-4h2m2-6V4a1 1 0 00-1-1H9a1 1 0 00-1 1v2M7 7h10"></path>
                </svg>
                Ouvrir l'App Scanner QR
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
            
            <a href="{{ route('pointages.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg flex items-center justify-center font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                Retour aux Pointages
            </a>
        </div>
    </div>

    <!-- Support -->
    <div class="bg-gray-50 p-6 rounded-lg">
        <div class="text-center">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Besoin d'aide ?</h3>
            <p class="text-gray-600 mb-4">
                Si vous rencontrez des problèmes avec le scanner QR, contactez le service RH.
            </p>
            <div class="flex justify-center space-x-4">
                <span class="text-sm text-gray-500">📧 rh@entreprise.com</span>
                <span class="text-sm text-gray-500">📞 +212 5 22 00 00 00</span>
            </div>
        </div>
    </div>
</div>
@endsection
