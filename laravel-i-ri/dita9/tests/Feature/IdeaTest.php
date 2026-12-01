<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Idea;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class IdeaTest extends TestCase
{
    // Testet përdorin SQLite në memorie sipas phpunit.xml; tabelat përgatiten për çdo test.
    use RefreshDatabase;

    // Përgatit të dhëna të vlefshme që ripërdoren në provat e formës.
    private function validData(): array
    {
        return [
            'title' => 'Klubi i programimit',
            'description' => 'Të mësojmë së bashku pas orarit të shkollës.',
            'category_id' => Category::firstOrCreate(['name' => 'Teknologji'])->id,
        ];
    }

    // Titulli i shkurtër duhet të refuzohet pa krijuar rresht në databazë.
    public function test_invalid_input_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $this->from('/ideas/create')->post('/ideas', array_replace($this->validData(), ['title' => 'abc']))
            ->assertRedirect('/ideas/create')->assertSessionHasErrors('title');
        $this->assertDatabaseCount('ideas', 0);
    }

    // Simulojmë një përdorues dhe kontrollojmë formën, ruajtjen dhe listën.
    public function test_idea_can_be_created(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/ideas/create')->assertOk()->assertSee('name="title"', false);
        $this->post('/ideas', $this->validData())->assertRedirect('/');
        $this->assertDatabaseHas('ideas', ['title' => 'Klubi i programimit']);
        $this->get('/')->assertOk()->assertSee('Klubi i programimit');
    }

    // Provojmë të gjithë ciklin CRUD; pas fshirjes adresa duhet të kthejë 404.
    public function test_idea_can_be_read_updated_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $idea = Idea::create($this->validData() + ['user_id' => auth()->id()]);
        $this->get('/ideas/'.$idea->id)->assertOk()->assertSee($idea->title);
        $this->get('/ideas/'.$idea->id.'/edit')->assertOk()->assertSee($idea->title);
        $this->put('/ideas/'.$idea->id, array_replace($this->validData(), ['title' => 'Titulli i ndryshuar']))
            ->assertRedirect('/ideas/'.$idea->id);
        $this->assertDatabaseHas('ideas', ['id' => $idea->id, 'title' => 'Titulli i ndryshuar']);
        $this->delete('/ideas/'.$idea->id)->assertRedirect('/');
        $this->assertDatabaseMissing('ideas', ['id' => $idea->id]);
        $this->get('/ideas/'.$idea->id)->assertNotFound();
    }

    // Krijojmë më shumë se gjashtë rezultate që të kontrollojmë kërkimin dhe faqen e dytë.
    public function test_search_and_pagination_keep_the_query(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (range(1, 7) as $number) {
            Idea::create(array_replace($this->validData() + ['user_id' => auth()->id()], ['title' => 'Robot projekti '.$number]));
        }
        Idea::create(array_replace($this->validData() + ['user_id' => auth()->id()], ['title' => 'Ide pa lidhje']));
        $this->get('/?q=Robot')->assertOk()->assertSee('Robot projekti 7')->assertDontSee('Ide pa lidhje')
            ->assertSee('q=Robot', false);
        $this->get('/?q=Robot&page=2')->assertOk()->assertSee('Robot projekti 1')->assertDontSee('Robot projekti 7');
        $this->get('/?q=AsgjeNukEkziston')->assertOk()->assertSee('Ende asnjë ide');
        $this->get('/?q[]=x')->assertRedirect()->assertSessionHasErrors('q');
    }

    // Një ID kategorie e sajuar nuk duhet të kalojë validimin.
    public function test_nonexistent_category_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/ideas', array_replace($this->validData(), ['category_id' => 999999]))
            ->assertSessionHasErrors('category_id');
        $this->assertDatabaseCount('ideas', 0);
    }

    // Mysafiri duhet të ridrejtohet te login pa krijuar ide.
    public function test_guest_cannot_create_ideas(): void
    {
        $this->get('/ideas/create')->assertRedirect('/login');
        $this->post('/ideas', $this->validData())->assertRedirect('/login');
        $this->assertDatabaseCount('ideas', 0);
    }

    // Provojmë user_id të huaj në input; pronari duhet të mbetet përdoruesi i kyçur.
    public function test_owner_is_taken_from_session_instead_of_input(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner)->post('/ideas', $this->validData() + ['user_id' => $other->id])->assertRedirect('/');
        $this->assertDatabaseHas('ideas', ['title' => 'Klubi i programimit', 'user_id' => $owner->id]);
    }

    // actingAs simulon përdoruesin tjetër; assertForbidden pret përgjigje 403.
    public function test_other_user_cannot_edit_update_or_delete(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $idea = Idea::create($this->validData() + ['user_id' => $owner->id]);
        $this->actingAs($other)->get('/ideas/'.$idea->id)->assertOk()->assertDontSee('Ndrysho');
        $this->get('/ideas/'.$idea->id.'/edit')->assertForbidden();
        $this->put('/ideas/'.$idea->id, $this->validData())->assertForbidden();
        $this->delete('/ideas/'.$idea->id)->assertForbidden();
        $this->assertDatabaseHas('ideas', ['id' => $idea->id, 'user_id' => $owner->id]);
    }

    // Kontrollojmë hash-in, autentikimin dhe mbylljen e session pas daljes.
    public function test_registration_hashes_password_and_logout_ends_session(): void
    {
        $this->post('/register', [
            'name' => 'Arta', 'email' => 'arta@example.com',
            'password' => 'Fjalekalimi123!', 'password_confirmation' => 'Fjalekalimi123!',
        ])->assertRedirect('/');
        $user = User::where('email', 'arta@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('Fjalekalimi123!', $user->password));
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/ideas/create')->assertRedirect('/login');
    }

    // Konfirmimi ndryshe nga fjalëkalimi duhet ta pengojë regjistrimin.
    public function test_registration_rejects_mismatched_password(): void
    {
        $this->post('/register', [
            'name' => 'Arta', 'email' => 'arta@example.com',
            'password' => 'Fjalekalimi123!', 'password_confirmation' => 'Ndryshe123456!',
        ])->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    // Provojmë fillimisht kredenciale të gabuara, pastaj fjalëkalimin e saktë.
    public function test_login_rejects_wrong_password_and_accepts_correct_one(): void
    {
        $user = User::factory()->create(['password' => 'Fjalekalimi123!']);
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->post('/login', ['email' => $user->email, 'password' => 'Gabim123456!'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'Fjalekalimi123!'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    // API duhet të kthejë gjashtë ide, metadata dhe vetëm fushat publike të lejuara.
    public function test_public_api_is_paginated_and_has_only_public_fields(): void
    {
        $owner = User::factory()->create();
        foreach (range(1, 7) as $number) {
            Idea::create(array_replace($this->validData(), ['title' => 'Ideja publike '.$number, 'user_id' => $owner->id]));
        }
        $response = $this->getJson('/api/ideas')->assertOk()
            ->assertJsonCount(6, 'data')->assertJsonPath('meta.total', 7)
            ->assertJsonPath('data.0.title', 'Ideja publike 7')
            ->assertJsonStructure(['data' => [['id', 'title', 'description', 'category']], 'links', 'meta']);
        $this->assertSame(['id', 'title', 'description', 'category'], array_keys($response->json('data.0')));
        $response->assertDontSee($owner->email)->assertDontSee($owner->password);
        $this->getJson('/api/ideas?page=2')->assertOk()->assertJsonCount(1, 'data');
    }
}
