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
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_commande')->unique();
            $table->string('client_nom');
            $table->string('client_telephone');
            $table->string('client_email')->nullable();
            $table->foreignId('livreur_id')->nullable()->constrained('livreurs')->onDelete('set null');
            $table->decimal('montant_total', 10, 2)->default(0);
            $table->enum('statut', [
                'nouvelle',
                'confirmee',
                'en_preparation',
                'prete',
                'en_livraison',
                'livree',
                'annulee'
            ])->default('nouvelle');
            $table->string('qr_code')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('statut');
            $table->index('numero_commande');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
