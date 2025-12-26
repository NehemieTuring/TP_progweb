<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProduitController extends Controller
{
    /**
     * Liste tous les produits
     */
    public function index(Request $request)
    {
        $query = DB::table('produits')->where('actif', true);

        // Filtres
        if ($request->has('categorie')) {
            $query->where('categorie', $request->categorie);
        }
        if ($request->has('genre')) {
            $query->where('genre', $request->genre);
        }
        if ($request->has('solde') && $request->solde === 'true') {
            $query->where('en_solde', true);
        }
        if ($request->has('nouveau') && $request->nouveau === 'true') {
            $query->where('nouveau', true);
        }
        if ($request->has('prix_min')) {
            $query->where('prix', '>=', $request->prix_min);
        }
        if ($request->has('prix_max')) {
            $query->where('prix', '<=', $request->prix_max);
        }

        // Recherche
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('marque', 'like', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 12);
        $produits = $query->paginate($perPage);

        return response()->json($produits);
    }

    /**
     * Affiche un produit
     */
    public function show($id)
    {
        $produit = DB::table('produits')->find($id);

        if (!$produit) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        // Récupérer les images, tailles et couleurs
        $produit->images = DB::table('produit_images')
            ->where('produit_id', $id)->pluck('image_url');
        $produit->tailles = DB::table('produit_tailles')
            ->where('produit_id', $id)->pluck('taille');
        $produit->couleurs = DB::table('produit_couleurs')
            ->where('produit_id', $id)->get(['couleur', 'code_hex']);

        return response()->json($produit);
    }

    /**
     * Créer un produit
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'prix_solde' => 'nullable|numeric|min:0',
            'categorie' => 'required|string',
            'genre' => 'required|in:homme,femme,enfant,unisexe',
            'marque' => 'nullable|string',
            'stock' => 'required|integer|min:0',
        ]);

        $validated['actif'] = true;
        $validated['created_at'] = now();
        $validated['updated_at'] = now();

        $id = DB::table('produits')->insertGetId($validated);

        return response()->json([
            'message' => 'Produit créé avec succès',
            'id' => $id
        ], 201);
    }

    /**
     * Mettre à jour un produit
     */
    public function update(Request $request, $id)
    {
        $produit = DB::table('produits')->find($id);
        if (!$produit) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        $data = $request->only([
            'nom', 'description', 'prix', 'prix_solde', 'categorie',
            'genre', 'marque', 'stock', 'actif', 'en_solde', 'nouveau'
        ]);
        $data['updated_at'] = now();

        DB::table('produits')->where('id', $id)->update($data);

        return response()->json(['message' => 'Produit mis à jour']);
    }

    /**
     * Supprimer un produit
     */
    public function destroy($id)
    {
        DB::table('produits')->where('id', $id)->delete();
        return response()->json(['message' => 'Produit supprimé']);
    }

    /**
     * Produits en vedette
     */
    public function featured()
    {
        $produits = DB::table('produits')
            ->where('actif', true)
            ->where('featured', true)
            ->limit(8)
            ->get();

        return response()->json($produits);
    }

    /**
     * Nouveautés
     */
    public function nouveautes()
    {
        $produits = DB::table('produits')
            ->where('actif', true)
            ->where('nouveau', true)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        return response()->json($produits);
    }

    /**
     * Produits en solde
     */
    public function soldes()
    {
        $produits = DB::table('produits')
            ->where('actif', true)
            ->where('en_solde', true)
            ->get();

        return response()->json($produits);
    }

    /**
     * Produits par genre
     */
    public function parGenre($genre)
    {
        $produits = DB::table('produits')
            ->where('actif', true)
            ->where('genre', $genre)
            ->paginate(12);

        return response()->json($produits);
    }
}
