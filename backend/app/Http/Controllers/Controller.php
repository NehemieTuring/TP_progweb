<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 *     title="Delivery API - API de Gestion des Livraisons",
 *     version="1.0.0",
 *     description="API REST pour la gestion des livreurs, livraisons, commandes et preuves de livraison. Cette API permet de gérer le processus complet de livraison avec géolocalisation et preuves de livraison (photos, signatures, QR codes).",
 *     @OA\Contact(
 *         email="contact@delivery-api.com",
 *         name="Support Technique"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Serveur de développement local"
 * )
 * 
 * @OA\Server(
 *     url="https://api.delivery-api.com/api",
 *     description="Serveur de production"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Authentification par token Bearer"
 * )
 * 
 * @OA\Tag(
 *     name="Livreurs",
 *     description="Gestion des livreurs (CRUD complet)"
 * )
 * 
 * @OA\Tag(
 *     name="Livraisons",
 *     description="Gestion des livraisons (CRUD complet)"
 * )
 * 
 * @OA\Tag(
 *     name="Commandes",
 *     description="Gestion des commandes"
 * )
 * 
 * @OA\Tag(
 *     name="Assignation",
 *     description="Assignation des livreurs aux commandes"
 * )
 * 
 * @OA\Tag(
 *     name="Géolocalisation",
 *     description="API de géolocalisation des livreurs"
 * )
 * 
 * @OA\Tag(
 *     name="Preuve de Livraison",
 *     description="Upload d'images, signatures et scan QR"
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Return a success response.
     */
    protected function successResponse($data, string $message = 'Opération réussie', int $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * Return an error response.
     */
    protected function errorResponse(string $message, int $code = 400, $errors = null)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}
