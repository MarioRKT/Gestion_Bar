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
        Schema::create('lignes_vente', function (Blueprint $table) {
            $table->id();

            $table->foreignId('vente_id')
                ->constrained('ventes')
                ->restrictOnDelete();

            $table->foreignId('produit_id')
                ->constrained('produits')
                ->restrictOnDelete();

            $table->unsignedInteger('quantite');

            $table->decimal('prix_unitaire', 12, 2);

            $table->decimal('sous_total', 12, 2);

            $table->timestamps();

            $table->index(['produit_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lignes_vente');
    }
};
