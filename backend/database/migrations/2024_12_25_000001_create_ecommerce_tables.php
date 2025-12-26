<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Table Clients
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('telephone')->nullable();
            $table->text('adresse')->nullable();
            $table->string('api_token', 80)->nullable()->unique();
            $table->timestamps();
        });

        // Table Produits
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->decimal('prix', 10, 2);
            $table->decimal('prix_solde', 10, 2)->nullable();
            $table->string('categorie');
            $table->enum('genre', ['homme', 'femme', 'enfant', 'unisexe']);
            $table->string('marque')->nullable();
            $table->string('image_principale')->nullable();
            $table->integer('stock')->default(0);
            $table->boolean('actif')->default(true);
            $table->boolean('en_solde')->default(false);
            $table->boolean('nouveau')->default(false);
            $table->boolean('featured')->default(false);
            $table->decimal('note_moyenne', 2, 1)->default(0);
            $table->integer('nombre_avis')->default(0);
            $table->timestamps();
        });

        // Table Images produits
        Schema::create('produit_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->string('image_url');
            $table->integer('ordre')->default(0);
            $table->timestamps();
        });

        // Table Tailles produits
        Schema::create('produit_tailles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->string('taille');
            $table->integer('stock')->default(0);
        });

        // Table Couleurs produits
        Schema::create('produit_couleurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->string('couleur');
            $table->string('code_hex', 7)->nullable();
        });

        // Table Panier
        Schema::create('panier_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produit_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('session_id')->nullable();
            $table->integer('quantite')->default(1);
            $table->string('taille')->nullable();
            $table->string('couleur')->nullable();
            $table->timestamps();
            
            $table->index(['client_id']);
            $table->index(['session_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('panier_items');
        Schema::dropIfExists('produit_couleurs');
        Schema::dropIfExists('produit_tailles');
        Schema::dropIfExists('produit_images');
        Schema::dropIfExists('produits');
        Schema::dropIfExists('clients');
    }
};
