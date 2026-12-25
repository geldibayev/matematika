<?php

namespace Tests\Feature;

use App\Models\Term;
use App\Models\TermCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminTermTest extends TestCase
{
    use DatabaseTransactions;

    /** @var array<string, mixed> */
    private array $input;

    protected function setUp(): void
    {
        parent::setUp();

        $category = new TermCategory;
        $category->category_name = 'Test';
        $category->save();

        $role = Role::findOrCreate('admin', 'web');
        $role->givePermissionTo(Permission::findOrCreate('crud terms', 'web'));
        $this->actingAs(User::factory()->create(['password' => 'password'])->assignRole($role));

        $this->input = [
            'term_qq' => 'ZZADMIN', 'term_ru' => 'zzadmin ru', 'term_en' => 'zzadmin en',
            'katex' => 'x', 'category_id' => $category->id, 'book_id' => 1,
        ];
    }

    public function test_admin_chooses_the_book_when_creating_and_editing(): void
    {
        $this->post('/admin/terms', $this->input)->assertRedirect('/admin/terms/create');
        $term = Term::firstWhere('term_qq', 'ZZADMIN');
        $this->assertSame(1, $term->book_id);
        $this->get('/admin/terms/create')->assertSee('<option value="1" selected>', false);

        $this->get("/admin/terms/$term->id/edit")->assertOk()->assertSee('<option value="1" selected>', false);
        $this->put("/admin/terms/$term->id", ['book_id' => 2] + $this->input)->assertRedirect('/admin/terms');
        $this->assertSame(2, $term->fresh()->book_id);
        $this->get("/admin/terms/$term->id")->assertOk()->assertSee('Ekinshi kitap');
    }

    public function test_create_form_defaults_to_second_book(): void
    {
        $this->get('/admin/terms/create')->assertOk()->assertSee('<option value="2" selected>', false);
    }

    public function test_unknown_book_is_rejected(): void
    {
        $this->post('/admin/terms', ['book_id' => 3] + $this->input)->assertSessionHasErrors('book_id');
        $this->assertDatabaseMissing('terms', ['term_qq' => 'ZZADMIN']);
    }

    public function test_list_shows_book_without_a_query_per_row(): void
    {
        foreach ([1, 2, 3] as $i) {
            Term::create([
                'term_qq' => "ZZADMIN $i", 'term_ru' => "ru $i zz", 'term_en' => "en $i zz", 'user_id' => auth()->id(),
            ] + $this->input);
        }

        DB::enableQueryLog();
        $this->get('/admin/terms')->assertOk()->assertSeeInOrder(['ZZADMIN 1', 'Birinshi kitap']);
        $perTermQueries = array_filter(DB::getQueryLog(), fn (array $query) => str_contains($query['query'], 'from `term_categories`'));
        $this->assertCount(1, $perTermQueries);
    }
}
