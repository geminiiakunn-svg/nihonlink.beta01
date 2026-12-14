<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminPlaceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Place::query()->whereIn('status', ['approved', 'rejected']);

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($places) use ($search) {
                $places->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        $places = $query->latest()->paginate(15)->withQueryString();
        $categories = Place::query()
            ->whereIn('status', ['approved', 'rejected'])
            ->select('category')->distinct()->orderBy('category')->pluck('category');

        return view('admin.places.index', compact('places', 'categories'));
    }

    public function create(): View
    {
        return view('admin.places.form', ['place' => new Place()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'approved';

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('places', 'public');
        }

        Place::create($validated);

        return redirect()->route('admin.places.index')->with('status', 'Tempat berhasil ditambahkan ke peta.');
    }

    public function edit(Place $place): View
    {
        abort_if($place->status === 'pending', 404);

        return view('admin.places.form', compact('place'));
    }

    public function update(Request $request, Place $place): RedirectResponse
    {
        abort_if($place->status === 'pending', 404);

        $validated = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($place->image);
            $validated['image'] = $request->file('image')->store('places', 'public');
        }

        $place->update($validated);

        return redirect()->route('admin.places.index')->with('status', 'Perubahan tempat berhasil disimpan.');
    }

    public function destroy(Place $place): RedirectResponse
    {
        abort_if($place->status === 'pending', 404);

        $this->deleteStoredImage($place->image);
        $place->delete();

        return redirect()->route('admin.places.index')->with('status', 'Tempat berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);
    }

    private function deleteStoredImage(?string $image): void
    {
        if ($image && ! str_starts_with($image, 'http')) {
            Storage::disk('public')->delete($image);
        }
    }
}
