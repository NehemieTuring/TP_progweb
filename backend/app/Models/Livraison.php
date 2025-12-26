<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema(
 *     schema="Livraison",
 *     type="object",
 *     title="Livraison",
 *     description="Modèle de livraison",
 *     required={"commande_id", "adresse_livraison"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="commande_id", type="integer", example=1),
 *     @OA\Property(property="livreur_id", type="integer", nullable=true, example=1),
 *     @OA\Property(property="adresse_livraison", type="string", example="456 Avenue des Champs"),
 *     @OA\Property(property="adresse_collecte", type="string", nullable=true, example="123 Rue du Commerce"),
 *     @OA\Property(property="latitude_livraison", type="number", format="float", example=48.8584),
 *     @OA\Property(property="longitude_livraison", type="number", format="float", example=2.2945),
 *     @OA\Property(property="latitude_collecte", type="number", format="float", nullable=true, example=48.8566),
 *     @OA\Property(property="longitude_collecte", type="number", format="float", nullable=true, example=2.3522),
 *     @OA\Property(property="statut", type="string", enum={"en_attente", "assignee", "en_cours_collecte", "collectee", "en_cours_livraison", "livree", "echec", "annulee"}, example="en_attente"),
 *     @OA\Property(property="date_collecte_prevue", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="date_livraison_prevue", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="date_collecte_effective", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="date_livraison_effective", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="instructions", type="string", nullable=true, example="Appeler avant la livraison"),
 *     @OA\Property(property="note_livreur", type="string", nullable=true),
 *     @OA\Property(property="distance_km", type="number", format="float", nullable=true, example=5.2),
 *     @OA\Property(property="cout_livraison", type="number", format="float", example=15.50),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class Livraison extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'livraisons';

    protected $fillable = [
        'commande_id',
        'livreur_id',
        'adresse_livraison',
        'adresse_collecte',
        'latitude_livraison',
        'longitude_livraison',
        'latitude_collecte',
        'longitude_collecte',
        'statut',
        'date_collecte_prevue',
        'date_livraison_prevue',
        'date_collecte_effective',
        'date_livraison_effective',
        'instructions',
        'note_livreur',
        'distance_km',
        'cout_livraison',
    ];

    protected $casts = [
        'latitude_livraison' => 'float',
        'longitude_livraison' => 'float',
        'latitude_collecte' => 'float',
        'longitude_collecte' => 'float',
        'distance_km' => 'float',
        'cout_livraison' => 'float',
        'date_collecte_prevue' => 'datetime',
        'date_livraison_prevue' => 'datetime',
        'date_collecte_effective' => 'datetime',
        'date_livraison_effective' => 'datetime',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    const STATUT_EN_ATTENTE = 'en_attente';
    const STATUT_ASSIGNEE = 'assignee';
    const STATUT_EN_COURS_COLLECTE = 'en_cours_collecte';
    const STATUT_COLLECTEE = 'collectee';
    const STATUT_EN_COURS_LIVRAISON = 'en_cours_livraison';
    const STATUT_LIVREE = 'livree';
    const STATUT_ECHEC = 'echec';
    const STATUT_ANNULEE = 'annulee';

    /**
     * Get the commande that owns the livraison.
     */
    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    /**
     * Get the livreur that handles this livraison.
     */
    public function livreur()
    {
        return $this->belongsTo(Livreur::class);
    }

    /**
     * Get the delivery proofs for this livraison.
     */
    public function preuves()
    {
        return $this->hasMany(DeliveryProof::class);
    }
}
