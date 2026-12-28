<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeTest extends TestCase
{
    public function test_home_shows_student_cards(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeTextInOrder(['Pikët e nxënësve', 'Arta', '95', 'Luan', '78', 'Era', '87']);
    }
}
