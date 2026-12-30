<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialThumbnailController extends Controller
{
    public function store(Request $request, Material $material): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        if ($material->thumbnail_path) {
            Storage::disk('public')->delete($material->thumbnail_path);
        }

        $path = $request->file('file')->store('materials-thumbnails', 'public');

        $material->update(['thumbnail_path' => $path]);

        return back()->with('success', 'تم رفع صورة الغلاف.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        if ($material->thumbnail_path) {
            Storage::disk('public')->delete($material->thumbnail_path);
            $material->update(['thumbnail_path' => null]);
        }

        return back()->with('success', 'تم حذف صورة الغلاف.');
    }
}
