<?php

namespace App\Http\Controllers\api;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Drug;
use App\Models\DrugStore;
use App\Models\Reservation;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Exception;
use Illuminate\Support\Facades\Log;

class PharmaController extends Controller
{
    public function index(){
        try{
            $user = Auth::guard('api')->user();

            $reservation= Reservation::where('user_id', $user->id)->get();
            $drugs=Drug::all();
            $drugstore=DrugStore::all();
            $stocks=Stock::all();

            return response()->json([
                'user'=> $user,
                'message' => 'Pharmacie, User, Medocs et stock recuperer avec success',
                'drugs' => $drugs,
                'drugstore' => $drugstore,
                'stocks' => $stocks,
                'reservation'=>$reservation,
                'status' => HttpResponse::HTTP_OK
            ], HttpResponse::HTTP_OK);

        } catch (Exception $e) {
            Log::error('Erreur en recuperant les donnees'.$e->getMessage());
            return response()->json([
                'message' => 'Erreur lors de la recuperation des donnees.'. $e->getMessage(),
                'status' => HttpResponse::HTTP_INTERNAL_SERVER_ERROR
            ], HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function photo_medicament(Request $request){

        $validator = Validator::make($request->all(), [
            'photo'     => 'required|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), HttpResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        try{
            // Récupérer le fichier
            $file = $request->file('photo');

            // Envoyer la requête POST
            $response = Http::withHeaders([
                'apikey' => 'K84660885588957',
            ])->attach(
                'file', file_get_contents($file), $file->getClientOriginalName()
            )->post('https://api.ocr.space/parse/image', [
                'language' => 'fre',
                'isOverlayRequired' => 'false',
                'iscreatesearchablepdf' => 'false',
                'issearchablepdfhidetextlayer' => 'false',
            ]);

            if ($response->ok() && isset($response->json()['ParsedResults'][0]['ParsedText'])) {
                $parsedText = $response->json()['ParsedResults'][0]['ParsedText'];

                // 1. Convertir en minuscules + enlever caractères spéciaux
                $cleanText = strtolower($parsedText);

                // 2. Supprimer caractères spéciaux et découper en mots
                $words = preg_split('/[\s\r\n,.;:=\-]+/', $cleanText, -1, PREG_SPLIT_NO_EMPTY);

                // 3. Supprimer les mots inutiles (stop words français)
                $stopWords = [
                    'le', 'la', 'les', 'un', 'une', 'de', 'des', 'du', 'pour', 'et', 'en', 'dans',
                    'sur', 'avec', 'ou', 'sans', 'par', 'ce', 'ces', 'se', 'sa', 'son', 'au', 'aux',
                    'a', 'à', 'est', 'sont', 'que', 'qui', 'quoi', 'dont', 'ne', 'pas', 'plus',
                    'peut', 'kg', 'mg', 'ml', 'l', 'dès', 'à', 'chez', 'auprès', 'peu', 'être',
                    'été', 'fait', 'faire', 'dépasse', 'dépasser', 'peut', 'dépasser', 'dose', 'buvable'
                ];

                $filteredWord = array_filter($words, function($word) {
                    return strlen($word) > 3;
                });

                // Supprimer les mots stop et doublons
                $filteredWords = array_unique(array_filter($filteredWord, function ($word) use ($stopWords) {
                    return !in_array($word, $stopWords);
                }));

                // 4. Rechercher les médicaments dont le nom contient un des mots
                $matchedDrugs = Drug::where(function ($query) use ($filteredWords) {
                    foreach ($filteredWords as $word) {
                        $query->orWhere('nom_drug', 'LIKE', "%$word%");
                    }
                })->get();

            } else {
                $parsedText = ""; // Valeur vide si erreur ou résultat manquant
                $matchedDrugs="";
            }
            

            return response()->json([
                'message' => 'Medicament trouver',
                'body' => $parsedText,
                'drugs' => $matchedDrugs,
                'status' => HttpResponse::HTTP_OK
            ], HttpResponse::HTTP_OK);

        } catch (Exception $e) {
            Log::error('erreur en recuperant les donnees'.$e->getMessage());
            return response()->json([
                'message' => 'Erreur lors de la recuperation des donnees.'. $e->getMessage(),
                'status' => HttpResponse::HTTP_INTERNAL_SERVER_ERROR
            ], HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function reservation_drug(Request $request){
        $validator = Validator::make($request->all(), [
            'id_drug' => 'required|exists:drugs,id',
            'quantite' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), HttpResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        try{
            
            $user = Auth::guard('api')->user();

            if (!$user) {
                return response()->json([
                    'message' => 'Utilisateur non authentifié.',
                    'status' => HttpResponse::HTTP_UNAUTHORIZED
                ], HttpResponse::HTTP_UNAUTHORIZED);
            }



            // Vérifie si la quantité demandée est disponible dans le stock
            $stock = Stock::where("drug_id",$request->id_drug)->get()->first();
            

            if ($stock==null || !$stock) {
                return response()->json([
                    'message' => 'Medicament Invalide.',
                    'status' => HttpResponse::HTTP_UNAUTHORIZED
                ], HttpResponse::HTTP_UNAUTHORIZED);
            }

            if ($stock->quantite < $request->quantite) {
                return response()->json([
                    'message' => 'Quantité demandée non disponible dans le stock.',
                    'status' => HttpResponse::HTTP_BAD_REQUEST
                ], HttpResponse::HTTP_BAD_REQUEST);
            }

            // Création de la réservation
            $reservation = Reservation::create([
                'statut_reservation'     => 'en cours',
                'date_reservation'       => now()->toDateString(),
                'quantite_reservation'   => $request->quantite,
                'user_id'                => $user->id,
                'stock_id'               => $stock->id,
            ]);

            return response()->json([
                'message' => 'Médicament réservé avec succès',
                'reservation' => $reservation,
                'status' => HttpResponse::HTTP_OK
            ], HttpResponse::HTTP_OK);

        } catch (Exception $e) {
            Log::error('Erreur en recuperant les donnees'.$e->getMessage());
            return response()->json([
                'message' => 'Erreur lors de la recuperation des donnees.'. $e->getMessage(),
                'status' => HttpResponse::HTTP_INTERNAL_SERVER_ERROR
            ], HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
