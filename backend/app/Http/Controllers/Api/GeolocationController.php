<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livreur;
use App\Models\Livraison;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GeolocationController extends Controller
{
    /**
     * @OA\Put(
     *     path="/geolocation/livreur/{id}/position",
     *     summary="Mettre à jour la position du livreur",
     *     description="Met à jour les coordonnées GPS du livreur",
     *     operationId="updateLivreurPosition",
     *     tags={"Géolocalisation"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID du livreur",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"latitude", "longitude"},
     *             @OA\Property(property="latitude", type="number", format="float", example=48.8566),
     *             @OA\Property(property="longitude", type="number", format="float", example=2.3522)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Position mise à jour avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Position mise à jour avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/Livreur")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livreur non trouvé"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erreur de validation"
     *     )
     * )
     */
    public function updatePosition(Request $request, $id)
    {
        $livreur = Livreur::find($id);

        if (!$livreur) {
            return $this->errorResponse('Livreur non trouvé', 404);
        }

        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $livreur->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return $this->successResponse($livreur, 'Position mise à jour avec succès');
    }

    /**
     * @OA\Get(
     *     path="/geolocation/livreur/{id}/position",
     *     summary="Obtenir la position du livreur",
     *     description="Récupère les coordonnées GPS actuelles du livreur",
     *     operationId="getLivreurPosition",
     *     tags={"Géolocalisation"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID du livreur",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Position du livreur",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="livreur_id", type="integer", example=1),
     *                 @OA\Property(property="nom_complet", type="string", example="Jean Dupont"),
     *                 @OA\Property(property="latitude", type="number", format="float", example=48.8566),
     *                 @OA\Property(property="longitude", type="number", format="float", example=2.3522),
     *                 @OA\Property(property="en_service", type="boolean", example=true),
     *                 @OA\Property(property="updated_at", type="string", format="date-time")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livreur non trouvé"
     *     )
     * )
     */
    public function getPosition($id)
    {
        $livreur = Livreur::find($id);

        if (!$livreur) {
            return $this->errorResponse('Livreur non trouvé', 404);
        }

        return $this->successResponse([
            'livreur_id' => $livreur->id,
            'nom_complet' => $livreur->nom_complet,
            'latitude' => $livreur->latitude,
            'longitude' => $livreur->longitude,
            'en_service' => $livreur->en_service,
            'updated_at' => $livreur->updated_at,
        ], 'Position du livreur');
    }

    /**
     * @OA\Get(
     *     path="/geolocation/livreurs/actifs",
     *     summary="Positions de tous les livreurs actifs",
     *     description="Récupère les positions GPS de tous les livreurs actuellement en service",
     *     operationId="getAllActiveLivreursPositions",
     *     tags={"Géolocalisation"},
     *     @OA\Response(
     *         response=200,
     *         description="Positions des livreurs actifs",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="livreur_id", type="integer"),
     *                     @OA\Property(property="nom_complet", type="string"),
     *                     @OA\Property(property="latitude", type="number", format="float"),
     *                     @OA\Property(property="longitude", type="number", format="float"),
     *                     @OA\Property(property="vehicule_type", type="string"),
     *                     @OA\Property(property="livraison_en_cours", type="object", nullable=true)
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function getActiveLivreurs()
    {
        $livreurs = Livreur::where('en_service', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $result = $livreurs->map(function ($livreur) {
            $livraisonEnCours = Livraison::where('livreur_id', $livreur->id)
                ->whereIn('statut', [
                    Livraison::STATUT_ASSIGNEE,
                    Livraison::STATUT_EN_COURS_COLLECTE,
                    Livraison::STATUT_COLLECTEE,
                    Livraison::STATUT_EN_COURS_LIVRAISON,
                ])
                ->with('commande')
                ->first();

            return [
                'livreur_id' => $livreur->id,
                'nom_complet' => $livreur->nom_complet,
                'latitude' => $livreur->latitude,
                'longitude' => $livreur->longitude,
                'vehicule_type' => $livreur->vehicule_type,
                'livraison_en_cours' => $livraisonEnCours,
            ];
        });

        return $this->successResponse($result, 'Positions des livreurs actifs');
    }

    /**
     * @OA\Get(
     *     path="/geolocation/livraison/{id}/tracking",
     *     summary="Suivi d'une livraison",
     *     description="Récupère les informations de suivi d'une livraison incluant la position du livreur",
     *     operationId="trackLivraison",
     *     tags={"Géolocalisation"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la livraison",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Informations de suivi",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="livraison", ref="#/components/schemas/Livraison"),
     *                 @OA\Property(
     *                     property="livreur_position",
     *                     type="object",
     *                     nullable=true,
     *                     @OA\Property(property="latitude", type="number", format="float"),
     *                     @OA\Property(property="longitude", type="number", format="float"),
     *                     @OA\Property(property="nom_complet", type="string")
     *                 ),
     *                 @OA\Property(
     *                     property="destination",
     *                     type="object",
     *                     @OA\Property(property="adresse", type="string"),
     *                     @OA\Property(property="latitude", type="number", format="float"),
     *                     @OA\Property(property="longitude", type="number", format="float")
     *                 ),
     *                 @OA\Property(property="distance_restante_km", type="number", format="float", nullable=true)
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livraison non trouvée"
     *     )
     * )
     */
    public function trackLivraison($id)
    {
        $livraison = Livraison::with(['livreur', 'commande'])->find($id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        $livreurPosition = null;
        $distanceRestante = null;

        if ($livraison->livreur && $livraison->livreur->latitude && $livraison->livreur->longitude) {
            $livreurPosition = [
                'latitude' => $livraison->livreur->latitude,
                'longitude' => $livraison->livreur->longitude,
                'nom_complet' => $livraison->livreur->nom_complet,
            ];

            // Calculate remaining distance if we have delivery coordinates
            if ($livraison->latitude_livraison && $livraison->longitude_livraison) {
                $distanceRestante = $this->calculateDistance(
                    $livraison->livreur->latitude,
                    $livraison->livreur->longitude,
                    $livraison->latitude_livraison,
                    $livraison->longitude_livraison
                );
            }
        }

        return $this->successResponse([
            'livraison' => $livraison,
            'livreur_position' => $livreurPosition,
            'destination' => [
                'adresse' => $livraison->adresse_livraison,
                'latitude' => $livraison->latitude_livraison,
                'longitude' => $livraison->longitude_livraison,
            ],
            'distance_restante_km' => $distanceRestante,
        ], 'Informations de suivi de la livraison');
    }

    /**
     * @OA\Get(
     *     path="/geolocation/livreurs/proximite",
     *     summary="Livreurs à proximité",
     *     description="Trouve les livreurs à proximité d'un point géographique donné",
     *     operationId="getLivreursProximite",
     *     tags={"Géolocalisation"},
     *     @OA\Parameter(
     *         name="latitude",
     *         in="query",
     *         description="Latitude du point de référence",
     *         required=true,
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Parameter(
     *         name="longitude",
     *         in="query",
     *         description="Longitude du point de référence",
     *         required=true,
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Parameter(
     *         name="rayon_km",
     *         in="query",
     *         description="Rayon de recherche en kilomètres",
     *         required=false,
     *         @OA\Schema(type="number", format="float", default=5)
     *     ),
     *     @OA\Parameter(
     *         name="disponible_seulement",
     *         in="query",
     *         description="Filtrer uniquement les livreurs disponibles",
     *         required=false,
     *         @OA\Schema(type="boolean", default=true)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livreurs à proximité",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="livreur", ref="#/components/schemas/Livreur"),
     *                     @OA\Property(property="distance_km", type="number", format="float")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erreur de validation"
     *     )
     * )
     */
    public function proximite(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'rayon_km' => 'nullable|numeric|min:0.1|max:100',
            'disponible_seulement' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $lat = $request->latitude;
        $lng = $request->longitude;
        $rayonKm = $request->get('rayon_km', 5);
        $disponibleSeulement = $request->get('disponible_seulement', true);

        $query = Livreur::selectRaw(
            "*, 
            (6371 * acos(
                cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) 
                + sin(radians(?)) * sin(radians(latitude))
            )) AS distance",
            [$lat, $lng, $lat]
        )
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->having('distance', '<=', $rayonKm)
        ->orderBy('distance', 'asc');

        if ($disponibleSeulement) {
            $query->where('disponible', true);
        }

        $livreurs = $query->get();

        $result = $livreurs->map(function ($livreur) {
            return [
                'livreur' => $livreur,
                'distance_km' => round($livreur->distance, 2),
            ];
        });

        return $this->successResponse($result, 'Livreurs à proximité trouvés');
    }

    /**
     * @OA\Post(
     *     path="/geolocation/batch-update",
     *     summary="Mise à jour groupée des positions",
     *     description="Met à jour les positions de plusieurs livreurs en une seule requête",
     *     operationId="batchUpdatePositions",
     *     tags={"Géolocalisation"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"positions"},
     *             @OA\Property(
     *                 property="positions",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     required={"livreur_id", "latitude", "longitude"},
     *                     @OA\Property(property="livreur_id", type="integer", example=1),
     *                     @OA\Property(property="latitude", type="number", format="float", example=48.8566),
     *                     @OA\Property(property="longitude", type="number", format="float", example=2.3522)
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Positions mises à jour",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="updated", type="integer", example=5),
     *                 @OA\Property(property="failed", type="integer", example=0)
     *             )
     *         )
     *     )
     * )
     */
    public function batchUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'positions' => 'required|array|min:1',
            'positions.*.livreur_id' => 'required|exists:livreurs,id',
            'positions.*.latitude' => 'required|numeric|between:-90,90',
            'positions.*.longitude' => 'required|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $updated = 0;
        $failed = 0;

        foreach ($request->positions as $position) {
            try {
                Livreur::where('id', $position['livreur_id'])->update([
                    'latitude' => $position['latitude'],
                    'longitude' => $position['longitude'],
                ]);
                $updated++;
            } catch (\Exception $e) {
                $failed++;
            }
        }

        return $this->successResponse([
            'updated' => $updated,
            'failed' => $failed,
        ], "Positions mises à jour: {$updated} succès, {$failed} échecs");
    }

    /**
     * Calculate distance between two points using Haversine formula
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }
}
