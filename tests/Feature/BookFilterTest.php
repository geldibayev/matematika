<?php

namespace Tests\Feature;

use App\Models\Term;
use App\Models\TermCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class BookFilterTest extends TestCase
{
    use DatabaseTransactions;

    private TermCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = new TermCategory;
        $this->category->category_name = 'Test';
        $this->category->save();
        $user = User::factory()->create(['password' => 'password']);

        foreach ([1 => 1, 2 => 11] as $book => $count) {
            for ($i = 1; $i <= $count; $i++) {
                Term::create([
                    'term_qq' => "qq-test-$book-$i",
                    'term_ru' => "ru-test-$book-$i",
                    'term_en' => "en-test-$book-$i",
                    'katex' => 'x',
                    'category_id' => $this->category->id,
                    'user_id' => $user->id,
                    'book_id' => $book,
                ]);
            }
        }
    }

    public function test_lists_show_first_book_by_default(): void
    {
        foreach (['/word-list', "/category/{$this->category->id}", '/word-list?book=9'] as $url) {
            $this->get($url)->assertOk()->assertSee('qq-test-1-1')->assertDontSee('qq-test-2-1');
        }
    }

    public function test_lists_show_second_book_when_selected(): void
    {
        foreach (['/word-list', "/category/{$this->category->id}"] as $url) {
            $this->get("$url?book=2")->assertOk()->assertSee('qq-test-2-1')->assertDontSee('qq-test-1-1');
        }
    }

    public function test_pagination_keeps_selected_book(): void
    {
        $this->get("/category/{$this->category->id}?book=2")->assertSee('book=2&amp;page=2', false);
        $this->get("/category/{$this->category->id}?book=2&page=2")->assertSee('qq-test-2-11');
    }

    public function test_lists_are_sorted_by_karakalpak_alphabet(): void
    {
        $sorted = ['KAB', 'KAR', 'KÁN', 'KQ', 'KL', 'KOZ', 'KÓB', 'KP', 'KZ', 'KSHA'];
        $template = Term::where('category_id', $this->category->id)->where('book_id', 1)->first();
        $template->delete();

        foreach (array_reverse($sorted) as $name) {
            $template->replicate()->fill([
                'term_qq' => "$name (sort-test)", 'term_ru' => "ru $name", 'term_en' => "en $name",
            ])->save();
        }

        $expected = array_map(fn (string $name) => "$name (sort-test)", $sorted);
        $this->get('/word-list')->assertSeeInOrder($expected);
        $this->get("/category/{$this->category->id}")->assertSeeInOrder($expected);

        $names = $this->getJson("/api/category/{$this->category->id}")->assertOk()->json('data.*.term_qq');
        $this->assertSame($expected, array_values(array_intersect($names, $expected)));

        $names = $this->getJson('/api/search?search=K')->assertOk()->json('data.*.term_qq');
        $this->assertSame($expected, array_values(array_intersect($names, $expected)));

        Gate::before(fn () => true);
        $this->actingAs($template->user)->get('/admin/terms')->assertOk()->assertSeeInOrder($expected);
    }
}
