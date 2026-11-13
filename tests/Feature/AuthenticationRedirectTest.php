<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_back_to_the_requested_page_after_login(): void
    {
        $user = User::factory()->user()->create([
            'email' => 'learner@example.com',
            'password' => 'password',
        ]);

        $this->get('/enrollments?search=nahwu')
            ->assertRedirect(route('login', ['redirect' => '/enrollments?search=nahwu']));

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/enrollments?search=nahwu');
    }

    public function test_local_redirect_query_is_used_when_no_intended_url_exists(): void
    {
        $user = User::factory()->user()->create([
            'email' => 'learner@example.com',
            'password' => 'password',
        ]);

        $this->get(route('login', ['redirect' => '/faq']))
            ->assertOk();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/faq');
    }

    public function test_external_redirect_query_is_ignored(): void
    {
        $user = User::factory()->user()->create([
            'email' => 'learner@example.com',
            'password' => 'password',
        ]);

        $this->get(route('login', ['redirect' => 'https://example.com']))
            ->assertOk();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('home'));
    }
}
