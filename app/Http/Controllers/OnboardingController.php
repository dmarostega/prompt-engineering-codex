<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OnboardingController extends Controller
{
    public function create(): Response|RedirectResponse
    {
        if (request()->user()->store) {
            return redirect()->route('dashboard');
        }

        return Inertia::render('Onboarding');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'segment' => ['nullable', 'string', 'max:80'],
            'alert_days' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        $request->user()->store()->create($data);

        return redirect()->route('dashboard')->with('success', 'Loja criada.');
    }
}
