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

    public function test_create_category_endpoint_and_custom_tags_on_create_and_edit_blog(): void
    {
        $author = BlogUser::create(['name' => 'Juan Dela Cruz', 'email' => 'juan@example.com']);
        $catLaravel = Category::create(['name' => 'Laravel']);
        $existingTag = Tag::create(['name' => 'eloquent']);

        // 1. Category validation: required & case-insensitive unique
        $this->postJson('/categories', ['name' => '   '])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $this->postJson('/categories', ['name' => 'laravel'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $catResponse = $this->postJson('/categories', ['name' => 'DevOps'])
            ->assertStatus(201)
            ->assertJsonPath('category.name', 'DevOps');

        $devOpsId = $catResponse->json('category.id');
        $this->assertDatabaseHas('categories', ['id' => $devOpsId, 'name' => 'DevOps']);

        // 2. Create blog with custom tags + reusable existing tag (case-insensitive) + duplicate in payload
        $this->post('/blogs', [
            'author_id' => $author->blogusers_id,
            'category_id' => $devOpsId,
            'title' => 'Docker for Laravel',
            'description' => 'Containerizing Laravel apps',
            'body' => '<p>Docker guide</p>',
            'tag_names' => ['Eloquent', '#docker', 'DOCKER', 'ci-cd'],
        ])->assertRedirect();

        $blog = Blog::where('title', 'Docker for Laravel')->firstOrFail();

        // Reused existing 'eloquent' tag (no duplicate created), plus 2 new tags ('docker', 'ci-cd')
        $this->assertSame(1, Tag::whereRaw('LOWER(name) = ?', ['eloquent'])->count());
        $this->assertDatabaseHas('tags', ['name' => 'docker']);
        $this->assertDatabaseHas('tags', ['name' => 'ci-cd']);
        $this->assertEqualsCanonicalizing(
            ['eloquent', 'docker', 'ci-cd'],
            $blog->tags()->pluck('name')->all()
        );

        // 3. Edit page loads existing category and tags
        $this->get("/blogs/{$blog->idblogs}/edit")
            ->assertOk()
            ->assertSee('DevOps')
            ->assertSee('eloquent')
            ->assertSee('docker')
            ->assertSee('ci-cd');

        // 4. Submitting edit without changing category or tags preserves relationships
        $this->put("/blogs/{$blog->idblogs}", [
            'author_id' => $author->blogusers_id,
            'category_id' => $devOpsId,
            'title' => 'Docker for Laravel',
            'description' => 'Containerizing Laravel apps',
            'body' => '<p>Docker guide</p>',
            'tag_names' => ['eloquent', 'docker', 'ci-cd'],
        ])->assertRedirect("/blogs/{$blog->idblogs}");

        $blog->refresh();
        $this->assertSame($devOpsId, $blog->category_id);
        $this->assertEqualsCanonicalizing(
            ['eloquent', 'docker', 'ci-cd'],
            $blog->tags()->pluck('name')->all()
        );

        // 5. Changing category and adding/removing tags updates relationships
        $this->put("/blogs/{$blog->idblogs}", [
            'author_id' => $author->blogusers_id,
            'category_id' => $catLaravel->id,
            'title' => 'Docker for Laravel Updated',
            'description' => 'Updated desc',
            'body' => '<p>Updated body</p>',
            'tag_names' => ['eloquent', 'deploy'],
        ])->assertRedirect("/blogs/{$blog->idblogs}");

        $blog->refresh();
        $this->assertSame($catLaravel->id, $blog->category_id);
        $this->assertEqualsCanonicalizing(
            ['eloquent', 'deploy'],
            $blog->tags()->pluck('name')->all()
        );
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

    public function test_bulk_delete_category_colors_author_profiles_dashboard_toasts_filters_and_sorting(): void
    {
        $active = Status::where('name', 'active')->first();
        $inactive = Status::where('name', 'inactive')->first();

        $authorA = BlogUser::create(['name' => 'Alice Author', 'email' => 'alice@example.com', 'status_id' => $active->id]);
        $authorB = BlogUser::create(['name' => 'Bob Writer', 'email' => 'bob@example.com', 'status_id' => $inactive->id]);
        $authorC = BlogUser::create(['name' => 'Charlie Trashed', 'email' => 'charlie@example.com', 'status_id' => $inactive->id]);

        // Category with explicit color + category with null color (default fallback)
        $this->postJson('/categories', ['name' => 'Security', 'color' => 'danger'])
            ->assertStatus(201)
            ->assertJsonPath('category.color', 'danger');
        $catSecurity = Category::where('name', 'Security')->firstOrFail();
        $catDefault = Category::create(['name' => 'General', 'color' => null]);

        $tagAuth = Tag::create(['name' => 'auth']);

        $blog1 = Blog::create([
            'author_id' => $authorA->blogusers_id,
            'category_id' => $catSecurity->id,
            'title' => 'Alpha Security',
            'description' => 'Intro',
            'body' => '<p>Deep dive into CSRF protection</p>',
        ]);
        $blog1->tags()->attach($tagAuth->id);
        $comment1 = Comment::create([
            'blog_id' => $blog1->idblogs,
            'user_id' => $authorB->blogusers_id,
            'body' => 'Great post!',
        ]);

        $blog2 = Blog::create([
            'author_id' => $authorB->blogusers_id,
            'category_id' => $catDefault->id,
            'title' => 'Beta Notes',
            'description' => 'Summary',
            'body' => '<p>General PHP tips</p>',
        ]);

        $blogTrashed = Blog::create([
            'author_id' => $authorA->blogusers_id,
            'category_id' => $catDefault->id,
            'title' => 'Hidden Draft',
            'description' => 'Deleted',
            'body' => '<p>Trashed body</p>',
        ]);
        $blogTrashed->delete();

        // 1. Category color badges render on /blogs and /blogs/{id} (including default fallback)
        $this->get('/blogs')
            ->assertOk()
            ->assertSee('bg-danger-subtle')
            ->assertSee('bg-secondary-subtle');

        $this->get("/blogs/{$blog1->idblogs}")
            ->assertOk()
            ->assertSee('bg-danger-subtle')
            ->assertSee(route('authors.show', $authorA->blogusers_id));

        // 2. Author profile (/authors/{id}): active blogs only, 404 on nonexistent, handles trashed author
        $this->get("/authors/{$authorA->blogusers_id}")
            ->assertOk()
            ->assertSee('Alice Author')
            ->assertSee('alice@example.com')
            ->assertSee('1 blog published')
            ->assertSee('Alpha Security')
            ->assertDontSee('Hidden Draft');

        $this->get('/authors/99999')->assertNotFound();

        // 3. Advanced filters on /blogs (title-only q + tag + date) and /users (date + status)
        $today = now()->toDateString();
        $this->get('/blogs?q=CSRF')
            ->assertOk()
            ->assertDontSee('Alpha Security');

        $this->get("/blogs?q=alpha&author_id={$authorA->blogusers_id}&category_id={$catSecurity->id}&tag={$tagAuth->id}&date_from={$today}&date_to={$today}")
            ->assertOk()
            ->assertSee('Alpha Security')
            ->assertDontSee('Beta Notes');

        $this->get("/users?q=alice&status_id={$active->id}&date_from={$today}&date_to={$today}")
            ->assertOk()
            ->assertSee('Alice Author')
            ->assertDontSee('Bob Writer');

        // 4. Sortable columns & SQL injection safety (invalid sort column ignored safely)
        $this->get('/users?sort=name&direction=desc')
            ->assertOk()
            ->assertSeeInOrder(['Charlie Trashed', 'Bob Writer', 'Alice Author']);

        $this->get('/users?sort=INVALID_COL;DROP TABLE users;&direction=asc')
            ->assertOk();

        $this->get('/blogs?view=table&sort=title&direction=asc')
            ->assertOk()
            ->assertSeeInOrder(['Alpha Security', 'Beta Notes']);

        $this->get('/blogs?sort=INVALID_COL&direction=desc')
            ->assertOk();

        // 5. Dashboard statistics reflect actual DB values
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Active Users')
            ->assertSee('Active Blogs')
            ->assertSee('Trashed Blogs')
            ->assertSee('Alpha Security');

        // 6. Bulk delete blogs (soft delete preserves comments, tags, blog_tag) + handles invalid IDs
        $this->delete('/blogs/bulk', ['ids' => [999999]])
            ->assertRedirect('/blogs')
            ->assertSessionHas('warning');

        $this->delete('/blogs/bulk', ['ids' => [$blog1->idblogs, $blog2->idblogs, 999999]])
            ->assertRedirect('/blogs')
            ->assertSessionHas('success');

        $this->assertSoftDeleted('blogs', ['idblogs' => $blog1->idblogs]);
        $this->assertSoftDeleted('blogs', ['idblogs' => $blog2->idblogs]);
        $this->assertDatabaseHas('comments', ['id' => $comment1->id]);
        $this->assertSame(1, DB::table('blog_tag')->where('blog_id', $blog1->idblogs)->count());

        // Verify inline alert-success renders on /users without duplicating a success toast
        $usersBulkResponse = $this->followingRedirects()
            ->delete('/users/bulk', ['ids' => [$authorB->blogusers_id, $authorC->blogusers_id]])
            ->assertOk()
            ->assertSee('toast-container')
            ->assertSee('alert-success')
            ->assertSee('2 users moved to trash');

        $this->assertSame(1, substr_count($usersBulkResponse->getContent(), '2 users moved to trash'));

        $this->assertSoftDeleted('blogusers', ['blogusers_id' => $authorB->blogusers_id]);
        $this->assertSoftDeleted('blogusers', ['blogusers_id' => $authorC->blogusers_id]);

        // Trashed author profile still accessible with "In Trash" badge
        $this->get("/authors/{$authorB->blogusers_id}")
            ->assertOk()
            ->assertSee('Bob Writer')
            ->assertSee('In Trash');
    }

    public function test_user_form_validation_and_old_input_retention(): void
    {
        $active = Status::where('name', 'active')->first();
        $existing = BlogUser::create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'status_id' => $active->id,
        ]);

        // Missing name & invalid email show validation errors and retain old input
        $this->from('/users/create')
            ->followingRedirects()
            ->post('/users', [
                'name' => '',
                'email' => 'not-an-email',
                'status_id' => $active->id,
            ])
            ->assertOk()
            ->assertSee('The name field is required.')
            ->assertSee('The email field must be a valid email address.')
            ->assertSee('value="not-an-email"', false);

        // Missing email rejected & valid old name retained
        $this->from('/users/create')
            ->followingRedirects()
            ->post('/users', [
                'name' => 'Retained Name',
                'email' => '',
            ])
            ->assertOk()
            ->assertSee('value="Retained Name"', false)
            ->assertSee('The email field is required.');

        // Duplicate email rejected
        $this->from('/users/create')
            ->post('/users', [
                'name' => 'Another User',
                'email' => 'existing@example.com',
            ])
            ->assertRedirect('/users/create')
            ->assertSessionHasErrors('email');

        // Editing allows user's own email while rejecting another user's email
        $second = BlogUser::create([
            'name' => 'Second User',
            'email' => 'second@example.com',
            'status_id' => $active->id,
        ]);

        $this->put("/users/{$existing->blogusers_id}", [
            'name' => 'Updated Existing User',
            'email' => 'existing@example.com',
            'status_id' => $active->id,
        ])->assertRedirect('/users')
            ->assertSessionHas('success', 'User updated');

        $this->from("/users/{$existing->blogusers_id}/edit")
            ->put("/users/{$existing->blogusers_id}", [
                'name' => 'Updated Existing User',
                'email' => $second->email,
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_blog_form_validation_and_tag_checkbox_with_custom_tag_sync(): void
    {
        $active = Status::where('name', 'active')->first();
        $author = BlogUser::create([
            'name' => 'Active Author',
            'email' => 'active.author@example.com',
            'status_id' => $active->id,
        ]);
        $trashedAuthor = BlogUser::create([
            'name' => 'Trashed Author',
            'email' => 'trashed.author@example.com',
            'status_id' => $active->id,
        ]);
        $trashedAuthor->delete();

        $existingTag = Tag::create(['name' => 'Laravel']);
        $otherTag = Tag::create(['name' => 'Bootstrap']);

        // Reject missing title, title > 255, description > 255, missing/trashed author
        $this->from('/blogs/create')
            ->post('/blogs', [
                'author_id' => $author->blogusers_id,
                'title' => '',
                'body' => '<p>Body</p>',
            ])
            ->assertSessionHasErrors('title');

        $this->from('/blogs/create')
            ->post('/blogs', [
                'author_id' => $author->blogusers_id,
                'title' => str_repeat('T', 256),
                'body' => '<p>Body</p>',
            ])
            ->assertSessionHasErrors('title');

        $this->from('/blogs/create')
            ->post('/blogs', [
                'author_id' => $author->blogusers_id,
                'title' => 'Valid Title',
                'description' => str_repeat('D', 256),
                'body' => '<p>Body</p>',
            ])
            ->assertSessionHasErrors('description');

        $this->from('/blogs/create')
            ->post('/blogs', [
                'author_id' => $trashedAuthor->blogusers_id,
                'title' => 'Valid Title',
                'body' => '<p>Body</p>',
            ])
            ->assertSessionHasErrors('author_id');

        // Accept optional empty description, optional empty category_id, existing checkbox tags[] + custom tag_names[]
        $this->post('/blogs', [
            'author_id' => $author->blogusers_id,
            'category_id' => '',
            'title' => 'Checkbox And Custom Tag Post',
            'description' => '',
            'body' => '<p>Body content</p>',
            'tags' => [$existingTag->id],
            'tag_names' => ['laravel', 'NewCustomTag'],
        ])->assertRedirect();

        $blog = Blog::where('title', 'Checkbox And Custom Tag Post')->firstOrFail();
        $this->assertNull($blog->category_id);
        $this->assertSame(1, Tag::whereRaw('LOWER(name) = ?', ['laravel'])->count());
        $this->assertEqualsCanonicalizing(
            ['Laravel', 'NewCustomTag'],
            $blog->tags()->pluck('name')->all()
        );

        // Edit page renders checkboxes with existing assigned tags checked
        $editHtml = $this->get("/blogs/{$blog->idblogs}/edit")
            ->assertOk()
            ->getContent();
        $this->assertMatchesRegularExpression('/id="tag_' . $existingTag->id . '"[^>]*checked/', $editHtml);

        // Updating blog replaces tag relationships cleanly
        $this->put("/blogs/{$blog->idblogs}", [
            'author_id' => $author->blogusers_id,
            'category_id' => '',
            'title' => 'Updated Tag Sync Post',
            'description' => '',
            'body' => '<p>Updated body</p>',
            'tags' => [$otherTag->id],
            'tag_names' => ['BrandNewTag'],
        ])->assertRedirect("/blogs/{$blog->idblogs}");

        $this->assertEqualsCanonicalizing(
            ['Bootstrap', 'BrandNewTag'],
            $blog->fresh()->tags()->pluck('name')->all()
        );
    }

    public function test_srs_inline_success_alerts_reset_labels_title_only_search_and_trash_links(): void
    {
        $active = Status::where('name', 'active')->first();
        $author = BlogUser::create([
            'name' => 'Alert Author',
            'email' => 'alert.author@example.com',
            'status_id' => $active->id,
        ]);

        // Inline green alert-success on /users, /blogs, /blogs/{id}, /trash (no duplicate message)
        $usersHtml = $this->followingRedirects()
            ->post('/users', [
                'name' => 'Inline Alert User',
                'email' => 'inline.alert@example.com',
                'status_id' => $active->id,
            ])
            ->assertOk()
            ->assertSee('alert-success')
            ->assertSee('User saved')
            ->assertSee('Reset')
            ->getContent();
        $this->assertSame(1, substr_count($usersHtml, 'User saved'));

        $showHtml = $this->followingRedirects()
            ->post('/blogs', [
                'author_id' => $author->blogusers_id,
                'title' => 'Exact Search Title',
                'description' => 'HiddenDescriptionToken',
                'body' => '<p>HiddenBodyToken</p>',
            ])
            ->assertOk()
            ->assertSee('alert-success')
            ->assertSee('Blog published!')
            ->getContent();
        $this->assertSame(1, substr_count($showHtml, 'Blog published!'));

        $blog = Blog::where('title', 'Exact Search Title')->firstOrFail();

        // Title-only ?q= search
        $this->get('/blogs?q=exact search')
            ->assertOk()
            ->assertSee('Exact Search Title')
            ->assertSee('Reset')
            ->assertDontSee('Clear Filters');

        $this->get('/blogs?q=HiddenDescriptionToken')
            ->assertOk()
            ->assertDontSee('Exact Search Title');

        $this->get('/blogs?q=HiddenBodyToken')
            ->assertOk()
            ->assertDontSee('Exact Search Title');

        // Delete blog -> inline alert-success on /blogs; force delete -> inline alert-success on /trash
        $blogsTrashRedirect = $this->followingRedirects()
            ->delete("/blogs/{$blog->idblogs}")
            ->assertOk()
            ->assertSee('alert-success')
            ->assertSee('Blog moved to Trash')
            ->getContent();
        $this->assertSame(1, substr_count($blogsTrashRedirect, 'Blog moved to Trash'));

        $trashRestoreRedirect = $this->followingRedirects()
            ->patch("/trash/blogs/{$blog->idblogs}/restore")
            ->assertOk()
            ->assertSee('alert-success')
            ->assertSee('Blog restored')
            ->getContent();
        $this->assertSame(1, substr_count($trashRestoreRedirect, 'Blog restored'));

        $this->delete("/blogs/{$blog->idblogs}")->assertRedirect('/blogs');
        $trashDeleteRedirect = $this->followingRedirects()
            ->delete("/trash/blogs/{$blog->idblogs}")
            ->assertOk()
            ->assertSee('alert-success')
            ->assertSee('Blog permanently deleted')
            ->getContent();
        $this->assertSame(1, substr_count($trashDeleteRedirect, 'Blog permanently deleted'));

        // Trash navigation link on welcome (/) and 404 page
        $this->get('/')
            ->assertOk()
            ->assertSee('/trash');

        $this->get('/nonexistent-srs-page-check')
            ->assertNotFound()
            ->assertSee('/trash');
    }
}
