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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 150);

            // Clé étrangère vers la table categories
            // restrictOnDelete : MySQL refuse de supprimer une catégorie qui a encore des produits
            $table->foreignId('categorie_id')
                  ->constrained('categories')
                  ->restrictOnDelete();

            // Clé étrangère vers la table contenances
            $table->foreignId('contenance_id')
                  ->constrained('contenances')
                  ->restrictOnDelete();

            // 10 chiffres au total dont 2 après la virgule (ex : 12500000.50)
            $table->decimal('prix_unitaire', 10, 2);

            $table->timestamps();

            // Un même produit ne peut pas exister deux fois dans la même contenance
            $table->unique(['nom', 'contenance_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
