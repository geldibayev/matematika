<?php

namespace Tests\Feature;

use App\Models\Term;
use App\Models\TermCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TermPageTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    private Term $first;

    private Term $second;

    protected function setUp(): void
    {
        parent::setUp();

        $category = new TermCategory;
        $category->category_name = 'Test';
        $category->save();
        $this->user = User::factory()->create(['password' => 'password']);

        $attributes = ['category_id' => $category->id, 'user_id' => $this->user->id, 'book_id' => 2];
        $this->first = Term::create($attributes + [
            'term_qq' => 'ZZTEST ÁLIP', 'term_ru' => 'ззтест альфа', 'term_en' => 'zztest alpha', 'katex' => 'x',
        ]);
        $this->second = Term::create($attributes + [
            'term_qq' => 'ZZTEST BETA', 'term_ru' => 'ззтест бета', 'term_en' => 'zztest 100% beta',
            'katex' => '<b>$x<y$</b> (qarań: ZZTEST ÁLIP, ZZTEST JOQ).',
        ]);
    }

    public function test_search_finds_terms_in_all_three_languages(): void
    {
        foreach (['zztest alip', 'тест альфа', 'zztest alpha'] as $query) {
            $this->getJson('/search?q='.urlencode($query))->assertOk()->assertJsonCount(1)
                ->assertJsonPath('0.term_qq', 'ZZTEST ÁLIP')
                ->assertJsonPath('0.book', 'Ekinshi kitap');
        }
    }

    public function test_search_lists_exact_match_then_prefix_then_other_matches(): void
    {
        $this->first->replicate()->fill(['term_qq' => 'AA ZZTEST BETA', 'term_ru' => 'zz1', 'term_en' => 'zz2'])->save();
        $this->first->replicate()->fill(['term_qq' => 'ZZTEST BETA A', 'term_ru' => 'zz3', 'term_en' => 'zz4'])->save();

        $names = $this->getJson('/search?q='.urlencode('zztest beta'))->json('*.term_qq');
        $this->assertSame(['ZZTEST BETA', 'ZZTEST BETA A', 'AA ZZTEST BETA'], $names);
    }

    public function test_search_treats_wildcards_literally_and_rejects_bad_input(): void
    {
        $this->getJson('/search?q='.urlencode('zztest 1%b'))->assertOk()->assertJsonCount(0);
        $this->getJson('/search?q='.urlencode('100%'))->assertOk()->assertJsonFragment(['term_qq' => 'ZZTEST BETA']);
        $this->getJson('/search?q=a')->assertUnprocessable();
        $this->getJson('/search?q[]=abc')->assertUnprocessable();
    }

    public function test_term_page_escapes_definition_and_links_references(): void
    {
        $this->get("/term/{$this->second->id}")->assertOk()
            ->assertSee('<title>ZZTEST BETA – MathLexicon', false)
            ->assertSee('&lt;b&gt;$x&lt;y$&lt;/b&gt;', false)
            ->assertSee('qarań: <a href="'.url("/term/{$this->first->id}").'">ZZTEST ÁLIP</a>, ZZTEST JOQ)', false);
    }

    public function test_term_page_links_to_neighbours_in_alphabetical_order(): void
    {
        $this->get("/term/{$this->first->id}")->assertSee('rel="next"', false)->assertDontSee('rel="prev"', false);
        $this->get("/term/{$this->second->id}")->assertSee('rel="prev"', false)->assertDontSee('rel="next"', false);
        $this->get('/term/0')->assertNotFound();
    }

    public function test_commentator_can_write_the_first_comment(): void
    {
        $this->user->assignRole(Role::findOrCreate('commentator', 'web'));

        $this->get("/term/{$this->first->id}")->assertDontSee('name="message"', false);
        $this->actingAs($this->user)->get("/term/{$this->first->id}")->assertSee('name="message"', false);
    }

    public function test_other_pages_load(): void
    {
        foreach (['/', '/word-list?book=2', '/symbols', '/scientists', '/about', '/login', '/register'] as $url) {
            $this->get($url)->assertOk()->assertSee('id="termSearch"', false);
        }
    }
}
