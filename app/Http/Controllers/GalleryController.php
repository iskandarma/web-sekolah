<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = $request->string('kategori')->trim()->value();
        $search = $request->string('q')->trim()->value();

        $categories = Gallery::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        $galleries = Gallery::query()
            ->published()
            ->when($activeCategory !== '', fn ($query) => $query->where('category', $activeCategory))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('taken_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('galeri', compact('galleries', 'categories', 'activeCategory', 'search'));
    }
}
