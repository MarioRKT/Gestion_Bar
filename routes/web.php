<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategorieController;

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
