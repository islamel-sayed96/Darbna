<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use Inertia\Inertia;
use Inertia\Response;

class PricingController extends Controller
{
    public function index(): Response
    {
        if (! auth()->user()?->hasRole('admin')) {
            return Inertia::render('ComingSoon', [
                'title' => 'الاشتراكات',
                'message' => 'بنجهز خطط الاشتراك. تابعنا قريب!',
            ]);
        }

        return Inertia::render('Pricing/Index', [
            'plans' => SubscriptionPlan::where('is_active', true)
                ->orderBy('price')
                ->get(),
        ]);
    }
}
