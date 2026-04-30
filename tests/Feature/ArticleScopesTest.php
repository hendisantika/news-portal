<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\User;

it('published scope includes only published, past-dated articles', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    Article::factory()->for($user, 'author')->for($category)->create();
    Article::factory()->for($user, 'author')->for($category)->draft()->create();
    Article::factory()->for($user, 'author')->for($category)->scheduled()->create();

    expect(Article::published()->count())->toBe(1);
});

it('featured scope returns only featured articles', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    Article::factory()->for($user, 'author')->for($category)->count(3)->create();
    Article::factory()->for($user, 'author')->for($category)->featured()->count(2)->create();

    expect(Article::featured()->count())->toBe(2);
});

it('isPublished returns false for drafts', function () {
    $article = Article::factory()
        ->for(User::factory(), 'author')
        ->for(Category::factory())
        ->draft()
        ->create();

    expect($article->isPublished())->toBeFalse();
});

it('isPublished returns true for past published articles', function () {
    $article = Article::factory()
        ->for(User::factory(), 'author')
        ->for(Category::factory())
        ->create(['published_at' => now()->subDay()]);

    expect($article->isPublished())->toBeTrue();
});
