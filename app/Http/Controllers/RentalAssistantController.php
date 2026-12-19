<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RentalAssistantController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $apiKey = config('services.openai.key');

        if (! is_string($apiKey) || $apiKey === '') {
            return response()->json([
                'message' => 'Le service de réponse est momentanément indisponible.',
            ], 503);
        }

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->timeout(20)
                ->post(config('services.openai.url'), [
                    'model' => config('services.openai.model'),
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Tu es l’assistant du site GestionLoyer. Réponds en français, avec concision, uniquement aux questions générales sur la recherche et la gestion locative ainsi que sur les services publics de GestionLoyer : consultation des maisons disponibles, réservation, contact avec le gestionnaire, suivi des loyers et demandes de maintenance. Le site permet aux gestionnaires de publier des maisons, aux clients de les consulter et de faire une réservation, et envoie des alertes de loyer. Tu ne connais pas les disponibilités en temps réel, les prix, les dossiers, les paiements ou les informations personnelles. Ne prétends jamais y avoir accès et n’invente aucune information. Pour une question sur un dossier, une maison précise ou un paiement, invite la personne à se connecter ou à contacter le gestionnaire via la page Contact. Ne demande jamais de mot de passe, coordonnées bancaires ou données personnelles. Pour les questions juridiques, précise que ta réponse est générale et recommande de consulter un professionnel.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $validated['question'],
                        ],
                    ],
                    'max_tokens' => 300,
                ]);

            $response->throw();
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Rental assistant request failed.', [
                'exception' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Impossible d’obtenir une réponse pour le moment. Réessayez plus tard.',
            ], 502);
        }

        $answer = $response->json('choices.0.message.content');

        if (! is_string($answer) || trim($answer) === '') {
            Log::warning('Rental assistant returned an empty response.');

            return response()->json([
                'message' => 'Impossible d’obtenir une réponse pour le moment. Réessayez plus tard.',
            ], 502);
        }

        return response()->json(['answer' => trim($answer)]);
    }
}
