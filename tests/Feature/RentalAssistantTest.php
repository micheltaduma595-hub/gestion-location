<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class RentalAssistantTest extends TestCase
{
    public function test_widget_is_available_on_public_and_guest_pages(): void
    {
        $this->get('/services')
            ->assertOk()
            ->assertSee('Assistant locatif')
            ->assertSee('data-endpoint="/assistant-locatif"', false)
            ->assertSee('data-csrf-token=', false);

        $this->get('/login')
            ->assertOk()
            ->assertSee('Assistant locatif');
    }

    public function test_it_returns_a_reply_from_the_configured_ai_service(): void
    {
        config([
            'services.openai.key' => 'test-key',
            'services.openai.url' => 'https://api.openai.com/v1/chat/completions',
            'services.openai.model' => 'gpt-4o-mini',
        ]);
        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => '  Consultez les maisons disponibles sur la page d’accueil.  ']],
                ],
            ]),
        ]);

        $this->postJson(route('rental-assistant.ask'), [
            'question' => 'Comment trouver une maison ?',
        ])->assertOk()
            ->assertExactJson([
                'answer' => 'Consultez les maisons disponibles sur la page d’accueil.',
            ]);

        Http::assertSent(function (ClientRequest $request): bool {
            return $request->hasHeader('Authorization', 'Bearer test-key')
                && $request['model'] === 'gpt-4o-mini'
                && $request['messages'][1]['content'] === 'Comment trouver une maison ?';
        });
    }

    public function test_it_does_not_call_the_provider_without_an_api_key(): void
    {
        config(['services.openai.key' => null]);

        $this->postJson(route('rental-assistant.ask'), [
            'question' => 'Comment trouver une maison ?',
        ])->assertStatus(503);

        Http::assertNothingSent();
    }

    public function test_it_validates_the_question_length(): void
    {
        $this->postJson(route('rental-assistant.ask'), [
            'question' => str_repeat('a', 1001),
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('question');

        Http::assertNothingSent();
    }

    public function test_it_reports_provider_failures_without_returning_a_success_response(): void
    {
        config(['services.openai.key' => 'test-key']);
        Http::fake([
            'api.openai.com/*' => Http::response(['error' => 'Unavailable'], 503),
        ]);
        Log::shouldReceive('warning')
            ->once()
            ->with('Rental assistant request failed.', \Mockery::on(
                fn (array $context): bool => isset($context['exception'])
            ));

        $this->postJson(route('rental-assistant.ask'), [
            'question' => 'Comment trouver une maison ?',
        ])->assertStatus(502)
            ->assertJson([
                'message' => 'Impossible d’obtenir une réponse pour le moment. Réessayez plus tard.',
            ]);
    }
}
