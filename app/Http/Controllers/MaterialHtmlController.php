<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MaterialHtmlController extends Controller
{
    public function show(Material $material, string $path = 'index.html'): BinaryFileResponse
    {
        $user = auth()->user();

        abort_unless($material->isVisibleTo($user), 404);
        abort_unless($material->html_path, 404);
        abort_unless(
            $user->hasAccessToMaterial($material) || $material->previewActiveFor($user),
            403,
        );

        $disk = Storage::disk('local');
        $relative = $material->html_path.'/'.ltrim($path, '/');

        $root = realpath($disk->path($material->html_path));
        $target = realpath($disk->path($relative));

        abort_unless($root && $target && str_starts_with($target, $root), 404);
        abort_unless(is_file($target), 404);

        return response()->file($target);
    }
}
