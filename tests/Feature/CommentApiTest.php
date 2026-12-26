<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Term;
use App\Models\TermCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CommentApiTest extends TestCase
{
    use DatabaseTransactions;

    private User $author;

    private Comment $comment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->author = $this->createUser('commentator');
        $category = new TermCategory;
        $category->category_name = 'Test';
        $category->save();
        $term = Term::create([
            'term_qq' => 'ZZCOMMENT', 'term_ru' => 'zzcomment ru', 'term_en' => 'zzcomment en', 'katex' => 'x',
            'category_id' => $category->id, 'user_id' => $this->author->id, 'book_id' => 1,
        ]);
        $this->comment = Comment::create(['term_id' => $term->id, 'content' => 'original', 'user_id' => $this->author->id]);
    }

    public function test_author_can_update_and_delete_own_comment(): void
    {
        Sanctum::actingAs($this->author);

        $this->postJson("/api/comment/{$this->comment->id}/update", ['content' => 'edited'])->assertCreated();
        $this->assertSame('edited', $this->comment->fresh()->content);
        $this->postJson("/api/comment/{$this->comment->id}/delete")->assertOk();
        $this->assertSoftDeleted($this->comment);
    }

    public function test_other_users_cannot_update_or_delete_the_comment(): void
    {
        foreach (['commentator', 'user'] as $role) {
            Sanctum::actingAs($this->createUser($role));

            $this->postJson("/api/comment/{$this->comment->id}/update", ['content' => 'hacked'])->assertForbidden();
            $this->postJson("/api/comment/{$this->comment->id}/delete")->assertForbidden();
        }

        $this->assertSame('original', $this->comment->fresh()->content);
        $this->assertNotSoftDeleted($this->comment);
    }

    private function createUser(string $role): User
    {
        return User::factory()->create(['password' => 'password'])->assignRole(Role::findOrCreate($role, 'web'));
    }
}
