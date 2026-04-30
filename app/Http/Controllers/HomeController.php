<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featured = Article::published()
            ->featured()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(5)
            ->get();

        $latest = Article::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(10);

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('order')
            ->get();

        return view('home', compact('featured', 'latest', 'categories'));
    }
}
