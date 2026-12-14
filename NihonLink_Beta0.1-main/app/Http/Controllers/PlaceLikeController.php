<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaceLikeController extends Controller
{
    public function toggle(Request $request, Place $place): JsonResponse
    {
        abort_unless($place->status === 'approved', 404);

        $like = $place->likes()->where('user_id', $request->user()->id)->first();

        if ($like) {
            $like->delete();
            $isLiked = false;
        } else {
            $place->likes()->create(['user_id' => $request->user()->id]);
            $isLiked = true;
        }

        return response()->json([
            'is_liked' => $isLiked,
            'likes_count' => $place->likes()->count(),
        ]);
    }
}
