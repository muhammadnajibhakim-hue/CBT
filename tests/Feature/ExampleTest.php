<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_access_homepage(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk();
    }
}
