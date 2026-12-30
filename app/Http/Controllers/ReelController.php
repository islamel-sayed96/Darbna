<?php

namespace App\Http\Controllers;

use App\Models\Reel;
use App\Support\VideoUrl;
use Inertia\Inertia;
use Inertia\Response;

class ReelController extends Controller
{
    public function index(): Response
    {
        if (! auth()->user()?->hasRole('admin')) {
            return Inertia::render('ComingSoon', [
                'title' => 'ريلز',
                'message' => 'محتوى سريع وممتع في الطريق إليك.',
                'points' => [
                    'نصائح وأفكار في دقايق معدودة',
                    'محتوى يتجدد باستمرار',
                ],
            ]);
        }

        $reels = Reel::where('is_published', true)
            ->orderBy('position')
            ->get()
            ->map(fn (Reel $reel) => [
                'id' => $reel->id,
                'title' => $reel->title,
                'type' => $reel->type,
                'video_url' => $reel->video_url,
                'video_path' => $reel->video_path,
                'youtube_id' => $reel->type === 'link' ? VideoUrl::extractYoutubeId($reel->video_url ?? '') : null,
            ]);

        return Inertia::render('Reels/Index', [
            'reels' => $reels,
        ]);
    }
}
