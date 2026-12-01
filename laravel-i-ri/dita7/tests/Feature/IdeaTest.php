<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Idea;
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
            'category_id' => Category::firstOrCreate(['name' => 'Teknologji'])->id,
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

    public function test_idea_can_be_read_updated_and_deleted(): void
    {
        $idea = Idea::create($this->validData());
        $this->get('/ideas/'.$idea->id)->assertOk()->assertSee($idea->title);
        $this->get('/ideas/'.$idea->id.'/edit')->assertOk()->assertSee($idea->title);
        $this->put('/ideas/'.$idea->id, array_replace($this->validData(), ['title' => 'Titulli i ndryshuar']))
            ->assertRedirect('/ideas/'.$idea->id);
        $this->assertDatabaseHas('ideas', ['id' => $idea->id, 'title' => 'Titulli i ndryshuar']);
        $this->delete('/ideas/'.$idea->id)->assertRedirect('/');
        $this->assertDatabaseMissing('ideas', ['id' => $idea->id]);
        $this->get('/ideas/'.$idea->id)->assertNotFound();
    }

    public function test_search_and_pagination_keep_the_query(): void
    {
        foreach (range(1, 7) as $number) {
            Idea::create(array_replace($this->validData(), ['title' => 'Robot projekti '.$number]));
        }
        Idea::create(array_replace($this->validData(), ['title' => 'Ide pa lidhje']));
        $this->get('/?q=Robot')->assertOk()->assertSee('Robot projekti 7')->assertDontSee('Ide pa lidhje')
            ->assertSee('q=Robot', false);
        $this->get('/?q=Robot&page=2')->assertOk()->assertSee('Robot projekti 1')->assertDontSee('Robot projekti 7');
        $this->get('/?q=AsgjeNukEkziston')->assertOk()->assertSee('Ende asnjë ide');
        $this->get('/?q[]=x')->assertRedirect()->assertSessionHasErrors('q');
    }

    public function test_nonexistent_category_is_rejected(): void
    {
        $this->post('/ideas', array_replace($this->validData(), ['category_id' => 999999]))
            ->assertSessionHasErrors('category_id');
        $this->assertDatabaseCount('ideas', 0);
    }
}
