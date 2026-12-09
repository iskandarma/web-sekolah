<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request, ?Category $category = null): View
    {
        $search = $request->string('q')->trim()->value();
        $categorySlug = $category?->slug ?? $request->string('kategori')->trim()->value();

        $categories = Category::query()
            ->withCount(['news' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get();

        $activeCategory = $category ?? ($categorySlug !== '' ? $categories->firstWhere('slug', $categorySlug) : null);

        $newsList = News::query()
            ->with('category')
            ->published()
            ->when($categorySlug !== '', function ($query) use ($categorySlug): void {
                $query->whereHas('category', fn ($subQuery) => $subQuery->where('slug', $categorySlug));
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('berita.index', compact('newsList', 'categories', 'activeCategory', 'categorySlug', 'search'));
    }

    public function show(string $slug): View
    {
        $news = News::query()
            ->with('category')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedNews = News::query()
            ->with('category')
            ->published()
            ->whereKeyNot($news->id)
            ->when($news->category_id, fn ($query) => $query->where('category_id', $news->category_id))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('berita.show', compact('news', 'relatedNews'));
    }
}
