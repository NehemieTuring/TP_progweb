<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommandeController extends Controller
{
    /**
     * @OA\Get(
     *     path="/commandes",
     *     summary="Liste toutes les commandes",
     *     description="Récupère la liste de toutes les commandes avec pagination",
     *     operationId="getCommandes",
     *     tags={"Commandes"},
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
     *         @OA\Schema(type="string", enum={"nouvelle", "confirmee", "en_preparation", "prete", "en_livraison", "livree", "annulee"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des commandes récupérée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="current_page", type="integer"),
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Commande")),
     *                 @OA\Property(property="total", type="integer")
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Commande::with(['livreur', 'livraison']);

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        $perPage = $request->get('per_page', 15);
        $commandes = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return $this->successResponse($commandes, 'Liste des commandes récupérée');
    }

    /**
     * @OA\Post(
     *     path="/commandes",
     *     summary="Créer une nouvelle commande",
     *     description="Crée une nouvelle commande dans le système",
     *     operationId="createCommande",
     *     tags={"Commandes"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"client_nom", "client_telephone"},
     *             @OA\Property(property="client_nom", type="string", example="Martin Pierre"),
     *             @OA\Property(property="client_telephone", type="string", example="+33698765432"),
     *             @OA\Property(property="client_email", type="string", format="email", example="pierre.martin@email.com"),
     *             @OA\Property(property="montant_total", type="number", format="float", example=89.99),
     *             @OA\Property(property="notes", type="string", example="Livrer avant 18h")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Commande créée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Commande créée avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/Commande")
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
            'client_nom' => 'required|string|max:255',
            'client_telephone' => 'required|string|max:20',
            'client_email' => 'nullable|email|max:255',
            'montant_total' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $data = $validator->validated();
        $data['numero_commande'] = Commande::generateNumeroCommande();
        $data['statut'] = Commande::STATUT_NOUVELLE;

        $commande = Commande::create($data);

        return $this->successResponse($commande, 'Commande créée avec succès', 201);
    }

    /**
     * @OA\Get(
     *     path="/commandes/{id}",
     *     summary="Afficher une commande",
     *     description="Récupère les détails d'une commande spécifique",
     *     operationId="getCommande",
     *     tags={"Commandes"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la commande",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Commande trouvée",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", ref="#/components/schemas/Commande")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Commande non trouvée"
     *     )
     * )
     */
    public function show($id)
    {
        $commande = Commande::with(['livreur', 'livraison.preuves'])->find($id);

        if (!$commande) {
            return $this->errorResponse('Commande non trouvée', 404);
        }

        return $this->successResponse($commande, 'Commande trouvée');
    }

    /**
     * @OA\Put(
     *     path="/commandes/{id}",
     *     summary="Mettre à jour une commande",
     *     description="Met à jour les informations d'une commande existante",
     *     operationId="updateCommande",
     *     tags={"Commandes"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la commande",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="client_nom", type="string"),
     *             @OA\Property(property="client_telephone", type="string"),
     *             @OA\Property(property="client_email", type="string", format="email"),
     *             @OA\Property(property="montant_total", type="number", format="float"),
     *             @OA\Property(property="statut", type="string", enum={"nouvelle", "confirmee", "en_preparation", "prete", "en_livraison", "livree", "annulee"}),
     *             @OA\Property(property="notes", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Commande mise à jour avec succès"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Commande non trouvée"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erreur de validation"
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        $commande = Commande::find($id);

        if (!$commande) {
            return $this->errorResponse('Commande non trouvée', 404);
        }

        $validator = Validator::make($request->all(), [
            'client_nom' => 'sometimes|string|max:255',
            'client_telephone' => 'sometimes|string|max:20',
            'client_email' => 'nullable|email|max:255',
            'montant_total' => 'nullable|numeric|min:0',
            'statut' => 'nullable|in:nouvelle,confirmee,en_preparation,prete,en_livraison,livree,annulee',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $commande->update($validator->validated());

        return $this->successResponse(
            $commande->load(['livreur', 'livraison']),
            'Commande mise à jour avec succès'
        );
    }

    /**
     * @OA\Delete(
     *     path="/commandes/{id}",
     *     summary="Supprimer une commande",
     *     description="Supprime une commande (soft delete)",
     *     operationId="deleteCommande",
     *     tags={"Commandes"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la commande",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Commande supprimée avec succès"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Commande non trouvée"
     *     )
     * )
     */
    public function destroy($id)
    {
        $commande = Commande::find($id);

        if (!$commande) {
            return $this->errorResponse('Commande non trouvée', 404);
        }

        $commande->delete();

        return $this->successResponse(null, 'Commande supprimée avec succès');
    }

    /**
     * @OA\Patch(
     *     path="/commandes/{id}/statut",
     *     summary="Changer le statut d'une commande",
     *     description="Met à jour uniquement le statut d'une commande",
     *     operationId="updateCommandeStatut",
     *     tags={"Commandes"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la commande",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"statut"},
     *             @OA\Property(property="statut", type="string", enum={"nouvelle", "confirmee", "en_preparation", "prete", "en_livraison", "livree", "annulee"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Statut mis à jour avec succès"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Commande non trouvée"
     *     )
     * )
     */
    public function updateStatut(Request $request, $id)
    {
        $commande = Commande::find($id);

        if (!$commande) {
            return $this->errorResponse('Commande non trouvée', 404);
        }

        $validator = Validator::make($request->all(), [
            'statut' => 'required|in:nouvelle,confirmee,en_preparation,prete,en_livraison,livree,annulee',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $commande->update(['statut' => $request->statut]);

        return $this->successResponse($commande, 'Statut mis à jour avec succès');
    }

    /**
     * @OA\Get(
     *     path="/commandes/numero/{numero}",
     *     summary="Rechercher par numéro de commande",
     *     description="Trouve une commande par son numéro unique",
     *     operationId="getCommandeByNumero",
     *     tags={"Commandes"},
     *     @OA\Parameter(
     *         name="numero",
     *         in="path",
     *         description="Numéro de commande",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Commande trouvée"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Commande non trouvée"
     *     )
     * )
     */
    public function findByNumero($numero)
    {
        $commande = Commande::with(['livreur', 'livraison.preuves'])
            ->where('numero_commande', $numero)
            ->first();

        if (!$commande) {
            return $this->errorResponse('Commande non trouvée', 404);
        }

        return $this->successResponse($commande, 'Commande trouvée');
    }
}
