<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TicketAiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'ai.providers.ollama.enabled' => true,
            'ai.providers.ollama.base_url' => 'http://127.0.0.1:11434/v1',
            'ai.providers.ollama.key' => 'ollama',
            'ai.providers.ollama.model' => 'llama3.2:3b',
            'ai.providers.gemini.enabled' => false,
            'ai.providers.gemini.base_url' => 'https://generativelanguage.googleapis.com/v1beta/openai',
            'ai.providers.gemini.key' => 'test-key',
            'ai.providers.gemini.model' => 'gemini-3.5-flash-lite',
        ]);
    }

    private function ticket(array $attributes = []): Ticket
    {
        $customer = Customer::create([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
        ]);

        return $customer->tickets()->create(array_merge([
            'subject' => 'Cannot reset password',
            'description' => 'The reset email never arrives.',
            'priority' => 'medium',
            'status' => 'open',
        ], $attributes));
    }

    private function aiResponse(): array
    {
        return [
            'choices' => [[
                'message' => [
                    'content' => json_encode([
                        'summary' => 'Customer cannot reset their password.',
                        'key_points' => ['No reset email received'],
                        'sentiment' => 'frustrated',
                        'suggested_priority' => 'high',
                        'suggested_replies' => [
                            ['tone' => 'empathetic', 'text' => 'Sorry for the trouble. We are checking it now.'],
                            ['tone' => 'direct', 'text' => 'Please confirm the email address on your account.'],
                            ['tone' => 'technical', 'text' => 'We will review the outbound mail logs and follow up.'],
                        ],
                    ]),
                ],
            ]],
        ];
    }

    public function test_guests_cannot_request_ai_analysis(): void
    {
        $this->postJson('/tickets/'.$this->ticket()->id.'/ai')->assertUnauthorized();
    }

    public function test_it_returns_summary_and_replies_from_ollama(): void
    {
        Http::fake(['*127.0.0.1:11434*' => Http::response($this->aiResponse())]);

        $ticket = $this->ticket();

        $this->actingAs(User::factory()->create())
            ->postJson('/tickets/'.$ticket->id.'/ai')
            ->assertOk()
            ->assertJsonPath('summary', 'Customer cannot reset their password.')
            ->assertJsonPath('suggested_priority', 'high')
            ->assertJsonCount(1, 'key_points')
            ->assertJsonCount(3, 'suggested_replies');

        Http::assertSent(function ($request) {
            return $request->url() === 'http://127.0.0.1:11434/v1/chat/completions'
                && $request['model'] === 'llama3.2:3b'
                && str_contains($request['messages'][1]['content'], 'Cannot reset password')
                && str_contains($request['messages'][1]['content'], '<<<');
        });
    }

    public function test_it_serves_repeated_requests_from_cache(): void
    {
        Http::fake(['*127.0.0.1:11434*' => Http::response($this->aiResponse())]);

        $ticket = $this->ticket();
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/tickets/'.$ticket->id.'/ai')
            ->assertOk()->assertJsonPath('cached', false);

        $this->actingAs($user)->postJson('/tickets/'.$ticket->id.'/ai')
            ->assertOk()->assertJsonPath('cached', true);

        Http::assertSentCount(1);
    }

    public function test_it_falls_back_to_gemini_when_ollama_fails(): void
    {
        config(['ai.providers.gemini.enabled' => true]);

        Http::fake([
            '*127.0.0.1:11434*' => Http::response(['error' => 'down'], 500),
            '*generativelanguage.googleapis.com*' => Http::response($this->aiResponse()),
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson('/tickets/'.$this->ticket()->id.'/ai')
            ->assertOk()
            ->assertJsonPath('summary', 'Customer cannot reset their password.');

        Http::assertSentCount(2);
    }

    public function test_it_returns_503_when_every_provider_fails(): void
    {
        Http::fake(['*' => Http::response(['error' => 'down'], 500)]);

        $this->actingAs(User::factory()->create())
            ->postJson('/tickets/'.$this->ticket()->id.'/ai')
            ->assertStatus(503)
            ->assertJsonStructure(['error']);
    }

    public function test_it_returns_429_when_every_provider_is_rate_limited(): void
    {
        Http::fake(['*' => Http::response(['error' => 'quota'], 429)]);

        $this->actingAs(User::factory()->create())
            ->postJson('/tickets/'.$this->ticket()->id.'/ai')
            ->assertStatus(429);
    }

    public function test_it_rejects_tickets_without_a_description(): void
    {
        Http::fake();

        $ticket = $this->ticket(['description' => '  ']);

        $this->actingAs(User::factory()->create())
            ->postJson('/tickets/'.$ticket->id.'/ai')
            ->assertStatus(422);

        Http::assertNothingSent();
    }

    public function test_the_tickets_page_renders_the_ticket_assistant_button_and_panel(): void
    {
        $this->ticket();

        $this->actingAs(User::factory()->create())
            ->get('/tickets')
            ->assertOk()
            ->assertSee('Assistant', false)
            ->assertSee('ticketAssistant(', false)
            ->assertSee('assistant-panel-', false);
    }
}
