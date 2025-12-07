<?php

namespace App\Http\Controllers;

use App\Models\DrugStore;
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


class DrugStoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $drugstores = DrugStore::all();
            return view('drugstore', compact('drugstores'));
        } else {
            return redirect()->route('main')->with('error', 'Accès refusé. Vous n\'êtes pas autorisé.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return view('add_drugstore');
        } else {
            return redirect()->route('main')->with('error', 'Accès refusé. Vous n\'êtes pas autorisé.');
        }
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            $validator = Validator::make($request->all(), [
                'telephone'=>'required|digits_between:8,15',
                'name'=>'required',
                'email_drugstore'=>'required|string|email',
                'email' => 'required|string|email|unique:users|max:200',
                'password' => 'required|string|min:8',
                'addresse'=>'required|string',
                'nom_drugstore'=>'required|string',
                'ville'=>'required|string',
                'localisation'=>'required|string',
                'prenom'=>'required|string|',
            ]);
    
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            try {
                $user = User::create([
                    'prenom'   => $request->prenom,
                    'name'     => $request->name,
                    'email'    => $request->email,
                    'password' => bcrypt($request->password),
                    'role'     => 'pharmacien',
                ]);

                $drugstore= DrugStore::create([
                    'telephone'=>$request->telephone,
                    'email_drugstore'=>$request->email_drugstore,
                    'addresse'=>$request->addresse,
                    'nom_drugstore'=>$request->nom_drugstore,
                    'ville'=>$request->ville,
                    'localisation'=>$request->localisation,
                    'user_id'=>$user->id,
                ]);

                return redirect()->route('drugstore.index')->with('success', 'Pharmacie ajoutée avec succès.');
            }catch(Exception $e){
                return back()->with('error', 'Une erreur est survenue lors de l\'ajout. Veuillez réessayer.');
            }

        } else {
            return redirect()->route('main')->with('error', 'Accès refusé. Vous n\'êtes pas autorisé.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(DrugStore $drugStore)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DrugStore $drugStore)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DrugStore $drugStore)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $drugstore=DrugStore::findOrFail($id);
        if($drugstore){
            try{
                $drugstore->delete();
                return redirect()->route('drugstore.index')->with('success', 'Pharmacie supprimer avec succès.');
            }catch(Exception $e){
                Log::error('erreur en supprimant les donnees'.$e->getMessage());
            }
        }
        else{
            return redirect()->route('drugstore.index')->with('error', 'Pharmacie non trouve.');
        }
    }
}
