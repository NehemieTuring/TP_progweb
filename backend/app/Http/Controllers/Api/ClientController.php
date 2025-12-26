<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    /**
     * Inscription client
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'password' => 'required|string|min:6',
            'telephone' => 'nullable|string',
            'adresse' => 'nullable|string',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['created_at'] = now();
        $validated['updated_at'] = now();

        $id = DB::table('clients')->insertGetId($validated);

        return response()->json([
            'success' => true,
            'message' => 'Inscription réussie',
            'client_id' => $id
        ], 201);
    }

    /**
     * Connexion client
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $client = DB::table('clients')->where('email', $validated['email'])->first();

        if (!$client || !Hash::check($validated['password'], $client->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect'
            ], 401);
        }

        // Générer un token simple (en production, utiliser Sanctum ou JWT)
        $token = bin2hex(random_bytes(32));
        DB::table('clients')->where('id', $client->id)->update([
            'api_token' => $token,
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie',
            'token' => $token,
            'client' => [
                'id' => $client->id,
                'nom' => $client->nom,
                'prenom' => $client->prenom,
                'email' => $client->email,
                'telephone' => $client->telephone,
                'adresse' => $client->adresse,
            ]
        ]);
    }

    /**
     * Profil client
     */
    public function profil(Request $request)
    {
        $token = $request->bearerToken();
        $client = DB::table('clients')->where('api_token', $token)->first();

        if (!$client) {
            return response()->json(['message' => 'Non authentifié'], 401);
        }

        return response()->json([
            'id' => $client->id,
            'nom' => $client->nom,
            'prenom' => $client->prenom,
            'email' => $client->email,
            'telephone' => $client->telephone,
            'adresse' => $client->adresse,
        ]);
    }

    /**
     * Mise à jour profil
     */
    public function updateProfil(Request $request)
    {
        $token = $request->bearerToken();
        $client = DB::table('clients')->where('api_token', $token)->first();

        if (!$client) {
            return response()->json(['message' => 'Non authentifié'], 401);
        }

        $data = $request->only(['nom', 'prenom', 'telephone', 'adresse']);
        $data['updated_at'] = now();

        DB::table('clients')->where('id', $client->id)->update($data);

        return response()->json(['message' => 'Profil mis à jour']);
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        $token = $request->bearerToken();
        DB::table('clients')->where('api_token', $token)->update([
            'api_token' => null,
            'updated_at' => now()
        ]);

        return response()->json(['message' => 'Déconnexion réussie']);
    }

    /**
     * Historique des commandes du client
     */
    public function mesCommandes(Request $request)
    {
        $token = $request->bearerToken();
        $client = DB::table('clients')->where('api_token', $token)->first();

        if (!$client) {
            return response()->json(['message' => 'Non authentifié'], 401);
        }

        $commandes = DB::table('commandes')
            ->where('client_id', $client->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($commandes);
    }
}
