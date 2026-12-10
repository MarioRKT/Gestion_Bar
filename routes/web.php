<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ContenanceController;
use App\Http\Controllers\EntreeStockController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Catégories : CRUD complet, une route par action
|--------------------------------------------------------------------------
*/

// Liste des catégories
Route::get('/admin/categories', [CategorieController::class, 'index'])
    ->name('admin.categories.index');

// Formulaire de création
// (doit être placée AVANT la route /admin/categories/{id}, sinon "create" serait pris pour un id)
Route::get('/admin/categories/create', [CategorieController::class, 'create'])
    ->name('admin.categories.create');

// Enregistrement d'une nouvelle catégorie
Route::post('/admin/categories', [CategorieController::class, 'store'])
    ->name('admin.categories.store');

// Détail d'une catégorie
Route::get('/admin/categories/{id}', [CategorieController::class, 'show'])
    ->name('admin.categories.show');

// Formulaire de modification
Route::get('/admin/categories/{id}/edit', [CategorieController::class, 'edit'])
    ->name('admin.categories.edit');

// Mise à jour d'une catégorie
Route::put('/admin/categories/{id}', [CategorieController::class, 'update'])
    ->name('admin.categories.update');

// Suppression d'une catégorie
Route::delete('/admin/categories/{id}', [CategorieController::class, 'destroy'])
    ->name('admin.categories.destroy');


/*
|--------------------------------------------------------------------------
| Contenances : CRUD complet, une route par action
|--------------------------------------------------------------------------
*/

// Liste des contenances
Route::get('/admin/contenances', [ContenanceController::class, 'index'])
    ->name('admin.contenances.index');

// Formulaire de création (avant la route {id})
Route::get('/admin/contenances/create', [ContenanceController::class, 'create'])
    ->name('admin.contenances.create');

// Enregistrement d'une nouvelle contenance
Route::post('/admin/contenances', [ContenanceController::class, 'store'])
    ->name('admin.contenances.store');

// Détail d'une contenance
Route::get('/admin/contenances/{id}', [ContenanceController::class, 'show'])
    ->name('admin.contenances.show');

// Formulaire de modification
Route::get('/admin/contenances/{id}/edit', [ContenanceController::class, 'edit'])
    ->name('admin.contenances.edit');

// Mise à jour d'une contenance
Route::put('/admin/contenances/{id}', [ContenanceController::class, 'update'])
    ->name('admin.contenances.update');

// Suppression d'une contenance
Route::delete('/admin/contenances/{id}', [ContenanceController::class, 'destroy'])
    ->name('admin.contenances.destroy');


/*
|--------------------------------------------------------------------------
| Produits : CRUD complet, une route par action
|--------------------------------------------------------------------------
*/

// Liste des produits
Route::get('/admin/produits', [ProduitController::class, 'index'])
    ->name('admin.produits.index');

// Formulaire de création (avant la route {id})
Route::get('/admin/produits/create', [ProduitController::class, 'create'])
    ->name('admin.produits.create');

// Enregistrement d'un nouveau produit
Route::post('/admin/produits', [ProduitController::class, 'store'])
    ->name('admin.produits.store');

// Détail d'un produit
Route::get('/admin/produits/{id}', [ProduitController::class, 'show'])
    ->name('admin.produits.show');

// Formulaire de modification
Route::get('/admin/produits/{id}/edit', [ProduitController::class, 'edit'])
    ->name('admin.produits.edit');

// Mise à jour d'un produit
Route::put('/admin/produits/{id}', [ProduitController::class, 'update'])
    ->name('admin.produits.update');

// Suppression d'un produit
Route::delete('/admin/produits/{id}', [ProduitController::class, 'destroy'])
    ->name('admin.produits.destroy');

/*
|--------------------------------------------------------------------------
| Gestion des entrées de stock
|--------------------------------------------------------------------------
*/
Route::get('/admin/stocks/entrees', [EntreeStockController::class, 'index'])
    ->name('admin.stocks.entrees.index');

Route::get('/admin/stocks/entrees/create', [EntreeStockController::class, 'create'])
    ->name('admin.stocks.entrees.create');

Route::post('/admin/stocks/entrees', [EntreeStockController::class, 'store'])
    ->name('admin.stocks.entrees.store');
    
// Affichage de stock disponible
Route::get('/admin/stocks', [StockController::class, 'index'])
    ->name('admin.stocks.index');

/*
|--------------------------------------------------------------------------
| Gestion des ventes
|--------------------------------------------------------------------------
*/
Route::get('/admin/ventes', [VenteController::class, 'index'])
    ->name('admin.ventes.index');

Route::get('/admin/ventes/create', [VenteController::class, 'create'])
    ->name('admin.ventes.create');

Route::post('/admin/ventes', [VenteController::class, 'store'])
    ->name('admin.ventes.store');

// Détail d'une vente (la facture sera développée plus tard)
Route::get('/admin/ventes/{vente}', [VenteController::class, 'show'])
    ->name('admin.ventes.show');
