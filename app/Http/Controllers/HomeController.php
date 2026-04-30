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
            ->paginate(9);

        $popular = Article::published()
            ->with(['category', 'author'])
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $leadership = Article::published()
            ->whereHas('category', fn ($q) => $q->whereIn('slug', ['opini', 'tausiyah', 'kajian']))
            ->with(['category', 'author'])
            ->latest('published_at')
            ->first();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('order')
            ->get();

        return view('home', compact('featured', 'latest', 'popular', 'leadership', 'categories'));
    }
}
