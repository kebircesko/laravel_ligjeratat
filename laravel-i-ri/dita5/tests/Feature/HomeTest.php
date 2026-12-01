<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_about_are_available(): void
    {
        $this->seed();
        $this->get('/')->assertOk()->assertSee('Idetë e klasës');
        $this->get('/rreth-nesh')->assertOk();
    }
}
