<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema(
 *     schema="Livreur",
 *     type="object",
 *     title="Livreur",
 *     description="Modèle de livreur",
 *     required={"nom", "prenom", "telephone", "email"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="nom", type="string", example="Dupont"),
 *     @OA\Property(property="prenom", type="string", example="Jean"),
 *     @OA\Property(property="telephone", type="string", example="+33612345678"),
 *     @OA\Property(property="email", type="string", format="email", example="jean.dupont@email.com"),
 *     @OA\Property(property="adresse", type="string", example="123 Rue de Paris"),
 *     @OA\Property(property="photo", type="string", nullable=true, example="/storage/livreurs/photo.jpg"),
 *     @OA\Property(property="vehicule_type", type="string", enum={"velo", "moto", "voiture", "camionnette"}, example="moto"),
 *     @OA\Property(property="vehicule_immatriculation", type="string", nullable=true, example="AB-123-CD"),
 *     @OA\Property(property="latitude", type="number", format="float", nullable=true, example=48.8566),
 *     @OA\Property(property="longitude", type="number", format="float", nullable=true, example=2.3522),
 *     @OA\Property(property="disponible", type="boolean", example=true),
 *     @OA\Property(property="en_service", type="boolean", example=false),
 *     @OA\Property(property="note_moyenne", type="number", format="float", example=4.5),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class Livreur extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'livreurs';

    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'adresse',
        'photo',
        'vehicule_type',
        'vehicule_immatriculation',
        'latitude',
        'longitude',
        'disponible',
        'en_service',
        'note_moyenne',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'disponible' => 'boolean',
        'en_service' => 'boolean',
        'note_moyenne' => 'float',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    /**
     * Get the livraisons for the livreur.
     */
    public function livraisons()
    {
        return $this->hasMany(Livraison::class);
    }

    /**
     * Get the commandes assigned to this livreur.
     */
    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }

    /**
     * Get full name attribute.
     */
    public function getNomCompletAttribute()
    {
        return "{$this->prenom} {$this->nom}";
    }
}
