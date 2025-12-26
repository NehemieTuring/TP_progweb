<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DeliverySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer des livreurs
        $livreurs = [
            [
                'nom' => 'Mbarga',
                'prenom' => 'Jean',
                'telephone' => '+237655432100',
                'email' => 'jean.mbarga@delivery.cm',
                'mot_de_passe' => Hash::make('password123'),
                'statut' => 'actif',
                'disponible' => true,
                'en_service' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Nguema',
                'prenom' => 'Marie',
                'telephone' => '+237677889900',
                'email' => 'marie.nguema@delivery.cm',
                'mot_de_passe' => Hash::make('password123'),
                'statut' => 'actif',
                'disponible' => true,
                'en_service' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nom' => 'Ebogo',
                'prenom' => 'Paul',
                'telephone' => '+237699123456',
                'email' => 'paul.ebogo@delivery.cm',
                'mot_de_passe' => Hash::make('password123'),
                'statut' => 'actif',
                'disponible' => true,
                'en_service' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('livreurs')->insert($livreurs);

        // Créer des commandes
        $commandes = [
            [
                'numero_commande' => 'CMD-' . strtoupper(substr(md5(rand()), 0, 8)),
                'client_nom' => 'Dupont Michel',
                'client_telephone' => '+237666111222',
                'montant_total' => 350000,
                'statut' => 'prete',
                'notes' => 'Smartphone Samsung Galaxy S23 - Appeler avant de livrer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'numero_commande' => 'CMD-' . strtoupper(substr(md5(rand()), 0, 8)),
                'client_nom' => 'Atangana Sophie',
                'client_telephone' => '+237677333444',
                'montant_total' => 450000,
                'statut' => 'prete',
                'notes' => 'Ordinateur portable HP - Livraison fragile',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'numero_commande' => 'CMD-' . strtoupper(substr(md5(rand()), 0, 8)),
                'client_nom' => 'Nkoulou Pierre',
                'client_telephone' => '+237688555666',
                'montant_total' => 45000,
                'statut' => 'en_livraison',
                'notes' => 'Écouteurs sans fil AirPods',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'numero_commande' => 'CMD-' . strtoupper(substr(md5(rand()), 0, 8)),
                'client_nom' => 'Bella Christelle',
                'client_telephone' => '+237699777888',
                'montant_total' => 250000,
                'statut' => 'prete',
                'notes' => 'Montre connectée Apple Watch - Bureau au 2ème étage',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'numero_commande' => 'CMD-' . strtoupper(substr(md5(rand()), 0, 8)),
                'client_nom' => 'Fouda Thomas',
                'client_telephone' => '+237655999000',
                'montant_total' => 180000,
                'statut' => 'livree',
                'notes' => 'Tablette Samsung Galaxy Tab',
                'created_at' => now()->subDay(),
                'updated_at' => now(),
            ],
        ];

        DB::table('commandes')->insert($commandes);

        // Récupérer les IDs des commandes créées
        $commandeIds = DB::table('commandes')->pluck('id', 'client_nom');

        // Créer des livraisons
        $livraisons = [
            [
                'livreur_id' => 1, // Jean Mbarga
                'commande_id' => $commandeIds['Dupont Michel'],
                'statut' => 'en_attente',
                'adresse_livraison' => 'Yaoundé, Bastos, Avenue Kennedy',
                'instructions' => 'Appeler avant de livrer',
                'date_livraison_prevue' => now()->addHours(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'livreur_id' => 1, // Jean Mbarga
                'commande_id' => $commandeIds['Atangana Sophie'],
                'statut' => 'assignee',
                'adresse_livraison' => 'Yaoundé, Mvan, Carrefour Total',
                'instructions' =>  'Livraison fragile',
                'date_livraison_prevue' => now()->addHours(3),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'livreur_id' => 1, // Jean Mbarga  
                'commande_id' => $commandeIds['Nkoulou Pierre'],
                'statut' => 'en_cours_livraison',
                'adresse_livraison' => 'Yaoundé, Odza, Marché',
                'instructions' => 'Sonnette au portail',
                'date_livraison_prevue' => now()->addHours(1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'livreur_id' => 2, // Marie Nguema
                'commande_id' => $commandeIds['Bella Christelle'],
                'statut' => 'assignee',
                'adresse_livraison' => 'Yaoundé, Nlongkak, Carrefour Warda',
                'instructions' => 'Bureau au 2ème étage',
                'date_livraison_prevue' => now()->addHours(4),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('livraisons')->insert($livraisons);

        // Créer une livraison déjà terminée
        DB::table('livraisons')->insert([
            'livreur_id' => 3, // Paul Ebogo
            'commande_id' => $commandeIds['Fouda Thomas'],
            'statut' => 'livree',
            'adresse_livraison' => 'Yaoundé, Essos, Carrefour Pharmacie',
            'instructions' => 'Remis en main propre',
            'date_livraison_prevue' => now()->subDay()->addHours(2),
            'date_livraison_effective' => now()->subDay()->addHours(3),
            'created_at' => now()->subDay(),
            'updated_at' => now(),
        ]);

        echo "\n✅ Données de test insérées avec succès!\n";
        echo "\n📊 Résumé:\n";
        echo "- " . count($livreurs) . " livreurs créés\n";
        echo "- " . count($commandes) . " commandes créées\n";
        echo "- " . count($livraisons) . " livraisons créées\n";
        echo "\n🔐 Identifiants de connexion:\n";
        echo "========================================\n";
        echo "Email: jean.mbarga@delivery.cm | Mot de passe: password123\n";
        echo "Email: marie.nguema@delivery.cm | Mot de passe: password123\n";
        echo "Email: paul.ebogo@delivery.cm | Mot de passe: password123\n";
        echo "========================================\n";
    }
}
