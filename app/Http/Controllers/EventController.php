<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->string('status')->trim()->value();
        if (! in_array($filter, ['upcoming', 'past'], true)) {
            $filter = '';
        }

        $search = $request->string('q')->trim()->value();

        $totalCount = Event::query()->published()->count();
        $upcomingCount = Event::query()->published()->upcoming()->count();
        $pastCount = Event::query()->published()->past()->count();

        $events = Event::query()
            ->published()
            ->when($filter === 'upcoming', fn ($query) => $query->upcoming()->orderBy('event_date')->orderBy('id'))
            ->when($filter === 'past', fn ($query) => $query->past()->orderByDesc('event_date')->orderByDesc('id'))
            ->when($filter === '', fn ($query) => $query->orderByDesc('event_date')->orderByDesc('id'))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->paginate(8)
            ->withQueryString();

        return view('agenda.index', compact(
            'events',
            'filter',
            'search',
            'totalCount',
            'upcomingCount',
            'pastCount',
        ));
    }

    public function show(string $slug): View
    {
        $event = Event::query()
            ->published()
            ->where(function ($query) use ($slug): void {
                $query->where('slug', $slug);
                if (ctype_digit($slug)) {
                    $query->orWhere('id', (int) $slug);
                }
            })
            ->firstOrFail();

        $otherEvents = Event::query()
            ->published()
            ->whereKeyNot($event->id)
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->limit(2)
            ->get();

        return view('agenda.show', compact('event', 'otherEvents'));
    }
}
