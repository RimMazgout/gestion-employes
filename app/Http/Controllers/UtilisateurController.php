<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    // 1) Affiche la liste
    public function index()
    {
        // Récupère tous les comptes de type "employé"
        $employees = User::where('role', '!=', 'gate')
                        ->get();
        return view('employees.index', compact('employees'));
    }

    // 2) Formulaire de création
    public function create()
    {
        return view('employees.create');
    }

    // 3) Sauvegarde du nouveau
    public function store(Request $request)
    {
        $data = $request->validate([
            'email'  => 'required|email|unique:utilisateurs,email',
            'nom'    => 'required',
            'prenom' => 'required',
            'tel'    => 'nullable',
            'age'    => 'nullable|integer',
            'password' => 'required|confirmed|min:6',
        ]);
        $data['role']     = 'employe';
        $data['password'] = bcrypt($data['password']);

        User::create($data);

        return redirect()->route('employees.index')
                         ->with('success','Employé créé.');
    }

    // 4) Afficher le formulaire d’édition
    public function edit(User $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    // 5) Mettre à jour
    public function update(Request $request, User $employee)
    {
        $data = $request->validate([
            'email'    => 'required|email|unique:utilisateurs,email,'.$employee->id_user.',id_user',
            'nom'      => 'required',
            'prenom'   => 'required',
            'tel'      => 'nullable',
            'age'      => 'nullable|integer',
            'password' => 'nullable|confirmed|min:6',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        $employee->update($data);

        return redirect()->route('employees.index')
                         ->with('success','Employé mis à jour.');
    }

    // 6) Supprimer
    public function destroy(User $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
                         ->with('success','Employé supprimé.');
    }
}
