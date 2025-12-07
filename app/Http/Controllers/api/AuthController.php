<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Storage;
use Exception;

class AuthController extends Controller
{
    public function user_info(){
        try {
            $user=auth('api')->user();
            return response()->json([
                'message'=>'User Trouver avec succes',
                'user'  => $user,
                'status'=>HttpResponse::HTTP_OK,
            ], HttpResponse::HTTP_OK); 
        } catch (Exception $e) {
            Log::error('erreur en recuperant l\'user les donnees'.$e->getMessage());
            return response()->json([
                'message'=>'User non trouver',
                'status'=>HttpResponse::HTTP_INTERNAL_SERVER_ERROR,
            ], HttpResponse::HTTP_INTERNAL_SERVER_ERROR); 
        }
    }

    public function register(Request $request){
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:200',
            'prenom'   => 'required|string|max:200',
            'email'    => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), HttpResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $user = User::create([
                'prenom'   => $request->prenom,
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => bcrypt($request->password),
            ]);
    
            $token = JWTAuth::fromUser($user);
    
            return response()->json([
                'message'=>'Inscription effectue avec succes',
                'user'  => $user,
                'status'=>HttpResponse::HTTP_OK,
                'access_token' => $token,
                'token_type'   => 'bearer',
            ], HttpResponse::HTTP_OK);
    
        } catch (Exception $e) {

            Log::error('erreur en inscrivant les donnees lors de l\'inscription'.$e->getMessage());
            return response()->json([
                'message'=>'Probleme lors de l\'inscription',
                'status'=>HttpResponse::HTTP_INTERNAL_SERVER_ERROR,
            ], HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function login(Request $request){

        $validator = Validator::make($request->all(), [
            'email'     => 'required|string|email|max:200',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), HttpResponse::HTTP_UNPROCESSABLE_ENTITY);
        }
        
        try {
            $credentials = $request->only('email', 'password');

            if (!$token = auth('api')->attempt($credentials)) {
                return response()->json(['error' => 'Unauthorized', 'message' => 'Identifiants Incorrects'], HttpResponse::HTTP_UNAUTHORIZED);
            }

            $user = Auth::guard('api')->user();

            return response()->json([
                'message'=>'Connexion effectue avec succes',
                'user'  => $user,
                'status'=>HttpResponse::HTTP_OK,
                'access_token' => $token,
                'token_type'   => 'bearer',
            ], HttpResponse::HTTP_OK);
        } catch (Exception $e) {
            Log::error('erreur en inscrivant les donnees pour la connexion'.$e->getMessage());
            return response()->json([
                'message'=>'Erreur lors de la Connexion',
                'status'=>HttpResponse::HTTP_INTERNAL_SERVER_ERROR,
            ], HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function logout()
    {
        try {
            Auth::guard('api')->logout();

            return response()->json([
                'message'=>'Deconnexion effectue avec succes',
                'status'=>HttpResponse::HTTP_OK,
            ], HttpResponse::HTTP_OK);
        } catch (Exception $e) {
            Log::error('erreur lors de la deconnexion'.$e->getMessage());
            return response()->json([
                'message'=>'Erreur lors de la Deconnexion',
                'status'=>HttpResponse::HTTP_INTERNAL_SERVER_ERROR,
            ], HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function refresh()
    {
        return response()->json([
            'message'=>'Refresh token  effectue avec succes',
            'user'  => Auth::guard('api')->user(),
            'status'=>HttpResponse::HTTP_OK,
            'access_token' => JWTAuth::refresh(JWTAuth::getToken()),
            'token_type'   => 'bearer',
        ], HttpResponse::HTTP_OK);
    }

    public function token_check(Request $request)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            return response()->json($user);
        } catch (TokenExpiredException $e) {
            return response()->json(['error' => 'Token has expired'], 401);
        } catch (TokenInvalidException $e) {
            return response()->json(['error' => 'Token is invalid'], 401);
        } catch (JWTException $e) {
            return response()->json(['error' => 'Token not provided'], 401);
        }
    }

    public function modif_profile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'nullable|string|max:200',
            'prenom'    => 'nullable|string|max:200',
            'email'     => 'nullable|string|email|unique:users,email,' . auth('api')->id(),
            'password'  => 'nullable|string|min:8|confirmed',
            'photo'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'telephone' => 'nullable|digits_between:8,15',
            'addresse'  => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), HttpResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            /** @var \App\Models\User $user */
            $user = Auth::guard('api')->user();
            
            if ($request->filled('name')) {
                $user->name = $request->name;
            }
            if ($request->filled('prenom')) {
                $user->prenom = $request->prenom;
            }
            if ($request->filled('email')) {
                $user->email = $request->email;
            }
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            if ($request->hasFile('photo')) {
                // Supprimer l'ancienne photo si elle existe
                if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                    Storage::disk('public')->delete($user->photo);
                }

                $imagePath = $request->file('photo')->store('photo', 'public');
                $user->photo = $imagePath;
            }
            if ($request->filled('telephone')) {
                $user->telephone = $request->telephone;
            }
            if ($request->filled('addresse')) {
                $user->addresse = $request->addresse;
            }
            $user->save();
            
            return response()->json([
                'message' => 'Profil mis à jour avec succès.',
                'user' => $user,
                'status' => HttpResponse::HTTP_OK
            ], HttpResponse::HTTP_OK);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la mise à jour du profil.'. $e->getMessage(),
                'status' => HttpResponse::HTTP_INTERNAL_SERVER_ERROR
            ], HttpResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


}
