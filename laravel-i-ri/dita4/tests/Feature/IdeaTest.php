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
    }

    public function test_idea_can_be_created(): void
    {
        $this->get('/ideas/create')->assertOk()->assertSee('name="title"', false);
        $this->post('/ideas', $this->validData())->assertRedirect('/');
        $this->assertCount(3, session('ideas'));
        $this->get('/')->assertOk()->assertSee('Klubi i programimit');
    }
}
