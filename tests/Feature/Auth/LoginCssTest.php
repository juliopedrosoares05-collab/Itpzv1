<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginCssTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_de_login_carrega_o_css_proprio(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('css/login.css', false);
    }
}