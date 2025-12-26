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
        Schema::create('livraisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->constrained('commandes')->onDelete('cascade');
            $table->foreignId('livreur_id')->nullable()->constrained('livreurs')->onDelete('set null');
            $table->string('adresse_livraison');
            $table->string('adresse_collecte')->nullable();
            $table->decimal('latitude_livraison', 10, 8)->nullable();
            $table->decimal('longitude_livraison', 11, 8)->nullable();
            $table->decimal('latitude_collecte', 10, 8)->nullable();
            $table->decimal('longitude_collecte', 11, 8)->nullable();
            $table->enum('statut', [
                'en_attente',
                'assignee',
                'en_cours_collecte',
                'collectee',
                'en_cours_livraison',
                'livree',
                'echec',
                'annulee'
            ])->default('en_attente');
            $table->dateTime('date_collecte_prevue')->nullable();
            $table->dateTime('date_livraison_prevue')->nullable();
            $table->dateTime('date_collecte_effective')->nullable();
            $table->dateTime('date_livraison_effective')->nullable();
            $table->text('instructions')->nullable();
            $table->text('note_livreur')->nullable();
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->decimal('cout_livraison', 10, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('statut');
            $table->index(['latitude_livraison', 'longitude_livraison']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livraisons');
    }
};
