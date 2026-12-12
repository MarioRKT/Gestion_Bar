<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ContenanceController;
use App\Http\Controllers\EntreeStockController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
| Les routes /login, /register, /logout, /forgot-password et
| /reset-password sont enregistrées automatiquement par Fortify.
| Il ne faut PAS les redéclarer ici.
*/

// La racine du site envoie vers l'administration
// (le middleware auth redirigera vers /login si personne n'est connecté)
Route::redirect('/', '/admin');


/*
|--------------------------------------------------------------------------
| Administration : toutes les routes exigent une connexion
|--------------------------------------------------------------------------
| prefix('admin') ajoute "/admin" devant chaque URL.
| name('admin.') ajoute "admin." devant chaque nom de route.
| Les URL et les noms restent donc EXACTEMENT les mêmes qu'avant
| (ex : /admin/categories et admin.categories.index) : aucune vue
| ni aucun contrôleur n'est à modifier.
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Page d'accueil de l'administration (cible de 'home' dans config/fortify.php)
    // Ici on redirige vers le stock. Remplacez par un tableau de bord plus tard.
    Route::get('/', function () {
        return redirect()->route('admin.stocks.index');
    })->name('home');

    /*
    |----------------------------------------------------------------------
    | Catégories
    |----------------------------------------------------------------------
    */
    Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
    // "create" avant {id}, sinon "create" serait pris pour un id
    Route::get('/categories/create', [CategorieController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}', [CategorieController::class, 'show'])->name('categories.show');
    Route::get('/categories/{id}/edit', [CategorieController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategorieController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategorieController::class, 'destroy'])->name('categories.destroy');

    /*
    |----------------------------------------------------------------------
    | Contenances
    |----------------------------------------------------------------------
    */
    Route::get('/contenances', [ContenanceController::class, 'index'])->name('contenances.index');
    Route::get('/contenances/create', [ContenanceController::class, 'create'])->name('contenances.create');
    Route::post('/contenances', [ContenanceController::class, 'store'])->name('contenances.store');
    Route::get('/contenances/{id}', [ContenanceController::class, 'show'])->name('contenances.show');
    Route::get('/contenances/{id}/edit', [ContenanceController::class, 'edit'])->name('contenances.edit');
    Route::put('/contenances/{id}', [ContenanceController::class, 'update'])->name('contenances.update');
    Route::delete('/contenances/{id}', [ContenanceController::class, 'destroy'])->name('contenances.destroy');

    /*
    |----------------------------------------------------------------------
    | Produits
    |----------------------------------------------------------------------
    */
    Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
    Route::get('/produits/create', [ProduitController::class, 'create'])->name('produits.create');
    Route::post('/produits', [ProduitController::class, 'store'])->name('produits.store');
    Route::get('/produits/{id}', [ProduitController::class, 'show'])->name('produits.show');
    Route::get('/produits/{id}/edit', [ProduitController::class, 'edit'])->name('produits.edit');
    Route::put('/produits/{id}', [ProduitController::class, 'update'])->name('produits.update');
    Route::delete('/produits/{id}', [ProduitController::class, 'destroy'])->name('produits.destroy');

    /*
    |----------------------------------------------------------------------
    | Entrées de stock et stock disponible
    |----------------------------------------------------------------------
    */
    Route::get('/stocks/entrees', [EntreeStockController::class, 'index'])->name('stocks.entrees.index');
    Route::get('/stocks/entrees/create', [EntreeStockController::class, 'create'])->name('stocks.entrees.create');
    Route::post('/stocks/entrees', [EntreeStockController::class, 'store'])->name('stocks.entrees.store');

    Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');

    /*
    |----------------------------------------------------------------------
    | Ventes
    |----------------------------------------------------------------------
    */
    Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');
    Route::get('/ventes/create', [VenteController::class, 'create'])->name('ventes.create');
    Route::post('/ventes', [VenteController::class, 'store'])->name('ventes.store');
    // Détail d'une vente (la facture sera développée plus tard)
    Route::get('/ventes/{vente}', [VenteController::class, 'show'])->name('ventes.show');
});
