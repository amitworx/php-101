<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\User;
use App\Notifications\TicketWasClosed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class TicketTest extends TestCase
{
    use RefreshDatabase;

    private User $asha;
    private User $agent;

    protected function setUp(): void
    {
        parent::setUp();
        $this->asha = User::factory()->create(['name' => 'Asha']);
        $this->agent = User::factory()->create(['name' => 'Ben']);
        $this->agent->forceFill(['is_agent' => true])->save();
    }

    public function test_without_login_nothing_works(): void
    {
        $this->getJson('/tickets')->assertUnauthorized();
    }

    public function test_a_customer_sees_only_their_own_tickets(): void
    {
        Ticket::factory()->for($this->asha)->create(['title' => 'My lamp flickers']);
        Ticket::factory()->create();

        $this->actingAs($this->asha)->getJson('/tickets')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'My lamp flickers');
        $this->actingAs($this->agent)->getJson('/tickets')->assertJsonCount(2, 'data');
    }

    public function test_the_owner_comes_from_the_login_and_not_from_the_form(): void
    {
        $this->actingAs($this->asha)
            ->postJson('/tickets', ['title' => 'Help!', 'user_id' => $this->agent->id, 'status' => 'closed'])
            ->assertCreated();

        $ticket = Ticket::sole();
        $this->assertTrue($ticket->user->is($this->asha));
        $this->assertSame(TicketStatus::Open, $ticket->status);
    }

    public function test_nobody_replies_to_the_tickets_of_others(): void
    {
        $ticket = Ticket::factory()->create();

        $this->actingAs($this->asha)->postJson("/tickets/$ticket->id/replies", ['text' => 'Hi'])->assertNotFound();
    }

    public function test_only_agents_close_tickets(): void
    {
        $ticket = Ticket::factory()->for($this->asha)->create();

        $this->actingAs($this->asha)->postJson("/tickets/$ticket->id/close")->assertForbidden();
        $this->assertSame(TicketStatus::Open, $ticket->refresh()->status);
    }

    public function test_closing_tells_the_customer_and_fills_the_archive(): void
    {
        Notification::fake();
        Storage::fake();
        $ticket = Ticket::factory()->for($this->asha)->create(['title' => 'My lamp flickers']);
        $this->actingAs($this->agent)->postJson("/tickets/$ticket->id/replies", ['text' => 'Try another bulb.']);

        $this->actingAs($this->agent)->postJson("/tickets/$ticket->id/close")->assertNoContent();

        Notification::assertSentTo($this->asha, TicketWasClosed::class);
        Storage::assertExists("archive/$ticket->id.json", '{"title":"My lamp flickers","replies":["Ben: Try another bulb."]}');
        $this->actingAs($this->asha)->postJson("/tickets/$ticket->id/replies", ['text' => 'Thanks!'])->assertForbidden();
    }
}
