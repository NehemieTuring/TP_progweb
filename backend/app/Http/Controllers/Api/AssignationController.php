<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Livreur;
use App\Models\Livraison;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AssignationController extends Controller
{
    /**
     * @OA\Post(
     *     path="/assignation/commande/{commandeId}/livreur/{livreurId}",
     *     summary="Assigner un livreur à une commande",
     *     description="Assigne un livreur spécifique à une commande et crée automatiquement une livraison si nécessaire",
     *     operationId="assignerLivreurCommande",
     *     tags={"Assignation"},
     *     @OA\Parameter(
     *         name="commandeId",
     *         in="path",
     *         description="ID de la commande",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="livreurId",
     *         in="path",
     *         description="ID du livreur",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="adresse_livraison", type="string", example="456 Avenue des Champs"),
     *             @OA\Property(property="adresse_collecte", type="string", example="123 Rue du Commerce"),
     *             @OA\Property(property="latitude_livraison", type="number", format="float", example=48.8584),
     *             @OA\Property(property="longitude_livraison", type="number", format="float", example=2.2945),
     *             @OA\Property(property="date_livraison_prevue", type="string", format="date-time"),
     *             @OA\Property(property="instructions", type="string", example="Appeler avant la livraison")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livreur assigné avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livreur assigné à la commande avec succès"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="commande", ref="#/components/schemas/Commande"),
     *                 @OA\Property(property="livraison", ref="#/components/schemas/Livraison")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Commande ou livreur non trouvé"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Erreur d'assignation (livreur non disponible, etc.)"
     *     )
     * )
     */
    public function assignerLivreur(Request $request, $commandeId, $livreurId)
    {
        // Find commande
        $commande = Commande::find($commandeId);
        if (!$commande) {
            return $this->errorResponse('Commande non trouvée', 404);
        }

        // Find livreur
        $livreur = Livreur::find($livreurId);
        if (!$livreur) {
            return $this->errorResponse('Livreur non trouvé', 404);
        }

        // Check if livreur is available
        if (!$livreur->disponible) {
            return $this->errorResponse('Le livreur n\'est pas disponible', 400);
        }

        // Use transaction to ensure data integrity
        DB::beginTransaction();

        try {
            // Update commande with livreur
            $commande->update([
                'livreur_id' => $livreurId,
                'statut' => Commande::STATUT_EN_LIVRAISON,
            ]);

            // Create or update livraison
            $livraisonData = [
                'commande_id' => $commandeId,
                'livreur_id' => $livreurId,
                'statut' => Livraison::STATUT_ASSIGNEE,
            ];

            // Add optional fields from request
            if ($request->has('adresse_livraison')) {
                $livraisonData['adresse_livraison'] = $request->adresse_livraison;
            }
            if ($request->has('adresse_collecte')) {
                $livraisonData['adresse_collecte'] = $request->adresse_collecte;
            }
            if ($request->has('latitude_livraison')) {
                $livraisonData['latitude_livraison'] = $request->latitude_livraison;
            }
            if ($request->has('longitude_livraison')) {
                $livraisonData['longitude_livraison'] = $request->longitude_livraison;
            }
            if ($request->has('date_livraison_prevue')) {
                $livraisonData['date_livraison_prevue'] = $request->date_livraison_prevue;
            }
            if ($request->has('instructions')) {
                $livraisonData['instructions'] = $request->instructions;
            }

            // Check if livraison already exists for this commande
            $livraison = Livraison::where('commande_id', $commandeId)->first();
            
            if ($livraison) {
                $livraison->update($livraisonData);
            } else {
                // Ensure we have an address
                if (!isset($livraisonData['adresse_livraison'])) {
                    $livraisonData['adresse_livraison'] = 'À définir';
                }
                $livraison = Livraison::create($livraisonData);
            }

            // Update livreur availability (optional: mark as busy)
            $livreur->update(['en_service' => true]);

            DB::commit();

            return $this->successResponse([
                'commande' => $commande->load('livreur'),
                'livraison' => $livraison->load(['commande', 'livreur']),
            ], 'Livreur assigné à la commande avec succès');

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Erreur lors de l\'assignation: ' . $e->getMessage(), 500);
        }
    }

    /**
     * @OA\Delete(
     *     path="/assignation/commande/{commandeId}/livreur",
     *     summary="Désassigner le livreur d'une commande",
     *     description="Retire l'assignation du livreur d'une commande",
     *     operationId="desassignerLivreur",
     *     tags={"Assignation"},
     *     @OA\Parameter(
     *         name="commandeId",
     *         in="path",
     *         description="ID de la commande",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livreur désassigné avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livreur désassigné de la commande")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Commande non trouvée"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Aucun livreur n'est assigné à cette commande"
     *     )
     * )
     */
    public function desassignerLivreur($commandeId)
    {
        $commande = Commande::find($commandeId);

        if (!$commande) {
            return $this->errorResponse('Commande non trouvée', 404);
        }

        if (!$commande->livreur_id) {
            return $this->errorResponse('Aucun livreur n\'est assigné à cette commande', 400);
        }

        DB::beginTransaction();

        try {
            $livreurId = $commande->livreur_id;

            // Update commande
            $commande->update([
                'livreur_id' => null,
                'statut' => Commande::STATUT_PRETE,
            ]);

            // Update livraison if exists
            $livraison = Livraison::where('commande_id', $commandeId)->first();
            if ($livraison) {
                $livraison->update([
                    'livreur_id' => null,
                    'statut' => Livraison::STATUT_EN_ATTENTE,
                ]);
            }

            // Check if livreur has other active deliveries
            $activeDeliveries = Livraison::where('livreur_id', $livreurId)
                ->whereNotIn('statut', [Livraison::STATUT_LIVREE, Livraison::STATUT_ECHEC, Livraison::STATUT_ANNULEE])
                ->count();

            if ($activeDeliveries === 0) {
                Livreur::where('id', $livreurId)->update(['en_service' => false]);
            }

            DB::commit();

            return $this->successResponse(null, 'Livreur désassigné de la commande');

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Erreur lors de la désassignation: ' . $e->getMessage(), 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/assignation/livreurs-disponibles",
     *     summary="Liste des livreurs disponibles pour assignation",
     *     description="Récupère la liste des livreurs disponibles pouvant être assignés à une commande",
     *     operationId="getLivreursDisponiblesPourAssignation",
     *     tags={"Assignation"},
     *     @OA\Parameter(
     *         name="latitude",
     *         in="query",
     *         description="Latitude du point de collecte pour tri par proximité",
     *         required=false,
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Parameter(
     *         name="longitude",
     *         in="query",
     *         description="Longitude du point de collecte pour tri par proximité",
     *         required=false,
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Parameter(
     *         name="vehicule_type",
     *         in="query",
     *         description="Filtrer par type de véhicule",
     *         required=false,
     *         @OA\Schema(type="string", enum={"velo", "moto", "voiture", "camionnette"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des livreurs disponibles",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Livreur"))
     *         )
     *     )
     * )
     */
    public function livreursDisponibles(Request $request)
    {
        $query = Livreur::where('disponible', true);

        // Filter by vehicle type
        if ($request->has('vehicule_type')) {
            $query->where('vehicule_type', $request->vehicule_type);
        }

        // If coordinates provided, order by proximity
        if ($request->has('latitude') && $request->has('longitude')) {
            $lat = $request->latitude;
            $lng = $request->longitude;

            // Haversine formula for distance calculation
            $query->selectRaw(
                "*, 
                (6371 * acos(
                    cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) 
                    + sin(radians(?)) * sin(radians(latitude))
                )) AS distance",
                [$lat, $lng, $lat]
            )
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('distance', 'asc');
        } else {
            $query->orderBy('note_moyenne', 'desc');
        }

        $livreurs = $query->get();

        return $this->successResponse($livreurs, 'Liste des livreurs disponibles pour assignation');
    }

    /**
     * @OA\Post(
     *     path="/assignation/auto",
     *     summary="Assignation automatique",
     *     description="Assigne automatiquement le meilleur livreur disponible à une commande basé sur la proximité",
     *     operationId="assignationAuto",
     *     tags={"Assignation"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"commande_id"},
     *             @OA\Property(property="commande_id", type="integer", example=1),
     *             @OA\Property(property="latitude_collecte", type="number", format="float", example=48.8566),
     *             @OA\Property(property="longitude_collecte", type="number", format="float", example=2.3522),
     *             @OA\Property(property="adresse_livraison", type="string", example="456 Avenue des Champs"),
     *             @OA\Property(property="vehicule_type", type="string", enum={"velo", "moto", "voiture", "camionnette"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livreur assigné automatiquement",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="commande", ref="#/components/schemas/Commande"),
     *                 @OA\Property(property="livreur", ref="#/components/schemas/Livreur"),
     *                 @OA\Property(property="livraison", ref="#/components/schemas/Livraison")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Commande non trouvée ou aucun livreur disponible"
     *     )
     * )
     */
    public function assignationAuto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'commande_id' => 'required|exists:commandes,id',
            'latitude_collecte' => 'nullable|numeric|between:-90,90',
            'longitude_collecte' => 'nullable|numeric|between:-180,180',
            'adresse_livraison' => 'nullable|string|max:500',
            'vehicule_type' => 'nullable|in:velo,moto,voiture,camionnette',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $commande = Commande::find($request->commande_id);

        // Build query for available livreurs
        $query = Livreur::where('disponible', true);

        if ($request->has('vehicule_type')) {
            $query->where('vehicule_type', $request->vehicule_type);
        }

        // If coordinates provided, find nearest livreur
        if ($request->has('latitude_collecte') && $request->has('longitude_collecte')) {
            $lat = $request->latitude_collecte;
            $lng = $request->longitude_collecte;

            $query->selectRaw(
                "*, 
                (6371 * acos(
                    cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) 
                    + sin(radians(?)) * sin(radians(latitude))
                )) AS distance",
                [$lat, $lng, $lat]
            )
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('distance', 'asc');
        } else {
            // Order by rating if no coordinates
            $query->orderBy('note_moyenne', 'desc');
        }

        $livreur = $query->first();

        if (!$livreur) {
            return $this->errorResponse('Aucun livreur disponible trouvé', 404);
        }

        // Create request for assignation
        $assignRequest = new Request([
            'adresse_livraison' => $request->adresse_livraison ?? 'À définir',
            'latitude_collecte' => $request->latitude_collecte,
            'longitude_collecte' => $request->longitude_collecte,
        ]);

        return $this->assignerLivreur($assignRequest, $commande->id, $livreur->id);
    }

    /**
     * @OA\Get(
     *     path="/assignation/commandes-non-assignees",
     *     summary="Commandes non assignées",
     *     description="Liste toutes les commandes qui n'ont pas encore de livreur assigné",
     *     operationId="getCommandesNonAssignees",
     *     tags={"Assignation"},
     *     @OA\Response(
     *         response=200,
     *         description="Liste des commandes non assignées",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Commande"))
     *         )
     *     )
     * )
     */
    public function commandesNonAssignees()
    {
        $commandes = Commande::whereNull('livreur_id')
            ->whereIn('statut', [
                Commande::STATUT_CONFIRMEE,
                Commande::STATUT_EN_PREPARATION,
                Commande::STATUT_PRETE,
            ])
            ->orderBy('created_at', 'asc')
            ->get();

        return $this->successResponse($commandes, 'Commandes non assignées');
    }
}
