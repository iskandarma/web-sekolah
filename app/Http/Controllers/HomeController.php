<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Gallery;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latestNews = Schema::hasTable('news')
            ? News::query()
                ->with('category')
                ->published()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(3)
                ->get()
            : collect();

        $upcomingEvents = Schema::hasTable('events')
            ? Event::query()
                ->published()
                ->upcoming()
                ->orderBy('event_date')
                ->orderBy('id')
                ->limit(4)
                ->get()
            : collect();

        $latestGallery = Schema::hasTable('galleries')
            ? Gallery::query()
                ->published()
                ->orderByDesc('taken_at')
                ->orderByDesc('id')
                ->limit(6)
                ->get()
            : collect();

        return view('home', compact('latestNews', 'upcomingEvents', 'latestGallery'));
    }
}
