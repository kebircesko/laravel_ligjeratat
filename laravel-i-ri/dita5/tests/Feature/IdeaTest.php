<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdeaTest extends TestCase
{
    use RefreshDatabase;

    private function validData(): array
    {
        return [
            'title' => 'Klubi i programimit',
            'description' => 'Të mësojmë së bashku pas orarit të shkollës.',
        ];
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->from('/ideas/create')->post('/ideas', array_replace($this->validData(), ['title' => 'abc']))
            ->assertRedirect('/ideas/create')->assertSessionHasErrors('title');
        $this->assertDatabaseCount('ideas', 0);
    }

    public function test_idea_can_be_created(): void
    {
        $this->get('/ideas/create')->assertOk()->assertSee('name="title"', false);
        $this->post('/ideas', $this->validData())->assertRedirect('/');
        $this->assertDatabaseHas('ideas', ['title' => 'Klubi i programimit']);
        $this->get('/')->assertOk()->assertSee('Klubi i programimit');
    }
}
