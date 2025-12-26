<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryProof;
use App\Models\Livraison;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DeliveryProofController extends Controller
{
    /**
     * @OA\Post(
     *     path="/delivery-proof/photo",
     *     summary="Upload photo de livraison",
     *     description="Upload une photo comme preuve de livraison",
     *     operationId="uploadPhotoProof",
     *     tags={"Preuve de Livraison"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 required={"livraison_id", "photo"},
     *                 @OA\Property(property="livraison_id", type="integer", example=1),
     *                 @OA\Property(
     *                     property="photo",
     *                     type="string",
     *                     format="binary",
     *                     description="Photo de preuve (jpg, png, max 5MB)"
     *                 ),
     *                 @OA\Property(property="latitude", type="number", format="float", example=48.8566),
     *                 @OA\Property(property="longitude", type="number", format="float", example=2.3522),
     *                 @OA\Property(property="commentaire", type="string", example="Colis remis au gardien")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Photo uploadée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Photo de preuve uploadée avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/DeliveryProof")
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
    public function uploadPhoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'livraison_id' => 'required|exists:livraisons,id',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'commentaire' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $livraison = Livraison::find($request->livraison_id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        // Store the photo
        $path = $request->file('photo')->store('delivery-proofs/photos', 'public');

        $proof = DeliveryProof::create([
            'livraison_id' => $request->livraison_id,
            'type' => DeliveryProof::TYPE_PHOTO,
            'fichier_path' => $path,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'commentaire' => $request->commentaire,
        ]);

        return $this->successResponse($proof, 'Photo de preuve uploadée avec succès', 201);
    }

    /**
     * @OA\Post(
     *     path="/delivery-proof/signature",
     *     summary="Enregistrer signature de livraison",
     *     description="Enregistre une signature électronique comme preuve de livraison",
     *     operationId="saveSignatureProof",
     *     tags={"Preuve de Livraison"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"livraison_id", "signature_data"},
     *             @OA\Property(property="livraison_id", type="integer", example=1),
     *             @OA\Property(
     *                 property="signature_data",
     *                 type="string",
     *                 description="Signature en base64 (data:image/png;base64,...)",
     *                 example="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=="
     *             ),
     *             @OA\Property(property="latitude", type="number", format="float", example=48.8566),
     *             @OA\Property(property="longitude", type="number", format="float", example=2.3522),
     *             @OA\Property(property="nom_signataire", type="string", example="Martin Pierre"),
     *             @OA\Property(property="commentaire", type="string", example="Signature du client")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Signature enregistrée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Signature enregistrée avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/DeliveryProof")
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
    public function saveSignature(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'livraison_id' => 'required|exists:livraisons,id',
            'signature_data' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'nom_signataire' => 'nullable|string|max:255',
            'commentaire' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $livraison = Livraison::find($request->livraison_id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        // Optionally save signature as image file
        $signaturePath = null;
        $signatureData = $request->signature_data;

        // If signature is base64, decode and save as file
        if (preg_match('/^data:image\/(\w+);base64,/', $signatureData, $type)) {
            $signatureData = substr($signatureData, strpos($signatureData, ',') + 1);
            $type = strtolower($type[1]);

            $decodedSignature = base64_decode($signatureData);
            $fileName = 'signature_' . time() . '_' . $request->livraison_id . '.' . $type;
            $signaturePath = 'delivery-proofs/signatures/' . $fileName;

            Storage::disk('public')->put($signaturePath, $decodedSignature);
        }

        $comment = $request->commentaire;
        if ($request->nom_signataire) {
            $comment = "Signataire: {$request->nom_signataire}" . ($comment ? " - {$comment}" : "");
        }

        $proof = DeliveryProof::create([
            'livraison_id' => $request->livraison_id,
            'type' => DeliveryProof::TYPE_SIGNATURE,
            'fichier_path' => $signaturePath,
            'signature_data' => $request->signature_data,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'commentaire' => $comment,
        ]);

        return $this->successResponse($proof, 'Signature enregistrée avec succès', 201);
    }

    /**
     * @OA\Post(
     *     path="/delivery-proof/qr-scan",
     *     summary="Valider livraison par scan QR",
     *     description="Valide une livraison en scannant le QR code de la commande",
     *     operationId="validateQRProof",
     *     tags={"Preuve de Livraison"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"livraison_id", "qr_code_data"},
     *             @OA\Property(property="livraison_id", type="integer", example=1),
     *             @OA\Property(property="qr_code_data", type="string", example="CMD-2024-001234", description="Données scannées du QR code"),
     *             @OA\Property(property="latitude", type="number", format="float", example=48.8566),
     *             @OA\Property(property="longitude", type="number", format="float", example=2.3522),
     *             @OA\Property(property="commentaire", type="string", example="QR code scanné avec succès")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="QR code validé avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="QR code validé avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/DeliveryProof")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="QR code invalide ou ne correspond pas à la commande"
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
    public function validateQR(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'livraison_id' => 'required|exists:livraisons,id',
            'qr_code_data' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'commentaire' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Erreur de validation', 422, $validator->errors());
        }

        $livraison = Livraison::with('commande')->find($request->livraison_id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        // Verify QR code data matches commande
        if ($livraison->commande && $livraison->commande->numero_commande !== $request->qr_code_data) {
            return $this->errorResponse('QR code invalide ou ne correspond pas à cette commande', 400);
        }

        $proof = DeliveryProof::create([
            'livraison_id' => $request->livraison_id,
            'type' => DeliveryProof::TYPE_QR_SCAN,
            'qr_code_data' => $request->qr_code_data,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'commentaire' => $request->commentaire ?? 'QR code validé',
        ]);

        return $this->successResponse($proof, 'QR code validé avec succès', 201);
    }

    /**
     * @OA\Get(
     *     path="/delivery-proof/livraison/{id}",
     *     summary="Obtenir les preuves d'une livraison",
     *     description="Récupère toutes les preuves de livraison associées à une livraison",
     *     operationId="getProofsByLivraison",
     *     tags={"Preuve de Livraison"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la livraison",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Preuves de livraison récupérées",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/DeliveryProof"))
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livraison non trouvée"
     *     )
     * )
     */
    public function getByLivraison($id)
    {
        $livraison = Livraison::find($id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        $proofs = DeliveryProof::where('livraison_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Add full URL for file paths
        $proofs = $proofs->map(function ($proof) {
            if ($proof->fichier_path) {
                $proof->fichier_url = url('storage/' . $proof->fichier_path);
            }
            return $proof;
        });

        return $this->successResponse($proofs, 'Preuves de livraison récupérées');
    }

    /**
     * @OA\Delete(
     *     path="/delivery-proof/{id}",
     *     summary="Supprimer une preuve de livraison",
     *     description="Supprime une preuve de livraison spécifique",
     *     operationId="deleteDeliveryProof",
     *     tags={"Preuve de Livraison"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la preuve",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Preuve supprimée avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Preuve de livraison supprimée")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Preuve non trouvée"
     *     )
     * )
     */
    public function destroy($id)
    {
        $proof = DeliveryProof::find($id);

        if (!$proof) {
            return $this->errorResponse('Preuve de livraison non trouvée', 404);
        }

        // Delete associated file if exists
        if ($proof->fichier_path) {
            Storage::disk('public')->delete($proof->fichier_path);
        }

        $proof->delete();

        return $this->successResponse(null, 'Preuve de livraison supprimée');
    }

    /**
     * @OA\Post(
     *     path="/delivery-proof/livraison/{id}/complete",
     *     summary="Marquer livraison comme complétée avec preuves",
     *     description="Marque une livraison comme complétée et vérifie qu'elle a les preuves requises",
     *     operationId="completeLivraisonWithProof",
     *     tags={"Preuve de Livraison"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID de la livraison",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="require_photo", type="boolean", default=false),
     *             @OA\Property(property="require_signature", type="boolean", default=false),
     *             @OA\Property(property="require_qr", type="boolean", default=false)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Livraison marquée comme complétée",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", ref="#/components/schemas/Livraison")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Preuves requises manquantes"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Livraison non trouvée"
     *     )
     * )
     */
    public function completeLivraison(Request $request, $id)
    {
        $livraison = Livraison::find($id);

        if (!$livraison) {
            return $this->errorResponse('Livraison non trouvée', 404);
        }

        $missingProofs = [];

        // Check required proofs
        if ($request->get('require_photo', false)) {
            $hasPhoto = DeliveryProof::where('livraison_id', $id)
                ->where('type', DeliveryProof::TYPE_PHOTO)
                ->exists();
            if (!$hasPhoto) {
                $missingProofs[] = 'photo';
            }
        }

        if ($request->get('require_signature', false)) {
            $hasSignature = DeliveryProof::where('livraison_id', $id)
                ->where('type', DeliveryProof::TYPE_SIGNATURE)
                ->exists();
            if (!$hasSignature) {
                $missingProofs[] = 'signature';
            }
        }

        if ($request->get('require_qr', false)) {
            $hasQR = DeliveryProof::where('livraison_id', $id)
                ->where('type', DeliveryProof::TYPE_QR_SCAN)
                ->exists();
            if (!$hasQR) {
                $missingProofs[] = 'qr_scan';
            }
        }

        if (!empty($missingProofs)) {
            return $this->errorResponse(
                'Preuves requises manquantes: ' . implode(', ', $missingProofs),
                400
            );
        }

        // Update livraison status
        $livraison->update([
            'statut' => Livraison::STATUT_LIVREE,
            'date_livraison_effective' => now(),
        ]);

        // Update commande status
        if ($livraison->commande) {
            $livraison->commande->update(['statut' => Commande::STATUT_LIVREE]);
        }

        return $this->successResponse(
            $livraison->load(['commande', 'livreur', 'preuves']),
            'Livraison marquée comme complétée'
        );
    }

    /**
     * @OA\Post(
     *     path="/delivery-proof/generate-qr/{commandeId}",
     *     summary="Générer QR code pour une commande",
     *     description="Génère un QR code unique pour une commande",
     *     operationId="generateQRCode",
     *     tags={"Preuve de Livraison"},
     *     @OA\Parameter(
     *         name="commandeId",
     *         in="path",
     *         description="ID de la commande",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="QR code généré avec succès",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="qr_code_url", type="string", example="/storage/qrcodes/CMD-2024-001234.png"),
     *                 @OA\Property(property="qr_code_data", type="string", example="CMD-2024-001234")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Commande non trouvée"
     *     )
     * )
     */
    public function generateQRCode($commandeId)
    {
        $commande = Commande::find($commandeId);

        if (!$commande) {
            return $this->errorResponse('Commande non trouvée', 404);
        }

        $qrData = $commande->numero_commande;
        $fileName = 'qrcodes/' . $qrData . '.png';

        // Generate QR code
        try {
            $qrCode = QrCode::format('png')
                ->size(300)
                ->errorCorrection('H')
                ->generate($qrData);

            Storage::disk('public')->put($fileName, $qrCode);

            $commande->update(['qr_code' => $fileName]);

            return $this->successResponse([
                'qr_code_url' => url('storage/' . $fileName),
                'qr_code_data' => $qrData,
            ], 'QR code généré avec succès');
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la génération du QR code: ' . $e->getMessage(), 500);
        }
    }
}
