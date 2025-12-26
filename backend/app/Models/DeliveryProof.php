<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     schema="DeliveryProof",
 *     type="object",
 *     title="DeliveryProof",
 *     description="Preuve de livraison",
 *     required={"livraison_id", "type"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="livraison_id", type="integer", example=1),
 *     @OA\Property(property="type", type="string", enum={"photo", "signature", "qr_scan"}, example="photo"),
 *     @OA\Property(property="fichier_path", type="string", nullable=true, example="/storage/proofs/photo_123.jpg"),
 *     @OA\Property(property="signature_data", type="string", nullable=true, description="Base64 encoded signature image"),
 *     @OA\Property(property="qr_code_data", type="string", nullable=true, example="CMD-2024-001234"),
 *     @OA\Property(property="latitude", type="number", format="float", nullable=true, example=48.8566),
 *     @OA\Property(property="longitude", type="number", format="float", nullable=true, example=2.3522),
 *     @OA\Property(property="commentaire", type="string", nullable=true),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class DeliveryProof extends Model
{
    use HasFactory;

    protected $table = 'delivery_proofs';

    protected $fillable = [
        'livraison_id',
        'type',
        'fichier_path',
        'signature_data',
        'qr_code_data',
        'latitude',
        'longitude',
        'commentaire',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    const TYPE_PHOTO = 'photo';
    const TYPE_SIGNATURE = 'signature';
    const TYPE_QR_SCAN = 'qr_scan';

    /**
     * Get the livraison that owns this proof.
     */
    public function livraison()
    {
        return $this->belongsTo(Livraison::class);
    }
}
