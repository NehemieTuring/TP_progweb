<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DeliverySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Remplit chaque table avec 20 enregistrements
     */
    public function run(): void
    {
        $faker = Faker::create('fr_FR');
        
        echo "\n╔════════════════════════════════════════════════════════════╗\n";
        echo "║       🌱 Démarrage du Seeding de la Base de Données       ║\n";
        echo "╚════════════════════════════════════════════════════════════╝\n\n";

        // ========================================
        // 1. CRÉER 20 LIVREURS
        // ========================================
        echo "📦 Création de 20 livreurs...\n";
        
        $livreurs = [];
        $vehicules = ['velo', 'moto', 'voiture', 'camionnette'];
        $statuts = ['actif', 'inactif', 'suspendu'];
        
        for ($i = 1; $i <= 20; $i++) {
            $nom = $faker->lastName;
            $prenom = $faker->firstName;
            $email = strtolower($prenom) . '.' . strtolower($nom) . '@delivery.cm';
            
            $livreurs[] = [
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => '+237' . $faker->numberBetween(650000000, 699999999),
                'email' => $email,
                'adresse' => $faker->address,
                'mot_de_passe' => Hash::make('password123'),
                'vehicule_type' => $faker->randomElement($vehicules),
                'vehicule_immatriculation' => strtoupper($faker->bothify('??-###-??')),
                'statut' => $i <= 15 ? 'actif' : $faker->randomElement($statuts),
                'disponible' => $i <= 12,
                'en_service' => $i <= 10,
                'latitude' => $faker->latitude(3.8, 4.2),
                'longitude' => $faker->longitude(11.4, 11.6),
                'note_moyenne' => $faker->randomFloat(2, 3.5, 5.0),
                'created_at' => now()->subDays(rand(5, 30)),
                'updated_at' => now(),
            ];
        }
        
        DB::table('livreurs')->insert($livreurs);
        echo "   ✅ 20 livreurs créés\n\n";

        // ========================================
        // 2. CRÉER 20 COMMANDES
        // ========================================
        echo "📦 Création de 20 commandes...\n";
        
        $commandes = [];
        $statutsCommande = ['nouvelle', 'confirmee', 'en_preparation', 'prete', 'en_livraison', 'livree', 'annulee'];
        
        for ($i = 1; $i <= 20; $i++) {
            $year = date('Y');
            $numero = sprintf('CMD-%s-%06d', $year, $i);
            
            $statut = $i <= 5 ? 'prete' : 
                     ($i <= 10 ? 'en_livraison' : 
                     ($i <= 15 ? 'livree' : 
                     $faker->randomElement($statutsCommande)));
            
            $commandes[] = [
                'numero_commande' => $numero,
                'client_nom' => $faker->name,
                'client_telephone' => '+237' . $faker->numberBetween(650000000, 699999999),
                'client_email' => $faker->email,
                'livreur_id' => $i <= 15 ? rand(1, 15) : null,
                'montant_total' => $faker->randomFloat(2, 5000, 500000),
                'statut' => $statut,
                'notes' => $i % 3 == 0 ? $faker->sentence : null,
                'created_at' => now()->subDays(rand(0, 15)),
                'updated_at' => now(),
            ];
        }
        
        DB::table('commandes')->insert($commandes);
        echo "   ✅ 20 commandes créées\n\n";

        // ========================================
        // 3. CRÉER 20 LIVRAISONS
        // ========================================
        echo "📦 Création de 20 livraisons...\n";
        
        $livraisons = [];
        $statutsLivraison = ['en_attente', 'assignee', 'en_cours_recuperation', 'recuperee', 'en_cours_livraison', 'livree', 'echec'];
        $quartiers = [
            'Yaoundé, Bastos', 'Yaoundé, Mvan', 'Yaoundé, Odza', 'Yaoundé, Nlongkak',
            'Yaoundé, Essos', 'Yaoundé, Emana', 'Yaoundé, Ekoudou', 'Yaoundé, Biyem-Assi',
            'Douala, Akwa', 'Douala, Bonapriso', 'Douala, Bonanjo', 'Douala, Deido'
        ];
        
        for ($i = 1; $i <= 20; $i++) {
            $statut = $i <= 3 ? 'en_attente' :
                     ($i <= 8 ? 'assignee' :
                     ($i <= 12 ? 'en_cours_livraison' :
                     ($i <= 17 ? 'livree' :
                     $faker->randomElement($statutsLivraison))));
            
            $created = now()->subDays(rand(0, 10));
            $datePrevue = $created->copy()->addHours(rand(2, 24));
            $dateEffective = $statut == 'livree' ? $datePrevue->copy()->addHours(rand(-2, 2)) : null;
            
            $livraisons[] = [
                'livreur_id' => rand(1, 15),
                'commande_id' => $i,
                'statut' => $statut,
                'adresse_livraison' => $faker->randomElement($quartiers) . ', ' . $faker->streetAddress,
                'latitude_livraison' => $faker->latitude(3.8, 4.2),
                'longitude_livraison' => $faker->longitude(11.4, 11.6),
                'instructions' => $i % 4 == 0 ? $faker->sentence : null,
                'date_livraison_prevue' => $datePrevue,
                'date_livraison_effective' => $dateEffective,
                'created_at' => $created,
                'updated_at' => now(),
            ];
        }
        
        DB::table('livraisons')->insert($livraisons);
        echo "   ✅ 20 livraisons créées\n\n";

        // ========================================
        // 4. CRÉER 20 PREUVES DE LIVRAISON
        // ========================================
        echo "📦 Création de 20 preuves de livraison...\n";
        
        $preuves = [];
        $types = ['photo', 'signature', 'qr_code'];
        
        for ($i = 1; $i <= 20; $i++) {
            $type = $faker->randomElement($types);
            
            $preuves[] = [
                'livraison_id' => $i,
                'type' => $type,
                'chemin_fichier' => $type == 'photo' ? 
                    'delivery-proofs/photo-' . $i . '.jpg' :
                    ($type == 'signature' ?
                    'delivery-proofs/signature-' . $i . '.png' :
                    'delivery-proofs/qr-' . $i . '.png'),
                'commentaire' => $i % 5 == 0 ? $faker->sentence : null,
                'created_at' => now()->subDays(rand(0, 10)),
                'updated_at' => now(),
            ];
        }
        
        DB::table('delivery_proofs')->insert($preuves);
        echo "   ✅ 20 preuves de livraison créées\n\n";

        // ========================================
        // RÉSUMÉ FINAL
        // ========================================
        echo "\n╔════════════════════════════════════════════════════════════╗\n";
        echo "║       ✅ Seeding Complété avec Succès! ✅                  ║\n";
        echo "╚════════════════════════════════════════════════════════════╝\n\n";
        
        echo "📊 Résumé des données créées:\n";
        echo "   • Livreurs:              20\n";
        echo "   • Commandes:             20\n";
        echo "   • Livraisons:            20\n";
        echo "   • Preuves de livraison:  20\n";
        echo "   ─────────────────────────\n";
        echo "   TOTAL:                   80 enregistrements\n\n";
        
        echo "🔐 Identifiants de test (premiers livreurs):\n";
        echo "════════════════════════════════════════════════════════════\n";
        
        $firstLivreurs = DB::table('livreurs')->limit(5)->get(['email', 'nom', 'prenom']);
        foreach ($firstLivreurs as $livreur) {
            echo "   Email: {$livreur->email}\n";
            echo "   Nom:   {$livreur->prenom} {$livreur->nom}\n";
            echo "   Mot de passe: password123\n";
            echo "   ────────────────────────────────────\n";
        }
        
        echo "\n💡 Pour se connecter, utilisez n'importe quel email ci-dessus\n";
        echo "   avec le mot de passe: password123\n\n";
        
        echo "🌐 Accédez à Swagger UI:\n";
        echo "   http://localhost:8001/api/documentation\n\n";
    }
}
