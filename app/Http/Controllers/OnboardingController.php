<?php

namespace App\Http\Controllers;

use App\Models\WeddingProfile;
use App\Support\WeddingPlan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Onboarding personalisasi 4 langkah: tanggal, anggaran, jumlah tamu, gaya pernikahan. */
class OnboardingController extends Controller
{
    public function show(Request $request)
    {
        $profile = WeddingProfile::where('user_id', $request->user()->id)->latest()->first();

        return view('onboarding.index', [
            'profile' => $profile,
            'budgetKey' => WeddingPlan::budgetKey($profile),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'wedding_date' => ['nullable', 'date', 'after:today'],
            'budget' => ['required', Rule::in(array_keys(WeddingPlan::BUDGETS))],
            'guest_count' => ['required', 'integer', 'min:10', 'max:10000'],
            'wedding_style' => ['required', Rule::in(array_keys(WeddingPlan::STYLES))],
        ]);

        $budget = WeddingPlan::BUDGETS[$data['budget']];
        $profile = WeddingProfile::where('user_id', $request->user()->id)->latest()->first()
            ?? new WeddingProfile(['user_id' => $request->user()->id]);

        $profile->fill([
            'wedding_date' => $data['wedding_date'] ?? $profile->wedding_date,
            'budget_min' => $budget['min'],
            'budget_max' => $budget['max'],
            'guest_count' => $data['guest_count'],
            'wedding_style' => $data['wedding_style'],
        ])->save();

        return redirect()->route('onboarding.result');
    }

    public function result(Request $request)
    {
        $profile = WeddingProfile::where('user_id', $request->user()->id)->latest()->first();
        if (WeddingPlan::needsOnboarding($profile) && ! $profile?->budget_min && ! $profile?->wedding_style) {
            return redirect()->route('onboarding');
        }

        return view('onboarding.result', [
            'profile' => $profile,
            'packages' => WeddingPlan::recommendedPackages($profile),
        ]);
    }
}
