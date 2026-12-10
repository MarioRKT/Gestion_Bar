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
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();

            // Produit concerné par le mouvement
            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            // Nature du mouvement
            $table->enum('type', [
                'entree',
                'sortie',
                'ajustement'
            ]);

            // Quantité concernée par le mouvement
            $table->unsignedInteger('quantite');

            // Explication facultative
            $table->text('description')->nullable();

            $table->timestamps();

            // Index pour faciliter les recherches par produit et date
            $table->index(['produit_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvement_stocks');
    }
};
