<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    // Testet përdorin SQLite në memorie sipas phpunit.xml; tabelat përgatiten për çdo test.
    use RefreshDatabase;

    public function test_home_and_about_are_available(): void
    {
        // Krijojmë të dhënat demo, pastaj verifikojmë statusin HTTP dhe tekstin e faqes.
        $this->seed();
        $this->get('/')->assertOk()->assertSee('Idetë e klasës');
        $this->get('/rreth-nesh')->assertOk();
    }
}
