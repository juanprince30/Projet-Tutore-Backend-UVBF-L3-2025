<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Exception;

class AuthController extends Controller
{
    public function show_login(){
        return view('auth.login_admin');
    }

    public function login(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:200',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->withInput();
        }

        $credentials = $request->only('email', 'password');


        // Vérifie si le rôle est bien 'admin'
        if ($user->role !== 'admin' && $user->role !== 'pharmacien') {
            return back()->withErrors(['email' => 'Vous n\'êtes pas autorisé à accéder à cette page.']);
        }

        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email' => trans('auth.failed')]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('main')->with('success', 'Connexion réussie !');
    }


    public function logout(Request $resquest)
    {
        Auth::logout();
        return redirect()->route('main')->with('success', 'Déconnexion réussie.');
    }
}
