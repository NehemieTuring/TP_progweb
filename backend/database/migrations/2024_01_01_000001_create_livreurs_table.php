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
        Schema::create('livreurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone')->unique();
            $table->string('email')->unique();
            $table->string('mot_de_passe'); // Mot de passe hashé pour authentification
            $table->string('adresse')->nullable();
            $table->string('photo')->nullable();
            $table->enum('vehicule_type', ['velo', 'moto', 'voiture', 'camionnette'])->default('moto');
            $table->string('vehicule_immatriculation')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('disponible')->default(true);
            $table->boolean('en_service')->default(false);
            $table->enum('statut', ['actif', 'inactif', 'suspendu'])->default('actif');
            $table->decimal('note_moyenne', 3, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['disponible', 'en_service']);
            $table->index(['latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livreurs');
    }
};
