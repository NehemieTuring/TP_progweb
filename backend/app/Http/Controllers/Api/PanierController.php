<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PanierController extends Controller
{
    /**
     * Voir le panier
     */
    public function index(Request $request)
    {
        $sessionId = $request->header('X-Session-ID') ?? $request->get('session_id');
        $clientId = $this->getClientId($request);

        $query = DB::table('panier_items')
            ->join('produits', 'panier_items.produit_id', '=', 'produits.id')
            ->select(
                'panier_items.*',
                'produits.nom',
                'produits.prix',
                'produits.prix_solde',
                'produits.image_principale'
            );

        if ($clientId) {
            $query->where('panier_items.client_id', $clientId);
        } else {
            $query->where('panier_items.session_id', $sessionId);
        }

        $items = $query->get();

        // Calculer les totaux
        $total = 0;
        foreach ($items as $item) {
            $prix = $item->prix_solde ?? $item->prix;
            $total += $prix * $item->quantite;
        }

        return response()->json([
            'items' => $items,
            'total' => $total,
            'nombre_articles' => $items->sum('quantite')
        ]);
    }

    /**
     * Ajouter au panier
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produit_id' => 'required|integer|exists:produits,id',
            'quantite' => 'required|integer|min:1',
            'taille' => 'nullable|string',
            'couleur' => 'nullable|string',
        ]);

        $sessionId = $request->header('X-Session-ID') ?? $request->get('session_id');
        $clientId = $this->getClientId($request);

        // Vérifier si l'article existe déjà dans le panier
        $query = DB::table('panier_items')
            ->where('produit_id', $validated['produit_id']);

        if ($clientId) {
            $query->where('client_id', $clientId);
        } else {
            $query->where('session_id', $sessionId);
        }

        if (isset($validated['taille'])) {
            $query->where('taille', $validated['taille']);
        }
        if (isset($validated['couleur'])) {
            $query->where('couleur', $validated['couleur']);
        }

        $existingItem = $query->first();

        if ($existingItem) {
            // Mettre à jour la quantité
            DB::table('panier_items')
                ->where('id', $existingItem->id)
                ->update([
                    'quantite' => $existingItem->quantite + $validated['quantite'],
                    'updated_at' => now()
                ]);
        } else {
            // Ajouter nouvel article
            DB::table('panier_items')->insert([
                'produit_id' => $validated['produit_id'],
                'client_id' => $clientId,
                'session_id' => $sessionId,
                'quantite' => $validated['quantite'],
                'taille' => $validated['taille'] ?? null,
                'couleur' => $validated['couleur'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json(['message' => 'Produit ajouté au panier']);
    }

    /**
     * Modifier la quantité
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantite' => 'required|integer|min:1',
        ]);

        DB::table('panier_items')
            ->where('id', $id)
            ->update([
                'quantite' => $validated['quantite'],
                'updated_at' => now()
            ]);

        return response()->json(['message' => 'Quantité mise à jour']);
    }

    /**
     * Supprimer un article du panier
     */
    public function destroy($id)
    {
        DB::table('panier_items')->where('id', $id)->delete();
        return response()->json(['message' => 'Article supprimé du panier']);
    }

    /**
     * Vider le panier
     */
    public function vider(Request $request)
    {
        $sessionId = $request->header('X-Session-ID') ?? $request->get('session_id');
        $clientId = $this->getClientId($request);

        $query = DB::table('panier_items');
        if ($clientId) {
            $query->where('client_id', $clientId);
        } else {
            $query->where('session_id', $sessionId);
        }
        $query->delete();

        return response()->json(['message' => 'Panier vidé']);
    }

    /**
     * Obtenir l'ID du client authentifié
     */
    private function getClientId(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) return null;

        $client = DB::table('clients')->where('api_token', $token)->first();
        return $client ? $client->id : null;
    }
}
