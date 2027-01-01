<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

final class TeaTest extends TestCase
{
    public function test_it_lists_all_teas(): void
    {
        $this->get('/teas')->assertOk()->assertSeeText('Assam')->assertSeeText('Rooibos');
    }

    public function test_in_the_evening_there_is_no_caffeine(): void
    {
        $this->get('/teas?evening=1')->assertSeeText('Rooibos')->assertDontSeeText('Assam');
    }

    public function test_an_unknown_tea_is_not_found(): void
    {
        $this->get('/teas/coffee')->assertNotFound();
    }

    public function test_it_calculates_the_amount(): void
    {
        $this->post('/brews', ['tea' => 'assam', 'cups' => 4])
            ->assertRedirect('/teas/assam')
            ->assertSessionHas('status', 'You need 10 grams. Enjoy!');
    }

    public function test_too_many_cups_are_refused(): void
    {
        $this->from('/teas/assam')->post('/brews', ['tea' => 'assam', 'cups' => 50])
            ->assertRedirect('/teas/assam')
            ->assertSessionHasErrors(['cups' => 'Our pot holds 1 to 12 cups.']);
    }

    public function test_the_command_suggests_something_for_the_evening(): void
    {
        $this->artisan('tea:suggest --evening')
            ->expectsOutput('How about Rooibos? Let it stand for 7 minutes.')
            ->assertSuccessful();
    }
}
