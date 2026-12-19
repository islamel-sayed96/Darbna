<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ReelController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Reels/Index', [
            'reels' => Reel::orderBy('position')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:file,link'],
            'video' => ['required_if:type,file', 'nullable', 'file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:102400'],
            'video_url' => ['required_if:type,link', 'nullable', 'url', 'max:500'],
            'is_published' => ['boolean'],
        ]);

        if ($data['type'] === 'file') {
            $data['video_path'] = $request->file('video')->store('reels', 'public');
            $data['video_url'] = null;
        } else {
            $data['video_path'] = null;
        }

        Reel::create([
            ...$data,
            'position' => Reel::max('position') + 1,
        ]);

        return back()->with('success', 'تمت إضافة الريل.');
    }

    public function update(Request $request, Reel $reel): RedirectResponse
    {
        $reel->update($request->validate([
            'is_published' => ['required', 'boolean'],
        ]));

        return back()->with('success', 'تم تحديث الريل.');
    }

    public function destroy(Reel $reel): RedirectResponse
    {
        if ($reel->video_path) {
            Storage::disk('public')->delete($reel->video_path);
        }

        $reel->delete();

        return back()->with('success', 'تم حذف الريل.');
    }
}
