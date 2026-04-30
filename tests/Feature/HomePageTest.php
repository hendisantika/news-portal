<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\User;

it('renders the home page with published articles', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Berita']);

    Article::factory()
        ->for($user, 'author')
        ->for($category)
        ->create(['title' => 'Headline of the day']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Headline of the day')
        ->assertSee('Berita');
});

it('hides draft articles from the home page', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    Article::factory()->for($user, 'author')->for($category)->create([
        'title' => 'Public Article',
    ]);
    Article::factory()->for($user, 'author')->for($category)->draft()->create([
        'title' => 'Hidden Draft',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Public Article')
        ->assertDontSee('Hidden Draft');
});

it('hides articles scheduled in the future', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    Article::factory()->for($user, 'author')->for($category)->scheduled()->create([
        'title' => 'Future Story',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertDontSee('Future Story');
});
