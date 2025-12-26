<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @OA\Schema(
 *     schema="Commande",
 *     type="object",
 *     title="Commande",
 *     description="Modèle de commande",
 *     required={"numero_commande", "client_nom", "client_telephone"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="numero_commande", type="string", example="CMD-2024-001234"),
 *     @OA\Property(property="client_nom", type="string", example="Martin Pierre"),
 *     @OA\Property(property="client_telephone", type="string", example="+33698765432"),
 *     @OA\Property(property="client_email", type="string", format="email", nullable=true, example="pierre.martin@email.com"),
 *     @OA\Property(property="livreur_id", type="integer", nullable=true, example=1),
 *     @OA\Property(property="montant_total", type="number", format="float", example=89.99),
 *     @OA\Property(property="statut", type="string", enum={"nouvelle", "confirmee", "en_preparation", "prete", "en_livraison", "livree", "annulee"}, example="nouvelle"),
 *     @OA\Property(property="qr_code", type="string", nullable=true, example="/storage/qrcodes/CMD-2024-001234.png"),
 *     @OA\Property(property="notes", type="string", nullable=true),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 */
class Commande extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'commandes';

    protected $fillable = [
        'numero_commande',
        'client_nom',
        'client_telephone',
        'client_email',
        'livreur_id',
        'montant_total',
        'statut',
        'qr_code',
        'notes',
    ];

    protected $casts = [
        'montant_total' => 'float',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    const STATUT_NOUVELLE = 'nouvelle';
    const STATUT_CONFIRMEE = 'confirmee';
    const STATUT_EN_PREPARATION = 'en_preparation';
    const STATUT_PRETE = 'prete';
    const STATUT_EN_LIVRAISON = 'en_livraison';
    const STATUT_LIVREE = 'livree';
    const STATUT_ANNULEE = 'annulee';

    /**
     * Get the livreur assigned to this commande.
     */
    public function livreur()
    {
        return $this->belongsTo(Livreur::class);
    }

    /**
     * Get the livraison for this commande.
     */
    public function livraison()
    {
        return $this->hasOne(Livraison::class);
    }

    /**
     * Generate a unique order number.
     */
    public static function generateNumeroCommande()
    {
        $year = date('Y');
        $lastOrder = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastOrder ? intval(substr($lastOrder->numero_commande, -6)) + 1 : 1;
        
        return sprintf('CMD-%s-%06d', $year, $sequence);
    }
}
