<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LivreurController;
use App\Http\Controllers\Api\LivraisonController;
use App\Http\Controllers\Api\CommandeController;
use App\Http\Controllers\Api\AssignationController;
use App\Http\Controllers\Api\GeolocationController;
use App\Http\Controllers\Api\DeliveryProofController;
use App\Http\Controllers\Api\ProduitController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\PanierController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| API de livraison - Delivery API
|
*/

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'Delivery API is running',
        'timestamp' => now()->toIso8601String()
    ]);
});

// ========================================
// LIVREURS ROUTES (CRUD)
// ========================================
Route::prefix('livreurs')->group(function () {
    // Authentication
    Route::post('/login', [LivreurController::class, 'login']);
    
    // Custom routes (before resource routes)
    Route::get('/disponibles', [LivreurController::class, 'disponibles']);
    Route::post('/{id}/photo', [LivreurController::class, 'uploadPhoto']);
});
Route::apiResource('livreurs', LivreurController::class);

// ========================================
// LIVRAISONS ROUTES (CRUD)
// ========================================
Route::prefix('livraisons')->group(function () {
    // Custom routes
    Route::get('/en-cours', [LivraisonController::class, 'enCours']);
    Route::get('/livreur/{livreurId}', [LivraisonController::class, 'parLivreur']);
    Route::patch('/{id}/statut', [LivraisonController::class, 'updateStatut']);
});
Route::apiResource('livraisons', LivraisonController::class);

// ========================================
// COMMANDES ROUTES (CRUD)
// ========================================
Route::prefix('commandes')->group(function () {
    // Custom routes
    Route::get('/numero/{numero}', [CommandeController::class, 'findByNumero']);
    Route::patch('/{id}/statut', [CommandeController::class, 'updateStatut']);
});
Route::apiResource('commandes', CommandeController::class);

// ========================================
// ASSIGNATION ROUTES (Livreur <-> Commande)
// ========================================
Route::prefix('assignation')->group(function () {
    Route::post('/commande/{commandeId}/livreur/{livreurId}', [AssignationController::class, 'assignerLivreur']);
    Route::delete('/commande/{commandeId}/livreur', [AssignationController::class, 'desassignerLivreur']);
    Route::get('/livreurs-disponibles', [AssignationController::class, 'livreursDisponibles']);
    Route::post('/auto', [AssignationController::class, 'assignationAuto']);
    Route::get('/commandes-non-assignees', [AssignationController::class, 'commandesNonAssignees']);
});

// ========================================
// GEOLOCATION ROUTES
// ========================================
Route::prefix('geolocation')->group(function () {
    Route::put('/livreur/{id}/position', [GeolocationController::class, 'updatePosition']);
    Route::get('/livreur/{id}/position', [GeolocationController::class, 'getPosition']);
    Route::get('/livreurs/actifs', [GeolocationController::class, 'getActiveLivreurs']);
    Route::get('/livraison/{id}/tracking', [GeolocationController::class, 'trackLivraison']);
    Route::get('/livreurs/proximite', [GeolocationController::class, 'proximite']);
    Route::post('/batch-update', [GeolocationController::class, 'batchUpdate']);
});

// ========================================
// DELIVERY PROOF ROUTES (Photos, Signatures, QR)
// ========================================
Route::prefix('delivery-proof')->group(function () {
    Route::post('/photo', [DeliveryProofController::class, 'uploadPhoto']);
    Route::post('/signature', [DeliveryProofController::class, 'saveSignature']);
    Route::post('/qr-scan', [DeliveryProofController::class, 'validateQR']);
    Route::get('/livraison/{id}', [DeliveryProofController::class, 'getByLivraison']);
    Route::delete('/{id}', [DeliveryProofController::class, 'destroy']);
    Route::post('/livraison/{id}/complete', [DeliveryProofController::class, 'completeLivraison']);
    Route::post('/generate-qr/{commandeId}', [DeliveryProofController::class, 'generateQRCode']);
});

// ========================================
// AUTHENTICATED ROUTES (Optional - with Sanctum)
// ========================================
// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('/user', function (Request $request) {
//         return $request->user();
//     });
// });

// ========================================
// E-COMMERCE ROUTES (Produits, Clients, Panier)
// ========================================

// Produits
Route::prefix('produits')->group(function () {
    Route::get('/featured', [ProduitController::class, 'featured']);
    Route::get('/nouveautes', [ProduitController::class, 'nouveautes']);
    Route::get('/soldes', [ProduitController::class, 'soldes']);
    Route::get('/genre/{genre}', [ProduitController::class, 'parGenre']);
});
Route::apiResource('produits', ProduitController::class);

// Clients (authentification)
Route::prefix('clients')->group(function () {
    Route::post('/register', [ClientController::class, 'register']);
    Route::post('/login', [ClientController::class, 'login']);
    Route::post('/logout', [ClientController::class, 'logout']);
    Route::get('/profil', [ClientController::class, 'profil']);
    Route::put('/profil', [ClientController::class, 'updateProfil']);
    Route::get('/mes-commandes', [ClientController::class, 'mesCommandes']);
});

// Panier
Route::prefix('panier')->group(function () {
    Route::get('/', [PanierController::class, 'index']);
    Route::post('/', [PanierController::class, 'store']);
    Route::put('/{id}', [PanierController::class, 'update']);
    Route::delete('/{id}', [PanierController::class, 'destroy']);
    Route::delete('/', [PanierController::class, 'vider']);
});
