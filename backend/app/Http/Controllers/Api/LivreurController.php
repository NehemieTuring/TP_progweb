<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livreur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class LivreurController extends Controller
{
    /**
     * @OA\Post(
     *     path="/livreurs/login",
     *     summary="Connexion d'un livreur",
     *     description="Authentifie un livreur avec son email et mot de passe",
     *     operationId="livreurLogin",
     *     tags={"Livreurs"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email", "password"},
     *             @OA\Property(property="email", type="string", format="email", example="jean.mbarga@delivery.cm"),
     *             @OA\Property(property="password", type="string", format="password", example="password123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Connexion réussie",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Connexion réussie"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="livreur", ref="#/components/schemas/Livreur")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Identifiants incorrects",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Email ou mot de passe incorrect")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erreur de validation"
     *     )
     * )
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $livreur = Livreur::where('email', $request->email)->first();

        if (!$livreur || !Hash::check($request->password, $livreur->mot_de_passe)) {
            return $this->errorResponse('Email ou mot de passe incorrect', 401);
        }

        // Vérifier si le livreur est actif
        if ($livreur->statut !== 'actif') {
            return $this->errorResponse('Votre compte n\'est pas actif', 403);
        }

        return $this->successResponse([
            'livreur' => $livreur
        ], 'Connexion réussie');
    }

    /**
     * @OA\Get(
     *     path="/livreurs",
     *     summary="Liste tous les livreurs",
     *     description="Récupère la liste de tous les livreurs avec pagination",
     *     operationId="getLivreurs",
     *     tags={"Livreurs"},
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
     *         name="disponible",
     *         in="query",
     *         description="Filtrer par disponibilité",
     *         required=false,
     *         @OA\Schema(type="boolean")
     *     ),
     *     @OA\Parameter(
     *         name="en_service",
     *         in="query",
     *         description="Filtrer par statut en service",
     *         required=false,
     *         @OA\Schema(type="boolean")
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
     *         description="Liste des livreurs récupérée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Liste des livreurs récupérée"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="current_page", type="integer"),
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Livreur")),
     *                 @OA\Property(property="total", type="integer")
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = Livreur::query();

        // Filter by availability
        if ($request->has('disponible')) {
            $query->where('disponible', filter_var($request->disponible, FILTER_VALIDATE_BOOLEAN));
        }

        // Filter by on-service status
        if ($request->has('en_service')) {
            $query->where('en_service', filter_var($request->en_service, FILTER_VALIDATE_BOOLEAN));
        }

        // Filter by vehicle type
        if ($request->has('vehicule_type')) {
            $query->where('vehicule_type', $request->vehicule_type);
        }

        $perPage = $request->get('per_page', 15);
        $livreurs = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return $this->successResponse($livreurs, 'Liste des livreurs récupérée');
    }

    /**
     * @OA\Post(
     *     path="/livreurs",
     *     summary="Créer un nouveau livreur",
     *     description="Crée un nouveau livreur dans le système",
     *     operationId="createLivreur",
     *     tags={"Livreurs"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nom", "prenom", "telephone", "email"},
     *             @OA\Property(property="nom", type="string", example="Dupont"),
     *             @OA\Property(property="prenom", type="string", example="Jean"),
     *             @OA\Property(property="telephone", type="string", example="+33612345678"),
     *             @OA\Property(property="email", type="string", format="email", example="jean.dupont@email.com"),
     *             @OA\Property(property="adresse", type="string", example="123 Rue de Paris"),
     *             @OA\Property(property="vehicule_type", type="string", enum={"velo", "moto", "voiture", "camionnette"}, example="moto"),
     *             @OA\Property(property="vehicule_immatriculation", type="string", example="AB-123-CD"),
     *             @OA\Property(property="disponible", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Livreur créé avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livreur créé avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/Livreur")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Erreur de validation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Erreur de validation"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|unique:livreurs,telephone',
            'email' => 'required|email|unique:livreurs,email',
            'adresse' => 'nullable|string|max:500',
            'vehicule_type' => 'nullable|in:velo,moto,voiture,camionnette',
            'vehicule_immatriculation' => 'nullable|string|max:20',
            'disponible' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $livreur = Livreur::create($validator->validated());

        return $this->successResponse($livreur, 'Livreur créé avec succès', 201);
    }

    /**
     * @OA\Get(
     *     path="/livreurs/{id}",
     *     summary="Afficher un livreur",
     *     description="Récupère les détails d'un livreur spécifique",
     *     operationId="getLivreur",
     *     tags={"Livreurs"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID du livreur",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livreur trouvé",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livreur trouvé"),
     *             @OA\Property(property="data", ref="#/components/schemas/Livreur")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livreur non trouvé",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Livreur non trouvé")
     *         )
     *     )
     * )
     */
    public function show($id)
    {
        $livreur = Livreur::with(['livraisons', 'commandes'])->find($id);

        if (!$livreur) {
            return $this->errorResponse('Livreur non trouvé', 404);
        }

        return $this->successResponse($livreur, 'Livreur trouvé');
    }

    /**
     * @OA\Put(
     *     path="/livreurs/{id}",
     *     summary="Mettre à jour un livreur",
     *     description="Met à jour les informations d'un livreur existant",
     *     operationId="updateLivreur",
     *     tags={"Livreurs"},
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
     *             @OA\Property(property="nom", type="string", example="Dupont"),
     *             @OA\Property(property="prenom", type="string", example="Jean"),
     *             @OA\Property(property="telephone", type="string", example="+33612345678"),
     *             @OA\Property(property="email", type="string", format="email", example="jean.dupont@email.com"),
     *             @OA\Property(property="adresse", type="string", example="123 Rue de Paris"),
     *             @OA\Property(property="vehicule_type", type="string", enum={"velo", "moto", "voiture", "camionnette"}),
     *             @OA\Property(property="vehicule_immatriculation", type="string", example="AB-123-CD"),
     *             @OA\Property(property="disponible", type="boolean", example=true),
     *             @OA\Property(property="en_service", type="boolean", example=false)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livreur mis à jour avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livreur mis à jour avec succès"),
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
    public function update(Request $request, $id)
    {
        $livreur = Livreur::find($id);

        if (!$livreur) {
            return $this->errorResponse('Livreur non trouvé', 404);
        }

        $validator = Validator::make($request->all(), [
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'telephone' => 'sometimes|string|unique:livreurs,telephone,' . $id,
            'email' => 'sometimes|email|unique:livreurs,email,' . $id,
            'adresse' => 'nullable|string|max:500',
            'vehicule_type' => 'nullable|in:velo,moto,voiture,camionnette',
            'vehicule_immatriculation' => 'nullable|string|max:20',
            'disponible' => 'nullable|boolean',
            'en_service' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $livreur->update($validator->validated());

        return $this->successResponse($livreur, 'Livreur mis à jour avec succès');
    }

    /**
     * @OA\Delete(
     *     path="/livreurs/{id}",
     *     summary="Supprimer un livreur",
     *     description="Supprime un livreur (soft delete)",
     *     operationId="deleteLivreur",
     *     tags={"Livreurs"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID du livreur",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livreur supprimé avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Livreur supprimé avec succès")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livreur non trouvé"
     *     )
     * )
     */
    public function destroy($id)
    {
        $livreur = Livreur::find($id);

        if (!$livreur) {
            return $this->errorResponse('Livreur non trouvé', 404);
        }

        $livreur->delete();

        return $this->successResponse(null, 'Livreur supprimé avec succès');
    }

    /**
     * @OA\Post(
     *     path="/livreurs/{id}/photo",
     *     summary="Uploader la photo du livreur",
     *     description="Upload une photo de profil pour le livreur",
     *     operationId="uploadLivreurPhoto",
     *     tags={"Livreurs"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID du livreur",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="photo",
     *                     type="string",
     *                     format="binary",
     *                     description="Photo du livreur (jpg, png, max 2MB)"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Photo uploadée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Photo uploadée avec succès"),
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
    public function uploadPhoto(Request $request, $id)
    {
        $livreur = Livreur::find($id);

        if (!$livreur) {
            return $this->errorResponse('Livreur non trouvé', 404);
        }

        $validator = Validator::make($request->all(), [
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        // Delete old photo if exists
        if ($livreur->photo) {
            Storage::disk('public')->delete($livreur->photo);
        }

        $path = $request->file('photo')->store('livreurs/photos', 'public');
        $livreur->update(['photo' => $path]);

        return $this->successResponse($livreur, 'Photo uploadée avec succès');
    }

    /**
     * @OA\Get(
     *     path="/livreurs/disponibles",
     *     summary="Liste des livreurs disponibles",
     *     description="Récupère la liste des livreurs disponibles et en service",
     *     operationId="getLivreursDisponibles",
     *     tags={"Livreurs"},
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
    public function disponibles()
    {
        $livreurs = Livreur::where('disponible', true)
            ->where('en_service', true)
            ->get();

        return $this->successResponse($livreurs, 'Liste des livreurs disponibles');
    }
}
