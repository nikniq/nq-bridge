<?php

namespace App\Http\Controllers;

use App\Models\Score;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScoreController extends Controller
{
    public function home(): View
    {
        $scores = auth()->check() ? auth()->user()->scores()->latest('played_at')->latest()->take(8)->get() : collect();

        return view('bridge.home', compact('scores'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'contract' => ['required', 'string', 'max:8'],
            'declarer' => ['required', 'in:North,East,South,West'],
            'result' => ['required', 'integer', 'between:-13,13'],
            'points' => ['required', 'integer', 'between:-7600,7600'],
            'played_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
        $request->user()->scores()->create($data);

        return redirect()->route('home')->with('status', 'Score saved to your account.');
    }
}
