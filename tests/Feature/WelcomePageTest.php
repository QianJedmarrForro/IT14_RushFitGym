<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_leads_to_login_and_registration(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('Welcome to Rush')
            ->assertSee('Continue to login')
            ->assertSee('Create member account')
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false);
    }

    public function test_login_form_has_its_own_route(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign in')
            ->assertSee('Sign in to my pass')
            ->assertSee('data-password-toggle="password"', false);
    }

    public function test_registration_password_fields_have_visibility_controls(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('data-password-toggle="password"', false)
            ->assertSee('data-password-toggle="password_confirmation"', false);
    }
}
