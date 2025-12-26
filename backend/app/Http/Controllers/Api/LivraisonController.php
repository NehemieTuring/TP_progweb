<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livraison;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LivraisonController extends Controller
{
    /**
     * @OA\Get(
     *     path="/livraisons",
     *     summary="Liste toutes les livraisons",
     *     description="Récupère la liste de toutes les livraisons avec pagination et filtres",
     *     operationId="getLivraisons",
     *     tags={"Livraisons"},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Numéro de page",
     *         required=false,
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Nombre d'éléments par page",
     *         required=false,
     *         @OA\Schema(type="integer", default=15)
     *     ),
     *     @OA\Parameter(
     *         name="statut",
     *         in="query",
     *         description="Filtrer par statut",
     *         required=false,
     *         @OA\Schema(type="string", enum={"en_attente", "assignee", "en_cours_collecte", "collectee", "en_cours_livraison", "livree", "echec", "annulee"})
     *     ),
     *     @OA\Parameter(
     *         name="livreur_id",
     *         in="query",
     *         description="Filtrer par livreur",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="date_debut",
     *         in="query",
     *         description="Date de début (format: Y-m-d)",
     *         required=false,
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Parameter(
     *         name="date_fin",
     *         in="query",
     *         description="Date de fin (format: Y-m-d)",
     *         required=false,
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des livraisons récupérée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Liste des livraisons récupérée"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="current_page", type="integer"),
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Livraison")),
     *                 @OA\Property(property="total", type="integer")
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Livraison::with(['commande', 'livreur', 'preuves']);

        // Filter by status
        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        // Filter by livreur
        if ($request->has('livreur_id')) {
            $query->where('livreur_id', $request->livreur_id);
        }

        // Filter by date range
        if ($request->has('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        if ($request->has('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        $perPage = $request->get('per_page', 15);
        $livraisons = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return $this->successResponse($livraisons, 'Liste des livraisons récupérée');
    }

    /**
     * @OA\Post(
     *     path="/livraisons",
     *     summary="Créer une nouvelle livraison",
     *     description="Crée une nouvelle livraison dans le système",
     *     operationId="createLivraison",
     *     tags={"Livraisons"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"commande_id", "adresse_livraison"},
     *             @OA\Property(property="commande_id", type="integer", example=1),
     *             @OA\Property(property="livreur_id", type="integer", nullable=true, example=1),
     *             @OA\Property(property="adresse_livraison", type="string", example="456 Avenue des Champs"),
     *             @OA\Property(property="adresse_collecte", type="string", example="123 Rue du Commerce"),
     *             @OA\Property(property="latitude_livraison", type="number", format="float", example=48.8584),
     *             @OA\Property(property="longitude_livraison", type="number", format="float", example=2.2945),
     *             @OA\Property(property="latitude_collecte", type="number", format="float", example=48.8566),
     *             @OA\Property(property="longitude_collecte", type="number", format="float", example=2.3522),
     *             @OA\Property(property="date_collecte_prevue", type="string", format="date-time"),
     *             @OA\Property(property="date_livraison_prevue", type="string", format="date-time"),
     *             @OA\Property(property="instructions", type="string", example="Appeler avant la livraison"),
     *             @OA\Property(property="cout_livraison", type="number", format="float", example=15.50)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Livraison créée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livraison créée avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/Livraison")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erreur de validation"
     *     )
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'commande_id' => 'required|exists:commandes,id',
            'livreur_id' => 'nullable|exists:livreurs,id',
            'adresse_livraison' => 'required|string|max:500',
            'adresse_collecte' => 'nullable|string|max:500',
            'latitude_livraison' => 'nullable|numeric|between:-90,90',
            'longitude_livraison' => 'nullable|numeric|between:-180,180',
            'latitude_collecte' => 'nullable|numeric|between:-90,90',
            'longitude_collecte' => 'nullable|numeric|between:-180,180',
            'date_collecte_prevue' => 'nullable|date',
            'date_livraison_prevue' => 'nullable|date',
            'instructions' => 'nullable|string|max:1000',
            'cout_livraison' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $data = $validator->validated();
        
        // If a livreur is assigned, set status to 'assignee'
        if (isset($data['livreur_id']) && $data['livreur_id']) {
            $data['statut'] = Livraison::STATUT_ASSIGNEE;
        }

        $livraison = Livraison::create($data);

        return $this->successResponse(
            $livraison->load(['commande', 'livreur']),
            'Livraison créée avec succès',
            201
        );
    }

    /**
     * @OA\Get(
     *     path="/livraisons/{id}",
     *     summary="Afficher une livraison",
     *     description="Récupère les détails d'une livraison spécifique",
     *     operationId="getLivraison",
     *     tags={"Livraisons"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la livraison",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livraison trouvée",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livraison trouvée"),
     *             @OA\Property(property="data", ref="#/components/schemas/Livraison")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livraison non trouvée"
     *     )
     * )
     */
    public function show($id)
    {
        $livraison = Livraison::with(['commande', 'livreur', 'preuves'])->find($id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        return $this->successResponse($livraison, 'Livraison trouvée');
    }

    /**
     * @OA\Put(
     *     path="/livraisons/{id}",
     *     summary="Mettre à jour une livraison",
     *     description="Met à jour les informations d'une livraison existante",
     *     operationId="updateLivraison",
     *     tags={"Livraisons"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la livraison",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="livreur_id", type="integer", nullable=true),
     *             @OA\Property(property="adresse_livraison", type="string"),
     *             @OA\Property(property="adresse_collecte", type="string"),
     *             @OA\Property(property="latitude_livraison", type="number", format="float"),
     *             @OA\Property(property="longitude_livraison", type="number", format="float"),
     *             @OA\Property(property="statut", type="string", enum={"en_attente", "assignee", "en_cours_collecte", "collectee", "en_cours_livraison", "livree", "echec", "annulee"}),
     *             @OA\Property(property="date_collecte_prevue", type="string", format="date-time"),
     *             @OA\Property(property="date_livraison_prevue", type="string", format="date-time"),
     *             @OA\Property(property="instructions", type="string"),
     *             @OA\Property(property="note_livreur", type="string"),
     *             @OA\Property(property="cout_livraison", type="number", format="float")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livraison mise à jour avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livraison mise à jour avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/Livraison")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livraison non trouvée"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erreur de validation"
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $livraison = Livraison::find($id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        $validator = Validator::make($request->all(), [
            'livreur_id' => 'nullable|exists:livreurs,id',
            'adresse_livraison' => 'sometimes|string|max:500',
            'adresse_collecte' => 'nullable|string|max:500',
            'latitude_livraison' => 'nullable|numeric|between:-90,90',
            'longitude_livraison' => 'nullable|numeric|between:-180,180',
            'latitude_collecte' => 'nullable|numeric|between:-90,90',
            'longitude_collecte' => 'nullable|numeric|between:-180,180',
            'statut' => 'nullable|in:en_attente,assignee,en_cours_collecte,collectee,en_cours_livraison,livree,echec,annulee',
            'date_collecte_prevue' => 'nullable|date',
            'date_livraison_prevue' => 'nullable|date',
            'date_collecte_effective' => 'nullable|date',
            'date_livraison_effective' => 'nullable|date',
            'instructions' => 'nullable|string|max:1000',
            'note_livreur' => 'nullable|string|max:1000',
            'distance_km' => 'nullable|numeric|min:0',
            'cout_livraison' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $livraison->update($validator->validated());

        return $this->successResponse(
            $livraison->load(['commande', 'livreur', 'preuves']),
            'Livraison mise à jour avec succès'
        );
    }

    /**
     * @OA\Delete(
     *     path="/livraisons/{id}",
     *     summary="Supprimer une livraison",
     *     description="Supprime une livraison (soft delete)",
     *     operationId="deleteLivraison",
     *     tags={"Livraisons"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la livraison",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livraison supprimée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livraison supprimée avec succès")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livraison non trouvée"
     *     )
     * )
     */
    public function destroy($id)
    {
        $livraison = Livraison::find($id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        $livraison->delete();

        return $this->successResponse(null, 'Livraison supprimée avec succès');
    }

    /**
     * @OA\Patch(
     *     path="/livraisons/{id}/statut",
     *     summary="Changer le statut d'une livraison",
     *     description="Met à jour uniquement le statut d'une livraison",
     *     operationId="updateLivraisonStatut",
     *     tags={"Livraisons"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la livraison",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"statut"},
     *             @OA\Property(property="statut", type="string", enum={"en_attente", "assignee", "en_cours_collecte", "collectee", "en_cours_livraison", "livree", "echec", "annulee"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Statut mis à jour avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Statut mis à jour avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/Livraison")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livraison non trouvée"
     *     )
     * )
     */
    public function updateStatut(Request $request, $id)
    {
        $livraison = Livraison::find($id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        $validator = Validator::make($request->all(), [
            'statut' => 'required|in:en_attente,assignee,en_cours_collecte,collectee,en_cours_livraison,livree,echec,annulee',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $newStatut = $request->statut;

        // Update timestamps based on status change
        $updateData = ['statut' => $newStatut];

        if ($newStatut === Livraison::STATUT_COLLECTEE) {
            $updateData['date_collecte_effective'] = now();
        } elseif ($newStatut === Livraison::STATUT_LIVREE) {
            $updateData['date_livraison_effective'] = now();
        }

        $livraison->update($updateData);

        return $this->successResponse(
            $livraison->load(['commande', 'livreur', 'preuves']),
            'Statut mis à jour avec succès'
        );
    }

    /**
     * @OA\Get(
     *     path="/livraisons/livreur/{livreurId}",
     *     summary="Livraisons d'un livreur",
     *     description="Récupère toutes les livraisons assignées à un livreur",
     *     operationId="getLivraisonsParLivreur",
     *     tags={"Livraisons"},
     *     @OA\Parameter(
     *         name="livreurId",
     *         in="path",
     *         description="ID du livreur",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="statut",
     *         in="query",
     *         description="Filtrer par statut",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des livraisons du livreur",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Livraison"))
     *         )
     *     )
     * )
     */
    public function parLivreur(Request $request, $livreurId)
    {
        $query = Livraison::with(['commande', 'preuves'])
            ->where('livreur_id', $livreurId);

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        $livraisons = $query->orderBy('created_at', 'desc')->get();

        return $this->successResponse($livraisons, 'Livraisons du livreur récupérées');
    }

    /**
     * @OA\Get(
     *     path="/livraisons/en-cours",
     *     summary="Livraisons en cours",
     *     description="Récupère toutes les livraisons actuellement en cours",
     *     operationId="getLivraisonsEnCours",
     *     tags={"Livraisons"},
     *     @OA\Response(
     *         response=200,
     *         description="Liste des livraisons en cours",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Livraison"))
     *         )
     *     )
     * )
     */
    public function enCours()
    {
        $livraisons = Livraison::with(['commande', 'livreur'])
            ->whereIn('statut', [
                Livraison::STATUT_ASSIGNEE,
                Livraison::STATUT_EN_COURS_COLLECTE,
                Livraison::STATUT_COLLECTEE,
                Livraison::STATUT_EN_COURS_LIVRAISON,
            ])
            ->orderBy('date_livraison_prevue', 'asc')
            ->get();

        return $this->successResponse($livraisons, 'Livraisons en cours récupérées');
    }
}
