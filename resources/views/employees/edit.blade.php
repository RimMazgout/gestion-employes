  @extends('layouts.app')

  @section('title', 'Modifier un Employé')

  @section('content')
  <div class="max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-lg">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-semibold text-gray-800">Modifier {{ $employee->prenom }} {{ $employee->nom }}</h1>
      <a href="{{ route('employees.index') }}" class="text-blue-600 hover:underline">← Retour à la liste</a>
    </div>

    @if(session('success'))
      <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
      </div>
    @endif

    <form method="POST" action="{{ route('employees.update', $employee) }}" class="space-y-6">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <!-- Nom -->
        <div>
          <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
          <input
            type="text"
            name="nom"
            id="nom"
            value="{{ old('nom', $employee->nom) }}"
            required
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          >
          @error('nom')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <!-- Prénom -->
        <div>
          <label for="prenom" class="block text-sm font-medium text-gray-700">Prénom</label>
          <input
            type="text"
            name="prenom"
            id="prenom"
            value="{{ old('prenom', $employee->prenom) }}"
            required
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          >
          @error('prenom')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <!-- Email -->
        <div class="sm:col-span-2">
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input
            type="email"
            name="email"
            id="email"
            value="{{ old('email', $employee->email) }}"
            required
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          >
          @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <!-- Téléphone -->
        <div>
          <label for="tel" class="block text-sm font-medium text-gray-700">Téléphone</label>
          <input
            type="text"
            name="tel"
            id="tel"
            value="{{ old('tel', $employee->tel) }}"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          >
          @error('tel')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <!-- Âge -->
        <div>
          <label for="age" class="block text-sm font-medium text-gray-700">Âge</label>
          <input
            type="number"
            name="age"
            id="age"
            value="{{ old('age', $employee->age) }}"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          >
          @error('age')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <!-- Bloc Rôle -->
  <div class="sm:col-span-2 relative">
    <label for="role" class="block text-sm font-medium text-gray-700">Rôle</label>
    <select
      name="role"
      id="role"
      required
      class="mt-1 block w-full appearance-none rounded-lg border border-gray-200 bg-white py-2 px-3 pr-8 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
    >
      @foreach(['user','gate','manager','admin'] as $option)
        <option value="{{ $option }}" 
          {{ old('role', $employee->role) === $option ? 'selected' : '' }}>
          {{ ucfirst($option) }}
        </option>
      @endforeach
    </select>
    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
      <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </div>
    @error('role')
      <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
  </div>


        <!-- Mot de passe (optionnel) -->
        <div class="sm:col-span-2">
          <label for="password" class="block text-sm font-medium text-gray-700">Nouveau mot de passe (facultatif)</label>
          <input
            type="password"
            name="password"
            id="password"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          >
          @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <!-- Confirmation du mot de passe -->
        <div class="sm:col-span-2">
          <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer mot de passe</label>
          <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          >
        </div>
      </div>

      <div class="flex justify-end">
        <button
          type="submit"
          class="inline-flex items-center px-6 py-3 bg-yellow-500 text-white font-medium rounded-md shadow hover:bg-yellow-600 transition"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
          Mettre à jour
        </button>
      </div>
    </form>
  </div>
  @endsection
