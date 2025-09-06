
@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 flex items-center justify-center">
    <div class="relative w-full max-w-md mx-auto">
        <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-8 -left-8 w-48 h-48 bg-white/5 rounded-full blur-3xl"></div>
        <div class="relative z-10 bg-white/90 backdrop-blur-lg rounded-3xl shadow-xl p-8 md:p-10">
            <h2 class="text-3xl font-bold text-indigo-700 mb-6 text-center">Connexion</h2>
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 bg-indigo-50 text-gray-900 placeholder-gray-400 transition">
                    @error('email')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 bg-indigo-50 text-gray-900 placeholder-gray-400 transition">
                    @error('password')<div class="text-red-500 text-sm mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-600">Se souvenir de moi</label>
                </div>
                <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 text-white font-semibold rounded-lg shadow hover:from-indigo-700 hover:via-purple-700 hover:to-indigo-900 transition">Se connecter</button>
            </form>
        </div>
    </div>
</div>
@endsection
