<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\BlogUser;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Status;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MyBlogIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (Status::count() === 0) {
            Status::create(['name' => 'active', 'display_name' => 'Active']);
            Status::create(['name' => 'inactive', 'display_name' => 'Inactive']);
        }
    }

    public function test_user_management_uses_blogusers_with_validation_search_filter_pagination_counts_and_soft_delete(): void
    {
        $active = Status::where('name', 'active')->first();
        $inactive = Status::where('name', 'inactive')->first();

        // Create user with Active status
        $this->post('/users', [
            'name' => 'Maria Santos',
            'email' => 'maria@example.com',
            'status_id' => $active->id,
        ])->assertRedirect('/users');

        // Create user with No status (optional)
        $this->post('/users', [
            'name' => 'Pedro Cruz',
            'email' => 'pedro@example.com',
            'status_id' => '',
        ])->assertRedirect('/users');

        // Required, valid email, and unique email validation
        $this->post('/users', [
            'name' => '',
            'email' => 'maria@example.com',
        ])->assertSessionHasErrors(['name', 'email']);

        $this->post('/users', [
            'name' => 'Invalid Email',
            'email' => 'not-an-email',
        ])->assertSessionHasErrors(['email']);

        $maria = BlogUser::where('email', 'maria@example.com')->firstOrFail();

        // Create 2 blogs for Maria to verify blog counts on /users
        Blog::create([
            'author_id' => $maria->blogusers_id,
            'title' => 'Maria Post 1',
            'description' => 'First post',
            'body' => '<p>Body 1</p>',
        ]);
        Blog::create([
            'author_id' => $maria->blogusers_id,
            'title' => 'Maria Post 2',
            'description' => 'Second post',
            'body' => '<p>Body 2</p>',
        ]);

        // Create 10 more inactive users to test pagination (10 per page)
        for ($i = 1; $i <= 10; $i++) {
            BlogUser::create([
                'name' => "User {$i}",
                'email' => "user{$i}@example.com",
                'status_id' => $inactive->id,
            ]);
        }

        // Page 1 shows Maria with 2 posts, Active, and Pedro with 0 posts, No status
        $this->get('/users')
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertSee('maria@example.com')
            ->assertSee('2 posts')
            ->assertSee('Active')
            ->assertSee('No status')
            ->assertSee('0 posts');

        // Page 2 shows remaining paginated users
        $this->get('/users?page=2')
            ->assertOk()
            ->assertSee('User 9');

        // Case-insensitive search by name or email + status filter combined
        $this->get('/users?q=MARIA@EXAMPLE&status_id=' . $active->id)
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertDontSee('Pedro Cruz');

        // Edit user prepopulates and ignores own email on update, while rejecting another user's email
        $this->get("/users/{$maria->blogusers_id}/edit")
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertSee('maria@example.com');

        $this->put("/users/{$maria->blogusers_id}", [
            'name' => 'Maria Santos Updated',
            'email' => 'pedro@example.com',
            'status_id' => $inactive->id,
        ])->assertSessionHasErrors(['email']);

        $this->put("/users/{$maria->blogusers_id}", [
            'name' => 'Maria Santos Updated',
            'email' => 'maria@example.com',
            'status_id' => $inactive->id,
        ])->assertRedirect('/users');

        $this->assertDatabaseHas('blogusers', [
            'blogusers_id' => $maria->blogusers_id,
            'name' => 'Maria Santos Updated',
            'email' => 'maria@example.com',
            'status_id' => $inactive->id,
        ]);

        // Soft delete moves bloguser to Trash without affecting legacy users table
        $legacyUser = User::factory()->create([
            'name' => 'Legacy User',
            'email' => 'legacy@example.com',
        ]);

        $this->delete("/users/{$maria->blogusers_id}")
            ->assertRedirect('/users');

        $this->assertSoftDeleted('blogusers', ['blogusers_id' => $maria->blogusers_id]);
        $this->get('/users?q=Maria')->assertSee('No users found');
        $this->assertDatabaseHas('users', ['id' => $legacyUser->id, 'email' => 'legacy@example.com']);
    }

    public function test_blog_management_crud_sanitization_filters_and_pagination(): void
    {
        $author1 = BlogUser::create(['name' => 'Juan Dela Cruz', 'email' => 'juan@example.com']);
        $author2 = BlogUser::create(['name' => 'Ana Reyes', 'email' => 'ana@example.com']);
        $catLaravel = Category::create(['name' => 'Laravel']);
        $catPhp = Category::create(['name' => 'PHP']);
        $tag1 = Tag::create(['name' => 'eloquent']);
        $tag2 = Tag::create(['name' => 'tips']);
        $tag3 = Tag::create(['name' => 'database']);

        // Create blog with XSS payload + valid rich text
        $response = $this->post('/blogs', [
            'author_id' => $author1->blogusers_id,
            'category_id' => $catLaravel->id,
            'title' => 'Eloquent Relationships',
            'description' => 'Understanding hasMany and belongsTo in Laravel.',
            'body' => '<h1>Intro</h1><div><strong>Hello</strong> <script>alert(1)</script><a href="javascript:alert(2)">bad</a> <a href="https://laravel.com">docs</a></div>',
            'tags' => [$tag1->id, $tag2->id],
        ]);

        $blog = Blog::where('title', 'Eloquent Relationships')->firstOrFail();
        $response->assertRedirect("/blogs/{$blog->idblogs}");

        $this->assertStringNotContainsString('<script>', $blog->body);
        $this->assertStringNotContainsString('javascript:', $blog->body);
        $this->assertStringContainsString('<strong>Hello</strong>', $blog->body);
        $this->assertStringContainsString('href="https://laravel.com"', $blog->body);

        // Create 9 more blogs for pagination (9 per page)
        for ($i = 1; $i <= 9; $i++) {
            Blog::create([
                'author_id' => $author2->blogusers_id,
                'category_id' => $catPhp->id,
                'title' => "PHP Tip {$i}",
                'description' => "Tip {$i}",
                'body' => "<p>Body {$i}</p>",
            ]);
        }

        $this->get('/blogs')->assertOk()->assertSee('PHP Tip 9');
        $this->get('/blogs?page=2')->assertOk()->assertSee('Eloquent Relationships');

        // Combined search, author, category, and tag filters
        $this->get("/blogs?q=eloquent&author_id={$author1->blogusers_id}&category_id={$catLaravel->id}&tag={$tag1->id}")
            ->assertOk()
            ->assertSee('Eloquent Relationships')
            ->assertDontSee('PHP Tip 1');

        // Edit blog and replace tags
        $this->get("/blogs/{$blog->idblogs}/edit")
            ->assertOk()
            ->assertSee('Eloquent Relationships');

        $this->put("/blogs/{$blog->idblogs}", [
            'author_id' => $author1->blogusers_id,
            'category_id' => $catPhp->id,
            'title' => 'Eloquent Updated',
            'description' => 'Updated desc',
            'body' => '<div>Updated body</div>',
            'tags' => [$tag3->id],
        ])->assertRedirect("/blogs/{$blog->idblogs}");

        $blog->refresh();
        $this->assertSame('Eloquent Updated', $blog->title);
        $this->assertEquals([$tag3->id], $blog->tags->pluck('id')->all());

        // Soft delete blog
        $this->delete("/blogs/{$blog->idblogs}")
            ->assertRedirect('/blogs');

        $this->assertSoftDeleted('blogs', ['idblogs' => $blog->idblogs]);
        $this->get("/blogs/{$blog->idblogs}")->assertNotFound();
    }

    public function test_blog_details_comments_trash_author_handling_and_cascading_force_delete(): void
    {
        $author = BlogUser::create(['name' => 'Maria Santos', 'email' => 'maria@example.com']);
        $commenter = BlogUser::create(['name' => 'Ana Reyes', 'email' => 'ana@example.com']);
        $category = Category::create(['name' => 'Tutorial']);
        $tag = Tag::create(['name' => 'beginner']);

        $blog = Blog::create([
            'author_id' => $author->blogusers_id,
            'category_id' => $category->id,
            'title' => 'Starter Guide',
            'description' => 'Getting started',
            'body' => '<div><strong>Welcome</strong></div>',
        ]);
        $blog->tags()->attach($tag->id);

        // Blog details shows meta, clickable tags, comments(0)
        $this->get("/blogs/{$blog->idblogs}")
            ->assertOk()
            ->assertSee('Starter Guide')
            ->assertSee('Maria Santos')
            ->assertSee('Tutorial')
            ->assertSee('#beginner')
            ->assertSee('Comments (0)');

        // Validate empty comment and >1000 characters comment
        $this->post("/blogs/{$blog->idblogs}/comments", [
            'user_id' => '',
            'body' => '',
        ])->assertSessionHasErrors(['user_id', 'body']);

        $this->post("/blogs/{$blog->idblogs}/comments", [
            'user_id' => $commenter->blogusers_id,
            'body' => str_repeat('a', 1001),
        ])->assertSessionHasErrors(['body']);

        // Add two comments -> newest first
        $this->post("/blogs/{$blog->idblogs}/comments", [
            'user_id' => $commenter->blogusers_id,
            'body' => 'First comment',
        ])->assertRedirect("/blogs/{$blog->idblogs}");

        $this->post("/blogs/{$blog->idblogs}/comments", [
            'user_id' => $author->blogusers_id,
            'body' => 'Second comment',
        ])->assertRedirect("/blogs/{$blog->idblogs}");

        $this->get("/blogs/{$blog->idblogs}")
            ->assertOk()
            ->assertSee('Comments (2)')
            ->assertSeeInOrder(['Second comment', 'First comment']);

        // Soft delete author -> author hidden from Create Blog and Comment dropdowns,
        // but author name STILL displays on Blogs list and Blog details!
        $this->delete("/users/{$author->blogusers_id}");

        $this->get('/blogs/create')
            ->assertOk()
            ->assertSee('Ana Reyes')
            ->assertDontSee('Maria Santos');

        $this->get('/blogs')
            ->assertOk()
            ->assertSee('Starter Guide')
            ->assertSee('Maria Santos');

        $this->get("/blogs/{$blog->idblogs}")
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertSee('Ana Reyes');

        // Cannot post new blog or comment as a trashed user
        $this->post("/blogs/{$blog->idblogs}/comments", [
            'user_id' => $author->blogusers_id,
            'body' => 'Should fail',
        ])->assertSessionHasErrors(['user_id']);

        // Delete one comment
        $firstComment = Comment::where('body', 'First comment')->firstOrFail();
        $this->delete("/comments/{$firstComment->id}")
            ->assertRedirect("/blogs/{$blog->idblogs}");

        $this->get("/blogs/{$blog->idblogs}")
            ->assertOk()
            ->assertSee('Comments (1)')
            ->assertDontSee('First comment');

        // Soft delete blog -> Trash shows both deleted user and deleted blog with author name
        $this->delete("/blogs/{$blog->idblogs}");

        $this->get('/trash')
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertSee('Starter Guide');

        // Restore user and blog
        $this->patch("/trash/users/{$author->blogusers_id}/restore")->assertRedirect('/users');
        $this->patch("/trash/blogs/{$blog->idblogs}/restore")->assertRedirect('/blogs');

        $this->assertNotSoftDeleted('blogusers', ['blogusers_id' => $author->blogusers_id]);
        $this->assertNotSoftDeleted('blogs', ['idblogs' => $blog->idblogs]);

        // Test permanent blog deletion cleans blog, comments, and blog_tag
        $tempBlog = Blog::create([
            'author_id' => $commenter->blogusers_id,
            'title' => 'Temp Blog',
            'description' => 'Temp',
            'body' => '<p>Temp</p>',
        ]);
        $tempBlog->tags()->attach($tag->id);
        Comment::create([
            'blog_id' => $tempBlog->idblogs,
            'user_id' => $author->blogusers_id,
            'body' => 'Temp comment',
        ]);

        $this->delete("/blogs/{$tempBlog->idblogs}");
        $this->delete("/trash/blogs/{$tempBlog->idblogs}")->assertRedirect('/trash');

        $this->assertDatabaseMissing('blogs', ['idblogs' => $tempBlog->idblogs]);
        $this->assertDatabaseMissing('comments', ['blog_id' => $tempBlog->idblogs]);
        $this->assertSame(0, DB::table('blog_tag')->where('blog_id', $tempBlog->idblogs)->count());

        // Test permanent user deletion removes the user's blogs, comments, and blog_tag pivot rows
        // Create a comment by $author on another user's blog as well
        $otherBlog = Blog::create([
            'author_id' => $commenter->blogusers_id,
            'title' => 'Ana Blog',
            'description' => 'Ana desc',
            'body' => '<p>Ana body</p>',
        ]);
        $commentByAuthorOnOtherBlog = Comment::create([
            'blog_id' => $otherBlog->idblogs,
            'user_id' => $author->blogusers_id,
            'body' => 'Comment by Maria on Ana blog',
        ]);

        $this->delete("/users/{$author->blogusers_id}");
        $this->delete("/trash/users/{$author->blogusers_id}")->assertRedirect('/trash');

        $this->assertDatabaseMissing('blogusers', ['blogusers_id' => $author->blogusers_id]);
        $this->assertDatabaseMissing('blogs', ['idblogs' => $blog->idblogs]);
        $this->assertDatabaseMissing('comments', ['blog_id' => $blog->idblogs]);
        $this->assertDatabaseMissing('comments', ['id' => $commentByAuthorOnOtherBlog->id]);
        $this->assertSame(0, DB::table('blog_tag')->where('blog_id', $blog->idblogs)->count());
        // Unrelated author & blog remain untouched
        $this->assertDatabaseHas('blogusers', ['blogusers_id' => $commenter->blogusers_id]);
        $this->assertDatabaseHas('blogs', ['idblogs' => $otherBlog->idblogs]);
    }
}
