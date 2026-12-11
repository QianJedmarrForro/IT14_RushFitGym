<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_leads_to_login(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('Welcome to Rush')
            ->assertSeeText('Continue to Rush')
            ->assertSee('href="'.route('login').'"', false);
    }

    public function test_login_page_offers_sign_in_and_member_registration(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign in')
            ->assertSee('Sign in to my pass')
            ->assertSee('data-password-toggle="password"', false)
            ->assertSeeText('Create a member account')
            ->assertSee('href="'.route('register', absolute: false).'"', false);
    }

    public function test_registration_password_fields_have_visibility_controls(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('data-password-toggle="password"', false)
            ->assertSee('data-password-toggle="password_confirmation"', false);
    }
}
