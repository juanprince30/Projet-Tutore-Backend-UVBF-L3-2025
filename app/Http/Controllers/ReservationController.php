<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\DrugStore;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Stock;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user_id=Auth::user()->id;
        $drugstore=DrugStore::where('user_id', $user_id)->first();
        if($drugstore){
            $drugstore_id=$drugstore->id;
            $stock_pharma=Stock::where('drugstore_id',$drugstore_id)->get();
            $stock_ids = $stock_pharma->pluck('id');
            $payement = Payment::whereIn('stock_id', $stock_ids)->get();
            $reservation = Reservation::whereIn('stock_id', $stock_ids)->get();
        }
        
        

        return view('reservation', compact('reservation','payement'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reservation $reservation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'statut' => 'required|in:valider,en cours,annuler'
        ]);
    
        $reservation = Reservation::findOrFail($id);
        $reservation->statut_reservation = $request->statut;
        $reservation->save();
    
        return redirect()->route('reservation.index')->with('success', 'Reservation modifier avec succès.');
    }

    public function update_payement(Request $request, $id)
    {
        $request->validate([
            'status_payement' => 'required|in:valider,en cours,annuler'
        ]);
    
        $payement = Payment::findOrFail($id);
        $payement->status_payement = $request->status_payement;
        $payement->save();
    
        return redirect()->route('reservation.index')->with('success', 'Reservation modifier avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        //
    }
}
