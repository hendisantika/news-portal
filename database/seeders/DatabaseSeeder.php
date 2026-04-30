<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedRoles();

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        $editor = User::factory()->create([
            'name' => 'Editor',
            'email' => 'editor@example.com',
            'password' => Hash::make('password'),
        ]);
        $editor->assignRole('editor');

        $authors = User::factory()->count(3)->create();
        $authors->each->assignRole('author');

        $categoryNames = ['Berita', 'Opini', 'Tausiyah', 'Kajian', 'Pendidikan', 'Sosial'];
        $categories = collect($categoryNames)->map(fn (string $name) => Category::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => "Kategori untuk artikel {$name}.",
            'is_active' => true,
        ]));

        $tags = Tag::factory()->count(15)->create();

        Article::factory()
            ->count(40)
            ->recycle($categories)
            ->recycle($authors->push($editor))
            ->create()
            ->each(function (Article $article) use ($tags) {
                $article->tags()->attach($tags->random(rand(1, 4))->pluck('id'));
                Comment::factory()->count(rand(0, 5))->for($article)->create();
            });

        Article::factory()->count(5)->featured()->recycle($categories)->recycle($authors)->create();
        Article::factory()->count(8)->draft()->recycle($categories)->recycle($authors)->create();
    }

    private function seedRoles(): void
    {
        foreach (['admin', 'editor', 'author'] as $role) {
            Role::findOrCreate($role);
        }
    }
}
