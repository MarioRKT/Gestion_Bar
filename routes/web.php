<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ContenanceController;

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
