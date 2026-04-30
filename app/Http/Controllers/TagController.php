<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Contracts\View\View;

class TagController extends Controller
{
    public function show(Tag $tag): View
    {
        $articles = $tag->articles()
            ->published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->paginate(12);

        return view('tags.show', compact('tag', 'articles'));
    }
}
