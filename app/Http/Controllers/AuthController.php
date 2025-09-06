<?php
namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1) Affiche le formulaire
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 2) Traite la soumission
    public function login(Request $request)
    {
        $request->validate([
           'email'    => 'required|email',
           'password' => 'required',
        ]);

        $user = Utilisateur::where('email', $request->email)->first();
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['email' => 'Identifiants invalides'])
                ->withInput();
        }

        // Passe true/false selon la case cochée
        Auth::login($user, $request->has('remember'));
        return redirect()->intended('dashboard');
    }

    // 3) Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
