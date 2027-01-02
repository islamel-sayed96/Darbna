<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Inertia\Inertia;
use Inertia\Response;

class MaterialController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Materials/Index', [
            'materials' => Material::where('is_published', true)
                ->with('category:id,name')
                ->latest('published_at')
                ->get(),
        ]);
    }

    public function show(Material $material): Response
    {
        $user = auth()->user();

        abort_unless($material->isVisibleTo($user), 404);

        $material->load('category:id,name', 'course:id,title,slug', 'pages:id,material_id,title,position');

        $hasAccess = $user ? $user->hasAccessToMaterial($material) : false;
        $isFree = (float) $material->price === 0.0;

        $preview = null;
        if ($user && ! $hasAccess && ! $isFree) {
            $endsAt = $material->startPreviewFor($user)->started_at
                ->addMinutes(Material::PREVIEW_MINUTES);

            $preview = [
                'active' => $endsAt->isFuture(),
                'ends_at' => $endsAt->toIso8601String(),
            ];
        }

        return Inertia::render('Materials/Show', [
            'material' => $material,
            'hasAccess' => $hasAccess,
            'preview' => $preview,
        ]);
    }
}
