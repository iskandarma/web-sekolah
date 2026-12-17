<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $activeLevel = $request->string('tingkat')->trim()->value();
        $activeYear = $request->integer('tahun') ?: null;
        $search = $request->string('q')->trim()->value();

        $levels = Achievement::query()
            ->published()
            ->whereNotNull('level')
            ->where('level', '!=', '')
            ->select('level')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('level')
            ->orderBy('level')
            ->get();

        $years = Achievement::query()
            ->published()
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $achievements = Achievement::query()
            ->published()
            ->when($activeLevel !== '', fn ($query) => $query->where('level', $activeLevel))
            ->when($activeYear !== null, fn ($query) => $query->where('year', $activeYear))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('student_name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('organizer', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('prestasi', compact('achievements', 'levels', 'years', 'activeLevel', 'activeYear', 'search'));
    }
}
