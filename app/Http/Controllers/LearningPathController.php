<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use Inertia\Inertia;
use Inertia\Response;

class LearningPathController extends Controller
{
    public function index(): Response
    {
        if (! auth()->user()?->hasRole('admin')) {
            return $this->comingSoon();
        }

        return Inertia::render('LearningPaths/Index', [
            'paths' => LearningPath::where('is_published', true)
                ->withCount('publishedCourses as courses_count')
                ->orderBy('position')
                ->orderBy('title')
                ->get(),
        ]);
    }

    public function show(LearningPath $learningPath): Response
    {
        if (! auth()->user()?->hasRole('admin')) {
            return $this->comingSoon();
        }

        abort_unless($learningPath->is_published, 404);

        $learningPath->load(['publishedCourses.instructor:id,name', 'publishedCourses.category:id,name']);

        return Inertia::render('LearningPaths/Show', [
            'path' => $learningPath,
        ]);
    }

    private function comingSoon(): Response
    {
        return Inertia::render('ComingSoon', [
            'title' => 'مسارات التعلم',
            'message' => 'بنصمم مسارات تعليمية متكاملة توصلك لهدفك خطوة بخطوة.',
            'points' => [
                'ترتيب ذكي للكورسات والمواد',
                'تقدم واضح من البداية للهدف',
                'محتوى مختار بعناية لكل مرحلة',
            ],
        ]);
    }
}
