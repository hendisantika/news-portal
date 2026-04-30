<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\User;

it('lists published articles for a category', function () {
    $category = Category::factory()->create(['name' => 'Opini']);
    $other = Category::factory()->create();
    $user = User::factory()->create();

    Article::factory()->for($user, 'author')->for($category)->create(['title' => 'Inside Article']);
    Article::factory()->for($user, 'author')->for($other)->create(['title' => 'Outside Article']);

    $this->get(route('categories.show', $category))
        ->assertOk()
        ->assertSee('Opini')
        ->assertSee('Inside Article')
        ->assertDontSee('Outside Article');
});

it('returns 404 for inactive categories', function () {
    $category = Category::factory()->inactive()->create();

    $this->get(route('categories.show', $category))
        ->assertNotFound();
});
