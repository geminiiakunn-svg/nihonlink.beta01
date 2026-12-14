<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PlaceReviewController extends Controller
{
    public function create(Place $place): View
    {
        abort_unless($place->status === 'approved', 404);

        $reviews = $place->reviews()->with('user')->latest()->get();
        $myReview = $place->reviews()->where('user_id', Auth::id())->first();

        return view('places.reviews.create', compact('place', 'reviews', 'myReview'));
    }

    public function store(Request $request, Place $place): RedirectResponse
    {
        abort_unless($place->status === 'approved', 404);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();

        abort_unless($user, 401);

        $place->reviews()->updateOrCreate(
            ['user_id' => $user->id],
            $validated,
        );

        return redirect()->route('places.reviews.create', $place)->with('status', 'Ulasan berhasil disimpan.');
    }
}
