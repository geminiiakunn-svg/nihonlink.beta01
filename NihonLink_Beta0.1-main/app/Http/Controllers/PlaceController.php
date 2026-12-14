<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function showApprovedPlaces(): View
    {
        $places = Place::where('status', 'approved')->latest()->get();

        return view('places.index', compact('places'));
    }

    public function createSuggestion(): View
    {
        return view('places.create');
    }

    public function storeSuggestion(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('places', 'public');
        }

        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'pending';
        Place::create($validated);

        return redirect()->route('places.index')
            ->with('status', 'Tempat diajukan untuk verifikasi admin.');
    }

    public function adminIndex(): View
    {
        $places = Place::where('status', 'pending')->with('submitter')->latest()->get();

        return view('admin.places.pending', compact('places'));
    }

    public function approve(Place $place): RedirectResponse
    {
        $place->update(['status' => 'approved']);

        return back()->with('status', 'Tempat berhasil disetujui.');
    }

    public function reject(Place $place): RedirectResponse
    {
        $place->update(['status' => 'rejected']);

        return back()->with('status', 'Tempat berhasil ditolak.');
    }
}
