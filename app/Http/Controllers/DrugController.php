<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use Illuminate\Http\Request;
use App\Models\DrugStore;
use App\Http\Controllers\Controller;
use App\Models\Stock;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Exception;

class DrugController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $drugs=Drug::all();
        $stock=Stock::all();
        if (Auth::check() && Auth::user()->role === 'pharmacien') {
            $user_id=Auth::user()->id;
            $drugstore=DrugStore::where('user_id', $user_id)->first();
            if($drugstore){
                $drugstore_id=$drugstore->id;
                $stock_pharma=Stock::where('drugstore_id',$drugstore_id)->get();
                $drug_ids = $stock_pharma->pluck('drug_id');
                $drugs_pharma=Drug::whereIn('id',$drug_ids)->get();
                return view('drug', compact('drugs','drugs_pharma','stock_pharma','stock'));
            }
        } else {
            return redirect()->route('main')->with('error', 'Accès refusé. Vous n\'êtes pas autorisé.');
        }
        
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('add_drug');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'quantite'=>'required|numeric',
            'prix_unitaire'=>'required|numeric',
            'code_barre'=>'required|string',
            'nom_drug'=>'required|string',
            'photo_drug'=>'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description'=>'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Log::info('Formulaire reçu !');

        $user_id=Auth::user()->id;
        $drugstore=DrugStore::where('user_id',$user_id)->first();
        $drugstore_id=$drugstore->id;

        if ($request->hasFile('photo_drug')) {
            $imagePath = $request->file('photo_drug')->store('medocs', 'public');
        }

        try{
            $drug=Drug::create([
                'nom_drug'	    =>$request->nom_drug,
                'code_barre'	=>$request->code_barre,
                'photo_drug'	=>$imagePath,
                'description'   =>$request->description,
            ]);

            $stock=Stock::create([
                'quantite'	    =>$request->quantite,
                'prix_unitaire'	=>$request->prix_unitaire,
                'drug_id'	=>$drug->id,
                'drugstore_id'   =>$drugstore_id,
            ]);
            return redirect()->route('drug.index')->with('success', 'Medicament ajoutée avec succès.');
        }catch(Exception $e){
            Log::error('erreur en ajoutant les donnees'.$e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de l\'ajout. Veuillez réessayer.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $drug=Drug::findOrFail($id);
        if($drug){
            $stock=Stock::where('drug_id', $drug->id)->first();
            return view('drugs_show', compact('drug', 'stock'));
        }
        return back()->with('error', 'Une erreur est survenue lors de l\'ajout. Veuillez réessayer.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $drug = Drug::findOrFail($id);
        $stock = Stock::where('drug_id', $id)->first();

        return view('drug_edit', compact('drug', 'stock'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'quantite' => 'required|numeric',
            'prix_unitaire' => 'required|numeric',
            'code_barre' => 'required|string',
            'nom_drug' => 'required|string',
            'photo_drug' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
    
        try {
            $drug = Drug::findOrFail($id);
            $stock = Stock::where('drug_id', $id)->first();
    
            // Si une nouvelle image est uploadée
            if ($request->hasFile('photo_drug')) {
                $imagePath = $request->file('photo_drug')->store('medocs', 'public');
                $drug->photo_drug = $imagePath;
            }
    
            $drug->update([
                'nom_drug' => $request->nom_drug,
                'code_barre' => $request->code_barre,
                'description' => $request->description,
                'photo_drug' => $drug->photo_drug, // déjà mis à jour s’il y avait une nouvelle image
            ]);
    
            $stock->update([
                'quantite' => $request->quantite,
                'prix_unitaire' => $request->prix_unitaire,
            ]);
    
            return redirect()->route('drug.index')->with('success', 'Médicament modifié avec succès.');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour : ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Drug $drug)
    {
        //
    }
}
