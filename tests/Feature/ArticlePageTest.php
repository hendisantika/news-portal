<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;

it('shows a published article and increments views', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $article = Article::factory()->for($user, 'author')->for($category)->create([
        'title' => 'Sample Article',
        'body' => '<p>Body content here.</p>',
        'views_count' => 5,
    ]);

    $this->get(route('articles.show', $article))
        ->assertOk()
        ->assertSee('Sample Article')
        ->assertSee('Body content here.', escape: false);

    expect($article->fresh()->views_count)->toBe(6);
});

it('returns 404 for draft articles', function () {
    $article = Article::factory()
        ->for(User::factory(), 'author')
        ->for(Category::factory())
        ->draft()
        ->create();

    $this->get(route('articles.show', $article))
        ->assertNotFound();
});

it('shows related articles from the same category', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $article = Article::factory()->for($user, 'author')->for($category)->create();
    Article::factory()->for($user, 'author')->for($category)->create([
        'title' => 'A Related Story',
    ]);
    Article::factory()->for($user, 'author')->for(Category::factory())->create([
        'title' => 'Unrelated Story',
    ]);

    $this->get(route('articles.show', $article))
        ->assertOk()
        ->assertSee('A Related Story')
        ->assertDontSee('Unrelated Story');
});

it('renders article tags as links', function () {
    $article = Article::factory()
        ->for(User::factory(), 'author')
        ->for(Category::factory())
        ->create();
    $tag = Tag::factory()->create(['name' => 'politik']);
    $article->tags()->attach($tag);

    $this->get(route('articles.show', $article))
        ->assertOk()
        ->assertSee('politik')
        ->assertSee(route('tags.show', $tag));
});
