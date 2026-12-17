<?php

namespace App\Http\Controllers;

use App\Models\AcademicProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = $request->string('kategori')->trim()->value();
        $search = $request->string('q')->trim()->value();

        $categories = AcademicProgram::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        $programs = AcademicProgram::query()
            ->published()
            ->when($activeCategory !== '', fn ($query) => $query->where('category', $activeCategory))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('akademik', compact('programs', 'categories', 'activeCategory', 'search'));
    }

    public function show(string $slug): View
    {
        $program = AcademicProgram::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $otherPrograms = AcademicProgram::query()
            ->published()
            ->whereKeyNot($program->id)
            ->ordered()
            ->limit(4)
            ->get();

        return view('akademik.show', compact('program', 'otherPrograms'));
    }
}
